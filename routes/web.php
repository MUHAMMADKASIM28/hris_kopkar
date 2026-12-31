<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AccountSettingsController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DivisiController;
use App\Http\Controllers\Admin\GolonganController;
use App\Http\Controllers\Admin\PosisiController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\UnitKerjaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RecycleBinController;
use App\Http\Controllers\HR\HRController;
use App\Http\Controllers\Pengurus\DashboardController as PengurusDashboardController;
use App\Http\Controllers\Pengurus\MonitoringController as PengurusMonitoringController;
use App\Http\Controllers\HR\KaryawanController;
use App\Http\Controllers\HR\PengajuanController as HRPengajuanController;
use App\Http\Controllers\HR\AbsensiController as HRAbsensiController;
use App\Http\Controllers\Karyawan\AbsensiController;
use App\Http\Controllers\Karyawan\PengajuanController;
use App\Http\Controllers\Karyawan\UtjController;
use App\Http\Controllers\Karyawan\ProfilController;
use App\Http\Controllers\PrivateFileController;
use App\Http\Controllers\LegalDocumentController;
use App\Models\Absensi;
use App\Models\Pengajuan;

// 1. Redirect Utama (/)
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'hr') return redirect()->route('hr.dashboard');
        if ($role === 'pengurus') return redirect()->route('pengurus.dashboard');
        if ($role === 'karyawan') return redirect()->route('karyawan.dashboard');
        abort(403, 'Role akun tidak dikenali.');
    }
    return redirect()->route('login');
});

// 2. Fallback (/home)
Route::get('/home', function () {
    $role = Auth::user()->role;
    if ($role === 'admin') return redirect()->route('admin.dashboard');
    if ($role === 'hr') return redirect()->route('hr.dashboard');
    if ($role === 'pengurus') return redirect()->route('pengurus.dashboard');
    if ($role === 'karyawan') return redirect()->route('karyawan.dashboard');
    abort(403, 'Role akun tidak dikenali.');
})->middleware('auth');

// ==========================================
// AREA PUBLIK
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'processLogin'])->name('login.post');
});

