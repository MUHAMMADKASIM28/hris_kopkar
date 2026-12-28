<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Proses Login
    public function processLogin(Request $request)
    {
        // Batasi percobaan berdasarkan kombinasi email dan IP untuk mencegah brute force.
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . RateLimiter::availableIn($throttleKey) . ' detik.',
            ]);
        }

        $ingatSaya = $request->has('remember');
        if (Auth::attempt($credentials, $ingatSaya)) {
            RateLimiter::clear($throttleKey);
            // Mencegah Session Fixation (Keamanan Dasar)
            $request->session()->regenerate();

            $request->user()->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip()
            ]);

            // Cek apakah user wajib ganti password default
            if (Auth::user()->must_change_password) {
                return redirect()->route('password.change');
            }

            // Jika tidak wajib ganti sandi, arahkan ke dashboard masing-masing
            return $this->redirectBerdasarkanRole();
        }

        // Tambahkan satu kegagalan; batas 5 percobaan berlaku selama 60 detik.
        RateLimiter::hit($throttleKey, 60);

        // Jika login gagal, kembalikan ke halaman login dengan pesan error.
        return back()->with('error', 'Email atau password salah.');
    }

    // 3. Tampilkan Form Wajib Ganti Sandi
    public function showGantiPassword()
    {
        // Jika status wajib ganti password sudah false, larang masuk halaman ini
        if (!Auth::user()->must_change_password) {
            return $this->redirectBerdasarkanRole();
        }
        
        return view('auth.ganti-password');
    }

    // 4. Proses Ganti Sandi
    public function processGantiPassword(Request $request)
    {
        // Validasi password baru (minimal 8 karakter & wajib dikonfirmasi)
        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        // Simpan password baru dan matikan status wajib ganti
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false
        ]);
        $request->session()->regenerate();

        // Setelah berhasil ganti sandi, arahkan ke dashboard
        return $this->redirectBerdasarkanRole();
    }

    // 5. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        
        // Hapus sesi demi keamanan
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    // --- Fungsi Bantuan Internal (Private) ---
    private function redirectBerdasarkanRole()
    {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'hr' => redirect()->route('hr.dashboard'),
            'pengurus' => redirect()->route('pengurus.dashboard'),
            'karyawan' => redirect()->route('karyawan.dashboard'),
            default => abort(403, 'Role akun tidak dikenali.'),
        };
    }
}