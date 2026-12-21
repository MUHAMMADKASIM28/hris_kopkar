-- CreateTable
CREATE TABLE "users" (
    "id" UUID NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "email" VARCHAR(255) NOT NULL,
    "email_verified_at" TIMESTAMP(6),
    "password" VARCHAR(255) NOT NULL,
    "role" VARCHAR(255) NOT NULL DEFAULT 'karyawan',
    "role_id" UUID,
    "must_change_password" BOOLEAN NOT NULL DEFAULT true,
    "last_login_at" TIMESTAMP(6),
    "last_login_ip" VARCHAR(45),
    "remember_token" VARCHAR(100),
    "deleted_at" TIMESTAMP(6),
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "users_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "roles" (
    "id" UUID NOT NULL,
    "code" TEXT NOT NULL,
    "name" TEXT NOT NULL,
    "description" TEXT,
    "createdAt" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,
    "updatedAt" TIMESTAMP(3) NOT NULL,

    CONSTRAINT "roles_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "permissions" (
    "id" UUID NOT NULL,
    "code" TEXT NOT NULL,
    "description" TEXT,

    CONSTRAINT "permissions_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "role_permissions" (
    "roleId" UUID NOT NULL,
    "permissionId" UUID NOT NULL,

    CONSTRAINT "role_permissions_pkey" PRIMARY KEY ("roleId","permissionId")
);

