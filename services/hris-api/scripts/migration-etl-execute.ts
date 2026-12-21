import dotenv from "dotenv";

dotenv.config({ path: process.env.ENV_FILE ?? "../../.env" });
import pg from "pg";

const { Client } = pg;
const sourceUrl = process.env.SOURCE_DATABASE_URL;
const targetUrl = process.env.PRISMA_DATABASE_URL;
if (!sourceUrl || !targetUrl) {
  throw new Error("SOURCE_DATABASE_URL and PRISMA_DATABASE_URL are required.");
}
if (!process.argv.includes("--execute") || process.env.CONFIRM_HRIS_PRODUCTION_MIGRATION !== "YES") {
  throw new Error(
    "PRODUCTION ETL BLOCKED. Run with --execute and CONFIRM_HRIS_PRODUCTION_MIGRATION=YES after reviewing all migration audits and backups.",
  );
}

const source = new Client({
  connectionString: sourceUrl,
  application_name: "hris-etl-production-source-readonly",
  statement_timeout: 60_000,
  query_timeout: 65_000,
});
const target = new Client({
  connectionString: targetUrl,
  application_name: "hris-etl-production-target-transaction",
  statement_timeout: 60_000,
  query_timeout: 65_000,
});

const q = (identifier: string) => '"' + identifier.replaceAll('"', '""') + '"';

type Column = {
  table_name: string;
  column_name: string;
  ordinal_position: number;
  is_nullable: "YES" | "NO";
  column_default: string | null;
  is_identity: "YES" | "NO";
  is_generated: "ALWAYS" | "NEVER";
};

type Relation = { child_table: string; parent_table: string };

function dependencyOrder(tables: string[], relations: Relation[]): string[] {
  const included = new Set(tables);
  const outgoing = new Map(tables.map((table) => [table, new Set<string>()]));
  const indegree = new Map(tables.map((table) => [table, 0]));

  for (const relation of relations) {
    const child = relation.child_table;
    const parent = relation.parent_table;
    if (!included.has(child) || !included.has(parent) || child === parent) continue;
    const children = outgoing.get(parent)!;
    if (!children.has(child)) {
      children.add(child);
      indegree.set(child, indegree.get(child)! + 1);
    }
  }

  const ready = tables.filter((table) => indegree.get(table) === 0).sort();
  const result: string[] = [];
  while (ready.length) {
    const table = ready.shift()!;
    result.push(table);
    for (const child of [...outgoing.get(table)!].sort()) {
      indegree.set(child, indegree.get(child)! - 1);
      if (indegree.get(child) === 0) {
        ready.push(child);
        ready.sort();
      }
    }
  }
  if (result.length !== tables.length) {
    const cycle = tables.filter((table) => !result.includes(table));
    throw new Error("Foreign-key dependency cycle detected: " + cycle.join(", "));
  }
  return result;
}

let sourceTransactionOpen = false;
let targetTransactionOpen = false;
let targetCommitted = false;

