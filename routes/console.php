<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ==========================================
// SCHEDULER: Auto-hapus foto absensi > 30 hari
// ==========================================
Schedule::command('absensi:hapus-foto-lama --hari=30')
    ->dailyAt('02:00')
    ->description('Hapus foto absensi yang lebih dari 30 hari');