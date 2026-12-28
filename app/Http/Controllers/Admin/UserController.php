<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('user')
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('admin.user', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $created = DB::transaction(function () use ($request) {
            $karyawan = Karyawan::whereKey($request->karyawan_id)->lockForUpdate()->firstOrFail();

            if ($karyawan->user_id) {
                return false;
            }

            $user = User::create([
                'name' => $karyawan->nama_lengkap,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'karyawan',
                'must_change_password' => true,
            ]);

            $karyawan->update(['user_id' => $user->id]);

            return true;
        });

        if (!$created) {
            return back()->withInput()->withErrors([
                'karyawan_id' => 'Karyawan ini sudah memiliki akun login. Gunakan fitur reset password jika diperlukan.',
            ]);
        }

        return redirect()->route('admin.user.index')
            ->with('success', 'Akun berhasil dibuat dan ditautkan ke Karyawan!');
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);

        if ($user->role !== 'karyawan' || !$user->karyawan) {
            return back()->with('error', 'Reset password melalui menu ini hanya berlaku untuk akun karyawan yang terhubung.');
        }

        $user->update([
            'password'             => Hash::make($request->password),
            'must_change_password' => true,
        ]);

        return redirect()->route('admin.user.index')->with('success', 'Password untuk akun ' . $user->email . ' berhasil direset.');
    }

        // Hapus method updateRole() dari file ini

    /**
     * Menampilkan daftar Akun Fungsional (HR & Admin).
     */
    public function systemUsers()
    {
        // Akun sistem: Super Admin, Admin HR, dan Pengurus.
        $users = User::whereIn('role', ['admin', 'hr', 'pengurus'])
            ->orderBy('role', 'asc')
            ->get();

        return view('admin.user-system', compact('users'));
    }

    /**
     * Menyimpan Akun Fungsional baru.
     */
    public function storeSystemUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,hr,pengurus',
        ]);

        User::create([
            'name'                 => $request->name,
            'email'                => $request->email,
            'password'             => Hash::make($request->password),
            'role'                 => $request->role,
            'must_change_password' => true,
        ]);

        return back()->with('success', 'Akun fungsional berhasil dibuat.');
    }

    /**
     * Hapus Akun Fungsional.
     */
    public function destroySystemUser($id)
    {
        $user = User::findOrFail($id);

        if (!in_array($user->role, ['admin', 'hr', 'pengurus'], true)) {
            return back()->with('error', 'Akun karyawan tidak dapat dihapus melalui menu akun fungsional.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Akun administrator terakhir tidak dapat dihapus.');
        }

        if ($user->karyawan()->exists()) {
            return back()->with('error', 'Akun yang masih terhubung dengan data karyawan tidak dapat dihapus melalui menu ini.');
        }

        $user->delete();
        return back()->with('success', 'Akun fungsional berhasil dipindahkan ke Tempat Sampah.');
    }
}