-- CreateTable
CREATE TABLE "divisis" (
    "id" UUID NOT NULL,
    "nama_divisi" VARCHAR(255) NOT NULL,
    "kode" VARCHAR(255),
    "is_active" BOOLEAN NOT NULL DEFAULT true,
    "keterangan" TEXT,
    "deleted_at" TIMESTAMP(6),
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "divisis_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "unit_kerjas" (
    "id" UUID NOT NULL,
    "nama_unit" VARCHAR(255) NOT NULL,
    "divisi_id" UUID,
    "is_active" BOOLEAN NOT NULL DEFAULT true,
    "keterangan" TEXT,
    "latitude" DECIMAL(10,7),
    "longitude" DECIMAL(10,7),
    "radius_toleransi" INTEGER NOT NULL DEFAULT 50,
    "deleted_at" TIMESTAMP(6),
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "unit_kerjas_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "posisis" (
    "id" UUID NOT NULL,
    "nama_posisi" VARCHAR(255) NOT NULL,
    "keterangan" TEXT,
    "unit_kerja_id" UUID,
    "is_active" BOOLEAN NOT NULL DEFAULT true,
    "utj_file" VARCHAR(255),
    "utj_file_name" VARCHAR(255),
    "utj_file_size" INTEGER,
    "utj_uploaded_at" TIMESTAMP(6),
    "deleted_at" TIMESTAMP(6),
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "posisis_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "golongans" (
    "id" UUID NOT NULL,
    "nama_golongan" VARCHAR(255) NOT NULL,
    "keterangan" VARCHAR(255),
    "is_active" BOOLEAN NOT NULL DEFAULT true,
    "poin_golongan" INTEGER NOT NULL DEFAULT 0,
    "deleted_at" TIMESTAMP(6),
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "golongans_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "karyawans" (
    "id" UUID NOT NULL,
    "user_id" UUID,
    "nik" VARCHAR(255) NOT NULL,
    "nik_ktp" VARCHAR(255),
    "nama_lengkap" VARCHAR(255) NOT NULL,
    "tempat_lahir" VARCHAR(255),
    "tanggal_lahir" DATE,
    "jenis_kelamin" VARCHAR(255),
    "agama" VARCHAR(255),
    "status_pernikahan" VARCHAR(255),
    "nama_ibu_kandung" VARCHAR(255),
    "alamat" TEXT,
    "no_telp" VARCHAR(255),
    "email" VARCHAR(255),
    "jenjang_pendidikan" VARCHAR(255),
    "jurusan" VARCHAR(255),
    "no_bpjs_tk" VARCHAR(255),
    "no_bpjs_kesehatan" VARCHAR(255),
    "nama_bank" VARCHAR(255),
    "nomor_rekening" VARCHAR(255),
    "status_karyawan" VARCHAR(255),
    "tipe_jabatan" VARCHAR(255),
    "tmt_masuk" DATE,
    "tmt_organik" DATE,
    "tmt_pensiun" DATE,
    "tmt_kontrak" DATE,
    "tmt_habis_kontrak" DATE,
    "unit_kerja_id" UUID,
    "posisi_id" UUID,
    "golongan_id" UUID,
    "direktorat" VARCHAR(255),
    "divisi" VARCHAR(255),
    "seksi" VARCHAR(255),
    "unit_kerja" VARCHAR(255),
    "is_active" BOOLEAN NOT NULL DEFAULT true,
    "deleted_at" TIMESTAMP(6),

    CONSTRAINT "karyawans_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "shifts" (
    "id" UUID NOT NULL,
    "nama_shift" TEXT NOT NULL,
    "jam_masuk" TIME(0) NOT NULL,
    "jam_pulang" TIME(0) NOT NULL,
    "lintas_hari" BOOLEAN NOT NULL DEFAULT false,
    "unit_kerja_id" UUID,
    "deleted_at" TIMESTAMP(6),
    "is_active" BOOLEAN NOT NULL DEFAULT true,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "shifts_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "absensis" (
    "id" UUID NOT NULL,
    "karyawan_id" UUID NOT NULL,
    "shift_id" UUID,
    "shift_nama" VARCHAR(255),
    "tanggal" DATE NOT NULL,
    "jam_masuk" TIME(0),
    "jam_pulang" TIME(0),
    "foto_masuk" VARCHAR(255),
    "foto_pulang" VARCHAR(255),
    "lat_masuk" DECIMAL(10,7),
    "lng_masuk" DECIMAL(10,7),
    "lat_pulang" DECIMAL(10,7),
    "lng_pulang" DECIMAL(10,7),
    "jarak_masuk" INTEGER,
    "jarak_pulang" INTEGER,
    "status_lokasi_masuk" VARCHAR(20),
    "status_lokasi_pulang" VARCHAR(20),
    "status" VARCHAR(255) NOT NULL DEFAULT 'Hadir',
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),
    "menit_terlambat" INTEGER,
    "status_masuk" VARCHAR(20),
    "menit_pulang_selisih" INTEGER,
    "status_pulang" VARCHAR(20),
    "deleted_at" TIMESTAMP(6),

    CONSTRAINT "absensis_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "pengajuans" (
    "id" UUID NOT NULL,
    "karyawan_id" UUID NOT NULL,
    "jenis" VARCHAR(20) NOT NULL,
    "tanggal_mulai" DATE NOT NULL,
    "tanggal_selesai" DATE NOT NULL,
    "alasan" TEXT NOT NULL,
    "lampiran" VARCHAR(255),
    "detail_tambahan" JSON,
    "status" VARCHAR(20) NOT NULL DEFAULT 'menunggu',
    "catatan_hr" TEXT,
    "approved_by" UUID,
    "approved_at" TIMESTAMP(6),
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),
    "deleted_at" TIMESTAMP(6),

    CONSTRAINT "pengajuans_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "request_decisions" (
    "id" UUID NOT NULL,
    "requestId" UUID NOT NULL,
    "actorId" UUID NOT NULL,
    "decision" TEXT NOT NULL,
    "note" TEXT,
    "decidedAt" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT "request_decisions_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "kpi_templates" (
    "id" UUID NOT NULL,
    "posisi_id" UUID NOT NULL,
    "area_kinerja" TEXT,
    "nama_kpi" TEXT NOT NULL,
    "tujuan" TEXT,
    "target" TEXT NOT NULL,
    "rumus" TEXT,
    "bobot" INTEGER NOT NULL,
    "is_active" BOOLEAN NOT NULL DEFAULT true,
    "deleted_at" TIMESTAMP(6),
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "kpi_templates_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "kpi_evaluations" (
    "id" UUID NOT NULL,
    "karyawan_id" UUID NOT NULL,
    "periode" VARCHAR(255) NOT NULL,
    "total_score" DECIMAL(5,2) NOT NULL DEFAULT 0,
    "status" TEXT NOT NULL DEFAULT 'draft',
    "evaluated_by" UUID,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),
    "deleted_at" TIMESTAMP(6),

    CONSTRAINT "kpi_evaluations_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "kpi_evaluation_details" (
    "id" UUID NOT NULL,
    "kpi_evaluation_id" UUID NOT NULL,
    "kpi_template_id" UUID NOT NULL,
    "realisasi" DECIMAL(5,2) NOT NULL,
    "skor_akhir" DECIMAL(5,2) NOT NULL,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "kpi_evaluation_details_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "audit_logs" (
    "id" UUID NOT NULL,
    "actorId" UUID,
    "action" TEXT NOT NULL,
    "entityType" TEXT NOT NULL,
    "entityId" TEXT,
    "beforeData" JSONB,
    "afterData" JSONB,
    "ipAddress" TEXT,
    "userAgent" TEXT,
    "createdAt" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT "audit_logs_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "legal_koperasis" (
    "id" UUID NOT NULL,
    "jenis_dokumen" TEXT NOT NULL,
    "nomor_dokumen" TEXT,
    "tanggal_dokumen" DATE,
    "nama_koperasi" TEXT,
    "pejabat_penerbit" TEXT,
    "status" TEXT NOT NULL DEFAULT 'Aktif',
    "masa_berlaku" TEXT,
    "perubahan_ke" INTEGER,
    "file_path" TEXT,
    "file_name" TEXT,
    "file_size" INTEGER,
    "file_mime" TEXT,
    "keterangan" TEXT,
    "uploaded_by" UUID,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "legal_koperasis_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "legal_perizinans" (
    "id" UUID NOT NULL,
    "kategori_perizinan" TEXT NOT NULL,
    "jenis_dokumen" TEXT NOT NULL,
    "nomor_dokumen" TEXT,
    "tanggal_terbit" DATE,
    "masa_berlaku" TEXT,
    "instansi_penerbit" TEXT,
    "status" TEXT NOT NULL DEFAULT 'Aktif',
    "file_path" TEXT,
    "file_name" TEXT,
    "file_size" INTEGER,
    "file_mime" TEXT,
    "keterangan" TEXT,
    "uploaded_by" UUID,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "legal_perizinans_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "legal_ketenagakerjaans" (
    "id" UUID NOT NULL,
    "kategori" TEXT NOT NULL,
    "jenis_dokumen" TEXT NOT NULL,
    "nomor_dokumen" TEXT,
    "karyawan_id" UUID,
    "nama_karyawan_manual" TEXT,
    "jabatan" TEXT,
    "tanggal_dokumen" DATE,
    "status" TEXT NOT NULL DEFAULT 'Aktif',
    "file_path" TEXT,
    "file_name" TEXT,
    "file_size" INTEGER,
    "file_mime" TEXT,
    "keterangan" TEXT,
    "uploaded_by" UUID,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "legal_ketenagakerjaans_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "legal_kontraks" (
    "id" UUID NOT NULL,
    "jenis_dokumen" TEXT NOT NULL,
    "kategori" TEXT NOT NULL,
    "nomor_dokumen" TEXT,
    "pihak_1" TEXT,
    "pihak_2" TEXT,
    "tanggal_perjanjian" DATE,
    "tanggal_mulai" DATE,
    "tanggal_berakhir" DATE,
    "jangka_waktu" TEXT,
    "status" TEXT NOT NULL DEFAULT 'Aktif',
    "unit_kerja_id" UUID,
    "file_path" TEXT,
    "file_name" TEXT,
    "file_size" INTEGER,
    "file_mime" TEXT,
    "keterangan" TEXT,
    "uploaded_by" UUID,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "legal_kontraks_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "legal_surats" (
    "id" UUID NOT NULL,
    "kategori" TEXT NOT NULL,
    "jenis_surat" TEXT NOT NULL,
    "nomor_surat" TEXT,
    "tanggal_surat" DATE,
    "pihak_terkait" TEXT,
    "perihal" TEXT,
    "status" TEXT NOT NULL DEFAULT 'Aktif',
    "file_path" TEXT,
    "file_name" TEXT,
    "file_size" INTEGER,
    "file_mime" TEXT,
    "keterangan" TEXT,
    "uploaded_by" UUID,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "legal_surats_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "legal_format_surats" (
    "id" UUID NOT NULL,
    "nama" TEXT NOT NULL,
    "kategori" TEXT,
    "keterangan" TEXT,
    "file_path" TEXT,
    "file_name" TEXT,
    "file_size" INTEGER,
    "file_mime" TEXT,
    "uploaded_by" UUID,
    "created_at" TIMESTAMP(6),
    "updated_at" TIMESTAMP(6),

    CONSTRAINT "legal_format_surats_pkey" PRIMARY KEY ("id")
);

