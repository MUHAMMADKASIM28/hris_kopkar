<!DOCTYPE html>
<html>
<head>
    <title>Data Lengkap Karyawan</title>
    <style>
        @page { size: A4 landscape; margin: 10px; }
        body { font-family: sans-serif; font-size: 6px; } /* Font sangat kecil agar 29 kolom muat */
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #ccc; padding: 3px 2px; text-align: left; vertical-align: top; word-wrap: break-word; }
        th { background-color: #0b5e35; color: white; font-size: 7px; font-weight: bold; }
        h2 { text-align: center; margin-bottom: 10px; font-size: 14px; }
        
        /* Lebar kolom diatur proporsional */
        .w-nik { width: 4%; }
        .w-nama { width: 8%; }
        .w-tgl { width: 5%; }
        .w-alamat { width: 10%; }
        .w-status { width: 6%; }
    </style>
</head>
<body>
    <h2>Data Lengkap Karyawan KOPKAR</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 2%;">No</th>
                <th class="w-nik">NIK Internal</th>
                <th class="w-nik">NIK KTP</th>
                <th class="w-nama">Nama Lengkap</th>
                <th style="width: 2%;">L/P</th>
                <th style="width: 5%;">Tempat Lahir</th>
                <th class="w-tgl">Tgl Lahir</th>
                <th style="width: 4%;">Agama</th>
                <th style="width: 4%;">Status Nikah</th>
                <th class="w-nama">Nama Ibu</th>
                <th style="width: 4%;">Pendidikan</th>
                <th style="width: 4%;">Jurusan</th>
                <th style="width: 8%;">Email</th>
                <th style="width: 6%;">No. Telp</th>
                <th class="w-alamat">Alamat</th>
                <th style="width: 5%;">BPJS TK</th>
                <th style="width: 5%;">BPJS Kes</th>
                <th style="width: 4%;">Bank</th>
                <th style="width: 6%;">No. Rek</th>
                <th class="w-status">Status Karyawan</th>
                <th style="width: 4%;">Tipe Jabatan</th>
                <th class="w-status">Unit Kerja</th>
                <th class="w-status">Posisi</th>
                <th style="width: 3%;">Gol</th>
                <th class="w-tgl">TMT Masuk</th>
                <th class="w-tgl">TMT Organik</th>
                <th class="w-tgl">TMT Kontrak</th>
                <th class="w-tgl">TMT Habis</th>
                <th style="width: 3%;">Aktif</th>
            </tr>
        </thead>
        <tbody>
            @foreach($karyawans as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $k->nik }}</td>
                    <td>{{ $k->nik_ktp ?? '-' }}</td>
                    <td><strong>{{ $k->nama_lengkap }}</strong></td>
                    <td>{{ $k->jenis_kelamin ?? '-' }}</td>
                    <td>{{ $k->tempat_lahir ?? '-' }}</td>
                    <td>{{ $k->tanggal_lahir ? \Carbon\Carbon::parse($k->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $k->agama ?? '-' }}</td>
                    <td>{{ $k->status_pernikahan ?? '-' }}</td>
                    <td>{{ $k->nama_ibu_kandung ?? '-' }}</td>
                    <td>{{ $k->jenjang_pendidikan ?? '-' }}</td>
                    <td>{{ $k->jurusan ?? '-' }}</td>
                    <td>{{ $k->email ?? '-' }}</td>
                    <td>{{ $k->no_telp ?? '-' }}</td>
                    <td>{{ $k->alamat ?? '-' }}</td>
                    <td>{{ $k->no_bpjs_tk ?? '-' }}</td>
                    <td>{{ $k->no_bpjs_kesehatan ?? '-' }}</td>
                    <td>{{ $k->nama_bank ?? '-' }}</td>
                    <td>{{ $k->nomor_rekening ?? '-' }}</td>
                    <td>{{ $k->status_karyawan }}</td>
                    <td>{{ $k->tipe_jabatan }}</td>
                    <td>{{ $k->unitKerja->nama_unit ?? '-' }}</td>
                    <td>{{ $k->posisi->nama_posisi ?? $k->direktorat ?? '-' }}</td>
                    <td>{{ $k->golongan->nama_golongan ?? '-' }}</td>
                    <td>{{ $k->tmt_masuk ? \Carbon\Carbon::parse($k->tmt_masuk)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $k->tmt_organik ? \Carbon\Carbon::parse($k->tmt_organik)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $k->tmt_kontrak ? \Carbon\Carbon::parse($k->tmt_kontrak)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $k->tmt_habis_kontrak ? \Carbon\Carbon::parse($k->tmt_habis_kontrak)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $k->is_active ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>