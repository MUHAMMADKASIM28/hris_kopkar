import dotenv from "dotenv";

dotenv.config({ path: process.env.ENV_FILE ?? "../../.env" });
import { PrismaClient } from "@prisma/client";

const databaseUrl = process.env.PRISMA_DATABASE_URL;
if (!databaseUrl) {
  throw new Error(
    "PRISMA_DATABASE_URL is required and must point to the separate target database.",
  );
}

const parsed = new URL(databaseUrl);
const sourceName = process.env.SOURCE_DATABASE_NAME;
if (sourceName && decodeURIComponent(parsed.pathname.slice(1)) === sourceName) {
  throw new Error("Refusing to connect Prisma to the configured legacy source database.");
}

export const prisma = new PrismaClient({
  log: process.env.NODE_ENV === "development" ? ["warn", "error"] : ["error"],
});
