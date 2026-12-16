<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Karyawan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
    'user_id',
    'is_active', 
    'nik', 
    'nik_ktp',
    'nama_lengkap', 
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_kelamin', 
    'agama',
    'status_pernikahan',
    'nama_ibu_kandung',
    'alamat', 
    'no_telp', 
    'email', 
    'jenjang_pendidikan',
    'jurusan',
    'no_bpjs_tk',
    'no_bpjs_kesehatan',
    'nama_bank',
    'nomor_rekening',
    'status_karyawan', 
    'tipe_jabatan',
    'tmt_masuk',
    'tmt_organik',
    'tmt_pensiun',
    'tmt_kontrak',
    'tmt_habis_kontrak',
    'direktorat',
    'golongan_id', 
    'posisi_id', 
    'unit_kerja_id',
];

    protected $casts = [
        'is_active'     => 'boolean',
        'tanggal_lahir' => 'date',
        'tmt_masuk'     => 'date',
        'tmt_organik'   => 'date',
        'tmt_pensiun'   => 'date',
        'tmt_kontrak'   => 'date',
        'tmt_habis_kontrak' => 'date',
    ];

    // ==========================================
// ACCESSOR: Grup Shift Karyawan
// Menentukan grup shift berdasarkan unit kerja + posisi
// ==========================================
public function getGrupShiftAttribute()
{
    $unitKerja = $this->unitKerja->nama_unit ?? null;
    $posisi    = $this->posisi->nama_posisi ?? null;

    return match ($unitKerja) {
        'SDM & TU',
        'Audit Internal',
        'Akuntansi & Keuangan',
        'Simpan Pinjam',
        'Perdagangan Barang & Jasa I' => 'kantor',

        'Perdagangan Jasa II & Expeditur' => in_array($posisi, [
            'Pelaksana Jasa OGS',
            'Pelaksana Jasa Forklift',
            'Pelaksana Bengkel',
        ]) ? 'pabrik' : 'kantor',

        'Tonasa Mart',
        'Kopmart' => 'swalayan',

        'Kolam Renang Semen Tonasa' => 'kolam',

        'K3' => 'k3',

        'Warkop Phoenam' => 'phoenam',

        default => 'kantor',
    };
}

    // ==========================================
    // RELASI
    // ==========================================
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function posisi()
    {
        return $this->belongsTo(Posisi::class);
    }

    public function golongan()
    {
        return $this->belongsTo(Golongan::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}