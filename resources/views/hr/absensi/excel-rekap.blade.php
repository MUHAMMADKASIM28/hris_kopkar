<table>
    <thead>
        <tr>
            <th colspan="10" style="text-align: center; font-weight: bold; font-size: 14px;">
                REKAP ABSENSI PERIODE: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            </th>
        </tr>
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama Karyawan</th>
            <th>Unit Kerja</th>
            <th>Hadir (Masuk)</th>
            <th>Izin (Hari)</th>
            <th>Sakit (Hari)</th>
            <th>Cuti (Hari)</th>
            <th>Masuk Tanpa Pulang</th>
            <th>Keterangan (Izin/Sakit/Cuti)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekapData as $index => $r)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $r->karyawan->nik ?? '-' }}</td>
                <td>{{ $r->karyawan->nama_lengkap ?? '-' }}</td>
                <td>{{ $r->karyawan->unitKerja->nama_unit ?? '-' }}</td>
                <td>{{ $r->hadir }}</td>
                <td>{{ $r->izin }}</td>
                <td>{{ $r->sakit }}</td>
                <td>{{ $r->cuti }}</td>
                <td>{{ $r->masuk_tanpa_pulang }} Kali</td>
                <td>{{ $r->keterangan ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>