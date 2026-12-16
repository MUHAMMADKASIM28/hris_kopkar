<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Posisi;
use App\Models\KpiTemplate;
use Illuminate\Support\Str;

class KpiAkuntansiSeeder extends Seeder
{
    public function run(): void
    {
        // Mapping: Nama Posisi => Data KPI
        $kpiData = [
            // ==========================================
            // 1. KAUR AKUNTANSI DAN KEUANGAN
            // ==========================================
            'Kaur Akuntansi & Keuangan' => [
                ['area' => 'Akuntansi', 'nama' => 'Tingkat akurasi input jurnal', 'tujuan' => 'Menjamin kebenaran data akuntansi di sistem', 'target' => '≥ 98% per bulan', 'rumus' => '(Jumlah jurnal valid / Total jurnal diinput) × 100%', 'bobot' => 8],
                ['area' => 'Akuntansi', 'nama' => 'Ketepatan waktu pencatatan transaksi kas', 'tujuan' => 'Menjaga kelengkapan dan keterkinian pencatatan kas', 'target' => '100% tercatat ≤ 1x24 jam', 'rumus' => '(Jumlah transaksi tercatat ≤ 1x24 jam / Total transaksi) × 100%', 'bobot' => 7],
                ['area' => 'Akuntansi', 'nama' => 'Kepatuhan jadwal posting jurnal', 'tujuan' => 'Menjamin kelengkapan data keuangan bulanan', 'target' => '100% sesuai jadwal', 'rumus' => '(Jumlah posting tepat waktu / Total jadwal posting) × 100%', 'bobot' => 6],
                ['area' => 'Akuntansi', 'nama' => 'Ketepatan waktu laporan keuangan', 'tujuan' => 'Memberikan data keuangan tepat waktu untuk pengambilan keputusan', 'target' => '100% sebelum rapat Kaur Bulanan', 'rumus' => '(Jumlah laporan tepat waktu / Total laporan) × 100%', 'bobot' => 9],
                ['area' => 'Akuntansi', 'nama' => 'Frekuensi rekonsiliasi', 'tujuan' => 'Memastikan kesesuaian data antar sistem', 'target' => 'Minimal 1 kali per bulan', 'rumus' => 'Jumlah kegiatan rekonsiliasi / bulan', 'bobot' => 6],
                ['area' => 'Akuntansi', 'nama' => 'Kelengkapan dan ketepatan waktu penyediaan data audit', 'tujuan' => 'Mendukung kelancaran proses audit', 'target' => '100% data tersedia sesuai permintaan auditor', 'rumus' => '(Jumlah data tersedia tepat waktu / Total permintaan) × 100%', 'bobot' => 7],
                ['area' => 'Akuntansi', 'nama' => 'Tingkat keterlacakan dokumen transaksi', 'tujuan' => 'Memastikan bukti transaksi tersedia saat dibutuhkan', 'target' => '100% dokumen dapat dilacak', 'rumus' => '(Jumlah dokumen dapat dilacak / Total dokumen transaksi) × 100%', 'bobot' => 7],
                ['area' => 'Akuntansi', 'nama' => 'Ketersediaan kas operasional', 'tujuan' => 'Menjamin operasional tidak terganggu', 'target' => '≥ 95% kebutuhan kas terpenuhi', 'rumus' => '(Jumlah hari kas mencukupi / Total hari operasional) × 100%', 'bobot' => 8],
                ['area' => 'Akuntansi', 'nama' => 'Persentase transaksi disetujui sesuai kewenangan', 'tujuan' => 'Menjamin pengeluaran sesuai otorisasi', 'target' => '100% sesuai batas kewenangan', 'rumus' => '(Jumlah transaksi sesuai batas / Total transaksi disetujui) × 100%', 'bobot' => 7],
                ['area' => 'Keuangan', 'nama' => 'Ketepatan waktu usulan pembayaran', 'tujuan' => 'Menjaga hubungan baik dengan vendor/mitra', 'target' => '100% sebelum jatuh tempo', 'rumus' => '(Jumlah usulan tepat waktu / Total usulan pembayaran) × 100%', 'bobot' => 7],
                ['area' => 'Keuangan', 'nama' => 'Ketepatan waktu pelaporan dan pembayaran pajak', 'tujuan' => 'Memastikan kepatuhan perpajakan koperasi', 'target' => '100% sebelum deadline', 'rumus' => '(Jumlah pelaporan tepat waktu / Total kewajiban pajak) × 100%', 'bobot' => 8],
                ['area' => 'Efisiensi', 'nama' => 'Efisiensi pengelolaan biaya', 'tujuan' => 'Meningkatkan kinerja keuangan koperasi', 'target' => 'Minimal 5% efisiensi dari tahun sebelumnya', 'rumus' => '((Biaya tahun lalu - Biaya tahun berjalan) / Biaya tahun lalu) x 100%', 'bobot' => 7],
                ['area' => 'Efisiensi', 'nama' => 'Tingkat realisasi anggaran terhadap RKAP', 'tujuan' => 'Mengontrol pelaksanaan anggaran sesuai perencanaan', 'target' => '90-110% dari RKAP', 'rumus' => '(Realisasi Anggaran / RKAP) x 100%', 'bobot' => 8],
                ['area' => 'Efisiensi', 'nama' => 'Tingkat capaian kinerja staf akuntansi', 'tujuan' => 'Meningkatkan efektivitas dan akuntabilitas kerja tim', 'target' => '≥ 90% tugas staf tercapai', 'rumus' => 'Jumlah indikator staf tercapai / Total indikator x 100%', 'bobot' => 5],
            ],

            // ==========================================
            // 2. PELAKSANA PEMBUKUAN
            // ==========================================
            'Pelaksana Pembukuan' => [
                ['area' => null, 'nama' => 'Tingkat akurasi entri jurnal', 'tujuan' => 'Memastikan pencatatan transaksi akurat dan sesuai akun.', 'target' => '≥ 98% per bulan', 'rumus' => '(Jumlah jurnal valid / Total jurnal diinput) x 100%', 'bobot' => 20],
                ['area' => null, 'nama' => 'Ketepatan pencatatan pembelian dan hutang', 'tujuan' => 'Memastikan transaksi pembelian dan hutang tercatat lengkap dan tepat.', 'target' => '≥ 98% per bulan', 'rumus' => '(Jumlah transaksi tercatat benar / Total transaksi) x 100%', 'bobot' => 15],
                ['area' => null, 'nama' => 'Tingkat kesesuaian data persediaan', 'tujuan' => 'Memastikan data persediaan sesuai dengan dokumen dan catatan sistem.', 'target' => '≥ 98% per bulan', 'rumus' => '(Jumlah data persediaan sesuai / Total data diperiksa) x 100%', 'bobot' => 10],
                ['area' => null, 'nama' => 'Ketepatan pencatatan penjualan dan piutang', 'tujuan' => 'Memastikan transaksi penjualan dan piutang tercatat secara akurat.', 'target' => '≥ 98% per bulan', 'rumus' => '(Jumlah transaksi tercatat benar / Total transaksi) x 100%', 'bobot' => 15],
                ['area' => null, 'nama' => 'Frekuensi rekonsiliasi data', 'tujuan' => 'Memastikan kesesuaian saldo dan data antarcatatan pembukuan.', 'target' => 'Minimal 1 kali per bulan', 'rumus' => 'Jumlah kegiatan rekonsiliasi / Bulan', 'bobot' => 10],
                ['area' => null, 'nama' => 'Ketepatan waktu penyusunan laporan', 'tujuan' => 'Memastikan laporan keuangan tersedia tepat waktu dan dapat digunakan.', 'target' => '100% tepat waktu', 'rumus' => '(Jumlah laporan tepat waktu / Total laporan) × 100%', 'bobot' => 15],
                ['area' => null, 'nama' => 'Waktu penyelesaian kendala sistem Zahir', 'tujuan' => 'Meminimalkan gangguan proses pembukuan akibat kendala sistem.', 'target' => 'Maksimal 3 hari kerja', 'rumus' => 'Rata-rata waktu penyelesaian kendala dalam hari kerja', 'bobot' => 15],
            ],

            // ==========================================
            // 3. PELAKSANA PENAGIHAN
            // ==========================================
            'Pelaksana Penagihan' => [
                ['area' => 'Proses Penagihan', 'nama' => 'Jumlah piutang yang ditagih sesuai SOP', 'tujuan' => 'Memastikan penagihan piutang sesuai prosedur.', 'target' => '≥ 90%', 'rumus' => '(Jumlah piutang tertagih / Total piutang jatuh tempo) × 100%', 'bobot' => 10],
                ['area' => 'Proses Penagihan', 'nama' => 'Frekuensi pemantauan piutang', 'tujuan' => 'Memastikan piutang dipantau secara rutin.', 'target' => 'Minimal 1x per minggu', 'rumus' => 'Jumlah pemantauan / Jumlah minggu kerja', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Jumlah piutang yang terlambat ditindaklanjuti', 'tujuan' => 'Meminimalkan keterlambatan tindak lanjut piutang.', 'target' => '≤ 5%', 'rumus' => '(Jumlah piutang terlambat ditindaklanjuti / Total piutang jatuh tempo) × 100%', 'bobot' => 10],
                ['area' => 'Proses Penagihan', 'nama' => 'Frekuensi koordinasi efektif', 'tujuan' => 'Meningkatkan koordinasi dalam penyelesaian piutang.', 'target' => 'Minimal 2x per bulan', 'rumus' => 'Jumlah koordinasi efektif / Bulan', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Waktu penyelesaian kendala setelah laporan', 'tujuan' => 'Mempercepat penyelesaian kendala penagihan.', 'target' => '≤ 3 hari kerja', 'rumus' => 'Rata-rata hari dari laporan ke penyelesaian', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Ketepatan penyampaian laporan piutang (harian, mingguan, bulanan)', 'tujuan' => 'Memastikan laporan piutang disampaikan tepat waktu.', 'target' => '100% tepat waktu', 'rumus' => '(Jumlah penyampaian tepat waktu / Total laporan) × 100%', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Waktu pembuatan invoice sejak dokumen lengkap', 'tujuan' => 'Memastikan invoice dibuat tepat waktu.', 'target' => 'Maks. 1 hari kerja', 'rumus' => 'Rata-rata hari dari dokumen lengkap ke invoice', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Ketepatan, akurasi, dan kelengkapan invoice serta lampiran dokumen pendukung', 'tujuan' => 'Memastikan invoice akurat dan didukung dokumen lengkap.', 'target' => '≥ 90% akurat', 'rumus' => '(Jumlah invoice akurat / Total invoice) × 100%', 'bobot' => 10],
                ['area' => 'Proses Penagihan', 'nama' => 'Waktu proses verifikasi dan approval', 'tujuan' => 'Mempercepat proses verifikasi dan persetujuan tagihan.', 'target' => 'Maks. 2 hari kerja', 'rumus' => 'Rata-rata waktu proses dari pengajuan ke approval', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Waktu pengiriman tagihan setelah disetujui', 'tujuan' => 'Memastikan tagihan segera dikirim setelah disetujui.', 'target' => '≥ 90%', 'rumus' => '(Tagihan terkonfirmasi / Tagihan dikirim) × 100%', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Ketepatan input ke sistem', 'tujuan' => 'Memastikan data tagihan tercatat dengan benar dan tepat waktu.', 'target' => '100% tepat', 'rumus' => '(Jumlah input tepat waktu / Total tagihan) × 100%', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Frekuensi reminder dikirim sebelum/tepat jatuh tempo', 'tujuan' => 'Memastikan pengingat pembayaran dikirim sesuai jadwal.', 'target' => 'Minimal 1 reminder /tagihan', 'rumus' => '(Jumlah reminder tepat / Total tagihan jatuh tempo) × 100%', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Melakukan follow-up untuk tagihan belum dibayar', 'tujuan' => 'Memastikan tagihan yang belum dibayar segera ditindaklanjuti.', 'target' => '100% tagihan overdue difollow-up', 'rumus' => '(Tagihan difollow-up / Total tagihan overdue) × 100%', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Ketepatan waktu pengiriman reminder', 'tujuan' => 'Memastikan reminder dikirim sesuai jadwal SOP.', 'target' => 'Reminder dikirim H-3 & H+1', 'rumus' => 'Persentase reminder sesuai waktu SOP', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Persentase kecocokan nilai tagihan vs pembayaran', 'tujuan' => 'Memastikan nilai tagihan sesuai dengan pembayaran yang diterima.', 'target' => '100% sesuai', 'rumus' => '(Tagihan cocok / Total pembayaran diterima) × 100%', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Waktu input dan bukti pelunasan diberikan', 'tujuan' => 'Memastikan pelunasan dicatat dan buktinya diberikan tepat waktu.', 'target' => 'Maks. 1 hari kerja', 'rumus' => 'Rata-rata waktu dari pembayaran ke input & bukti', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Waktu update piutang pada sistem', 'tujuan' => 'Memastikan data piutang diperbarui segera setelah pelunasan.', 'target' => 'Maks. 1 hari kerja setelah pelunasan', 'rumus' => 'Rata-rata waktu update sistem', 'bobot' => 5],
                ['area' => 'Proses Penagihan', 'nama' => 'Waktu pelaporan tagihan bermasalah ke Kepala Urusan', 'tujuan' => 'Memastikan tagihan bermasalah segera dilaporkan untuk ditindaklanjuti.', 'target' => '≤ 2 hari kerja', 'rumus' => 'Rata-rata hari dari identifikasi ke pelaporan', 'bobot' => 5],
            ],

            // ==========================================
            // 4. PELAKSANA PAJAK
            // ==========================================
            'Pelaksana Pajak' => [
                ['area' => null, 'nama' => 'Jumlah temuan pelanggaran dalam pemeriksaan pajak', 'tujuan' => 'Meminimalkan temuan pelanggaran dalam pemeriksaan pajak.', 'target' => '≤ 1 temuan/kuartal', 'rumus' => '(Jumlah temuan aktual / Target maksimal temuan) × 100%', 'bobot' => 20],
                ['area' => null, 'nama' => 'Presentase faktur pajak yang sesuai aturan (tanpa koreksi)', 'tujuan' => 'Memastikan faktur pajak sesuai dengan ketentuan perpajakan.', 'target' => '≥ 90% faktur benar', 'rumus' => '(Jumlah faktur benar / Total faktur) × 100%', 'bobot' => 20],
                ['area' => null, 'nama' => 'Jumlah kasus keterlambatan pajak', 'tujuan' => 'Meminimalkan keterlambatan dalam pemenuhan kewajiban pajak.', 'target' => '≤ 1 kasus/bulan', 'rumus' => '(Jumlah kasus aktual / Target kasus) × 100%', 'bobot' => 20],
                ['area' => null, 'nama' => 'Persentase laporan pajak yang dilaporkan tepat waktu', 'tujuan' => 'Memastikan laporan pajak disampaikan sesuai jadwal.', 'target' => '≥ 90% laporan tepat waktu', 'rumus' => '(Jumlah laporan tepat waktu / Total laporan) × 100%', 'bobot' => 20],
                ['area' => null, 'nama' => 'Waktu pengantaran dokumen sejak', 'tujuan' => 'Memastikan dokumen diantarkan tepat waktu', 'target' => 'Maks. 1 hari kerja', 'rumus' => '(Waktu aktual / 1 hari) × 100%', 'bobot' => 20],
            ],

            // ==========================================
            // 5. PELAKSANA KASIR
            // ==========================================
            'Pelaksana Kasir' => [ // Beri nama beda dengan Kasir Swalayan jika ada
                ['area' => null, 'nama' => 'Tingkat akurasi pemeriksaan bukti transaksi', 'tujuan' => 'Memastikan bukti transaksi benar dan lengkap sebelum diproses.', 'target' => '≥ 98% per bulan', 'rumus' => '(Jumlah dokumen valid / Total dokumen diperiksa) × 100%', 'bobot' => 20],
                ['area' => null, 'nama' => 'Persentase dokumen sesuai ketentuan', 'tujuan' => 'Memastikan transaksi sesuai ketentuan dan persetujuan yang berlaku.', 'target' => '100% sesuai ketentuan', 'rumus' => '(Jumlah dokumen sesuai / Total dokumen diperiksa) × 100%', 'bobot' => 15],
                ['area' => null, 'nama' => 'Tingkat akurasi pembuatan voucher', 'tujuan' => 'Memastikan voucher pembayaran dibuat secara benar dan sesuai dokumen pendukung.', 'target' => '≥ 98% per bulan', 'rumus' => '(Jumlah voucher benar / Total voucher dibuat) × 100%', 'bobot' => 20],
                ['area' => null, 'nama' => 'Persentase voucher lengkap dan konsisten', 'tujuan' => 'Memastikan voucher memuat data lengkap dan konsisten untuk pelaporan keuangan.', 'target' => '100% lengkap', 'rumus' => '(Jumlah voucher lengkap / Total voucher dibuat) × 100%', 'bobot' => 15],
                ['area' => null, 'nama' => 'Tingkat kepatuhan terhadap SOP keuangan', 'tujuan' => 'Memastikan seluruh transaksi diproses sesuai prosedur dan kebijakan koperasi.', 'target' => '100% sesuai SOP', 'rumus' => '(Jumlah transaksi sesuai SOP / Total transaksi diperiksa) × 100%', 'bobot' => 10],
                ['area' => null, 'nama' => 'Ketepatan waktu penyerahan dokumen', 'tujuan' => 'Memastikan dokumen dan voucher diserahkan kepada pelaksana arsip tepat waktu.', 'target' => '100% sesuai jadwal', 'rumus' => '(Jumlah dokumen diserahkan tepat waktu / Total dokumen) × 100%', 'bobot' => 10],
                ['area' => null, 'nama' => 'Frekuensi koordinasi efektif', 'tujuan' => 'Memastikan keselarasan data dan kelancaran proses transaksi keuangan.', 'target' => 'Minimal 2 kali per bulan', 'rumus' => 'Jumlah koordinasi efektif per bulan', 'bobot' => 10],
            ],

            // ==========================================
            // 6. PELAKSANA VERIFIKASI
            // ==========================================
            'Pelaksana Verifikasi' => [
                ['area' => null, 'nama' => 'Persentase transaksi dengan dokumen lengkap dan benar saat dilakukan pengecekan', 'tujuan' => 'Memastikan kelengkapan dan kebenaran dokumen transaksi.', 'target' => '≥ 90%', 'rumus' => '(Jumlah transaksi dengan dokumen lengkap ÷ Total transaksi) × 100', 'bobot' => 20],
                ['area' => null, 'nama' => 'Jumlah transaksi yang dibayar tanpa kesesuaian dokumen', 'tujuan' => 'Mencegah pembayaran transaksi yang tidak sesuai dokumen pendukung.', 'target' => '0 kasus', 'rumus' => '(Jumlah transaksi tanpa kesesuaian dokumen ÷ Total transaksi) × 100', 'bobot' => 15],
                ['area' => null, 'nama' => 'Jumlah keterlambatan pembuatan voucher dari tanggal transaksi', 'tujuan' => 'Memastikan voucher dibuat tepat waktu setelah transaksi.', 'target' => '≤ 2%', 'rumus' => '(Jumlah keterlambatan pembuatan voucher ÷ Total transaksi) × 100', 'bobot' => 15],
                ['area' => null, 'nama' => 'Persentase voucher yang perlu direvisi karena kesalahan data', 'tujuan' => 'Meminimalkan kesalahan data dalam pembuatan voucher.', 'target' => '≤ 3%', 'rumus' => '(Jumlah voucher direvisi ÷ Total voucher dibuat) × 100', 'bobot' => 15],
                ['area' => null, 'nama' => 'Jumlah pelanggaran terhadap SOP atau ketidaksesuaian dalam audit internal', 'tujuan' => 'Memastikan pelaksanaan transaksi sesuai SOP dan kebijakan koperasi.', 'target' => '0 pelanggaran', 'rumus' => '(Jumlah pelanggaran ÷ Total audit atau SOP yang diperiksa) × 100', 'bobot' => 15],
                ['area' => null, 'nama' => 'Persentase dokumen yang terarsip dengan rapi dan mudah dilacak saat diperlukan', 'tujuan' => 'Memastikan dokumen tersimpan rapi dan mudah ditemukan saat dibutuhkan.', 'target' => '≥ 90%', 'rumus' => '(Jumlah dokumen terarsip rapi ÷ Total dokumen) × 100', 'bobot' => 10],
                ['area' => null, 'nama' => 'Jumlah keterlambatan transaksi akibat miskomunikasi atau koordinasi yang tidak berjalan', 'tujuan' => 'Meminimalkan keterlambatan transaksi melalui koordinasi yang efektif.', 'target' => '≤ 1 kasus/bulan', 'rumus' => '(Jumlah keterlambatan karena miskomunikasi ÷ Total transaksi) × 100', 'bobot' => 10],
            ],
        ];

                foreach ($kpiData as $namaPosisi => $kpis) {
            // Cari Posisi berdasarkan nama, DAN pastikan Unit Kerjanya adalah Akuntansi & Keuangan
            $posisi = Posisi::where('nama_posisi', $namaPosisi)
                ->whereHas('unitKerja', function($q) {
                    $q->where('nama_unit', 'LIKE', '%Akuntansi%');
                })->first();

            // Jika tidak ditemukan (misal karena beda nama unit), fallback cari berdasarkan nama saja
            if (!$posisi) {
                $posisi = Posisi::where('nama_posisi', $namaPosisi)->first();
            }

            if (!$posisi) {
                $this->command->warn("Posisi '{$namaPosisi}' tidak ditemukan, dilewati.");
                continue;
            }

            // Masukkan data KPI
            foreach ($kpis as $kpi) {
                KpiTemplate::updateOrCreate(
                    [
                        'posisi_id' => $posisi->id,
                        'nama_kpi'  => $kpi['nama'],
                    ],
                    [
                        'id'            => Str::uuid(),
                        'area_kinerja'  => $kpi['area'],
                        'tujuan'        => $kpi['tujuan'],
                        'target'        => $kpi['target'],
                        'rumus'         => $kpi['rumus'],
                        'bobot'         => $kpi['bobot'],
                        'is_active'     => true,
                    ]
                );
            }
            
            $this->command->info("KPI untuk posisi '{$posisi->nama_posisi}' (Unit: {$posisi->unitKerja->nama_unit}) berhasil dimasukkan.");
        }
    }
}