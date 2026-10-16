<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'divisi_id',
        'nama_unit',
        'keterangan',
        'is_active',
        'latitude',
        'longitude',
        'radius_toleransi',
    ];

    protected $casts = [
        'is_active'         => 'boolean',
        'latitude'          => 'float',
        'longitude'         => 'float',
        'radius_toleransi'  => 'integer',
    ];

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function karyawans()
    {
        return $this->hasMany(Karyawan::class);
    }

    public function posisis()
    {
        return $this->hasMany(Posisi::class);
    }
}