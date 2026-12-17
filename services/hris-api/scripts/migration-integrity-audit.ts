import dotenv from "dotenv";

dotenv.config({ path: process.env.ENV_FILE ?? "../../.env" });
import pg from "pg";

const { Client } = pg;
const sourceUrl = process.env.SOURCE_DATABASE_URL;
const targetUrl = process.env.PRISMA_DATABASE_URL;
if (!sourceUrl || !targetUrl) {
  throw new Error("SOURCE_DATABASE_URL and PRISMA_DATABASE_URL are required.");
}

const source = new Client({
  connectionString: sourceUrl,
  application_name: "hris-source-integrity-audit-readonly",
  statement_timeout: 30_000,
  query_timeout: 35_000,
});
const target = new Client({
  connectionString: targetUrl,
  application_name: "hris-target-integrity-audit-readonly",
  statement_timeout: 30_000,
  query_timeout: 35_000,
});

const q = (identifier: string) => '"' + identifier.replaceAll('"', '""') + '"';

try {
  await source.connect();
  await target.connect();

  const [sourceDb, targetDb] = await Promise.all([
    source.query<{ name: string }>("SELECT current_database() AS name"),
    target.query<{ name: string }>("SELECT current_database() AS name"),
  ]);
  console.log("SOURCE DATABASE (READ ONLY):", sourceDb.rows[0]?.name);
  console.log("TARGET DATABASE (READ ONLY AUDIT):", targetDb.rows[0]?.name);
  if (sourceDb.rows[0]?.name === targetDb.rows[0]?.name) {
    throw new Error("Source and target resolve to the same database. Audit stopped.");
  }
  if (targetDb.rows[0]?.name !== "hris_kopkar_db_new") {
    throw new Error("Target database is not hris_kopkar_db_new. Audit stopped.");
  }

  await source.query("BEGIN READ ONLY");
  await target.query("BEGIN READ ONLY");

  const sourceTables = await source.query<{ table_name: string }>(
    `SELECT table_name FROM information_schema.tables
      WHERE table_schema='public' AND table_type='BASE TABLE'
      ORDER BY table_name`,
  );
  const targetTables = await target.query<{ table_name: string }>(
    `SELECT table_name FROM information_schema.tables
      WHERE table_schema='public' AND table_type='BASE TABLE'
      ORDER BY table_name`,
  );
  const targetTableSet = new Set(targetTables.rows.map((r) => r.table_name));

  const counts: Array<{ table: string; source_rows: string; target_rows: string }> = [];
  for (const { table_name } of sourceTables.rows) {
    if (!targetTableSet.has(table_name) || table_name === "_prisma_migrations") continue;
    const [s, t] = await Promise.all([
      source.query<{ count: string }>(`SELECT COUNT(*)::text AS count FROM public.${q(table_name)}`),
      target.query<{ count: string }>(`SELECT COUNT(*)::text AS count FROM public.${q(table_name)}`),
    ]);
    counts.push({ table: table_name, source_rows: s.rows[0].count, target_rows: t.rows[0].count });
  }
  console.log("\n=== ROW COUNTS (TABLES SHARED BY SOURCE AND TARGET) ===");
  console.table(counts);

  const [sourceColumns, targetColumns] = await Promise.all([
    source.query<{
      table_name: string; column_name: string; data_type: string;
      character_maximum_length: number | null; is_nullable: string;
    }>(`SELECT table_name,column_name,data_type,character_maximum_length,is_nullable
        FROM information_schema.columns WHERE table_schema='public'`),
    target.query<{
      table_name: string; column_name: string; data_type: string;
      character_maximum_length: number | null; is_nullable: string;
    }>(`SELECT table_name,column_name,data_type,character_maximum_length,is_nullable
        FROM information_schema.columns WHERE table_schema='public'`),
  ]);
  const targetColumnMap = new Map(targetColumns.rows.map((c) => [`${c.table_name}.${c.column_name}`, c]));
  const missingColumns = sourceColumns.rows.filter((c) =>
    targetTableSet.has(c.table_name) && !targetColumnMap.has(`${c.table_name}.${c.column_name}`),
  );
  console.log("\n=== SOURCE COLUMNS MISSING IN TARGET ===");
  console.table(missingColumns.map((c) => ({ table: c.table_name, column: c.column_name })));

  const lengthRisks: Array<{ table: string; column: string; target_limit: number; source_max: number }> = [];
  for (const c of sourceColumns.rows) {
    const targetColumn = targetColumnMap.get(`${c.table_name}.${c.column_name}`);
    if (!targetColumn?.character_maximum_length || !targetTableSet.has(c.table_name)) continue;
    const result = await source.query<{ max_length: number | null }>(
      `SELECT MAX(char_length(${q(c.column_name)}))::int AS max_length FROM public.${q(c.table_name)}`,
    );
    const maxLength = result.rows[0]?.max_length ?? 0;
    if (maxLength > targetColumn.character_maximum_length) {
      lengthRisks.push({
        table: c.table_name,
        column: c.column_name,
        target_limit: targetColumn.character_maximum_length,
        source_max: maxLength,
      });
    }
  }
  console.log("\n=== VARCHAR LENGTH RISKS ===");
  console.table(lengthRisks);

  const foreignKeys = await source.query<{
    constraint_name: string; child_table: string; parent_table: string;
    child_columns: string[]; parent_columns: string[];
  }>(`SELECT con.conname AS constraint_name,
             child.relname AS child_table,
             parent.relname AS parent_table,
             to_json(ARRAY(SELECT a.attname FROM unnest(con.conkey) WITH ORDINALITY k(attnum,ord)
                   JOIN pg_attribute a ON a.attrelid=child.oid AND a.attnum=k.attnum ORDER BY k.ord)) AS child_columns,
             to_json(ARRAY(SELECT a.attname FROM unnest(con.confkey) WITH ORDINALITY k(attnum,ord)
                   JOIN pg_attribute a ON a.attrelid=parent.oid AND a.attnum=k.attnum ORDER BY k.ord)) AS parent_columns
        FROM pg_constraint con
        JOIN pg_class child ON child.oid=con.conrelid
        JOIN pg_namespace child_ns ON child_ns.oid=child.relnamespace
        JOIN pg_class parent ON parent.oid=con.confrelid
       WHERE con.contype='f' AND child_ns.nspname='public'
       ORDER BY child.relname,con.conname`);

  const orphanResults: Array<{ constraint: string; relation: string; orphan_rows: number }> = [];
  for (const fk of foreignKeys.rows) {
    const comparisons = fk.child_columns.map((column, i) =>
      `p.${q(fk.parent_columns[i])} = c.${q(column)}`,
    ).join(" AND ");
    const nonNull = fk.child_columns.map((column) => `c.${q(column)} IS NOT NULL`).join(" AND ");
    const result = await source.query<{ count: number }>(
      `SELECT COUNT(*)::int AS count FROM public.${q(fk.child_table)} c
        WHERE ${nonNull}
          AND NOT EXISTS (SELECT 1 FROM public.${q(fk.parent_table)} p WHERE ${comparisons})`,
    );
    if (result.rows[0].count > 0) {
      orphanResults.push({
        constraint: fk.constraint_name,
        relation: `${fk.child_table}(${fk.child_columns.join(",")}) -> ${fk.parent_table}(${fk.parent_columns.join(",")})`,
        orphan_rows: result.rows[0].count,
      });
    }
  }
  console.log("\n=== FOREIGN KEY ORPHANS IN SOURCE ===");
  console.table(orphanResults);

  await source.query("ROLLBACK");
  await target.query("ROLLBACK");

  const safe = missingColumns.length === 0 && lengthRisks.length === 0 && orphanResults.length === 0;
  console.log("\nAUDIT RESULT:", safe ? "NO BLOCKING ISSUE FOUND BY THESE CHECKS" : "ISSUES FOUND - DO NOT MIGRATE DATA YET");
  if (!safe) process.exitCode = 2;
} catch (error) {
  await source.query("ROLLBACK").catch(() => undefined);
  await target.query("ROLLBACK").catch(() => undefined);
  throw error;
} finally {
  await source.end();
  await target.end();
}
