<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UtjController extends Controller
{
    /**
     * Halaman Uraian Tugas Jabatan (UTJ) karyawan.
     * Menampilkan UTJ sesuai posisi karyawan.
     */
    public function index()
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        $posisi      = $karyawan->posisi;
        $utjTersedia = $posisi && $posisi->utj_file;

        return view('karyawan.utj.index', compact('karyawan', 'posisi', 'utjTersedia'));
    }
}