<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Proposal</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; font-size: 11px; }
        .kop { border: 2px solid #0069d9; padding: 12px; margin-bottom: 12px; }
        .kop h1 { margin: 0; color: #0069d9; font-size: 18px; text-align: center; }
        .meta { margin-bottom: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #0069d9; color: #fff; padding: 6px; border: 1px solid #d1d5db; }
        td { padding: 5px; border: 1px solid #d1d5db; vertical-align: top; }
        tr:nth-child(even) td { background: #f5f8fc; }
        .summary { margin-top: 14px; width: 50%; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SIM ORMAWA KM UNIVERSITAS ADZKIA</h1>
        <p style="text-align: center; margin: 6px 0 0;">Laporan Proposal dan Review Dana</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Dicetak Oleh:</strong> {{ $printedBy ?? '-' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor</th>
                <th>Judul</th>
                <th>ORMAWA</th>
                <th>Program</th>
                <th>Dana Diajukan</th>
                <th>Dana Disetujui</th>
                <th>Status</th>
                <th>Revisi</th>
                <th>Reviewer</th>
                <th>Role</th>
                <th>Catatan</th>
                <th>Diajukan</th>
                <th>Review</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row['No'] }}</td>
                    <td>{{ $row['Nomor Pengajuan'] }}</td>
                    <td>{{ $row['Judul Proposal'] }}</td>
                    <td>{{ $row['ORMAWA'] }}</td>
                    <td>{{ $row['Program Kerja'] }}</td>
                    <td class="right">Rp {{ number_format((float) $row['Dana Diajukan'], 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format((float) $row['Dana Disetujui'], 0, ',', '.') }}</td>
                    <td>{{ $row['Status'] }}</td>
                    <td>{{ $row['Revisi Ke'] }}</td>
                    <td>{{ $row['Reviewer'] }}</td>
                    <td>{{ $row['Role Reviewer'] }}</td>
                    <td>{{ $row['Catatan Reviewer'] }}</td>
                    <td>{{ $row['Tanggal Diajukan'] }}</td>
                    <td>{{ $row['Tanggal Review'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" style="text-align: center;">Tidak ada data proposal.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr><td>Total Proposal</td><td class="right">{{ $summary['total_proposal'] }}</td></tr>
        <tr><td>Total Dana Diajukan</td><td class="right">Rp {{ number_format((float) $summary['total_dana_diajukan'], 0, ',', '.') }}</td></tr>
        <tr><td>Total Dana Disetujui</td><td class="right">Rp {{ number_format((float) $summary['total_dana_disetujui'], 0, ',', '.') }}</td></tr>
        <tr><td>Jumlah Disetujui</td><td class="right">{{ $summary['jumlah_disetujui'] }}</td></tr>
        <tr><td>Jumlah Ditolak</td><td class="right">{{ $summary['jumlah_ditolak'] }}</td></tr>
        <tr><td>Jumlah Revisi</td><td class="right">{{ $summary['jumlah_revisi'] }}</td></tr>
    </table>
</body>
</html>
