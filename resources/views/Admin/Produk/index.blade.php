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
                <p class="text-muted">Ini adalah halaman kelola produk.</p>
            </div>
        </div>
<br><br>
        <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Gambar</th>
                        <th>Tanggal Ditambahkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produk as $p)
                    <tr>
                        <td>{{ $p->produk_id }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->deskripsi }}</td>
                        <td>Rp.{{ $p->harga }}</td>
                        <td>{{ $p->stok }}</td>
                        {{-- <td><img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}" width="70"></td> --}}
                        <td>
                            @php
                                $gambars = json_decode($p->gambar, true);
                            @endphp

                            @if($gambars)
                                @foreach($gambars as $g)
                                    <img src="{{ asset('storage/' . $g) }}" 
                                        alt="{{ $p->nama_produk }}" 
                                        width="70" 
                                        class="me-1 mb-1">
                                @endforeach
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ $p->tanggal_ditambahkan }}</td>
                        <td>
                            <a class="btn btn-warning btn-sm" href="{{ route('produk.edit', $p->produk_id) }}">Edit</a>

                            <form action="{{ route('produk.destroy', $p->produk_id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
    </div>

    

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