// ==========================================
// AREA TERAUTENTIKASI
// ==========================================
Route::middleware(['auth', 'force.password'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/akun', function () {
        $layout = match (Auth::user()->role ?? '') {
            'admin' => 'layouts.admin',
            'hr' => 'layouts.hr',
            'pengurus' => 'layouts.pengurus',
            default => 'layouts.karyawan',
        };
        return view('akun.profil', compact('layout'));
    })->name('akun.profil');

    Route::put('/pengaturan/email', [AccountSettingsController::class, 'updateEmail'])->name('akun.email.update');
    Route::put('/pengaturan/password', [AccountSettingsController::class, 'updatePassword'])->name('akun.password.update');
    Route::get('/pengaturan', function () {
        $layout = match (Auth::user()->role ?? '') {
            'admin' => 'layouts.admin',
            'hr' => 'layouts.hr',
            'pengurus' => 'layouts.pengurus',
            default => 'layouts.karyawan',
        };
        return view('akun.pengaturan', compact('layout'));
    })->name('akun.pengaturan');
    Route::get('/wajib-ganti-sandi', [AuthController::class, 'showGantiPassword'])->name('password.change');
    Route::post('/wajib-ganti-sandi', [AuthController::class, 'processGantiPassword'])->name('password.update');

    // ==========================================
    // Private file endpoints: access is checked against the authenticated user and record ownership.
    Route::get('/files/utj/{posisiId}/{mode}', [PrivateFileController::class, 'utj'])
        ->whereIn('mode', ['preview', 'download'])->name('files.utj');
    Route::get('/files/absensi/{absensiId}/{jenis}/{mode}', [PrivateFileController::class, 'absensi'])
        ->whereIn('jenis', ['masuk', 'pulang'])->whereIn('mode', ['preview', 'download'])->name('files.absensi');
    Route::get('/files/pengajuan/{pengajuanId}/{mode}', [PrivateFileController::class, 'pengajuan'])
        ->whereIn('mode', ['preview', 'download'])->name('files.pengajuan');

    // ==========================================
    Route::get('/dokumen-pribadi', [LegalDocumentController::class, 'employeeIndex'])->middleware(['role:karyawan', 'has.karyawan'])->name('karyawan.dokumen.index');
    Route::post('/dokumen-pribadi', [LegalDocumentController::class, 'employeeStore'])->middleware(['role:karyawan', 'has.karyawan'])->name('karyawan.dokumen.store');
    Route::put('/dokumen-pribadi/{document}', [LegalDocumentController::class, 'employeeUpdate'])->middleware(['role:karyawan', 'has.karyawan'])->name('karyawan.dokumen.update');
    Route::delete('/dokumen-pribadi/{document}', [LegalDocumentController::class, 'employeeDestroy'])->middleware(['role:karyawan', 'has.karyawan'])->name('karyawan.dokumen.destroy');
    Route::get('/files/legal/{document}/viewer', [LegalDocumentController::class, 'viewer'])->name('files.legal.viewer');
    Route::get('/files/legal/{document}/{mode}', [LegalDocumentController::class, 'download'])->whereIn('mode', ['preview', 'download'])->name('files.legal');

    // ADMIN — hanya role:admin
    // ==========================================
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    
        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // MASTER DIVISI
        Route::get('/divisi', [DivisiController::class, 'index'])->name('divisi.index');
        Route::post('/divisi', [DivisiController::class, 'store'])->name('divisi.store');
        Route::put('/divisi/{id}', [DivisiController::class, 'update'])->name('divisi.update');
        Route::delete('/divisi/{id}', [DivisiController::class, 'destroy'])->name('divisi.delete');

        // MASTER GOLONGAN
        Route::get('/golongan', [GolonganController::class, 'index'])->name('golongan.index');
        Route::post('/golongan', [GolonganController::class, 'store'])->name('golongan.store');
        Route::put('/golongan/{id}', [GolonganController::class, 'update'])->name('golongan.update');
        Route::delete('/golongan/{id}', [GolonganController::class, 'destroy'])->name('golongan.delete');

        // MASTER POSISI
        Route::get('/posisi', [PosisiController::class, 'index'])->name('posisi.index');
        Route::post('/posisi', [PosisiController::class, 'store'])->name('posisi.store');
        Route::put('/posisi/{id}', [PosisiController::class, 'update'])->name('posisi.update');
        Route::delete('/posisi/{id}', [PosisiController::class, 'destroy'])->name('posisi.delete');

        // MASTER SHIFT
        Route::get('/shift', [ShiftController::class, 'index'])->name('shift.index');
        Route::post('/shift', [ShiftController::class, 'store'])->name('shift.store');
        Route::put('/shift/{id}', [ShiftController::class, 'update'])->name('shift.update');
        Route::delete('/shift/{id}', [ShiftController::class, 'destroy'])->name('shift.delete');

        // MASTER UNIT KERJA
        Route::get('/unit-kerja', [UnitKerjaController::class, 'index'])->name('unit-kerja.index');
        Route::post('/unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja.store');
        Route::put('/unit-kerja/{id}', [UnitKerjaController::class, 'update'])->name('unit-kerja.update');
        Route::delete('/unit-kerja/{id}', [UnitKerjaController::class, 'destroy'])->name('unit-kerja.delete');

        // MANAJEMEN AKUN PEGAWAI
        Route::get('/user', [UserController::class, 'index'])->name('user.index');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        // MANAJEMEN AKUN SISTEM (HR & ADMIN)
        Route::get('/users/system', [UserController::class, 'systemUsers'])->name('users.system');
        Route::post('/users/system', [UserController::class, 'storeSystemUser'])->name('users.system.store');
        Route::delete('/users/system/{id}', [UserController::class, 'destroySystemUser'])->name('users.destroy-system');

        // TEMPAT SAMPAH (RECYCLE BIN)
        Route::get('/recycle-bin', [RecycleBinController::class, 'index'])->name('recycle-bin.index');
        Route::post('/recycle-bin/{model}/{id}/restore', [RecycleBinController::class, 'restore'])->name('recycle-bin.restore');
        Route::delete('/recycle-bin/{model}/{id}/force-delete', [RecycleBinController::class, 'forceDelete'])->name('recycle-bin.force-delete');
    });

    // ==========================================
    // HR — hanya role:hr
    // ==========================================
    Route::prefix('hr')->name('hr.')
        ->middleware('role:admin,hr')
        ->group(function () {

            Route::get('/dashboard', [HRController::class, 'dashboard'])->name('dashboard');

            // KARYAWAN
            // Letakkan route export di ATAS resource agar tidak terbaca sebagai ID
            Route::get('/karyawan/export/excel', [KaryawanController::class, 'exportExcel'])->name('karyawan.export-excel');
            Route::get('/karyawan/export/pdf', [KaryawanController::class, 'exportPdf'])->name('karyawan.export-pdf');
            Route::resource('karyawan', KaryawanController::class);
            Route::get('/karyawan/{id}/dokumen', [LegalDocumentController::class, 'hrIndex'])->name('karyawan.dokumen.index');
            Route::post('/karyawan/{id}/dokumen', [LegalDocumentController::class, 'hrStore'])->name('karyawan.dokumen.store');
            Route::put('/karyawan/{id}/dokumen/{document}', [LegalDocumentController::class, 'hrUpdate'])->name('karyawan.dokumen.update');
            Route::delete('/karyawan/{id}/dokumen/{document}', [LegalDocumentController::class, 'hrDestroy'])->name('karyawan.dokumen.destroy');

            // PENGAJUAN
            Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
                Route::get('/',              [HRPengajuanController::class, 'index'])->name('index');
                // Letakkan export di ATAS wildcard {id}
                Route::get('/export/excel',  [HRPengajuanController::class, 'exportExcel'])->name('export-excel');
                Route::get('/export/pdf',    [HRPengajuanController::class, 'exportPdf'])->name('export-pdf');
                
                Route::get('/{id}',          [HRPengajuanController::class, 'show'])->name('show');
                Route::post('/{id}/approve', [HRPengajuanController::class, 'approve'])->middleware('role:hr')->name('approve');
                Route::post('/{id}/reject',  [HRPengajuanController::class, 'reject'])->middleware('role:hr')->name('reject');
            });

            // ABSENSI
            Route::prefix('absensi')->name('absensi.')->group(function () {
                Route::get('/',             [HRAbsensiController::class, 'index'])->name('index');
                // Letakkan export di ATAS wildcard {id}
                Route::get('/export/excel', [HRAbsensiController::class, 'exportExcel'])->name('export-excel');
                Route::get('/export/pdf',   [HRAbsensiController::class, 'exportPdf'])->name('export-pdf');
                Route::get('/{id}',         [HRAbsensiController::class, 'show'])->name('show');
            });

            // KPI (Master)
            Route::prefix('kpi')->name('kpi.')->group(function () {
                Route::get('/', [\App\Http\Controllers\HR\KpiController::class, 'index'])->name('index');
                Route::post('/', [\App\Http\Controllers\HR\KpiController::class, 'store'])->name('store');
                Route::put('/{id}', [\App\Http\Controllers\HR\KpiController::class, 'update'])->name('update');
                Route::delete('/{id}', [\App\Http\Controllers\HR\KpiController::class, 'destroy'])->name('delete');
            });

            // KPI (Penilaian)
            Route::prefix('kpi/evaluasi')->name('kpi.evaluasi.')->group(function () {
                Route::get('/', [\App\Http\Controllers\HR\KpiController::class, 'evaluasiIndex'])->name('index');
                // TAMBAHKAN ROUTE EXPORT DI SINI
                Route::get('/export-excel', [\App\Http\Controllers\HR\KpiController::class, 'exportExcel'])->name('export-excel');
                Route::get('/export-pdf', [\App\Http\Controllers\HR\KpiController::class, 'exportPdf'])->name('export-pdf');
                Route::get('/{karyawan_id}/form', [\App\Http\Controllers\HR\KpiController::class, 'evaluasiForm'])->name('form');
                Route::post('/{karyawan_id}/store', [\App\Http\Controllers\HR\KpiController::class, 'evaluasiStore'])->name('store');
                Route::post('/{karyawan_id}/unfinalize', [\App\Http\Controllers\HR\KpiController::class, 'unfinalize'])->name('unfinalize');
            });
        });

        
    // ==========================================
    // PENGURUS — hanya dapat melihat ringkasan dan laporan agregat
    // Tidak memiliki route pengelolaan data atau persetujuan pengajuan.
    Route::prefix('pengurus')->name('pengurus.')
        ->middleware('role:pengurus')
        ->group(function () {
            Route::get('/dashboard', [PengurusDashboardController::class, 'index'])->name('dashboard');
            Route::get('/karyawan', [PengurusMonitoringController::class, 'karyawan'])->name('karyawan.index');
            Route::get('/absensi', [PengurusMonitoringController::class, 'absensi'])->name('absensi.index');
            Route::get('/pengajuan', [PengurusMonitoringController::class, 'pengajuan'])->name('pengajuan.index');
            Route::get('/kpi', [PengurusMonitoringController::class, 'kpi'])->name('kpi.index');
            Route::get('/laporan', [PengurusMonitoringController::class, 'laporan'])->name('laporan.index');
        });

    // ==========================================
    // KARYAWAN — hanya role:karyawan + punya record karyawan
    // ==========================================
    Route::prefix('karyawan')->name('karyawan.')
        ->middleware(['role:karyawan', 'has.karyawan'])
        ->group(function () {

            Route::get('/dashboard', function () {
                $karyawan = Auth::user()->karyawan;
                $hariIni = now()->toDateString();
                $awalBulan = now()->startOfMonth()->toDateString();
                $akhirBulan = now()->endOfMonth()->toDateString();

                $absenHariIni = Absensi::with('shift')
                    ->where('karyawan_id', $karyawan->id)
                    ->where('tanggal', $hariIni)
                    ->latest('jam_masuk')
                    ->first();

                $pengajuanHariIni = Pengajuan::where('karyawan_id', $karyawan->id)
                    ->disetujuiPada($hariIni)
                    ->first();

                $absensiBulanIni = Absensi::where('karyawan_id', $karyawan->id)
                    ->whereBetween('tanggal', [$awalBulan, $akhirBulan]);

                $hadirBulanIni = (clone $absensiBulanIni)->whereNotNull('jam_masuk')->count();
                $terlambatBulanIni = (clone $absensiBulanIni)->where('status_masuk', 'telat')->count();
                $izinCutiBulanIni = Pengajuan::where('karyawan_id', $karyawan->id)
                    ->whereIn('jenis', ['izin', 'cuti', 'sakit'])
                    ->whereIn('status', ['menunggu', 'disetujui'])
                    ->whereDate('tanggal_mulai', '<=', $akhirBulan)
                    ->whereDate('tanggal_selesai', '>=', $awalBulan)
                    ->count();
                $pengajuanDiproses = Pengajuan::where('karyawan_id', $karyawan->id)
                    ->where('status', 'menunggu')
                    ->count();

                $aktivitasTerbaru = collect()
                    ->concat(Absensi::where('karyawan_id', $karyawan->id)
                        ->whereNotNull('jam_masuk')
                        ->latest('tanggal')->latest('jam_masuk')->take(3)->get()
                        ->map(fn ($item) => [
                            'judul' => 'Absensi masuk',
                            'waktu' => $item->tanggal->translatedFormat('d M Y') . ' · ' . substr((string) $item->jam_masuk, 0, 5),
                            'status' => 'Berhasil',
                            'jenis' => 'absensi',
                            'urutan' => $item->tanggal->format('Y-m-d') . ' ' . $item->jam_masuk,
                        ]))
                    ->concat(Pengajuan::where('karyawan_id', $karyawan->id)
                        ->latest('created_at')->take(3)->get()
                        ->map(fn ($item) => [
                            'judul' => 'Pengajuan ' . ucfirst($item->jenis),
                            'waktu' => $item->created_at->translatedFormat('d M Y · H:i'),
                            'status' => match ($item->status) {
                                'menunggu' => 'Menunggu pemeriksaan HR',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                default => ucfirst($item->status),
                            },
                            'jenis' => 'pengajuan',
                            'urutan' => $item->created_at->format('Y-m-d H:i:s'),
                        ]))
                    ->sortByDesc('urutan')->take(5)->values();

                return view('karyawan.dashboard', compact(
                    'absenHariIni', 'pengajuanHariIni', 'hadirBulanIni',
                    'terlambatBulanIni', 'izinCutiBulanIni', 'pengajuanDiproses',
                    'aktivitasTerbaru'
                ));
            })->name('dashboard');

            Route::get('/absen',         [AbsensiController::class, 'create'])->name('absen.create');
            Route::post('/absen',        [AbsensiController::class, 'store'])->name('absen.store');
            Route::get('/absen/pulang',  [AbsensiController::class, 'createPulang'])->name('absen.pulang');
            Route::post('/absen/pulang', [AbsensiController::class, 'storePulang'])->name('absen.pulang.store');
            Route::get('/absen/riwayat', [AbsensiController::class, 'riwayat'])->name('absen.riwayat');
            Route::get('/absen/{id}',    [AbsensiController::class, 'show'])->name('absen.show');

            Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
                Route::get('/',        [PengajuanController::class, 'index'])->name('index');
                Route::get('/create',  [PengajuanController::class, 'create'])->name('create');
                Route::post('/',       [PengajuanController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [PengajuanController::class, 'edit'])->name('edit');
                Route::put('/{id}', [PengajuanController::class, 'update'])->name('update');
                Route::get('/{id}',    [PengajuanController::class, 'show'])->name('show');
                Route::delete('/{id}', [PengajuanController::class, 'destroy'])->name('destroy');
            });

            Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
            Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
            Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

            // UTJ
            Route::get('/utj', [UtjController::class, 'index'])->name('utj.index');

            // KPI KARYAWAN
            Route::get('/kpi', [\App\Http\Controllers\Karyawan\KpiController::class, 'index'])->name('kpi.index');
            Route::get('/kpi/{id}', [\App\Http\Controllers\Karyawan\KpiController::class, 'show'])->name('kpi.show');
        });

});