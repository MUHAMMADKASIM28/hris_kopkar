# Source PostgreSQL to Prisma migration mapping

Status: discovery only. This document does not authorize or execute a database migration.

## Source environment

- PostgreSQL server version reported by read-only preflight: 18.6.
- Source database: `hris_kopkar_db`.
- Intended target database: `hris_kopkar_db_new`.
- Preserve the source database unchanged.
- Source introspection covered 18 application tables. The preflight counts were: users 7, karyawans 5, unit_kerjas 14, divisis 2, posisis 36, golongans 8, shifts 26, absensis 6, pengajuans 0, kpi_templates 398, kpi_evaluations 2, kpi_evaluation_details 24, and six legal tables 0 each.
- No duplicate attendance (employee/date) groups or KPI evaluation (employee/period) groups were reported.
- All discovered primary keys are UUID. PostgreSQL enum types were not found; status fields are varchar/text.

## Confirmed source relationships

- `karyawans.user_id -> users.id` (unique, nullable)
- `karyawans.golongan_id -> golongans.id`
- `karyawans.posisi_id -> posisis.id`
- `karyawans.unit_kerja_id -> unit_kerjas.id`
- `unit_kerjas.divisi_id -> divisis.id`
- `posisis.unit_kerja_id -> unit_kerjas.id`
- `shifts.unit_kerja_id -> unit_kerjas.id`
- `absensis.karyawan_id -> karyawans.id`
- `absensis.shift_id -> shifts.id`
- `pengajuans.karyawan_id -> karyawans.id`
- `pengajuans.approved_by -> users.id`
- `kpi_templates.posisi_id -> posisis.id`
- `kpi_evaluations.karyawan_id -> karyawans.id`
- `kpi_evaluations.evaluated_by -> users.id`
- `kpi_evaluation_details.kpi_evaluation_id -> kpi_evaluations.id`
- `kpi_evaluation_details.kpi_template_id -> kpi_templates.id`

The six legal tables have UUID primary keys, but the introspection did not identify declared foreign keys for their `uploaded_by`, `karyawan_id`, or `unit_kerja_id` columns. Preserve those values and verify application semantics before adding target foreign keys.

## Required model corrections before migration

### Users and authorization
Source `users` includes `email_verified_at`, `role` (varchar), `must_change_password`, `last_login_at`, `last_login_ip`, `remember_token`, timestamps, and `deleted_at`. The current target `User` model instead requires `roleId` and a new `Role` relation. Migration needs an explicit role-string-to-role-code mapping and must preserve all other source fields. Do not assume role strings without inspecting distinct source values.

### Employee
Source `karyawans` contains the personal/employment fields in the current model plus legacy text fields `direktorat`, `divisi`, `seksi`, `unit_kerja`, and `deleted_at`. Preserve them even if normalized relations are also used. Source `nik` is required and unique; `nik_ktp` is nullable and unique. Confirm target uniqueness and nullable behavior.

### Organization
Source `divisis`: `nama_divisi`, `kode`, `keterangan`, `is_active`, timestamps, `deleted_at`.
Source `unit_kerjas`: `nama_unit`, `keterangan`, `is_active`, `latitude`, `longitude`, `radius_toleransi`, `divisi_id`, timestamps, `deleted_at`.
Source `posisis`: `nama_posisi`, `keterangan`, `is_active`, `unit_kerja_id`, `utj_file`, `utj_file_name`, `utj_file_size`, `utj_uploaded_at`, timestamps, `deleted_at`.
Source `golongans`: `nama_golongan`, `keterangan`, `is_active`, `poin_golongan`, timestamps, `deleted_at`.
Preserve the source text fields and file metadata; do not infer extra unique constraints from names.

### Shifts
Source `shifts` contains `nama_shift`, `jam_masuk` and `jam_pulang` as PostgreSQL time, `lintas_hari`, `is_active`, `unit_kerja_id`, timestamps, and `deleted_at`. The target must retain the unit relation and soft-delete field.

### Attendance
Source `absensis` stores `tanggal` as date and `jam_masuk`/`jam_pulang` as time, not timestamps. It also has `shift_nama`, photo paths, numeric(10,7) coordinates, integer distances, location status strings, overall `status`, `shift_id`, `menit_terlambat`, `status_masuk`, `menit_pulang_selisih`, `status_pulang`, timestamps, and `deleted_at`.
The target conversion to DateTime must combine date + time in the agreed local timezone. For overnight shifts, checkout must be assigned to the next calendar day when appropriate. Preserve original date/time fields or a reversible import representation until conversion is verified. Map status strings only after querying their distinct values. Existing source index is `(karyawan_id, tanggal)`; duplicate scan found none, but do not add a target unique constraint until the business rule is confirmed.

### Requests
Source `pengajuans` has `jenis`, date range, text `alasan`, `lampiran`, JSON `detail_tambahan`, `status`, `catatan_hr`, `approved_by`, `approved_at`, timestamps, and `deleted_at`. Current source count is zero, but preserve the complete shape for future imports. Map source status/type values explicitly; do not infer them solely from target enum names.

### KPI
Source `kpi_templates` has nullable `area_kinerja`, required `nama_kpi`, required `target`, nullable `tujuan`/`rumus`, integer `bobot`, `posisi_id`, `is_active`, timestamps, and `deleted_at`. Target `performanceArea` must allow null.
Source `kpi_evaluations` has `karyawan_id`, `periode`, numeric `total_score`, varchar `status`, nullable `evaluated_by`, timestamps, and `deleted_at`.
Source `kpi_evaluation_details` has `kpi_evaluation_id`, `kpi_template_id`, numeric `realisasi`, numeric `skor_akhir`, timestamps. Do not fabricate target snapshot values; either retain nullable snapshots or populate them through a documented join to the original template at import time and label them as migration-time snapshots.

### Legal records
Preserve each table separately; do not merge into one generic document table in the initial import:
- `legal_koperasis`
- `legal_perizinans`
- `legal_ketenagakerjaans`
- `legal_kontraks`
- `legal_surats`
- `legal_format_surats`

Keep every source field, file metadata, and uploader ID. Current counts are zero, but schema preservation is required.

## Migration safety gates

1. Query distinct values for source `users.role`, attendance status/location fields, request `jenis`/`status`, and KPI status before writing enum mapping.
2. Confirm the target database exists and is empty; verify the target connection points to `hris_kopkar_db_new`, never the source.
3. Take and verify a fresh PostgreSQL backup of the source.
4. Create target schema only after Prisma models and mappings are reviewed and validated.
5. Import in dependency order, preserving UUIDs and nullable values.
6. Verify row counts per table, orphan counts, unique constraints, and representative records before cutover.
7. Keep source database unchanged and retain a rollback/cutover plan.

## Current safety status

No target migration, table creation, import, or cutover has been executed by this discovery process.
