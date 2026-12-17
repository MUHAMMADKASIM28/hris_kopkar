import dotenv from "dotenv";
dotenv.config({ path: process.env.ENV_FILE ?? "../../.env" });
import { PrismaClient } from "@prisma/client";

const prisma = new PrismaClient();

const permissionCatalog = [
  ["employee.view_all", "View employee directory with sensitive fields redacted"],
  ["employee.view_own", "View own employee profile"],
  ["employee.create", "Create employee records"],
  ["employee.update", "Update employee records"],
  ["employee.deactivate", "Deactivate employee records"],
  ["attendance.view_all", "View attendance across all work units"],
  ["attendance.view_own", "View own attendance"],
  ["attendance.manage", "Manage attendance records"],
  ["attendance.verify", "Verify attendance exceptions"],
  ["request.view_all", "View requests across all work units"],
  ["request.view_own", "View own requests"],
  ["request.create", "Submit own requests"],
  ["request.approve", "Approve requests; SDM only"],
  ["request.reject", "Reject requests; SDM only"],
  ["kpi.view_all", "View KPI across all work units"],
  ["kpi.view_own", "View own KPI"],
  ["kpi.manage", "Manage KPI templates"],
  ["kpi.evaluate", "Evaluate employee KPI"],
  ["kpi.finalize", "Finalize KPI evaluations"],
  ["report.view_all", "View cross-unit reports"],
  ["report.export", "Export authorized reports"],
  ["user.manage", "Manage user accounts"],
  ["role.manage", "Manage roles"],
  ["permission.manage", "Manage role permissions"],
  ["audit.view_all", "View system audit logs"],
  ["audit.view_hr", "View HR audit logs"],
  ["system.settings.manage", "Manage system settings"],
] as const;

const all = permissionCatalog.map(([code]) => code);
const rolePermissions: Record<string, string[]> = {
  SUPER_ADMIN: all.filter((code) => code !== "request.approve" && code !== "request.reject"),
  PENGURUS: [
    "employee.view_all", "attendance.view_all", "request.view_all",
    "kpi.view_all", "report.view_all", "report.export",
  ],
  SDM: [
    "employee.view_all", "employee.view_own", "employee.create", "employee.update",
    "employee.deactivate", "attendance.view_all", "attendance.view_own",
    "attendance.manage", "attendance.verify", "request.view_all", "request.view_own",
    "request.create", "request.approve", "request.reject", "kpi.view_all",
    "kpi.view_own", "kpi.manage", "kpi.evaluate", "kpi.finalize",
    "report.view_all", "report.export", "audit.view_hr",
  ],
  KARYAWAN: [
    "employee.view_own", "attendance.view_own", "request.view_own",
    "request.create", "kpi.view_own",
  ],
};

const roleNames: Record<string, string> = {
  SUPER_ADMIN: "Super Admin",
  PENGURUS: "Pengurus",
  SDM: "SDM",
  KARYAWAN: "Karyawan",
};

async function main() {
  const permissions = new Map<string, string>();
  for (const [code, description] of permissionCatalog) {
    const permission = await prisma.permission.upsert({
      where: { code },
      update: { description },
      create: { code, description },
    });
    permissions.set(code, permission.id);
  }

  for (const [code, name] of Object.entries(roleNames)) {
    const role = await prisma.role.upsert({
      where: { code },
      update: { name },
      create: { code, name },
    });

    for (const permissionCode of rolePermissions[code] ?? []) {
      const permissionId = permissions.get(permissionCode);
      if (!permissionId) throw new Error(`Unknown permission: ${permissionCode}`);
      await prisma.rolePermission.upsert({
        where: { roleId_permissionId: { roleId: role.id, permissionId } },
        update: {},
        create: { roleId: role.id, permissionId },
      });
    }
  }

  console.log("RBAC roles and permissions seeded.");
}

main()
  .catch((error) => {
    console.error(error);
    process.exitCode = 1;
  })
  .finally(async () => prisma.$disconnect());
