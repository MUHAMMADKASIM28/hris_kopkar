<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nama_shift',
        'jam_masuk',
        'jam_pulang',
        'lintas_hari',
        'grup_shift',
        'is_active',
    ];

    protected $casts = [
        'lintas_hari' => 'boolean',
        'is_active'   => 'boolean',
    ];

    // ==========================================
    // RELASI
    // ==========================================
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    // ==========================================
    // ACCESSOR: Label untuk Dropdown
    // Format: "SHIFT 1 TOKO (07:30 - 15:30)"
    // ==========================================
    public function getLabelAttribute()
    {
        return sprintf(
            '%s (%s - %s)',
            $this->nama_shift,
            substr($this->jam_masuk, 0, 5),
            substr($this->jam_pulang, 0, 5)
        );
    }
}