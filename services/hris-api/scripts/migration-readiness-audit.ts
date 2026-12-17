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
  application_name: "hris-source-readiness-audit-readonly",
  statement_timeout: 30_000,
  query_timeout: 35_000,
});
const target = new Client({
  connectionString: targetUrl,
  application_name: "hris-target-readiness-audit-readonly",
  statement_timeout: 30_000,
  query_timeout: 35_000,
});
const q = (identifier: string) => '"' + identifier.replaceAll('"', '""') + '"';

type Column = {
  table_name: string;
  column_name: string;
  data_type: string;
  udt_name: string;
  is_nullable: "YES" | "NO";
  column_default: string | null;
  character_maximum_length: number | null;
};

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
  console.log("TARGET DATABASE (READ ONLY AUDIT):", targetName);
  if (!sourceName || !targetName || sourceName === targetName) {
    throw new Error("Source and target must be different databases. Audit stopped.");
  }
  if (targetName !== "hris_kopkar_db_new") {
    throw new Error("Target database is not hris_kopkar_db_new. Audit stopped.");
  }

  await source.query("BEGIN READ ONLY");
  await target.query("BEGIN READ ONLY");

  const [sourceTables, targetTables, sourceColumns, targetColumns] = await Promise.all([
    source.query<{ table_name: string }>(
      "SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE'",
    ),
    target.query<{ table_name: string }>(
      "SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE'",
    ),
    source.query<Column>(
      `SELECT table_name,column_name,data_type,udt_name,is_nullable,column_default,character_maximum_length
       FROM information_schema.columns WHERE table_schema='public'`,
    ),
    target.query<Column>(
      `SELECT table_name,column_name,data_type,udt_name,is_nullable,column_default,character_maximum_length
       FROM information_schema.columns WHERE table_schema='public'`,
    ),
  ]);

  const sourceTableSet = new Set(sourceTables.rows.map((r) => r.table_name));
  const targetTableSet = new Set(targetTables.rows.map((r) => r.table_name));
  const sourceColumnMap = new Map(sourceColumns.rows.map((c) => [`${c.table_name}.${c.column_name}`, c]));
  const blockers: Array<{ table: string; column: string; issue: string; affected_rows?: number }> = [];
  const warnings: Array<{ table: string; column: string; note: string }> = [];

  for (const targetColumn of targetColumns.rows) {
    const { table_name: table, column_name: column } = targetColumn;
    if (!sourceTableSet.has(table) || !targetTableSet.has(table) || table === "_prisma_migrations") continue;

    const sourceColumn = sourceColumnMap.get(`${table}.${column}`);
    const hasDefault = targetColumn.column_default !== null;
    if (targetColumn.is_nullable === "NO" && !hasDefault && !sourceColumn) {
      blockers.push({ table, column, issue: "Target requires a value, but source has no matching column." });
      continue;
    }
    if (targetColumn.is_nullable === "NO" && sourceColumn && sourceColumn.is_nullable === "YES") {
      const result = await source.query<{ count: string }>(
        `SELECT COUNT(*)::text AS count FROM public.${q(table)} WHERE ${q(column)} IS NULL`,
      );
      const nullCount = Number(result.rows[0]?.count ?? 0);
      if (nullCount > 0) {
        blockers.push({ table, column, issue: "Source contains NULL but target column is NOT NULL.", affected_rows: nullCount });
      } else {
        warnings.push({ table, column, note: "Source column is nullable, target is NOT NULL; current source rows contain no NULL." });
      }
    }

    if (sourceColumn && targetColumn.character_maximum_length &&
        sourceColumn.character_maximum_length &&
        targetColumn.character_maximum_length < sourceColumn.character_maximum_length) {
      const result = await source.query<{ max_length: number }>(
        `SELECT COALESCE(MAX(char_length(${q(column)})),0)::int AS max_length FROM public.${q(table)}`,
      );
      if (result.rows[0].max_length > targetColumn.character_maximum_length) {
        blockers.push({
          table, column,
          issue: `Target varchar limit ${targetColumn.character_maximum_length} is below source value length ${result.rows[0].max_length}.`,
        });
      }
    }
  }

  const sharedTables = [...sourceTableSet].filter((t) => targetTableSet.has(t) && t !== "_prisma_migrations").sort();
  const targetOnlyTables = [...targetTableSet].filter((t) => !sourceTableSet.has(t) && t !== "_prisma_migrations").sort();
  const targetCounts: Array<{ table: string; rows: string }> = [];
  for (const table of sharedTables) {
    const result = await target.query<{ count: string }>(
      `SELECT COUNT(*)::text AS count FROM public.${q(table)}`,
    );
    targetCounts.push({ table, rows: result.rows[0].count });
  }

  console.log("\\n=== TARGET REQUIRED-COLUMN BLOCKERS ===");
  console.table(blockers);
  console.log("\\n=== NULLABILITY WARNINGS ===");
  console.table(warnings);
  console.log("\\n=== TARGET ROW COUNTS (SHARED TABLES) ===");
  console.table(targetCounts);
  console.log("\\n=== TARGET-ONLY TABLES (NOT PART OF LEGACY COPY) ===");
  console.log(targetOnlyTables);

  const nonEmptyTarget = targetCounts.filter((r) => BigInt(r.rows) > 0n);
  const safe = blockers.length === 0 && nonEmptyTarget.length === 0;
  console.log(
    "\\nAUDIT RESULT:",
    safe
      ? "NO REQUIRED-COLUMN BLOCKERS; SHARED TARGET TABLES ARE EMPTY"
      : "REVIEW REQUIRED - DO NOT RUN DATA MIGRATION",
  );
  if (!safe) process.exitCode = 2;

  await source.query("ROLLBACK");
  await target.query("ROLLBACK");
} catch (error) {
  await source.query("ROLLBACK").catch(() => undefined);
  await target.query("ROLLBACK").catch(() => undefined);
  throw error;
} finally {
  await source.end();
  await target.end();
}
