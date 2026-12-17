import dotenv from "dotenv";

dotenv.config({ path: process.env.ENV_FILE ?? "../../.env" });
import pg from "pg";

const { Client } = pg;
const connectionString = process.env.SOURCE_DATABASE_URL;
if (!connectionString) {
  throw new Error("SOURCE_DATABASE_URL is required. Use a read-only PostgreSQL account.");
}

const tables = [
  "users", "karyawans", "unit_kerjas", "divisis", "posisis", "golongans",
  "shifts", "absensis", "pengajuans", "kpi_templates",
  "kpi_evaluations", "kpi_evaluation_details",
  "legal_koperasis", "legal_perizinans", "legal_ketenagakerjaans",
  "legal_kontraks", "legal_surats", "legal_format_surats",
] as const;

const client = new Client({
  connectionString,
  application_name: "hris-migration-readonly-introspection",
  statement_timeout: 20_000,
  query_timeout: 25_000,
});

try {
  await client.connect();
  await client.query("BEGIN READ ONLY");

  const version = await client.query<{ version: string }>(
    "SELECT current_setting('server_version') AS version",
  );
  console.log(`SOURCE PostgreSQL: ${version.rows[0]?.version ?? "unknown"}`);
  console.log("MODE: READ ONLY; no application rows are selected or changed.");

  const columns = await client.query(
    `SELECT table_name, ordinal_position, column_name, data_type, udt_name,
            is_nullable, column_default, character_maximum_length,
            numeric_precision, numeric_scale
       FROM information_schema.columns
      WHERE table_schema = 'public' AND table_name = ANY($1::text[])
      ORDER BY table_name, ordinal_position`,
    [tables],
  );
  console.log("\\n=== COLUMNS ===");
  console.log(JSON.stringify(columns.rows, null, 2));

  const constraints = await client.query(
    `SELECT tc.table_name, tc.constraint_name, tc.constraint_type,
            kcu.column_name, ccu.table_name AS foreign_table_name,
            ccu.column_name AS foreign_column_name
       FROM information_schema.table_constraints tc
       LEFT JOIN information_schema.key_column_usage kcu
         ON tc.constraint_schema = kcu.constraint_schema
        AND tc.constraint_name = kcu.constraint_name
        AND tc.table_name = kcu.table_name
       LEFT JOIN information_schema.constraint_column_usage ccu
         ON tc.constraint_schema = ccu.constraint_schema
        AND tc.constraint_name = ccu.constraint_name
      WHERE tc.constraint_schema = 'public'
        AND tc.table_name = ANY($1::text[])
      ORDER BY tc.table_name, tc.constraint_type, tc.constraint_name, kcu.ordinal_position`,
    [tables],
  );
  console.log("\\n=== CONSTRAINTS / FOREIGN KEYS ===");
  console.log(JSON.stringify(constraints.rows, null, 2));

  const indexes = await client.query(
    `SELECT tablename AS table_name, indexname, indexdef
       FROM pg_indexes
      WHERE schemaname = 'public' AND tablename = ANY($1::text[])
      ORDER BY tablename, indexname`,
    [tables],
  );
  console.log("\\n=== INDEXES ===");
  console.log(JSON.stringify(indexes.rows, null, 2));

  const enums = await client.query(
    `SELECT t.typname AS enum_name, e.enumlabel AS enum_value, e.enumsortorder
       FROM pg_type t
       JOIN pg_enum e ON e.enumtypid = t.oid
       JOIN pg_namespace n ON n.oid = t.typnamespace
      WHERE n.nspname = 'public'
      ORDER BY t.typname, e.enumsortorder`,
  );
  console.log("\\n=== ENUM TYPES ===");
  console.log(JSON.stringify(enums.rows, null, 2));

  await client.query("ROLLBACK");
} catch (error) {
  await client.query("ROLLBACK").catch(() => undefined);
  throw error;
} finally {
  await client.end();
}
