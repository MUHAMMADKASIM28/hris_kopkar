<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UnitKerja;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengguna   = User::count();
        $totalUnit       = UnitKerja::count();
        
        // Logika aslinya dikembalikan
        $belumGantiSandi = User::where('must_change_password', true)->count();
        $logKeamanan = User::whereNotNull('last_login_at')
            ->orderBy('last_login_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengguna',
            'totalUnit',
            'belumGantiSandi',
            'logKeamanan'
        ));
    }
}