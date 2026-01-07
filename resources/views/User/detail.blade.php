<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sareupna Boardgame | Jelajahi Budaya Sunda dengan Seru!</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* body {
      scroll-behavior: smooth;
    }
    .hero {
      background: linear-gradient(to right, #fff7e6, #ffe8b3);
      padding: 120px 0;
    }
    .btn-amber {
      background-color: navy;
      color: white;
    }
    .btn-amber:hover {
      background-color: navy;
      color: white;
    }
    .deskripsi {
    text-align: justify;
    line-height: 1.75;        
    font-size: 16px;          
    letter-spacing: 0.2px;    
}

.deskripsi p {
    margin-bottom: 10px;
    text-indent: 25px;        
}

.deskripsi ul {
    margin-left: 20px;
    margin-bottom: 10px;
} */

    :root {
    --primary-dark: #1b1a17;
    --secondary-dark: #2a241e;
    --wood: #5c3a21;
    --gold: #c9a24d;
    --olive: #3f4a3c;
    --text-light: #eaeaea;
  }

  body {
    background-color: var(--primary-dark);
    color: var(--text-light);
    scroll-behavior: smooth;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  .navbar {
    background-color: var(--secondary-dark) !important;
  }

  .navbar .nav-link,
  .navbar-brand {
    color: var(--gold) !important;
  }

  .hero {
    background: linear-gradient(
      rgba(27,26,23,0.85),
      rgba(27,26,23,0.85)
    ),
    background-size: cover;
    background-position: center;
    padding: 140px 0;
  }

  .btn-amber {
    background-color: var(--wood);
    color: var(--text-light);
    border: none;
  }

  .btn-amber:hover {
    background-color: var(--gold);
    color: #000;
  }

  section {
    background-color: var(--primary-dark);
  }

  section.bg-light {
    background-color: var(--secondary-dark) !important;
  }

  h1, h2, h5 {
    color: var(--gold);
  }

  .card {
    background-color: #241f1a;
    color: var(--text-light);
  }

  footer {
    background-color: #0f0e0c !important;
    margin-top: auto;
  }
    
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="{{ route('user.home') }}">Sareupna</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="{{ route('user.home') }}">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('user.home') }}">Cara Bermain</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('user.home') }}">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('user.home') }}">Cara Memesan</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('transaksi.riwayat') }}">Riwayat Transaksi</a></li>
                <!-- Jika belum login -->
                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-warning ms-3">Beli Sekarang</a>
                    </li>
                @endguest

                <!-- Jika sudah login -->
                @auth
                    <li class="nav-item">
                        {{-- <a href="{{ route('checkout.index') }}" class="btn btn-success ms-3">Checkout</a> --}}
                        <a href="{{ route('cart.index') }}" class="btn btn-success ms-3">Keranjang</a>
                    </li>

                    <li class="nav-item dropdown ms-3">
                        <a class="nav-link dropdown-toggle fw-bold" href="#" role="button"
                           data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<!-- End Navbar -->
<div class="container mt-5 pt-5">
<div class="row">
<div class="col-md-6">
@foreach ($produk as $p)
@php
    $gambars = json_decode($p->gambar, true) ?? [];
@endphp

@if (count($gambars) > 0)
<div id="carouselProduk" class="carousel slide mb-4" data-bs-ride="carousel">
    <div class="carousel-inner">

        @foreach ($gambars as $index => $g)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                <img 
                    src="{{ asset('storage/' . $g) }}" 
                    class="d-block w-100 rounded"
                    alt="{{ $p->nama_produk }}"
                    style="object-fit: contain; height: 700px;"
                >
            </div>
        @endforeach

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduk" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselProduk" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
@endif
</div>


<div class="col-md-6">
<h2 class="fw-bold">{{ $p->nama_produk }}</h2>
<h4 class="text-warning mt-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</h4>


<div class="deskripsi">
    {!! nl2br(e($p->deskripsi)) !!}
</div>


<p><strong>Stok:</strong> {{ $p->stok }}</p>



<form action="{{ route('cart.add', $p->produk_id) }}" method="POST" class="d-inline">
    @csrf
    <input type="number" name="qty" value="1" min="1" class="form-control" style="width:80px; display:inline-block;">
    <button type="submit" class="btn btn-warning ms-2">Tambah ke Keranjang</button>
</form>


@endforeach
</div>
</div>
</div>
<br><br><br><br><br><br>
  <!-- CTA -->
  <section id="beli" class="py-5 text-center text-white" style="background: linear-gradient(90deg,#d97706,#b45309);">
    <div class="container">
      <h2 class="fw-bold mb-3">Yuk, Miliki Boardgame Sareupna Sekarang!</h2>
      <p class="mb-4 lead">Bawa keseruan dan edukasi budaya Sunda ke rumahmu.</p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-4 bg-dark text-center text-white">
    <p class="mb-1">© 2025 Sareupna Boardgame</p>
    <div>
      <a href="https://www.instagram.com/sareupnaboardgame.id/" class="text-white me-2">Instagram</a>|
      <a href="#" class="text-white ms-2">Email</a>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>