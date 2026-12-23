<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KpiEvaluationDetail extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['kpi_evaluation_id', 'kpi_template_id', 'realisasi', 'skor_akhir'];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->id = $model->id ?: Str::uuid()->toString());
    }

    public function template()
    {
        return $this->belongsTo(KpiTemplate::class, 'kpi_template_id')->withTrashed();
    }
}