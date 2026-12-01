<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kategori Produk</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Segoe UI, Arial, sans-serif; background: #f3f4f6; margin: 0; padding: 40px; color: #1f2937; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; padding: 28px 32px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        h1 { font-size: 20px; margin: 0 0 20px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
        input, textarea { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; margin-bottom: 16px; }
        textarea { resize: vertical; min-height: 70px; }
        button { background: #4f46e5; color: #fff; border: 0; padding: 11px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        button:hover { background: #4338ca; }
        .alert { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 12px 14px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .error { color: #dc2626; font-size: 13px; margin: -12px 0 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 28px; font-size: 14px; }
        th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-size: 13px; }
        .muted { color: #6b7280; font-size: 13px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Form Kategori Produk</h1>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            <label for="nama">Nama Kategori</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Elektronik">
            @error('nama') <div class="error">{{ $message }}</div> @enderror

            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi singkat (opsional)">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

            <button type="submit">Simpan</button>
        </form>

        <table>
            <thead>
                <tr><th>#</th><th>Nama</th><th>Deskripsi</th></tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $k)
                    <tr>
                        <td>{{ $k->id }}</td>
                        <td>{{ $k->nama }}</td>
                        <td>{{ $k->deskripsi }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">Belum ada data kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
