<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nama_divisi',
        'kode',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function unitKerjas()
    {
        return $this->hasMany(UnitKerja::class);
    }
}