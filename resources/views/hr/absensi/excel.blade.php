<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>NIK</th>
            <th>Nama Karyawan</th>
            <th>Unit Kerja</th>
            <th>Shift</th>
            <th>Jam Masuk</th>
            <th>Status Masuk</th>
            <th>Jam Pulang</th>
            <th>Status Pulang</th>
            <th>Jarak Masuk (m)</th>
            <th>Jarak Pulang (m)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($absensis as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $a->karyawan->nik ?? '-' }}</td>
                <td>{{ $a->karyawan->nama_lengkap ?? '-' }}</td>
                <td>{{ $a->karyawan->unitKerja->nama_unit ?? '-' }}</td>
                <td>{{ $a->shift_label }}</td>
                <td>{{ $a->jam_masuk ?? '-' }}</td>
                <td>{{ $a->status_masuk ?? '-' }}</td>
                <td>{{ $a->jam_pulang ?? '-' }}</td>
                <td>{{ $a->status_pulang_laporan }}</td>
                <td>{{ $a->jarak_masuk ?? '-' }}</td>
                <td>{{ $a->jarak_pulang ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>