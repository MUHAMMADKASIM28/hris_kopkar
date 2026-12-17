# HRIS Prisma API foundation

This is the isolated Node.js/TypeScript workspace for the Prisma-backed HRIS service. The existing Laravel app remains the production application during migration.

## Requirements

- Node.js 22+
- PostgreSQL
- A separate empty target database for Prisma
- A read-only PostgreSQL account for source inspection

## Environment

Keep Laravel's existing `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` unchanged.

Add locally to the repository-root `.env` (the scripts load it from the service workspace):

```dotenv
PRISMA_DATABASE_URL="postgresql://USER:PASSWORD@HOST:5432/hris_v2?schema=public"
SOURCE_DATABASE_URL="postgresql://READ_ONLY_USER:PASSWORD@HOST:5432/legacy_hris?schema=public"
```

Do not commit `.env`, credentials, or production connection strings. Use a distinct database and preferably a distinct database user for the target. The source account should have SELECT-only privileges.

## Install and validate

From this directory:

```sh
npm install
npm run prisma:validate
npm run prisma:generate
npm run typecheck
npm run prisma:seed
```

No install, schema validation, migration, or data transfer has been run by the GitHub connector. Run validation in CI or a trusted development environment first.

## Read-only source preflight

```sh
npm run preflight:source
```

The preflight script only performs SELECT queries inside a READ ONLY transaction. It uses `SOURCE_DATABASE_URL` and must be supplied a SELECT-only source account. It reports available legacy table counts and duplicate employee/day attendance and employee/period KPI groups. It does not write to the source database.

## Migration guardrails

- Never point Prisma at the legacy source database.
- Never run `prisma migrate reset` against a database containing data.
- Generate and review SQL migrations on a disposable empty target first.
- Verify actual legacy columns and enum values before writing import code.
- Preserve legacy IDs and source backups; compare counts and checksums before cutover.
- Keep Laravel operational until API parity, authorization tests, and reconciliation pass.
