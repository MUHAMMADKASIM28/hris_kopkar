import dotenv from "dotenv";
import { createHash } from "node:crypto";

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
  application_name: "hris-etl-verify-source-readonly",
  statement_timeout: 60_000,
  query_timeout: 65_000,
});
const target = new Client({
  connectionString: targetUrl,
  application_name: "hris-etl-verify-target-readonly",
  statement_timeout: 60_000,
  query_timeout: 65_000,
});
const q = (identifier: string) => '"' + identifier.replaceAll('"', '""') + '"';

type Column = {
  table_name: string;
  column_name: string;
  ordinal_position: number;
  is_identity: "YES" | "NO";
  is_generated: "ALWAYS" | "NEVER";
};
type PrimaryKey = { table_name: string; column_name: string; ordinal_position: number };

function normalize(value: unknown): unknown {
  if (value instanceof Date) return { $date: value.toISOString() };
  if (Buffer.isBuffer(value)) return { $bytea: value.toString("base64") };
  if (Array.isArray(value)) return value.map(normalize);
  if (value && typeof value === "object") {
    return Object.fromEntries(
      Object.entries(value as Record<string, unknown>)
        .sort(([a], [b]) => a.localeCompare(b))
        .map(([key, item]) => [key, normalize(item)]),
    );
  }
  if (typeof value === "bigint") return { $bigint: value.toString() };
  return value;
}
function canonical(value: unknown): string {
  return JSON.stringify(normalize(value));
}
function digest(value: string): string {
  return createHash("sha256").update(value).digest("hex");
}

