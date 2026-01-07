<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar a {
            color: #ffffff;
            padding: 15px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            margin-left: 260px;
            padding: 20px;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4 class="text-white text-center mb-4">ADMIN PANEL</h4>

        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('produk.index') }}">📦 Kelola Produk</a>
        <a href="{{ route('transaksi.index') }}">💸 Transaksi</a>
        <a href="{{ route('pengguna.index') }}">👤 Data Pengguna</a>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           🚪 Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3>Selamat datang, Admin!</h3>
                <p class="text-muted">Ini adalah halaman tambah produk.</p>
            </div>
        </div>
        <br>
        <form action="{{ route('produk.update', $produk->produk_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Produk</label>
    <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}">
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}">
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $produk->deskripsi }}</textarea>
    </div>

    {{-- <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" width="100">
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control">
        <br>
        
    </div> --}}

    <label>Gambar</label>
<div class="mb-3">
    @php
        $gambars = json_decode($produk->gambar, true) ?? [];
    @endphp

    @foreach ($gambars as $g)
        <img src="{{ asset('storage/' . $g) }}" 
             alt="{{ $produk->nama_produk }}" 
             width="100" 
             class="me-2 mb-2">
    @endforeach
</div>

<div class="mb-3">
    <label>Gambar Baru (opsional, bisa lebih dari 1)</label>
    <input type="file" name="gambar[]" multiple class="form-control">
</div>

    <button class="btn btn-primary mt-3">Update</button>
</form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
