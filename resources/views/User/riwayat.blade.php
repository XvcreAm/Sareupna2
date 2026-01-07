<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sareupna Boardgame | Jelajahi Budaya Sunda dengan Seru!</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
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

  .btn-sareupna {
    background: linear-gradient(135deg, #d97706, #b45309); /* amber */
    color: #ffffff;
    border: none;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 12px;
    transition: all 0.25s ease;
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

<br><br><br>
<div class="container">

<h2>Riwayat Transaksi Saya</h2>

@forelse ($transaksi as $trx)
    <div class="card p-3 mb-3">
        <p><strong>ID:</strong> {{ $trx->transaksi_id }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($trx->total_harga) }}</p>
        <p><strong>Status:</strong> {{ $trx->status_pembayaran }}</p>
        <p><strong>Tanggal Transaksi:</strong> {{ $trx->tanggal_transaksi }}</p>
        <a href="{{ route('order.status', $trx->transaksi_id) }}" class="btn btn-sareupna">
            Lihat Detail
        </a>
    </div>
@empty
    <p>Tidak ada transaksi.</p>
@endforelse
<div class="mt-3">
    {{ $transaksi->links() }}
</div>
</div>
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