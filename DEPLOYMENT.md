# Panduan Deployment HRIS Koperasi

Dokumen ini mengikuti struktur database repository saat ini. Aplikasi memakai Laravel untuk runtime PHP, PostgreSQL untuk data, dan Backblaze B2 untuk file privat.

## 1. Catatan penting tentang database

Skema aplikasi saat ini berasal dari tiga migrasi Prisma di `prisma/migrations`, lalu dilanjutkan dengan riwayat migrasi Laravel. Ada tabel dan relasi Prisma seperti `roles`, `permissions`, `role_permissions`, `audit_logs`, `request_decisions`, dan `users.role_id` yang tidak dibangun oleh rangkaian migrasi Laravel lama saja.

Karena itu:

- **Jangan** menyiapkan database produksi kosong lalu hanya menjalankan `php artisan migrate`.
- Jalur deployment pertama yang disarankan adalah memulihkan dump PostgreSQL terbaru dari database yang sudah diverifikasi.
- Dump harus dipulihkan ke database produksi yang benar-benar kosong. Jangan memakai opsi `--clean` pada database yang berisi data.
- Pastikan database lokal yang akan di-dump memang berisi data yang dimaksudkan untuk produksi, bukan akun atau data uji.

Perintah `db:adopt-prisma-schema --apply` hanya untuk database Prisma lama yang memenuhi pemeriksaan khusus dan tabel `migrations` Laravel masih kosong. Jangan jalankan perintah itu pada dump terbaru yang sudah menunjukkan seluruh 34 migrasi Laravel berstatus `Ran`.

## 2. Buat dump final dari database lokal

Backup yang dibuat sebelum migrasi index terakhir tetap simpan sebagai cadangan historis. Buat dump baru setelah seluruh pemeriksaan akhir selesai.

Contoh CMD Windows (sesuaikan nama database/path bila berubah):

```cmd
"C:\\Program Files\\PostgreSQL\\18\\bin\\pg_dump.exe" -h 127.0.0.1 -p 5432 -U postgres -F c -f "C:\\Users\\Kasi\\Herd\\hris_kopkar_predeployment.dump" hris_kopkar_db_new
```

Verifikasi arsip dapat dibaca:

```cmd
"C:\\Program Files\\PostgreSQL\\18\\bin\\pg_restore.exe" -l "C:\\Users\\Kasi\\Herd\\hris_kopkar_predeployment.dump"
```

Pindahkan dump ke server melalui transfer terenkripsi. Jangan letakkan dump di folder publik aplikasi atau commit ke Git. Dump memuat data personal dan data operasional.

## 3. Siapkan runtime server

Aplikasi menggunakan Laravel 13.17. Walaupun constraint root `composer.json` masih `^8.3`, versi paket yang saat ini terkunci di `composer.lock` (termasuk Symfony 8.1) mensyaratkan PHP minimal 8.4.1. Gunakan PHP 8.4.1 atau lebih baru untuk instalasi yang konsisten dengan lockfile. Siapkan juga ekstensi PHP yang diperlukan, termasuk PDO PostgreSQL (`pdo_pgsql`), OpenSSL, Mbstring, Fileinfo, dan ekstensi yang dibutuhkan paket PDF/Excel.

Konfigurasi web server harus:

- Mengarahkan document root hanya ke folder `public/`, bukan root repository.
- Mengaktifkan HTTPS dengan sertifikat valid dan redirect HTTP ke HTTPS.
- Menolak akses web langsung ke file dot, `.env`, folder backup, `vendor/`, `storage/`, dan file source.
- Memberi hak tulis hanya pada `storage/` dan `bootstrap/cache/`.
- Jika TLS berakhir di reverse proxy/CDN, konfigurasi trusted proxy sesuai alamat proxy yang benar dan pastikan header forwarded scheme/IP diteruskan dengan aman.

Kode aplikasi saat ini tidak memasang middleware redirect HTTPS secara eksplisit; redirect HTTP ke HTTPS perlu ditegakkan di web server atau proxy. Jangan mengandalkan `APP_URL` saja sebagai pengganti konfigurasi HTTPS.

## 4. Contoh variabel lingkungan produksi

Buat `.env` terpisah di server. Jangan menyalin `.env` lokal mentah-mentah dan jangan commit file ini.

```dotenv
APP_NAME="HRIS Koperasi"
APP_ENV=production
APP_KEY=base64:<buat-kunci-sekali-di-server>
APP_DEBUG=false
APP_URL=https://domain-anda
APP_TIMEZONE=Asia/Makassar

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=<host-postgresql>
DB_PORT=5432
DB_DATABASE=<nama-database>
DB_USERNAME=<user-aplikasi>
DB_PASSWORD=<password-kuat>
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
B2_KEY_ID=<key-id-terbatas>
B2_APPLICATION_KEY=<application-key-terbatas>
B2_REGION=us-west-004
B2_BUCKET=hris-kopkar-assets
B2_ENDPOINT=https://s3.us-west-004.backblazeb2.com
B2_USE_PATH_STYLE_ENDPOINT=true
```

Catatan:

