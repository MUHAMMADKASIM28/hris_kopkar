<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class KpiEvaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['karyawan_id', 'periode', 'total_score', 'status', 'evaluated_by'];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->id = $model->id ?: Str::uuid()->toString());
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function details()
    {
        return $this->hasMany(KpiEvaluationDetail::class);
    }

    // ==========================================
    // TAMBAHKAN RELASI INI
    // ==========================================
    public function evaluator()
    {
        // Menghubungkan kolom 'evaluated_by' ke model User
        return $this->belongsTo(User::class, 'evaluated_by');
    }
}