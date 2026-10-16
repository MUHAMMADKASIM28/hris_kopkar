<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\HR\HRController;
use App\Http\Controllers\HR\KaryawanController;
use App\Http\Controllers\HR\PengajuanController as HRPengajuanController;
use App\Http\Controllers\HR\AbsensiController as HRAbsensiController;
use App\Http\Controllers\Karyawan\AbsensiController;
use App\Http\Controllers\Karyawan\PengajuanController;
use App\Http\Controllers\Karyawan\UtjController;
use App\Models\Absensi;
use App\Models\Pengajuan;

// 1. Redirect Utama (/)
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'hr') return redirect()->route('hr.dashboard');
        return redirect()->route('karyawan.dashboard');
    }
    return redirect()->route('login');
});

// 2. Fallback (/home)
Route::get('/home', function () {
    $role = Auth::user()->role;
    if ($role === 'admin') return redirect()->route('admin.dashboard');
    if ($role === 'hr') return redirect()->route('hr.dashboard');
    return redirect()->route('karyawan.dashboard');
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
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/wajib-ganti-sandi', [AuthController::class, 'showGantiPassword'])->name('password.change');
    Route::post('/wajib-ganti-sandi', [AuthController::class, 'processGantiPassword'])->name('password.update');

    // ==========================================
    // PREVIEW UTJ (inline PDF — biar tidak kena IDM)
    // ==========================================
    Route::get('/utj/preview/{filename}', function ($filename, \Illuminate\Http\Request $request) {
    // File di storage selalu .pdf
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $fullName = $baseName . '.pdf';
        $path = storage_path('app/public/utj/' . $fullName);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Nama tampilan: dari query param, fallback ke nama file
        $displayName = $request->get('name', $baseName);

        // Sanitize: hanya izinkan karakter aman untuk header
        $displayName = preg_replace('/[^\w\s\-\.\(\)\[\]]/', '', $displayName);
        $displayName = trim($displayName) ?: $baseName;

        // Pastikan diakhiri .pdf
        if (!str_ends_with(strtolower($displayName), '.pdf')) {
            $displayName .= '.pdf';
        }

        return response()->file($path, [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => 'inline; filename="' . $displayName . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    })->name('utj.preview');

    // ==========================================
    // ADMIN — hanya role:admin
    // ==========================================
    Route::prefix('admin')->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

            // ==========================================
            // MASTER DIVISI
            // ==========================================
            Route::get('/divisi', [AdminController::class, 'divisi'])->name('divisi.index');
            Route::post('/divisi', [AdminController::class, 'storeDivisi'])->name('divisi.store');
            Route::put('/divisi/{id}', [AdminController::class, 'updateDivisi'])->name('divisi.update');
            Route::delete('/divisi/{id}', [AdminController::class, 'deleteDivisi'])->name('divisi.delete');

            // ==========================================
            // MASTER UNIT KERJA (LOKASI)
            // ==========================================
            Route::get('/unit-kerja', [AdminController::class, 'unitKerja'])->name('unit-kerja.index');
            Route::post('/unit-kerja', [AdminController::class, 'storeUnitKerja'])->name('unit-kerja.store');
            Route::put('/unit-kerja/{id}', [AdminController::class, 'updateUnitKerja'])->name('unit-kerja.update');
            Route::delete('/unit-kerja/{id}', [AdminController::class, 'deleteUnitKerja'])->name('unit-kerja.delete');

            // ==========================================
            // MASTER POSISI (JABATAN)
            // ==========================================
            Route::get('/posisi', [AdminController::class, 'posisi'])->name('posisi.index');
            Route::post('/posisi', [AdminController::class, 'storePosisi'])->name('posisi.store');
            Route::put('/posisi/{id}', [AdminController::class, 'updatePosisi'])->name('posisi.update');
            Route::delete('/posisi/{id}', [AdminController::class, 'deletePosisi'])->name('posisi.delete');

            // ==========================================
            // MASTER GOLONGAN
            // ==========================================
            Route::get('/golongan', [AdminController::class, 'golongan'])->name('golongan.index');
            Route::post('/golongan', [AdminController::class, 'storeGolongan'])->name('golongan.store');
            Route::put('/golongan/{id}', [AdminController::class, 'updateGolongan'])->name('golongan.update');
            Route::delete('/golongan/{id}', [AdminController::class, 'deleteGolongan'])->name('golongan.delete');

            // ==========================================
            // MASTER SHIFT
            // ==========================================
            Route::get('/shift', [AdminController::class, 'shift'])->name('shift.index');
            Route::post('/shift', [AdminController::class, 'storeShift'])->name('shift.store');
            Route::put('/shift/{id}', [AdminController::class, 'updateShift'])->name('shift.update');
            Route::delete('/shift/{id}', [AdminController::class, 'deleteShift'])->name('shift.delete');

            // ==========================================
            // MANAJEMEN AKUN
            // ==========================================
            Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
            Route::post('/users/store', [AdminController::class, 'usersStore'])->name('users.store');
            Route::post('/users/reset-password/{id}', [AdminController::class, 'usersResetPassword'])->name('users.reset-password');
        });

    // ==========================================
    // HR — hanya role:hr
    // ==========================================
    Route::prefix('hr')->name('hr.')
        ->middleware('role:hr')
        ->group(function () {

            Route::get('/dashboard', [HRController::class, 'dashboard'])->name('dashboard');
            Route::resource('karyawan', KaryawanController::class);

            // Pengajuan
            Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
                Route::get('/',              [HRPengajuanController::class, 'index'])->name('index');
                Route::get('/{id}',          [HRPengajuanController::class, 'show'])->name('show');
                Route::post('/{id}/approve', [HRPengajuanController::class, 'approve'])->name('approve');
                Route::post('/{id}/reject',  [HRPengajuanController::class, 'reject'])->name('reject');
            });

            // Absensi
            Route::prefix('absensi')->name('absensi.')->group(function () {
                Route::get('/',     [HRAbsensiController::class, 'index'])->name('index');
                Route::get('/{id}', [HRAbsensiController::class, 'show'])->name('show');
            });
        });

    // ==========================================
    // KARYAWAN — role:admin,hr,karyawan + punya record karyawan
    // ==========================================
    Route::prefix('karyawan')->name('karyawan.')
        ->middleware(['role:admin,hr,karyawan', 'has.karyawan'])
        ->group(function () {

            Route::get('/dashboard', function () {
                $karyawan         = Auth::user()->karyawan;
                $absenHariIni     = null;
                $pengajuanHariIni = null;

                if ($karyawan) {
                    $absenHariIni = Absensi::where('karyawan_id', $karyawan->id)
                        ->where('tanggal', now()->toDateString())
                        ->latest('jam_masuk')
                        ->first();

                    $pengajuanHariIni = Pengajuan::where('karyawan_id', $karyawan->id)
                        ->disetujuiPada(now()->toDateString())
                        ->first();
                }

                return view('karyawan.dashboard', compact('absenHariIni', 'pengajuanHariIni'));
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
                Route::get('/{id}',    [PengajuanController::class, 'show'])->name('show');
                Route::delete('/{id}', [PengajuanController::class, 'destroy'])->name('destroy');
            });

            // UTJ
            Route::get('/utj', [UtjController::class, 'index'])->name('utj.index');
        });

});