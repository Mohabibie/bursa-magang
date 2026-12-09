<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2, p { margin: 0 0 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Rekap Pelamar</h2>
    <p><strong>Lowongan:</strong> {{ $vacancy->judul }}</p>
    <p><strong>Perusahaan:</strong> {{ $vacancy->company->nama_perusahaan }}</p>
    <p><strong>Dicetak:</strong> {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Tanggal Lamar</th><th>Status</th></tr>
        </thead>
        <tbody>
        @forelse ($applications as $i => $a)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $a->user->name }}</td>
                <td>{{ $a->user->email }}</td>
                <td>{{ $a->created_at->format('d-m-Y') }}</td>
                <td>{{ $a->status }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada pelamar.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>