<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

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
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $ingatSaya = $request->has('remember');
        if (Auth::attempt($credentials, $ingatSaya)) {
            // Mencegah Session Fixation (Keamanan Dasar)
            $request->session()->regenerate();

            DB::table('sessions')
                ->where('user_id', Auth::id())
                ->where('id', '!=', $request->session()->getId())
                ->delete();
                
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

        // Jika login gagal, kembalikan ke halaman login dengan pesan error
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
        // Validasi password baru (minimal 6 karakter & wajib dikonfirmasi)
        $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);

        // Simpan password baru dan matikan status wajib ganti
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false
        ]);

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
        $role = Auth::user()->role;
        
        if ($role === 'admin') {
            return redirect('/admin/dashboard');
        } elseif ($role === 'hr') {
            return redirect('/hr/dashboard');
        }
        
        // Default untuk pegawai
        return redirect('/karyawan/dashboard');
    }
}