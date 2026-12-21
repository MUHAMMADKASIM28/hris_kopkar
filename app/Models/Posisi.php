<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Posisi extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'unit_kerja_id',
        'nama_posisi',
        'keterangan',
        'is_active',
        'utj_file',
        'utj_file_name',
        'utj_file_size',
        'utj_uploaded_at',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'level_hierarki'   => 'integer',
        'utj_uploaded_at'  => 'datetime',
    ];

    // ==========================================
    // RELASI
    // ==========================================
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function karyawans()
    {
        return $this->hasMany(Karyawan::class);
    }

    // ==========================================
    // ACCESSOR: URL Preview (via route, inline, tanpa .pdf)
    // ==========================================
    public function getUtjUrlAttribute(): ?string
    {
        if (!$this->utj_file) return null;
        return route('files.utj', ['posisiId' => $this->id, 'mode' => 'preview']);
    }

    public function getUtjDownloadUrlAttribute(): ?string
    {
        if (!$this->utj_file) return null;
        return route('files.utj', ['posisiId' => $this->id, 'mode' => 'download']);
    }

    // ==========================================
    // ACCESSOR: Ukuran File (formatted)
    // ==========================================
    public function getUtjFileSizeFormattedAttribute(): string
    {
        if (!$this->utj_file_size) return '-';
        $size = $this->utj_file_size;
        if ($size < 1024) return $size . ' B';
        if ($size < 1024 * 1024) return round($size / 1024, 1) . ' KB';
        return round($size / (1024 * 1024), 2) . ' MB';
    }

    public function kpiTemplates() 
    { 
        return $this->hasMany(KpiTemplate::class); 
    }
}