<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;   // ← Tambah
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Golongan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;   // ← Tambah HasUuids

    protected $fillable = [
        'nama_golongan', 'poin_golongan', 'keterangan', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function karyawans()
    {
        return $this->hasMany(Karyawan::class);
    }
}