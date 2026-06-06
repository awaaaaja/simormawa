<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Program Kerja</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; font-size: 11px; }
        .kop { border-bottom: 3px solid #0069d9; padding-bottom: 12px; margin-bottom: 14px; text-align: center; }
        .kop h1 { margin: 0; color: #0069d9; font-size: 18px; }
        .kop p { margin: 4px 0 0; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #0069d9; color: #fff; padding: 7px; border: 1px solid #d1d5db; }
        td { padding: 6px; border: 1px solid #d1d5db; vertical-align: top; }
        tr:nth-child(even) td { background: #f5f8fc; }
        .meta { margin-bottom: 12px; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SIM ORMAWA KM UNIVERSITAS ADZKIA</h1>
        <p>Laporan Program Kerja Organisasi Mahasiswa</p>
        <p>Padang, Sumatera Barat</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Dicetak Oleh:</strong> {{ $printedBy ?? '-' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Program Kerja</th>
                <th>ORMAWA</th>
                <th>Periode</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Estimasi Anggaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($programKerjas as $index => $program)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $program->nama_program }}</td>
                    <td>{{ $program->ormawa?->nama }}</td>
                    <td>{{ $program->periode }}</td>
                    <td>{{ $program->tanggal_mulai?->format('d/m/Y') }} - {{ $program->tanggal_selesai?->format('d/m/Y') }}</td>
                    <td>{{ $program->lokasi }}</td>
                    <td>{{ $program->status }}</td>
                    <td class="right">Rp {{ number_format((float) $program->estimasi_anggaran, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data program kerja.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
