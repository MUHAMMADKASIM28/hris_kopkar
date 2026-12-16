<table>
    <thead>
        <tr>
            <th colspan="8" style="text-align: center; font-weight: bold; font-size: 14px;">
                LAPORAN EVALUASI KPI PERIODE: {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}
            </th>
        </tr>
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama Karyawan</th>
            <th>Unit Kerja</th>
            <th>Jabatan</th>
            <th>Total Skor</th>
            <th>Status</th>
            <th>Dinilai Oleh</th>
        </tr>
    </thead>
    <tbody>
        @foreach($evaluations as $index => $eval)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $eval->karyawan->nik ?? '-' }}</td>
                <td>{{ $eval->karyawan->nama_lengkap ?? '-' }}</td>
                <td>{{ $eval->karyawan->unitKerja->nama_unit ?? '-' }}</td>
                <td>{{ $eval->karyawan->posisi->nama_posisi ?? '-' }}</td>
                <td style="text-align: center; font-weight: bold;">{{ number_format($eval->total_score, 2) }}</td>
                <td style="text-align: center;">{{ strtoupper($eval->status) }}</td>
                <td>{{ $eval->evaluator->name ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>