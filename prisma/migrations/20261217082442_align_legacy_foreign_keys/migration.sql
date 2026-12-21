-- DropForeignKey
ALTER TABLE "absensis" DROP CONSTRAINT "absensis_karyawan_id_fkey";

-- DropForeignKey
ALTER TABLE "absensis" DROP CONSTRAINT "absensis_shift_id_fkey";

-- DropForeignKey
ALTER TABLE "karyawans" DROP CONSTRAINT "karyawans_golongan_id_fkey";

-- DropForeignKey
ALTER TABLE "karyawans" DROP CONSTRAINT "karyawans_posisi_id_fkey";

-- DropForeignKey
ALTER TABLE "karyawans" DROP CONSTRAINT "karyawans_unit_kerja_id_fkey";

-- DropForeignKey
ALTER TABLE "karyawans" DROP CONSTRAINT "karyawans_user_id_fkey";

-- DropForeignKey
ALTER TABLE "kpi_evaluation_details" DROP CONSTRAINT "kpi_evaluation_details_kpi_evaluation_id_fkey";

-- DropForeignKey
ALTER TABLE "kpi_evaluation_details" DROP CONSTRAINT "kpi_evaluation_details_kpi_template_id_fkey";

-- DropForeignKey
ALTER TABLE "kpi_evaluations" DROP CONSTRAINT "kpi_evaluations_evaluated_by_fkey";

-- DropForeignKey
ALTER TABLE "kpi_evaluations" DROP CONSTRAINT "kpi_evaluations_karyawan_id_fkey";

-- DropForeignKey
ALTER TABLE "kpi_templates" DROP CONSTRAINT "kpi_templates_posisi_id_fkey";

-- DropForeignKey
ALTER TABLE "pengajuans" DROP CONSTRAINT "pengajuans_approved_by_fkey";

-- DropForeignKey
ALTER TABLE "pengajuans" DROP CONSTRAINT "pengajuans_karyawan_id_fkey";

-- DropForeignKey
ALTER TABLE "posisis" DROP CONSTRAINT "posisis_unit_kerja_id_fkey";

-- DropForeignKey
ALTER TABLE "shifts" DROP CONSTRAINT "shifts_unit_kerja_id_fkey";

-- DropForeignKey
ALTER TABLE "unit_kerjas" DROP CONSTRAINT "unit_kerjas_divisi_id_fkey";

-- AddForeignKey
ALTER TABLE "unit_kerjas" ADD CONSTRAINT "unit_kerjas_divisi_id_fkey" FOREIGN KEY ("divisi_id") REFERENCES "divisis"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "posisis" ADD CONSTRAINT "posisis_unit_kerja_id_fkey" FOREIGN KEY ("unit_kerja_id") REFERENCES "unit_kerjas"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_user_id_fkey" FOREIGN KEY ("user_id") REFERENCES "users"("id") ON DELETE CASCADE ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_unit_kerja_id_fkey" FOREIGN KEY ("unit_kerja_id") REFERENCES "unit_kerjas"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_posisi_id_fkey" FOREIGN KEY ("posisi_id") REFERENCES "posisis"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_golongan_id_fkey" FOREIGN KEY ("golongan_id") REFERENCES "golongans"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "shifts" ADD CONSTRAINT "shifts_unit_kerja_id_fkey" FOREIGN KEY ("unit_kerja_id") REFERENCES "unit_kerjas"("id") ON DELETE RESTRICT ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "absensis" ADD CONSTRAINT "absensis_karyawan_id_fkey" FOREIGN KEY ("karyawan_id") REFERENCES "karyawans"("id") ON DELETE CASCADE ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "absensis" ADD CONSTRAINT "absensis_shift_id_fkey" FOREIGN KEY ("shift_id") REFERENCES "shifts"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "pengajuans" ADD CONSTRAINT "pengajuans_karyawan_id_fkey" FOREIGN KEY ("karyawan_id") REFERENCES "karyawans"("id") ON DELETE CASCADE ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "pengajuans" ADD CONSTRAINT "pengajuans_approved_by_fkey" FOREIGN KEY ("approved_by") REFERENCES "users"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "kpi_templates" ADD CONSTRAINT "kpi_templates_posisi_id_fkey" FOREIGN KEY ("posisi_id") REFERENCES "posisis"("id") ON DELETE CASCADE ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "kpi_evaluations" ADD CONSTRAINT "kpi_evaluations_karyawan_id_fkey" FOREIGN KEY ("karyawan_id") REFERENCES "karyawans"("id") ON DELETE CASCADE ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "kpi_evaluations" ADD CONSTRAINT "kpi_evaluations_evaluated_by_fkey" FOREIGN KEY ("evaluated_by") REFERENCES "users"("id") ON DELETE SET NULL ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "kpi_evaluation_details" ADD CONSTRAINT "kpi_evaluation_details_kpi_evaluation_id_fkey" FOREIGN KEY ("kpi_evaluation_id") REFERENCES "kpi_evaluations"("id") ON DELETE CASCADE ON UPDATE NO ACTION;

-- AddForeignKey
ALTER TABLE "kpi_evaluation_details" ADD CONSTRAINT "kpi_evaluation_details_kpi_template_id_fkey" FOREIGN KEY ("kpi_template_id") REFERENCES "kpi_templates"("id") ON DELETE CASCADE ON UPDATE NO ACTION;
