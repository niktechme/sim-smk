<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi Pembayaran</title>
    <style>
        body { font-family: sans-serif; margin: 40px; color: #111; }
        .kop { text-align: center; border-bottom: 3px double #111; padding-bottom: 12px; margin-bottom: 24px; }
        .kop p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td { padding: 6px 0; vertical-align: top; }
        td.label { width: 220px; color: #444; }
        .total { font-size: 1.25rem; font-weight: bold; }
        .actions { margin-bottom: 24px; }
        @media print { .actions { display: none; } body { margin: 20px; } }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()">Cetak Kuitansi</button>
    </div>

    <div class="kop">
        @foreach (explode("\n", (string) ($payment->school?->kop_surat ?? $payment->school?->name ?? 'Sekolah')) as $line)
            <p>{{ $line }}</p>
        @endforeach
    </div>

    <h1>Kuitansi Pembayaran</h1>

    <table>
        <tr><td class="label">Nomor Referensi</td><td>{{ $payment->reference ?? '-' }}</td></tr>
        <tr><td class="label">Tanggal Pembayaran</td><td>{{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}</td></tr>
        <tr><td class="label">Nama Siswa</td><td>{{ $payment->bill->student->name }}</td></tr>
        <tr><td class="label">NISN</td><td>{{ $payment->bill->student->nisn ?? '-' }}</td></tr>
        <tr><td class="label">Tagihan</td><td>{{ $payment->bill->description }}</td></tr>
        <tr><td class="label">Metode Pembayaran</td><td>{{ $payment->method ?? '-' }}</td></tr>
        <tr><td class="label">Jumlah Dibayar</td><td class="total">Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Sisa Tagihan</td><td>Rp{{ number_format((float) $payment->bill->remaining_amount, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Status Tagihan</td><td>{{ $payment->bill->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}</td></tr>
    </table>

    @if ($payment->notes)
        <p>Catatan: {{ $payment->notes }}</p>
    @endif

    <p style="margin-top: 40px;">Terima kasih atas pembayarannya.</p>
</body>
</html>
