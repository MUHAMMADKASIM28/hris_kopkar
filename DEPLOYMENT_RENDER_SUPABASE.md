# Deployment awal: Render + Supabase + Backblaze B2

## Tujuan arsitektur

Render dan Supabase hanya menjadi provider sementara. Aplikasi tetap Laravel standar, database PostgreSQL standar, dan file tetap berada di Backblaze B2. Docker image yang sama ditujukan agar bisa dijalankan di Render maupun VPS.

- **Render:** menjalankan container Laravel melalui Apache + PHP 8.4.
- **Supabase:** hanya menyediakan PostgreSQL. Jangan gunakan Supabase Auth, Storage, Edge Functions, atau fitur database proprietary.
- **Backblaze B2:** tetap menjadi penyimpanan objek privat melalui Laravel Filesystem S3 driver.
- **GitHub:** sumber kode dan riwayat perubahan.

## File deployment di repository

- `Dockerfile`: image multi-stage untuk membangun aset Vite dan menjalankan Laravel.
- `.dockerignore`: mencegah file lokal, secret, dump database, dan dependency lokal masuk ke build context.

Container menggunakan Apache dengan document root ke `public/`, PHP 8.4, PDO PostgreSQL, Intl, Zip, GD, Mbstring, BCMath, OPcache, serta ekstensi XML yang dibutuhkan paket aplikasi.

Tidak ada kredensial yang disimpan di Dockerfile. Tidak ada proses migrasi otomatis saat container mulai.

## Render

1. Buat Web Service baru dari repository GitHub ini dan pilih branch `rebuild`.
2. Pilih runtime **Docker** dan gunakan `Dockerfile` di root repository.
3. Karena Apache di image mendengarkan pada port `80` (`EXPOSE 80`), tambahkan environment variable `PORT=80` di pengaturan Render agar port yang diharapkan Render sama dengan port container.
4. Health Check Path: `/up`.
5. Jangan menambahkan disk lokal untuk menyimpan dokumen HRIS. Filesystem container bersifat sementara; semua file HRIS tetap di B2.
5. Jangan membuat Render PostgreSQL untuk aplikasi ini.
6. Atur environment variables di dashboard Render. Jangan memasukkan secret ke repository atau chat.

Render Free menidurkan web service setelah 15 menit tanpa trafik masuk; saat ada request baru, service perlu cold start (sekitar satu menit). Ini hanya untuk pengujian, bukan layanan HRIS yang harus selalu tersedia.

## Supabase PostgreSQL

Buat project Supabase baru di region yang paling dekat dengan pengguna/aplikasi, lalu gunakan kredensial koneksi PostgreSQL dari dashboard Supabase.

Atur variabel Laravel berikut di Render:

```dotenv
APP_NAME="HRIS Koperasi"
APP_ENV=production
APP_DEBUG=false
APP_KEY=<APP_KEY_YANG_DIBUAT_SATU_KALI>
APP_URL=<URL_RENDER_HTTPS>
APP_TIMEZONE=Asia/Makassar

LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=<HOST_POSTGRES_SUPABASE>
DB_PORT=<PORT_KONEKSI_YANG_DIREKOMENDASIKAN_SUPABASE>
DB_DATABASE=postgres
DB_USERNAME=<USER_DATABASE>
DB_PASSWORD=<PASSWORD_DATABASE>
DB_SSLMODE=require

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=b2
B2_KEY_ID=<B2_KEY_ID>
B2_APPLICATION_KEY=<B2_APPLICATION_KEY>
B2_REGION=us-west-004
B2_BUCKET=hris-kopkar-assets
B2_ENDPOINT=https://s3.us-west-004.backblazeb2.com
B2_USE_PATH_STYLE_ENDPOINT=true
```

Catatan koneksi database:
- Gunakan host, port, dan username persis dari connection string **Session pooler** yang ditampilkan Supabase; username pooler biasanya berbeda dari koneksi langsung. Jangan mengarang host atau menyusun username sendiri.
- TLS harus aktif. Jangan menaruh connection string lengkap atau password di repository.
- Pastikan user yang dipakai memiliki hak akses yang diperlukan Laravel pada schema `public`.
- Karena Laravel memakai session dan cache database, tabel `sessions`, `cache`, dan `cache_locks` harus tersedia.

