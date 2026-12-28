<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LegalKetenagakerjaan extends Model
{
    use HasUuids;

    protected $table = 'legal_ketenagakerjaans';

    protected $fillable = [
        'kategori', 'jenis_dokumen', 'nomor_dokumen', 'karyawan_id',
        'nama_karyawan_manual', 'jabatan', 'tanggal_dokumen', 'status',
        'file_path', 'file_name', 'file_size', 'file_mime', 'keterangan', 'uploaded_by',
    ];

    protected $casts = ['tanggal_dokumen' => 'date'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }
}
