<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validasi Jurnal PKL</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f8fafc; color: #111827; }
        main { max-width: 640px; margin: 40px auto; background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 1px 4px rgb(0 0 0 / 0.1); }
        label { display: block; margin-top: 16px; font-weight: 600; }
        select, textarea { width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; }
        button { margin-top: 20px; padding: 12px 20px; border: 0; border-radius: 8px; background: #d97706; color: #fff; font-weight: 600; cursor: pointer; }
        .success { background: #ecfdf5; border: 1px solid #6ee7b7; padding: 12px; border-radius: 8px; }
        .error { color: #b91c1c; font-size: 0.9rem; }
    </style>
</head>
<body>
<main>
    <h1>Validasi Jurnal PKL</h1>

    @if (session('berhasil'))
        <p class="success">{{ session('berhasil') }}</p>
    @endif

    <p><strong>Siswa:</strong> {{ $journal->placement->student->name }}</p>
    <p><strong>Industri:</strong> {{ $journal->placement->industry->name }}</p>
    <p><strong>Tanggal:</strong> {{ $journal->journal_date->format('d/m/Y') }}</p>
    <p><strong>Kegiatan:</strong></p>
    <p>{{ $journal->activities }}</p>
    <p><strong>Status saat ini:</strong> {{ ['menunggu' => 'Menunggu Validasi', 'divalidasi' => 'Telah Divalidasi', 'ditolak' => 'Ditolak / Perlu Perbaikan'][$journal->industry_validation_status] ?? $journal->industry_validation_status }}</p>

    @if ($journal->industry_notes)
        <p><strong>Catatan Industri:</strong></p>
        <p>{{ $journal->industry_notes }}</p>
    @endif

    @if ($journal->industry_validation_status === 'menunggu')
        <form method="POST">
            @csrf
            <label for="status">Keputusan Validasi</label>
            <select id="status" name="status" required>
                <option value="divalidasi" {{ old('status') === 'divalidasi' ? 'selected' : '' }}>Validasi / Setuju</option>
                <option value="ditolak" {{ old('status') === 'ditolak' ? 'selected' : '' }}>Tolak / Perlu Perbaikan</option>
            </select>
            @error('status')<p class="error">{{ $message }}</p>@enderror

            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" rows="4">{{ old('notes') }}</textarea>
            @error('notes')<p class="error">{{ $message }}</p>@enderror

            <button type="submit">Kirim Validasi</button>
        </form>
    @endif
</main>
</body>
</html>
