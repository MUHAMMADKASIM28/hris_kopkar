<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Absensi extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'karyawan_id',
        'shift_id',
        'shift_nama',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'foto_masuk',
        'foto_pulang',
        'lat_masuk',
        'lng_masuk',
        'lat_pulang',
        'lng_pulang',
        'status',
        'jarak_masuk',
        'jarak_pulang',
        'status_lokasi_masuk',
        'status_lokasi_pulang',
        // Flag keterlambatan (BARU)
        'menit_terlambat',
        'status_masuk',
        'menit_pulang_selisih',
        'status_pulang',
    ];

    protected $casts = [
        'tanggal'    => 'date',
        'lat_masuk'  => 'float',
        'lng_masuk'  => 'float',
        'lat_pulang' => 'float',
        'lng_pulang' => 'float',
    ];

    // ==========================================
    // RELASI
    // ==========================================
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    // ==========================================
    // ACCESSOR: URL Foto
    // ==========================================
    public function getFotoMasukUrlAttribute(): ?string
    {
        if (!$this->foto_masuk) return null;
        return route('files.absensi', ['absensiId' => $this->id, 'jenis' => 'masuk', 'mode' => 'preview']);
    }

    public function getFotoPulangUrlAttribute(): ?string
    {
        if (!$this->foto_pulang) return null;
        return route('files.absensi', ['absensiId' => $this->id, 'jenis' => 'pulang', 'mode' => 'preview']);
    }

    // ==========================================
    // ACCESSOR: Flag Luar Radius
    // ==========================================
    public function getMasukLuarRadiusAttribute(): bool
    {
        return $this->status_lokasi_masuk === 'luar_radius';
    }

    public function getPulangLuarRadiusAttribute(): bool
    {
        return $this->status_lokasi_pulang === 'luar_radius';
    }

    // ==========================================
    // ACCESSOR: Label Shift
    // ==========================================
    public function getShiftLabelAttribute(): string
    {
        return $this->shift?->nama_shift
            ?? $this->shift_nama
            ?? '-';
    }

    // ==========================================
    // ACCESSOR: Label Status Masuk (untuk tampilan)
    // ==========================================
    public function getLabelMasukAttribute(): string
    {
        if ($this->status_masuk === 'awal') {
            return '⚡ Awal ' . abs($this->menit_terlambat ?? 0) . ' m';
        }
        if ($this->status_masuk === 'tepat') {
            return '✅ Tepat Waktu';
        }
        if ($this->status_masuk === 'telat') {
            return '⚠️ Telat ' . ($this->menit_terlambat ?? 0) . ' m';
        }
        return '-';
    }

    // ==========================================
    // ACCESSOR: Label Status Pulang
    // ==========================================
    public function getStatusPulangLaporanAttribute(): string
    {
        if ($this->jam_pulang) {
            return (string) ($this->status_pulang ?? '-');
        }

        if (!$this->jam_masuk || !$this->karyawan_id || !$this->tanggal) {
            return '-';
        }

        // Jika sudah check-in lalu pengajuan izin/sakit disetujui untuk tanggal ini,
        // tandai status pulang pada laporan tanpa membuat jam pulang fiktif.
        $jenisPengajuan = Pengajuan::query()
            ->where('karyawan_id', $this->karyawan_id)
            ->whereIn('jenis', ['izin', 'sakit'])
            ->disetujuiPada($this->tanggal->toDateString())
            ->orderByDesc('approved_at')
            ->value('jenis');

        return $jenisPengajuan ? ucfirst($jenisPengajuan) : '-';
    }

    public function getLabelPulangAttribute(): string
    {
        if (!$this->jam_pulang) {
            return $this->status_pulang_laporan;
        }
        if ($this->status_pulang === 'pulang_awal') {
            return '🟡 Pulang Awal ' . abs($this->menit_pulang_selisih ?? 0) . ' m';
        }
        if ($this->status_pulang === 'tepat') {
            return '✅ Tepat Waktu';
        }
        if ($this->status_pulang === 'lembur') {
            return '🟢 Lembur ' . ($this->menit_pulang_selisih ?? 0) . ' m';
        }
        return '-';
    }
}