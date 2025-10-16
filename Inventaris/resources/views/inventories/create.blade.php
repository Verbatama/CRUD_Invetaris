<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1>Tambah Barang Inventaris</h1>
    <form action="{{ route('inventories.store') }}" method="POST">
        @csrf
        @foreach(['kode_barang', 'nama_barang', 'jumlah', 'lokasi', 'kondisi', 'tanggal_masuk'] as $field)
            <div class="mb-3">
                <label class="form-label">{{ ucfirst(str_replace('_', ' ', $field)) }}</label>
                <input type="{{ $field == 'tanggal_masuk' ? 'date' : 'text' }}" name="{{ $field }}" class="form-control">
            </div>
        @endforeach
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('inventories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
