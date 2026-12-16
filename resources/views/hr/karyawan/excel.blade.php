<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIK Internal</th>
            <th>NIK KTP</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Agama</th>
            <th>Status Pernikahan</th>
            <th>Nama Ibu Kandung</th>
            <th>Pendidikan</th>
            <th>Jurusan</th>
            <th>Email</th>
            <th>No. Telp</th>
            <th>Alamat</th>
            <th>No. BPJS TK</th>
            <th>No. BPJS Kesehatan</th>
            <th>Nama Bank</th>
            <th>No. Rekening</th>
            <th>Status Karyawan</th>
            <th>Tipe Jabatan</th>
            <th>Divisi / Unit Kerja</th>
            <th>Posisi / Direktorat</th>
            <th>Golongan</th>
            <th>TMT Masuk</th>
            <th>TMT Organik</th>
            <th>TMT Kontrak</th>
            <th>TMT Habis Kontrak</th>
            <th>Status Aktif</th>
        </tr>
    </thead>
    <tbody>
        @foreach($karyawans as $index => $k)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $k->nik }}</td>
                <td>{{ $k->nik_ktp ?? '-' }}</td>
                <td>{{ $k->nama_lengkap }}</td>
                <td>{{ $k->jenis_kelamin === 'L' ? 'Laki-laki' : ($k->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</td>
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
                <td>{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>