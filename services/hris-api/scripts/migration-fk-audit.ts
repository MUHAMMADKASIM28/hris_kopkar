import dotenv from "dotenv";

dotenv.config({ path: process.env.ENV_FILE ?? "../../.env" });
import pg from "pg";

const { Client } = pg;
const sourceUrl = process.env.SOURCE_DATABASE_URL;
const targetUrl = process.env.PRISMA_DATABASE_URL;
if (!sourceUrl || !targetUrl) throw new Error("SOURCE_DATABASE_URL and PRISMA_DATABASE_URL are required.");

const makeClient = (url: string, name: string) => new Client({
  connectionString: url,
  application_name: name,
  statement_timeout: 30_000,
  query_timeout: 35_000,
});
const source = makeClient(sourceUrl, "hris-source-fk-schema-audit-readonly");
const target = makeClient(targetUrl, "hris-target-fk-schema-audit-readonly");

type ForeignKey = {
  table_name: string;
  columns: string[];
  referenced_table: string;
  referenced_columns: string[];
  on_update: string;
  on_delete: string;
};

async function getForeignKeys(client: pg.Client): Promise<ForeignKey[]> {
  const result = await client.query<ForeignKey>(`
    SELECT child.relname AS table_name,
           to_json(ARRAY(
             SELECT a.attname
               FROM unnest(con.conkey) WITH ORDINALITY k(attnum, ord)
               JOIN pg_attribute a ON a.attrelid = child.oid AND a.attnum = k.attnum
              ORDER BY k.ord
           )) AS columns,
           parent.relname AS referenced_table,
           to_json(ARRAY(
             SELECT a.attname
               FROM unnest(con.confkey) WITH ORDINALITY k(attnum, ord)
               JOIN pg_attribute a ON a.attrelid = parent.oid AND a.attnum = k.attnum
              ORDER BY k.ord
           )) AS referenced_columns,
           con.confupdtype AS update_code,
           con.confdeltype AS delete_code
      FROM pg_constraint con
      JOIN pg_class child ON child.oid = con.conrelid
      JOIN pg_namespace ns ON ns.oid = child.relnamespace
      JOIN pg_class parent ON parent.oid = con.confrelid
     WHERE con.contype = 'f' AND ns.nspname = 'public'
     ORDER BY child.relname, parent.relname
  `);
  const action = (code: string) => ({ a: "NO ACTION", r: "RESTRICT", c: "CASCADE", n: "SET NULL", d: "SET DEFAULT" }[code] ?? code);
  return result.rows.map((row: any) => ({
    table_name: row.table_name,
    columns: row.columns,
    referenced_table: row.referenced_table,
    referenced_columns: row.referenced_columns,
    on_update: action(row.update_code),
    on_delete: action(row.delete_code),
  }));
}

const key = (fk: ForeignKey) =>
  `${fk.table_name}(${fk.columns.join(",")}) -> ${fk.referenced_table}(${fk.referenced_columns.join(",")})`;

try {
  await source.connect();
  await target.connect();
  const [sdb, tdb] = await Promise.all([
    source.query<{ name: string }>("SELECT current_database() AS name"),
    target.query<{ name: string }>("SELECT current_database() AS name"),
  ]);
  console.log("SOURCE:", sdb.rows[0]?.name, "(READ ONLY)");
  console.log("TARGET:", tdb.rows[0]?.name, "(READ ONLY AUDIT)");
  if (sdb.rows[0]?.name === tdb.rows[0]?.name) throw new Error("Source and target are the same database.");
  if (tdb.rows[0]?.name !== "hris_kopkar_db_new") throw new Error("Unexpected target database.");

  await source.query("BEGIN READ ONLY");
  await target.query("BEGIN READ ONLY");
  const [s, t] = await Promise.all([getForeignKeys(source), getForeignKeys(target)]);
  const sourceKeys = new Map(s.map((fk) => [key(fk), fk]));
  const targetKeys = new Map(t.map((fk) => [key(fk), fk]));
  const sourceOnly = s.filter((fk) => !targetKeys.has(key(fk)));
  const targetOnly = t.filter((fk) => !sourceKeys.has(key(fk)));
  const actionDifferences = s.flatMap((fk) => {
    const other = targetKeys.get(key(fk));
    return other && (fk.on_delete !== other.on_delete || fk.on_update !== other.on_update)
      ? [{ relation: key(fk), source_delete: fk.on_delete, target_delete: other.on_delete,
           source_update: fk.on_update, target_update: other.on_update }]
      : [];
  });

  // Explicitly approved migration policy exception: preserve RESTRICT on shifts.unit_kerja_id.
  const approvedPolicyExceptions = actionDifferences.filter((difference) =>
    difference.relation === "shifts(unit_kerja_id) -> unit_kerjas(id)" &&
    difference.source_delete === "SET NULL" &&
    difference.target_delete === "RESTRICT" &&
    difference.source_update === "NO ACTION" &&
    difference.target_update === "NO ACTION"
  );
  const unapprovedActionDifferences = actionDifferences.filter(
    (difference) => !approvedPolicyExceptions.includes(difference)
  );

  console.log("\\n=== SOURCE FOREIGN KEYS ===");
  console.table(s.map((fk) => ({ relation: key(fk), on_delete: fk.on_delete, on_update: fk.on_update })));
  console.log("\\n=== TARGET FOREIGN KEYS ===");
  console.table(t.map((fk) => ({ relation: key(fk), on_delete: fk.on_delete, on_update: fk.on_update })));
  console.log("\\n=== SOURCE FOREIGN KEYS MISSING IN TARGET ===");
  console.table(sourceOnly.map((fk) => ({ relation: key(fk), on_delete: fk.on_delete })));
  console.log("\\n=== TARGET FOREIGN KEYS NOT IN SOURCE (REVIEW) ===");
  console.table(targetOnly.map((fk) => ({ relation: key(fk), on_delete: fk.on_delete })));
  console.log("\\n=== APPROVED POLICY EXCEPTIONS ===");
  console.table(approvedPolicyExceptions);
  console.log("\\n=== UNAPPROVED FOREIGN KEY ACTION DIFFERENCES ===");
  console.table(unapprovedActionDifferences);

  await source.query("ROLLBACK");
  await target.query("ROLLBACK");
  console.log("\\nFK SCHEMA AUDIT RESULT:",
    sourceOnly.length === 0 && unapprovedActionDifferences.length === 0
      ? "PASS - SOURCE FK RELATIONS ARE REPRESENTED; APPROVED POLICY EXCEPTIONS ARE DOCUMENTED"
      : "REVIEW REQUIRED - DO NOT MIGRATE DATA YET");
  if (sourceOnly.length || unapprovedActionDifferences.length) process.exitCode = 2;
} catch (error) {
  await source.query("ROLLBACK").catch(() => undefined);
  await target.query("ROLLBACK").catch(() => undefined);
  throw error;
} finally {
  await source.end();
  await target.end();
}
