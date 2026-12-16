<!DOCTYPE html>
<html>
<head>
    <title>Laporan Evaluasi KPI</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background-color: #0b5e35; color: white; font-weight: bold; text-align: center; }
        h2 { text-align: center; margin-bottom: 5px; font-size: 16px; }
        p { text-align: center; margin-top: 0; color: #64748b; font-size: 12px; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <h2>Laporan Evaluasi Kinerja (KPI)</h2>
    <p>Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="12%">NIK</th>
                <th width="20%">Nama Karyawan</th>
                <th width="15%">Unit Kerja</th>
                <th width="15%">Jabatan</th>
                <th width="10%">Total Skor</th>
                <th width="10%">Status</th>
                <th width="14%">Dinilai Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($evaluations as $index => $eval)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $eval->karyawan->nik ?? '-' }}</td>
                    <td class="font-bold">{{ $eval->karyawan->nama_lengkap ?? '-' }}</td>
                    <td>{{ $eval->karyawan->unitKerja->nama_unit ?? '-' }}</td>
                    <td>{{ $eval->karyawan->posisi->nama_posisi ?? '-' }}</td>
                    <td class="text-center font-bold">{{ number_format($eval->total_score, 2) }}</td>
                    <td class="text-center">{{ strtoupper($eval->status) }}</td>
                    <td>{{ $eval->evaluator->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">Belum ada data evaluasi untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>