try {
  await source.connect();
  await target.connect();

  const [sourceDb, targetDb] = await Promise.all([
    source.query<{ name: string }>("SELECT current_database() AS name"),
    target.query<{ name: string }>("SELECT current_database() AS name"),
  ]);
  const sourceName = sourceDb.rows[0]?.name;
  const targetName = targetDb.rows[0]?.name;
  console.log("SOURCE DATABASE (READ ONLY):", sourceName);
  console.log("TARGET DATABASE (PRODUCTION ETL):", targetName);

  if (!sourceName || !targetName || sourceName === targetName) {
    throw new Error("Source and target must be different databases. Production ETL stopped.");
  }
  if (sourceName !== "hris_kopkar_db") {
    throw new Error("Source database is not hris_kopkar_db. Production ETL stopped.");
  }
  if (targetName !== "hris_kopkar_db_new") {
    throw new Error("Target database is not hris_kopkar_db_new. Production ETL stopped.");
  }

  await source.query("BEGIN ISOLATION LEVEL REPEATABLE READ READ ONLY");
  sourceTransactionOpen = true;
  await target.query("BEGIN ISOLATION LEVEL REPEATABLE READ");
  targetTransactionOpen = true;
  await target.query("SET LOCAL lock_timeout = '10s'");

  const [sourceTablesResult, targetTablesResult, sourceColumnsResult, targetColumnsResult] = await Promise.all([
    source.query<{ table_name: string }>(
      "SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE' ORDER BY table_name",
    ),
    target.query<{ table_name: string }>(
      "SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE' ORDER BY table_name",
    ),
    source.query<Column>(
      `SELECT table_name,column_name,ordinal_position,is_nullable,column_default,is_identity,is_generated
       FROM information_schema.columns WHERE table_schema='public' ORDER BY table_name,ordinal_position`,
    ),
    target.query<Column>(
      `SELECT table_name,column_name,ordinal_position,is_nullable,column_default,is_identity,is_generated
       FROM information_schema.columns WHERE table_schema='public' ORDER BY table_name,ordinal_position`,
    ),
  ]);

  const sourceTables = new Set(sourceTablesResult.rows.map((row) => row.table_name));
  const targetTables = new Set(targetTablesResult.rows.map((row) => row.table_name));
  const sharedTables = [...sourceTables]
    .filter((table) => targetTables.has(table) && table !== "_prisma_migrations")
    .sort();

  if (sharedTables.length === 0) throw new Error("No shared legacy tables found.");

  const targetOnlyTables = [...targetTables]
    .filter((table) => !sourceTables.has(table) && table !== "_prisma_migrations")
    .sort();

  const sourceColumnsByTable = new Map<string, Column[]>();
  const targetColumnsByTable = new Map<string, Column[]>();
  for (const column of sourceColumnsResult.rows) {
    const list = sourceColumnsByTable.get(column.table_name) ?? [];
    list.push(column);
    sourceColumnsByTable.set(column.table_name, list);
  }
  for (const column of targetColumnsResult.rows) {
    const list = targetColumnsByTable.get(column.table_name) ?? [];
    list.push(column);
    targetColumnsByTable.set(column.table_name, list);
  }

  for (const table of sharedTables) {
    const targetNames = new Set((targetColumnsByTable.get(table) ?? []).map((column) => column.column_name));
    const missingInTarget = (sourceColumnsByTable.get(table) ?? [])
      .filter((column) => !targetNames.has(column.column_name))
      .map((column) => column.column_name);
    if (missingInTarget.length) {
      throw new Error(
        `Source columns missing in target for ${table}: ${missingInTarget.join(", ")}. No rows copied.`,
      );
    }
  }

  const targetCountsBefore: Array<{ table: string; rows: string }> = [];
  for (const table of sharedTables) {
    const result = await target.query<{ count: string }>(
      `SELECT COUNT(*)::text AS count FROM public.${q(table)}`,
    );
    targetCountsBefore.push({ table, rows: result.rows[0].count });
  }
  const occupied = targetCountsBefore.filter((row) => BigInt(row.rows) !== 0n);
  if (occupied.length) {
    console.table(occupied);
    throw new Error("Shared target tables are not empty. No rows were inserted.");
  }

  const fkResult = await target.query<Relation>(
    `SELECT child.relname AS child_table, parent.relname AS parent_table
       FROM pg_constraint con
       JOIN pg_class child ON child.oid=con.conrelid
       JOIN pg_namespace child_ns ON child_ns.oid=child.relnamespace
       JOIN pg_class parent ON parent.oid=con.confrelid
       JOIN pg_namespace parent_ns ON parent_ns.oid=parent.relnamespace
      WHERE con.contype='f'
        AND child_ns.nspname='public'
        AND parent_ns.nspname='public'`,
  );
  const orderedTables = dependencyOrder(sharedTables, fkResult.rows);

  console.log("\\n=== TARGET-ONLY TABLES (NOT COPIED) ===");
  console.log(targetOnlyTables);
  console.log("\\n=== INSERT ORDER (PARENT TABLES BEFORE CHILD TABLES) ===");
  console.log(orderedTables);

  const report: Array<{
    table: string;
    source_rows: number;
    columns_copied: number;
    inserted_rows: number;
    result: string;
  }> = [];

  for (const table of orderedTables) {
    const sourceColumns = sourceColumnsByTable.get(table) ?? [];
    const targetColumns = targetColumnsByTable.get(table) ?? [];
    const targetByName = new Map(targetColumns.map((column) => [column.column_name, column]));

    const copyColumns = sourceColumns
      .filter((column) => {
        const targetColumn = targetByName.get(column.column_name);
        return targetColumn && targetColumn.is_generated === "NEVER" && targetColumn.is_identity === "NO";
      })
      .sort((a, b) => a.ordinal_position - b.ordinal_position)
      .map((column) => column.column_name);

    if (copyColumns.length === 0) {
      throw new Error(`No insertable common columns found for table ${table}.`);
    }

    const missingRequired = targetColumns.filter((column) =>
      column.is_nullable === "NO" &&
      column.column_default === null &&
      column.is_identity === "NO" &&
      column.is_generated === "NEVER" &&
      !copyColumns.includes(column.column_name),
    );
    if (missingRequired.length) {
      throw new Error(
        `Target table ${table} has required columns without source mapping: ` +
        missingRequired.map((column) => column.column_name).join(", "),
      );
    }

    const sourceRows = await source.query(
      `SELECT ${copyColumns.map(q).join(", ")} FROM public.${q(table)}`,
    );

    let inserted = 0;
    const batchSize = 100;
    for (let offset = 0; offset < sourceRows.rows.length; offset += batchSize) {
      const batch = sourceRows.rows.slice(offset, offset + batchSize);
      if (batch.length === 0) continue;

      const values: unknown[] = [];
      const tuples = batch.map((row, rowIndex) => {
        const placeholders = copyColumns.map((column, columnIndex) => {
          values.push(row[column]);
          return `$${rowIndex * copyColumns.length + columnIndex + 1}`;
        });
        return `(${placeholders.join(", ")})`;
      });

      const insertSql =
        `INSERT INTO public.${q(table)} (${copyColumns.map(q).join(", ")}) VALUES ` +
        tuples.join(", ");
      const result = await target.query(insertSql, values);
      inserted += result.rowCount ?? 0;
    }

    if (inserted !== sourceRows.rowCount) {
      throw new Error(
        `Row count mismatch in ${table}: source=${sourceRows.rowCount}, inserted=${inserted}`,
      );
    }

    report.push({
      table,
      source_rows: sourceRows.rowCount,
      columns_copied: copyColumns.length,
      inserted_rows: inserted,
      result: "OK",
    });
    console.log(
      `ETL INSERT OK: ${table} | rows=${inserted} | columns=${copyColumns.length}`,
    );
  }

  // Explicitly copied serial/identity values do not advance their owned sequences.
  // Synchronize each sequence so future inserts cannot reuse an existing ID.
  const sequenceResult = await target.query<{
    sequence_schema: string;
    sequence_name: string;
    table_name: string;
    column_name: string;
  }>(
    `SELECT seq_ns.nspname AS sequence_schema,
            seq.relname AS sequence_name,
            tbl.relname AS table_name,
            attr.attname AS column_name
       FROM pg_class seq
       JOIN pg_namespace seq_ns ON seq_ns.oid = seq.relnamespace
       JOIN pg_depend dep ON dep.objid = seq.oid AND dep.deptype IN ('a', 'i')
       JOIN pg_class tbl ON tbl.oid = dep.refobjid
       JOIN pg_namespace tbl_ns ON tbl_ns.oid = tbl.relnamespace
       JOIN pg_attribute attr ON attr.attrelid = tbl.oid AND attr.attnum = dep.refobjsubid
      WHERE seq.relkind = 'S'
        AND tbl_ns.nspname = 'public'
        AND tbl.relname = ANY($1::text[])
      ORDER BY tbl.relname, attr.attname`,
    [sharedTables],
  );

  console.log("\\n=== SERIAL / IDENTITY SEQUENCE SYNCHRONIZATION ===");
  for (const sequence of sequenceResult.rows) {
    const maxResult = await target.query<{ max_value: string | null }>(
      `SELECT MAX(${q(sequence.column_name)})::text AS max_value
         FROM public.${q(sequence.table_name)}`,
    );
    const maxValue = maxResult.rows[0]?.max_value;
    const qualifiedSequence = q(sequence.sequence_schema) + "." + q(sequence.sequence_name);
    await target.query(
      "SELECT setval($1::regclass, $2::bigint, $3::boolean)",
      [qualifiedSequence, maxValue ?? "1", maxValue !== null && maxValue !== undefined],
    );
    console.log(
      `SEQUENCE OK: ${sequence.table_name}.${sequence.column_name} -> ${qualifiedSequence} | max=${maxValue ?? "empty"}`,
    );
  }

  console.log("\\n=== PRODUCTION ETL TABLE REPORT ===");
  console.table(report);
  console.log("\\nAll shared-table inserts passed inside the target transaction.");
  console.log("Committing target transaction...");

  await target.query("COMMIT");
  targetTransactionOpen = false;
  targetCommitted = true;
  await source.query("ROLLBACK");
  sourceTransactionOpen = false;

  console.log("\\nPRODUCTION ETL RESULT: SUCCESS - TARGET TRANSACTION COMMITTED");
  console.log("Next required step: npm run migration:etl-verify");
} catch (error) {
  if (targetTransactionOpen && !targetCommitted) {
    await target.query("ROLLBACK").catch(() => undefined);
    targetTransactionOpen = false;
  }
  if (sourceTransactionOpen) {
    await source.query("ROLLBACK").catch(() => undefined);
    sourceTransactionOpen = false;
  }
  console.error("\\nPRODUCTION ETL RESULT: FAILED - TARGET TRANSACTION ROLLED BACK");
  throw error;
} finally {
  await source.end();
  await target.end();
}
