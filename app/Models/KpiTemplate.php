<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class KpiTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['posisi_id', 'area_kinerja', 'nama_kpi', 'tujuan', 'target', 'rumus', 'bobot', 'is_active'];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->id = $model->id ?: Str::uuid()->toString());
    }

    public function posisi()
    {
        return $this->belongsTo(Posisi::class);
    }

    public function evaluationDetails()
    {
        return $this->hasMany(KpiEvaluationDetail::class, 'kpi_template_id');
    }
}