## Pemindahan database awal

Skema HRIS bukan berasal dari migrasi Laravel saja: ada tiga migrasi Prisma awal, lalu migrasi Laravel. Oleh karena itu database kosong tidak dapat dibangun hanya dengan menjalankan `php artisan migrate`.

Untuk uji coba:
1. Buat project/database Supabase kosong.
2. Siapkan dump PostgreSQL dari database lokal yang telah diverifikasi.
3. Gunakan hanya data dummy atau data yang telah dianonimkan untuk pengujian cloud.
4. Pulihkan dump ke database Supabase yang benar-benar kosong menggunakan `pg_restore --no-owner --no-privileges`, sesuai panduan/akses yang didukung Supabase.
5. Jika restore ditolak karena privilege, owner, extension, atau objek khusus managed database, hentikan dan evaluasi error terlebih dahulu. Jangan menggunakan opsi `--clean` dan jangan menghapus objek secara membabi buta.
6. Verifikasi bahwa tabel `_prisma_migrations`, `migrations`, seluruh tabel aplikasi, foreign key, dan dua partial unique index tersedia.
7. Setelah restore, jalankan `php artisan migrate:status`. Migrasi yang sudah tercatat tidak boleh dijalankan ulang.

Jangan jalankan `migrate:fresh`, `migrate:refresh`, `db:wipe`, atau `db:adopt-prisma-schema --apply` pada database hasil restore.

## Backblaze B2

B2 tetap dipakai seperti saat ini:
- Bucket harus private.
- Gunakan application key terbatas pada bucket yang diperlukan.
- Foto dan dokumen privat hanya di-stream melalui route Laravel yang memeriksa autentikasi dan hak akses.
- Jangan membuat bucket public atau menambahkan fallback ke disk public.
- Database menyimpan object key, jadi bucket dan object key harus tetap cocok.
- Proses penghapusan seluruh versi objek menggunakan API B2 khusus dan memang tetap terikat ke B2; ini disengaja karena B2 dipertahankan saat pindah VPS.

## Session, cache, queue, dan scheduler

- Session dan cache memakai tabel database agar tidak bergantung pada filesystem container yang sementara.
- Queue awal memakai `sync`; jangan mengubah ke queue database sebelum worker yang sesuai tersedia.
- Jangan jalankan scheduler produksi pada tahap uji coba awal.
- **PENTING:** repository saat ini menjadwalkan `absensi:hapus-foto-lama --hari=30`. Perintah ini menghapus permanen versi foto lama di B2 dan mengosongkan referensi database. Jangan aktifkan scheduler/cron sebelum pemilik data menyetujui retensi 30 hari.

## Build dan pemeriksaan

Render akan membangun Docker image dari root repository. Setelah deployment:
1. Periksa build log Docker.
2. Buka endpoint `/up`.
3. Periksa log aplikasi.
4. Uji login dan session pada beberapa request terpisah.
5. Uji pembacaan/penulisan PostgreSQL.
6. Uji upload, preview, download, dan otorisasi file privat di B2.
7. Uji PDF, Excel, laporan, dan seluruh role.
8. Jangan menyatakan deployment siap sebelum seluruh pengujian tersebut berhasil.

## Migrasi ke VPS nanti

Karena aplikasi tidak menggunakan layanan proprietary Render/Supabase:
1. Jalankan image Docker yang sama di VPS atau bangun ulang dari Dockerfile.
2. Pulihkan database ke PostgreSQL standar di VPS.
3. Pertahankan konfigurasi B2 dan object key yang sama.
4. Ubah hanya environment variables koneksi database, URL aplikasi, dan konfigurasi runtime.
5. Uji session, file privat, queue, dan scheduler sebelum mengalihkan domain.

Tidak diperlukan penulisan ulang logika bisnis Laravel untuk meninggalkan Render atau Supabase.
