/*
  Warnings:

  - You are about to alter the column `status` on the `kpi_evaluations` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `area_kinerja` on the `kpi_templates` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nama_kpi` on the `kpi_templates` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `tujuan` on the `kpi_templates` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `target` on the `kpi_templates` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `rumus` on the `kpi_templates` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nama` on the `legal_format_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `kategori` on the `legal_format_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_path` on the `legal_format_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_name` on the `legal_format_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_mime` on the `legal_format_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `kategori` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `jenis_dokumen` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nomor_dokumen` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nama_karyawan_manual` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `jabatan` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `status` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_path` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_name` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_mime` on the `legal_ketenagakerjaans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `jenis_dokumen` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `kategori` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nomor_dokumen` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `pihak_1` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `pihak_2` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `jangka_waktu` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `status` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_path` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_name` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_mime` on the `legal_kontraks` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `jenis_dokumen` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nomor_dokumen` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nama_koperasi` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `pejabat_penerbit` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `status` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `masa_berlaku` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_path` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_name` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_mime` on the `legal_koperasis` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `kategori_perizinan` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `jenis_dokumen` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nomor_dokumen` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `masa_berlaku` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `instansi_penerbit` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `status` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_path` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_name` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_mime` on the `legal_perizinans` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `kategori` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `jenis_surat` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nomor_surat` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `pihak_terkait` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `perihal` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `status` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_path` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_name` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `file_mime` on the `legal_surats` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.
  - You are about to alter the column `nama_shift` on the `shifts` table. The data in that column could be lost. The data in that column will be cast from `Text` to `VarChar(255)`.

*/
-- AlterTable
ALTER TABLE "karyawans" ADD COLUMN     "created_at" TIMESTAMP(6),
ADD COLUMN     "updated_at" TIMESTAMP(6);

-- AlterTable
ALTER TABLE "kpi_evaluations" ALTER COLUMN "status" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "kpi_templates" ALTER COLUMN "area_kinerja" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nama_kpi" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "tujuan" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "target" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "rumus" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "legal_format_surats" ALTER COLUMN "nama" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "kategori" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_path" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_name" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_mime" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "legal_ketenagakerjaans" ALTER COLUMN "kategori" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "jenis_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nomor_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nama_karyawan_manual" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "jabatan" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "status" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_path" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_name" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_mime" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "legal_kontraks" ALTER COLUMN "jenis_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "kategori" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nomor_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "pihak_1" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "pihak_2" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "jangka_waktu" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "status" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_path" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_name" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_mime" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "legal_koperasis" ALTER COLUMN "jenis_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nomor_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nama_koperasi" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "pejabat_penerbit" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "status" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "masa_berlaku" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_path" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_name" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_mime" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "legal_perizinans" ALTER COLUMN "kategori_perizinan" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "jenis_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nomor_dokumen" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "masa_berlaku" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "instansi_penerbit" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "status" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_path" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_name" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_mime" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "legal_surats" ALTER COLUMN "kategori" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "jenis_surat" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "nomor_surat" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "pihak_terkait" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "perihal" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "status" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_path" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_name" SET DATA TYPE VARCHAR(255),
ALTER COLUMN "file_mime" SET DATA TYPE VARCHAR(255);

-- AlterTable
ALTER TABLE "shifts" ALTER COLUMN "nama_shift" SET DATA TYPE VARCHAR(255);
