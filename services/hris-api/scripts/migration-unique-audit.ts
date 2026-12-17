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
  application_name: "hris-source-unique-audit-readonly",
  statement_timeout: 30_000,
  query_timeout: 35_000,
});
const target = new Client({
  connectionString: targetUrl,
  application_name: "hris-target-unique-audit-readonly",
  statement_timeout: 30_000,
  query_timeout: 35_000,
});
const q = (identifier: string) => '"' + identifier.replaceAll('"', '""') + '"';

type UniqueIndex = {
  table_name: string;
  index_name: string;
  columns: string[];
  is_primary: boolean;
};

async function getUniqueIndexes(client: pg.Client): Promise<UniqueIndex[]> {
  const result = await client.query<UniqueIndex>(`
    SELECT t.relname AS table_name,
           i.relname AS index_name,
           to_json(ARRAY(
             SELECT a.attname
               FROM unnest(ix.indkey) WITH ORDINALITY k(attnum, ord)
               JOIN pg_attribute a ON a.attrelid = t.oid AND a.attnum = k.attnum
              WHERE k.ord <= ix.indnkeyatts
              ORDER BY k.ord
           )) AS columns,
           ix.indisprimary AS is_primary
      FROM pg_index ix
      JOIN pg_class t ON t.oid = ix.indrelid
      JOIN pg_class i ON i.oid = ix.indexrelid
      JOIN pg_namespace n ON n.oid = t.relnamespace
     WHERE n.nspname = 'public'
       AND ix.indisunique
       AND ix.indpred IS NULL
       AND ix.indexprs IS NULL
     ORDER BY t.relname, i.relname
  `);
  return result.rows;
}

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

  const [sourceTables, targetTables] = await Promise.all([
    source.query<{ table_name: string }>(`SELECT table_name FROM information_schema.tables
      WHERE table_schema='public' AND table_type='BASE TABLE'`),
    target.query<{ table_name: string }>(`SELECT table_name FROM information_schema.tables
      WHERE table_schema='public' AND table_type='BASE TABLE'`),
  ]);
  const sourceTableSet = new Set(sourceTables.rows.map((r) => r.table_name));
  const targetTableSet = new Set(targetTables.rows.map((r) => r.table_name));
  const sharedTables = new Set([...sourceTableSet].filter((name) => targetTableSet.has(name)));

  const [sourceIndexes, targetIndexes] = await Promise.all([
    getUniqueIndexes(source),
    getUniqueIndexes(target),
  ]);
  const relevantSource = sourceIndexes.filter((idx) => sharedTables.has(idx.table_name));
  const relevantTarget = targetIndexes.filter((idx) => sharedTables.has(idx.table_name));

  console.log("\\n=== SOURCE UNIQUE INDEXES (SHARED TABLES) ===");
  console.table(relevantSource.map((idx) => ({
    table: idx.table_name, index: idx.index_name, columns: idx.columns.join(", "), primary: idx.is_primary,
  })));
  console.log("\\n=== TARGET UNIQUE INDEXES (SHARED TABLES) ===");
  console.table(relevantTarget.map((idx) => ({
    table: idx.table_name, index: idx.index_name, columns: idx.columns.join(", "), primary: idx.is_primary,
  })));

  const duplicateRisks: Array<{
    target_index: string;
    table: string;
    columns: string;
    duplicate_groups: number;
    duplicate_rows: number;
  }> = [];

  for (const index of relevantTarget) {
    if (index.columns.length === 0) continue;
    const groupColumns = index.columns.map(q).join(", ");
    const nonNull = index.columns.map((column) => `${q(column)} IS NOT NULL`).join(" AND ");
    const result = await source.query<{ duplicate_groups: number; duplicate_rows: number }>(
      `SELECT COUNT(*)::int AS duplicate_groups,
              COALESCE(SUM(group_count), 0)::int AS duplicate_rows
         FROM (
           SELECT COUNT(*)::int AS group_count
             FROM public.${q(index.table_name)}
            WHERE ${nonNull}
            GROUP BY ${groupColumns}
           HAVING COUNT(*) > 1
         ) duplicates`,
    );
    const groups = result.rows[0]?.duplicate_groups ?? 0;
    if (groups > 0) {
      duplicateRisks.push({
        target_index: index.index_name,
        table: index.table_name,
        columns: index.columns.join(", "),
        duplicate_groups: groups,
        duplicate_rows: result.rows[0]?.duplicate_rows ?? 0,
      });
    }
  }

  console.log("\\n=== SOURCE DUPLICATES THAT WOULD VIOLATE TARGET UNIQUE INDEXES ===");
  console.table(duplicateRisks);

  const sourceOnly = relevantSource.filter((s) =>
    !relevantTarget.some((t) =>
      t.table_name === s.table_name &&
      t.columns.length === s.columns.length &&
      t.columns.every((column, i) => column === s.columns[i]),
    ),
  );
  const targetOnly = relevantTarget.filter((t) =>
    !relevantSource.some((s) =>
      s.table_name === t.table_name &&
      s.columns.length === t.columns.length &&
      s.columns.every((column, i) => column === t.columns[i]),
    ),
  );
  console.log("\\n=== SOURCE UNIQUE KEYS NOT PRESENT IN TARGET (REVIEW) ===");
  console.table(sourceOnly.map((idx) => ({
    table: idx.table_name, columns: idx.columns.join(", "), index: idx.index_name,
  })));
  console.log("\\n=== TARGET UNIQUE KEYS NOT PRESENT IN SOURCE (REVIEWED AGAINST SOURCE DATA ABOVE) ===");
  console.table(targetOnly.map((idx) => ({
    table: idx.table_name, columns: idx.columns.join(", "), index: idx.index_name,
  })));

  await source.query("ROLLBACK");
  await target.query("ROLLBACK");

  const safe = duplicateRisks.length === 0;
  console.log("\\nUNIQUE AUDIT RESULT:", safe
    ? "NO SOURCE DUPLICATES VIOLATE TARGET UNIQUE INDEXES"
    : "DUPLICATES FOUND - DO NOT MIGRATE DATA YET");
  if (!safe) process.exitCode = 2;
} catch (error) {
  await source.query("ROLLBACK").catch(() => undefined);
  await target.query("ROLLBACK").catch(() => undefined);
  throw error;
} finally {
  await source.end();
  await target.end();
}
