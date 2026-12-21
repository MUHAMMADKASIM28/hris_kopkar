<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;   // ← Tambah
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengajuan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;   // ← Tambah HasUuids

    protected $fillable = [
        'karyawan_id', 'jenis', 'tanggal_mulai', 'tanggal_selesai',
        'alasan', 'lampiran', 'detail_tambahan', 'status',
        'catatan_hr', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'approved_at'     => 'datetime',
        'detail_tambahan' => 'array',
    ];

    // ==========================================
    // RELASI
    // ==========================================
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ==========================================
    // ACCESSOR
    // ==========================================
    public function getLampiranUrlAttribute(): ?string
    {
        if (!$this->lampiran) return null;
        return route('files.pengajuan', ['pengajuanId' => $this->id, 'mode' => 'preview']);
    }

    public function getDurasiHariAttribute(): int
    {
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    public function getBadgeJenisAttribute(): array
    {
        return match ($this->jenis) {
            'izin'  => ['label' => 'Izin',  'class' => 'bg-blue-100 text-blue-700'],
            'sakit' => ['label' => 'Sakit', 'class' => 'bg-red-100 text-red-700'],
            'cuti'  => ['label' => 'Cuti',  'class' => 'bg-purple-100 text-purple-700'],
            default => ['label' => ucfirst($this->jenis), 'class' => 'bg-slate-100 text-slate-700'],
        };
    }

    public function getBadgeStatusAttribute(): array
    {
        return match ($this->status) {
            'menunggu'  => ['label' => 'Menunggu',  'class' => 'bg-amber-100 text-amber-700'],
            'disetujui' => ['label' => 'Disetujui', 'class' => 'bg-emerald-100 text-emerald-700'],
            'ditolak'   => ['label' => 'Ditolak',   'class' => 'bg-red-100 text-red-700'],
            default     => ['label' => ucfirst($this->status), 'class' => 'bg-slate-100 text-slate-700'],
        };
    }

    // ==========================================
    // SCOPE
    // ==========================================
    public function scopeDisetujuiPada($query, $tanggal)
    {
        return $query->where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', $tanggal)
            ->where('tanggal_selesai', '>=', $tanggal);
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['menunggu', 'disetujui']);
    }
}