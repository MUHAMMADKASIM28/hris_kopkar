# HRIS migration: Laravel/PostgreSQL to Prisma/PostgreSQL

## Scope and safety

The current repository is a Laravel/PHP application using Eloquent migrations. Prisma is a Node.js/TypeScript ORM and cannot be used as a drop-in replacement inside Laravel. This branch therefore introduces the target Prisma data model as a parallel migration foundation; it does not yet replace Laravel routes, controllers, authentication, views, or production database access.

**No database was connected, inspected, copied, altered, or migrated by this commit.** GitHub repository access does not expose the server's .env values or PostgreSQL instance.

## Target environment

- Keep the current Laravel `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` settings unchanged.
- Configure a separate `DATABASE_URL` for Prisma pointing to a new, empty PostgreSQL database (recommended name: `hris_v2`). URL-encode special characters in the username/password.
- Do not point Prisma migrations at the existing source database.
- Keep `.env` out of Git. Never commit credentials.

Example (use your real values locally; do not commit them):

```dotenv
DATABASE_URL="postgresql://USER:PASSWORD@HOST:5432/hris_v2?schema=public"
```

## Initial Prisma setup

The schema is intentionally a target model, not a reverse-engineered SQL dump. Confirm all legacy columns, constraints, enum values, duplicate records, and timezone conventions before generating or applying SQL.

With Prisma CLI and client installed in the TypeScript service workspace:

```sh
npx prisma validate
npx prisma migrate dev --name init_hris_v2
npx prisma generate
```

Do not run `prisma db push` against the legacy database. Do not use `migrate reset` on any environment containing business data.

## Data mapping

| Legacy Laravel table | Target Prisma model/table | Notes |
|---|---|---|
| users | User / users | Map role after creating role and permission seed data. Preserve existing password hashes only if hash format is compatible with the new authentication service. |
| karyawans | Employee / employees | Preserve UUIDs. Map nik to employeeNumber and nik_ktp to nationalId. Map unit_kerja_id, posisi_id, golongan_id. Sensitive personal fields require field-level access controls and encryption policy. |
| unit_kerjas | WorkUnit / work_units | Preserve IDs and map division relationship after validating legacy divisi_id. |
| divisis | Division / divisions | Preserve IDs and names. |
| posisis | Position / positions | Verify actual columns and FK relationships before import. |
| golongans | Grade / grades | Preserve IDs. |
| shifts | Shift / shifts | Preserve IDs; interpret time-only values with the correct timezone and overnight flag. |
| absensis | Attendance / attendances | Map tanggal to workDate, jam_masuk/jam_pulang to full timestamps. Move photo files to private storage and map paths. Check duplicates before enforcing one attendance per employee/day. |
| pengajuans | Request / requests | Map izin/sakit/cuti to PERMISSION/SICK/LEAVE and menunggu/disetujui/ditolak to PENDING/APPROVED/REJECTED. Keep decision history. |
| kpi_templates | KpiTemplate / kpi_templates | Preserve IDs and position relation. |
| kpi_evaluations | KpiEvaluation / kpi_evaluations | Validate duplicate employee-period pairs before unique constraint. |
| kpi_evaluation_details | KpiEvaluationDetail / kpi_evaluation_details | Snapshot template name, target and weight during import. |
| legal_* tables | Not yet consolidated | Preserve each source table and all metadata in a separate migration phase; do not drop or merge source data until a field-by-field mapping is approved. |

## Mandatory preflight checks

1. Confirm a fresh target database exists and is empty.
2. Export row counts and primary-key ranges from every source table.
3. Find duplicate employee/day attendance rows and duplicate employee/period KPI evaluations.
4. Check all foreign keys for orphaned references before import.
5. Confirm the application timezone and interpret overnight shifts as timestamps, not string-only time comparisons.
6. Inventory legal-document metadata and uploaded files; verify storage checksums.
7. Import in dependency order inside repeatable batches, preserving UUIDs.
8. Compare source/target row counts, null counts, totals, date ranges, and file checksums.
9. Run role/ownership/approval/attendance tests and parallel-read reconciliation.
10. Switch traffic only after sign-off; retain the source database read-only for rollback.

## Access rules to implement in the service layer

- SUPER_ADMIN: system configuration, roles/permissions, audit and administrative access.
- PENGURUS: cross-unit read-only dashboards and reports; redact highly sensitive employee fields.
- SDM: HR administration and request approvals.
- KARYAWAN: own profile, attendance, requests and KPI only.
- Only SDM may approve/reject requests. The RBAC seed intentionally does not grant approval/rejection permissions to SUPER_ADMIN or PENGURUS; enforce this again in the request service/policy.
- Enforce object ownership and role checks on every API endpoint; UI hiding is not authorization.

## Known schema decisions to verify before first SQL migration

- Attendance currently uses a unique employee + work date constraint in this target model. Remove/replace it if any unit has multiple sessions per day.
- The legacy karyawans migration stores division/seksi/unit labels as text and has unit_kerja_id; the target model derives division through WorkUnit. Validate this mapping against actual unit_kerjas data.
- Position's legacy columns are not fully represented here; add them after reviewing the exact migration.
- Legal records are deliberately not consolidated in this first schema to avoid dropping legacy-only fields.
- RequestDecision.actorId is an audit actor identifier; add an FK to User after confirming the desired retention behavior for deleted users.
- Before production use, implement encrypted storage for KTP/bank/BPJS fields, private document downloads, audit redaction, rate-limited authentication, CSRF/session protections, and automated tests.

## Current status

This commit adds the Prisma target schema and migration runbook only. It does not claim that Prisma dependencies are installed, SQL migrations generated/applied, records imported, or the Laravel application replaced.