let sourceTransactionOpen = false;
let targetTransactionOpen = false;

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
  console.log("TARGET DATABASE (READ ONLY):", targetName);

  if (!sourceName || !targetName || sourceName === targetName) {
    throw new Error("Source and target must be different databases. Verification stopped.");
  }
  if (targetName !== "hris_kopkar_db_new") {
    throw new Error("Target database is not hris_kopkar_db_new. Verification stopped.");
  }

  await source.query("BEGIN ISOLATION LEVEL REPEATABLE READ READ ONLY");
  sourceTransactionOpen = true;
  await target.query("BEGIN ISOLATION LEVEL REPEATABLE READ READ ONLY");
  targetTransactionOpen = true;

  const sourceTables = await source.query<{ table_name: string }>(
    "SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE' ORDER BY table_name",
  );
  const targetTables = await target.query<{ table_name: string }>(
    "SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE' ORDER BY table_name",
  );
  const sourceColumns = await source.query<Column>(
    `SELECT table_name,column_name,ordinal_position,is_identity,is_generated
     FROM information_schema.columns WHERE table_schema='public' ORDER BY table_name,ordinal_position`,
  );
  const targetColumns = await target.query<Column>(
    `SELECT table_name,column_name,ordinal_position,is_identity,is_generated
     FROM information_schema.columns WHERE table_schema='public' ORDER BY table_name,ordinal_position`,
  );
  const sourcePks = await source.query<PrimaryKey>(
    `SELECT t.relname AS table_name, a.attname AS column_name, k.ord AS ordinal_position
     FROM pg_constraint c
     JOIN pg_class t ON t.oid=c.conrelid
     JOIN pg_namespace n ON n.oid=t.relnamespace
     CROSS JOIN LATERAL unnest(c.conkey) WITH ORDINALITY AS k(attnum,ord)
     JOIN pg_attribute a ON a.attrelid=t.oid AND a.attnum=k.attnum
     WHERE c.contype='p' AND n.nspname='public'
     ORDER BY t.relname,k.ord`,
  );
  const targetPks = await target.query<PrimaryKey>(
    `SELECT t.relname AS table_name, a.attname AS column_name, k.ord AS ordinal_position
     FROM pg_constraint c
     JOIN pg_class t ON t.oid=c.conrelid
     JOIN pg_namespace n ON n.oid=t.relnamespace
     CROSS JOIN LATERAL unnest(c.conkey) WITH ORDINALITY AS k(attnum,ord)
     JOIN pg_attribute a ON a.attrelid=t.oid AND a.attnum=k.attnum
     WHERE c.contype='p' AND n.nspname='public'
     ORDER BY t.relname,k.ord`,
  );

  const sourceTableSet = new Set(sourceTables.rows.map((row) => row.table_name));
  const targetTableSet = new Set(targetTables.rows.map((row) => row.table_name));
  const sharedTables = [...sourceTableSet]
    .filter((table) => targetTableSet.has(table) && table !== "_prisma_migrations")
    .sort();

  const targetColumnMap = new Map<string, Column>();
  for (const column of targetColumns.rows) targetColumnMap.set(`${column.table_name}.${column.column_name}`, column);

  const pkNames = (rows: PrimaryKey[], table: string) =>
    rows.filter((row) => row.table_name === table).sort((a, b) => a.ordinal_position - b.ordinal_position).map((row) => row.column_name);

  const report: Array<{
    table: string;
    source_rows: number;
    target_rows: number;
    compared_columns: number;
    differing_rows: number;
    differing_columns: string;
    source_sha256: string;
    target_sha256: string;
    result: string;
  }> = [];
  const blockers: string[] = [];

  for (const column of sourceColumns.rows) {
    if (column.table_name === "_prisma_migrations" || !targetTableSet.has(column.table_name)) continue;
    if (!targetColumnMap.has(`${column.table_name}.${column.column_name}`)) {
      blockers.push(`${column.table_name}.${column.column_name}: source column is absent in target; data would be lost`);
    }
  }

  console.log("\\n=== DATA FIDELITY VERIFICATION ===");
  for (const table of sharedTables) {
    const sourcePk = pkNames(sourcePks.rows, table);
    const targetPk = pkNames(targetPks.rows, table);
    if (sourcePk.length === 0 || canonical(sourcePk) !== canonical(targetPk)) {
      blockers.push(`${table}: primary key missing or differs between source and target`);
      continue;
    }

    const columns = sourceColumns.rows
      .filter((column) => column.table_name === table)
      .sort((a, b) => a.ordinal_position - b.ordinal_position)
      .filter((column) => {
        const targetColumn = targetColumnMap.get(`${table}.${column.column_name}`);
        return targetColumn && targetColumn.is_generated === "NEVER" && targetColumn.is_identity === "NO";
      })
      .map((column) => column.column_name);

    if (columns.length === 0) {
      blockers.push(`${table}: no common insertable columns`);
      continue;
    }

    const selectColumns = [...new Set([...sourcePk, ...columns])];
    const orderBy = sourcePk.map(q).join(", ");
    const [sourceResult, targetResult] = await Promise.all([
      source.query(`SELECT ${selectColumns.map(q).join(", ")} FROM public.${q(table)} ORDER BY ${orderBy}`),
      target.query(`SELECT ${selectColumns.map(q).join(", ")} FROM public.${q(table)} ORDER BY ${orderBy}`),
    ]);

    const sourceMap = new Map<string, Record<string, unknown>>();
    const targetMap = new Map<string, Record<string, unknown>>();
    for (const row of sourceResult.rows as Record<string, unknown>[]) {
      sourceMap.set(canonical(sourcePk.map((key) => row[key])), row);
    }
    for (const row of targetResult.rows as Record<string, unknown>[]) {
      targetMap.set(canonical(targetPk.map((key) => row[key])), row);
    }

    const differingColumns = new Set<string>();
    let differingRows = 0;
    const sourceDigestParts: string[] = [];
    const targetDigestParts: string[] = [];

    for (const [key, sourceRow] of sourceMap) {
      const targetRow = targetMap.get(key);
      for (const column of columns) {
        const left = canonical(sourceRow[column]);
        sourceDigestParts.push(`${key}|${column}|${left}`);
        if (!targetRow) continue;
        const right = canonical(targetRow[column]);
        if (left !== right) {
          differingColumns.add(column);
        }
      }
      if (!targetRow) {
        differingRows++;
        continue;
      }
      const rowDiffers = columns.some((column) => canonical(sourceRow[column]) !== canonical(targetRow[column]));
      if (rowDiffers) differingRows++;
    }
    for (const [key, targetRow] of targetMap) {
      if (!sourceMap.has(key)) differingRows++;
      for (const column of columns) {
        targetDigestParts.push(`${key}|${column}|${canonical(targetRow[column])}`);
      }
    }

    const sourceDigest = digest(sourceDigestParts.join("\\n"));
    const targetDigest = digest(targetDigestParts.join("\\n"));
    const ok = sourceMap.size === targetMap.size && differingRows === 0 && sourceResult.rowCount === targetResult.rowCount;
    report.push({
      table,
      source_rows: sourceResult.rowCount ?? 0,
      target_rows: targetResult.rowCount ?? 0,
      compared_columns: columns.length,
      differing_rows: differingRows,
      differing_columns: [...differingColumns].join(", ") || "-",
      source_sha256: sourceDigest,
      target_sha256: targetDigest,
      result: ok ? "MATCH" : "MISMATCH",
    });
    console.log(`${ok ? "MATCH" : "MISMATCH"}: ${table} | source=${sourceResult.rowCount} | target=${targetResult.rowCount} | columns=${columns.length}`);
  }

  console.log("\\n=== VERIFICATION REPORT (NO ROW VALUES DISPLAYED) ===");
  console.table(report);
  if (blockers.length) {
    console.log("\\n=== BLOCKERS ===");
    console.log(blockers);
  }

  const failures = blockers.length + report.filter((row) => row.result !== "MATCH").length;
  console.log(
    "\\nVERIFICATION RESULT:",
    failures === 0 ? "SUCCESS - ALL SHARED TABLE DATA MATCHES" : `FAILED - ${failures} TABLE(S) NEED REVIEW`,
  );

  await source.query("ROLLBACK");
  sourceTransactionOpen = false;
  await target.query("ROLLBACK");
  targetTransactionOpen = false;

  if (failures > 0) process.exitCode = 2;
} catch (error) {
  if (sourceTransactionOpen) await source.query("ROLLBACK").catch(() => undefined);
  if (targetTransactionOpen) await target.query("ROLLBACK").catch(() => undefined);
  throw error;
} finally {
  await source.end();
  await target.end();
}
