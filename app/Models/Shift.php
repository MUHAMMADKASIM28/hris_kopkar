<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shift extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama_shift',
        'unit_kerja_id', // Relasi baru
        'jam_masuk',
        'jam_pulang',
        'lintas_hari',
        'is_active',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    // Accessor untuk label shift (opsional)
    public function getLabelAttribute()
    {
        return $this->nama_shift . ' (' . substr($this->jam_masuk, 0, 5) . ' - ' . substr($this->jam_pulang, 0, 5) . ')';
    }
}