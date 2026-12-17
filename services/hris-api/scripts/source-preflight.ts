import dotenv from "dotenv";

dotenv.config({ path: process.env.ENV_FILE ?? "../../.env" });
import pg from "pg";

const { Client } = pg;
const connectionString = process.env.SOURCE_DATABASE_URL;
if (!connectionString) {
  throw new Error("SOURCE_DATABASE_URL is required. Use a read-only PostgreSQL account.");
}

const client = new Client({
  connectionString,
  application_name: "hris-migration-readonly-preflight",
  statement_timeout: 15_000,
  query_timeout: 20_000,
});

const tables = [
  "users", "karyawans", "unit_kerjas", "divisis", "posisis", "golongans",
  "shifts", "absensis", "pengajuans", "kpi_templates",
  "kpi_evaluations", "kpi_evaluation_details",
  "legal_koperasis", "legal_perizinans", "legal_ketenagakerjaans",
  "legal_kontraks", "legal_surats", "legal_format_surats",
] as const;

try {
  await client.connect();
  await client.query("BEGIN READ ONLY");
  const version = await client.query<{ version: string }>("SELECT current_setting('server_version') AS version");
  console.log("PostgreSQL source version:", version.rows[0]?.version ?? "unknown");

  const counts: Array<{ table: string; rows: string }> = [];
  for (const table of tables) {
    const exists = await client.query<{ present: boolean }>(
      "SELECT to_regclass($1) IS NOT NULL AS present",
      [`public.${table}`],
    );
    if (!exists.rows[0]?.present) {
      console.log(`MISSING TABLE: ${table}`);
      continue;
    }
    const count = await client.query<{ count: string }>(
      `SELECT COUNT(*)::text AS count FROM public."${table}"`,
    );
    counts.push({ table, rows: count.rows[0]?.count ?? "0" });
  }
  console.table(counts);

  const attendance = await client.query(
    `SELECT karyawan_id, tanggal, COUNT(*)::int AS sessions
       FROM public.absensis
      GROUP BY karyawan_id, tanggal
     HAVING COUNT(*) > 1
      ORDER BY sessions DESC
      LIMIT 100`,
  ).catch(() => ({ rows: [] as unknown[] }));
  console.log("Duplicate attendance employee/day groups (first 100):", attendance.rows);

  const kpi = await client.query(
    `SELECT karyawan_id, periode, COUNT(*)::int AS evaluations
       FROM public.kpi_evaluations
      GROUP BY karyawan_id, periode
     HAVING COUNT(*) > 1
      ORDER BY evaluations DESC
      LIMIT 100`,
  ).catch(() => ({ rows: [] as unknown[] }));
  console.log("Duplicate KPI employee/period groups (first 100):", kpi.rows);

  await client.query("ROLLBACK");
} catch (error) {
  await client.query("ROLLBACK").catch(() => undefined);
  throw error;
} finally {
  await client.end();
}