-- CreateIndex
CREATE UNIQUE INDEX "users_email_key" ON "users"("email");

-- CreateIndex
CREATE UNIQUE INDEX "roles_code_key" ON "roles"("code");

-- CreateIndex
CREATE UNIQUE INDEX "permissions_code_key" ON "permissions"("code");

-- CreateIndex
CREATE UNIQUE INDEX "karyawans_user_id_key" ON "karyawans"("user_id");

-- CreateIndex
CREATE UNIQUE INDEX "karyawans_nik_key" ON "karyawans"("nik");

-- CreateIndex
CREATE UNIQUE INDEX "karyawans_nik_ktp_key" ON "karyawans"("nik_ktp");

-- CreateIndex
CREATE INDEX "karyawans_unit_kerja_id_idx" ON "karyawans"("unit_kerja_id");

-- CreateIndex
CREATE INDEX "karyawans_nama_lengkap_idx" ON "karyawans"("nama_lengkap");

-- CreateIndex
CREATE INDEX "absensis_tanggal_status_idx" ON "absensis"("tanggal", "status");

-- CreateIndex
CREATE UNIQUE INDEX "absensis_karyawan_id_tanggal_key" ON "absensis"("karyawan_id", "tanggal");

-- CreateIndex
CREATE INDEX "pengajuans_karyawan_id_status_idx" ON "pengajuans"("karyawan_id", "status");