- Buat `APP_KEY` baru satu kali pada server. Jangan menggantinya saat deployment berikutnya karena data terenkripsi dan sesi yang sudah ada bergantung pada kunci tersebut.
- Gunakan user database khusus aplikasi, bukan superuser. Batasi akses jaringan database hanya dari server aplikasi.
- `DB_SSLMODE=require` cocok untuk koneksi database jarak jauh yang mendukung TLS. Ikuti ketentuan penyedia PostgreSQL bila mereka memberikan mode verifikasi sertifikat yang lebih ketat.
- Cookie `Secure` dan enkripsi sesi diaktifkan eksplisit untuk produksi.
- `QUEUE_CONNECTION=sync` dipakai sebagai pilihan awal yang tidak meninggalkan antrean tanpa worker. Bila kelak aplikasi memakai job asynchronous, ubah ke `database` dan jalankan worker terkelola (Supervisor/systemd/container).
- Jika aplikasi perlu mengirim email, isi mailer SMTP/provider produksi dan uji pengiriman; konfigurasi default `MAIL_MAILER=log` tidak mengirim email keluar.
- B2 harus benar-benar menggunakan bucket **private**. Buat application key yang dibatasi pada bucket tersebut dan hanya memiliki izin yang dibutuhkan. Jangan menaruh credential di source code, log, atau chat.

**Penting untuk file lama:** database menyimpan key/nama objek file. Bucket B2 yang dipakai produksi harus berisi objek yang sesuai dengan key tersebut. Menggunakan bucket baru yang kosong tanpa menyalin objek akan membuat lampiran/foto lama tidak dapat ditemukan. Jangan mengubah bucket sebelum verifikasi objek selesai.

## 5. Pulihkan database dan deploy aplikasi

Buat database PostgreSQL produksi yang kosong, lalu pulihkan dump final:

```bash
pg_restore --no-owner --no-privileges -h <host> -p 5432 -U <user> -d <database> /path-aman/hris_kopkar_predeployment.dump
```

Jangan tambahkan `--clean` untuk database yang mungkin berisi data. Setelah restore, gunakan versi kode yang sesuai dengan dump dan jalankan:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
php artisan optimize:clear
php artisan migrate --force
php artisan migrate:status
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pada dump final dari database lokal yang sudah diverifikasi, `migrate:status` seharusnya menunjukkan 34 migrasi `Ran`, dan `php artisan migrate --force` tidak seharusnya membuat ulang tabel lama. Jangan jalankan `migrate:fresh`, `migrate:refresh`, atau `db:wipe`.

Setelah restore, verifikasi juga bahwa dua index berikut ada dan memakai kondisi `WHERE deleted_at IS NULL`:

- `absensi_active_employee_date_unique`
- `kpi_active_employee_period_unique`

Jalankan `php artisan storage:link` hanya bila aplikasi memang membutuhkan tautan untuk file pada disk public. File HRIS privat harus tetap diakses melalui endpoint terautentikasi yang membaca bucket B2 privat.

## 6. Scheduler dan retensi foto absensi — jangan aktifkan dulu

`routes/console.php` saat ini menjadwalkan:

```text
absensi:hapus-foto-lama --hari=30
setiap hari pukul 02:00
```

Perintah tersebut menghapus foto absensi lama dari B2, termasuk seluruh versi objek dan delete marker, kemudian mengosongkan referensi file pada database. Penghapusan B2 tersebut bersifat permanen. Ini bukan sekadar pembersihan cache.

**Jangan pasang cron scheduler produksi sebelum kebijakan retensi 30 hari disetujui oleh pemilik data/HR dan dipastikan sesuai kewajiban penyimpanan dokumen.** Jika masa retensi harus lebih lama, ubah jadwal/ambang retensi dan uji pada salinan data terlebih dahulu.

Jika jadwal itu sudah disetujui, cron Laravel dijalankan setiap menit:

```cron
* * * * * cd /path/aplikasi && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

Pastikan timezone server dan aplikasi konsisten dengan `Asia/Makassar`. Saat ini repository belum menjadwalkan backup database; buat backup terpisah melalui fasilitas provider atau cron yang diawasi.

## 7. Backup dan pemulihan

- Aktifkan backup PostgreSQL terjadwal di luar server aplikasi, dengan salinan terenkripsi dan retensi yang ditetapkan.
- Backup file database tidak menggantikan backup objek B2. Siapkan perlindungan/backup objek B2 secara terpisah.
- Batasi siapa yang dapat membaca atau mengunduh backup.
- Uji restore berkala ke database terpisah; pastikan aplikasi bisa membaca data dan file setelah pemulihan.
- Simpan prosedur pemulihan dan kredensial darurat di password manager, bukan di repository.
- Catat RPO/RTO yang disetujui organisasi sebelum go-live.

## 8. Pemeriksaan sebelum go-live

- [ ] Domain produksi menunjuk ke server dan HTTPS/redirect telah diuji.
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` memakai HTTPS.
- [ ] `.env` hanya berada di server dan tidak dapat diakses dari web.
- [ ] PostgreSQL memakai user aplikasi terbatas dan koneksi TLS sesuai provider.
- [ ] Dump final dipulihkan dan seluruh 34 migrasi berstatus `Ran`.
- [ ] Bucket B2 produksi private, key dibatasi, dan objek yang dirujuk database tersedia.
- [ ] Login untuk admin, HR, dan karyawan diuji; ganti password awal sebelum akun dipakai.
- [ ] Upload dan preview/download file privat diuji untuk role yang berhak dan tidak berhak.
- [ ] Backup PostgreSQL dan B2 tersedia serta prosedur restore sudah diuji.
- [ ] Keputusan retensi foto 30 hari sudah disetujui sebelum scheduler diaktifkan.
- [ ] Monitoring log, disk, koneksi database, kegagalan backup, dan error aplikasi tersedia.