-- CreateIndex
CREATE INDEX "pengajuans_tanggal_mulai_tanggal_selesai_idx" ON "pengajuans"("tanggal_mulai", "tanggal_selesai");

-- CreateIndex
CREATE INDEX "request_decisions_requestId_decidedAt_idx" ON "request_decisions"("requestId", "decidedAt");

-- CreateIndex
CREATE INDEX "kpi_evaluations_karyawan_id_periode_idx" ON "kpi_evaluations"("karyawan_id", "periode");

-- CreateIndex
CREATE INDEX "kpi_evaluation_details_kpi_evaluation_id_kpi_template_id_idx" ON "kpi_evaluation_details"("kpi_evaluation_id", "kpi_template_id");

-- CreateIndex
CREATE INDEX "audit_logs_entityType_entityId_idx" ON "audit_logs"("entityType", "entityId");

-- CreateIndex
CREATE INDEX "audit_logs_actorId_createdAt_idx" ON "audit_logs"("actorId", "createdAt");

-- AddForeignKey
ALTER TABLE "users" ADD CONSTRAINT "users_role_id_fkey" FOREIGN KEY ("role_id") REFERENCES "roles"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "role_permissions" ADD CONSTRAINT "role_permissions_roleId_fkey" FOREIGN KEY ("roleId") REFERENCES "roles"("id") ON DELETE CASCADE ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "role_permissions" ADD CONSTRAINT "role_permissions_permissionId_fkey" FOREIGN KEY ("permissionId") REFERENCES "permissions"("id") ON DELETE CASCADE ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "unit_kerjas" ADD CONSTRAINT "unit_kerjas_divisi_id_fkey" FOREIGN KEY ("divisi_id") REFERENCES "divisis"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "posisis" ADD CONSTRAINT "posisis_unit_kerja_id_fkey" FOREIGN KEY ("unit_kerja_id") REFERENCES "unit_kerjas"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_user_id_fkey" FOREIGN KEY ("user_id") REFERENCES "users"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_unit_kerja_id_fkey" FOREIGN KEY ("unit_kerja_id") REFERENCES "unit_kerjas"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_posisi_id_fkey" FOREIGN KEY ("posisi_id") REFERENCES "posisis"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "karyawans" ADD CONSTRAINT "karyawans_golongan_id_fkey" FOREIGN KEY ("golongan_id") REFERENCES "golongans"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "shifts" ADD CONSTRAINT "shifts_unit_kerja_id_fkey" FOREIGN KEY ("unit_kerja_id") REFERENCES "unit_kerjas"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "absensis" ADD CONSTRAINT "absensis_karyawan_id_fkey" FOREIGN KEY ("karyawan_id") REFERENCES "karyawans"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "absensis" ADD CONSTRAINT "absensis_shift_id_fkey" FOREIGN KEY ("shift_id") REFERENCES "shifts"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "pengajuans" ADD CONSTRAINT "pengajuans_karyawan_id_fkey" FOREIGN KEY ("karyawan_id") REFERENCES "karyawans"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "pengajuans" ADD CONSTRAINT "pengajuans_approved_by_fkey" FOREIGN KEY ("approved_by") REFERENCES "users"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "request_decisions" ADD CONSTRAINT "request_decisions_requestId_fkey" FOREIGN KEY ("requestId") REFERENCES "pengajuans"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "kpi_templates" ADD CONSTRAINT "kpi_templates_posisi_id_fkey" FOREIGN KEY ("posisi_id") REFERENCES "posisis"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "kpi_evaluations" ADD CONSTRAINT "kpi_evaluations_karyawan_id_fkey" FOREIGN KEY ("karyawan_id") REFERENCES "karyawans"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "kpi_evaluations" ADD CONSTRAINT "kpi_evaluations_evaluated_by_fkey" FOREIGN KEY ("evaluated_by") REFERENCES "users"("id") ON DELETE SET NULL ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "kpi_evaluation_details" ADD CONSTRAINT "kpi_evaluation_details_kpi_evaluation_id_fkey" FOREIGN KEY ("kpi_evaluation_id") REFERENCES "kpi_evaluations"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "kpi_evaluation_details" ADD CONSTRAINT "kpi_evaluation_details_kpi_template_id_fkey" FOREIGN KEY ("kpi_template_id") REFERENCES "kpi_templates"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "audit_logs" ADD CONSTRAINT "audit_logs_actorId_fkey" FOREIGN KEY ("actorId") REFERENCES "users"("id") ON DELETE SET NULL ON UPDATE CASCADE;
