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
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#cara">Cara Bermain</a></li>
          <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="#memesan">Cara Memesan</a></li>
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

<!-- Hero Section -->
  <section class="hero text-center mt-5">
    <div class="container">
      <h1 class="fw-bold text-warning display-5">Kenali Budaya Sunda Lewat Boardgame Sareupna</h1>
      <p class="lead text-secondary mt-3 mb-4">Permainan edukatif yang mengajak kamu mengenal budaya Sunda dengan cara yang menyenangkan dan interaktif!</p>
      <a href="#beli" class="btn btn-amber btn-lg px-5">Beli Sekarang</a>
    </div>
  </section>

  <!-- Tentang -->
  <section id="tentang" class="py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0 d-flex justify-content-center">
           <img src="{{ asset('storage/' . (json_decode($produk->first()->gambar)[0] ?? 'images/placeholder.png')) }}" class="img-fluid rounded shadow" alt="Boardgame Sareupna" width="300px">
        </div>
        <div class="col-md-6">
          <h2 class="fw-bold text-warning mb-3">Apa itu Sareupna?</h2>
          <p>Sareupna adalah boardgame yang dibuat oleh Muhammad Arya Wiguna, mahasiswa Telkom University, sebagai Tugas Akhir Program Studi S1 Desain Komunikasi Visual. Proyek ini melibatkan berbagai narasumber sebagai acuan dan pendukung dalam proses perancangan boardgame. Sebagai pembuat, saya mengucapkan terima kasih yang sebesar-besarnya kepada seluruh pihak yang telah membantu dan berkontribusi dalam pembuatan boardgame ini. </p>
          <p>Boardgame ini dibuat untuk mengenalkan tradisi, bahasa, dan kearifan lokal Sunda melalui permainan seru dan interaktif.Cocok dimainkan oleh keluarga, pelajar, maupun komunitas yang ingin belajar sambil bermain!</p>
          <br>
          <a href="{{ route('produk.detail') }}" class="btn btn-warning">Selengkapnya</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Cara Bermain -->
  <section id="cara" class="py-5 bg-light text-center">
    <div class="container">
      <h2 class="fw-bold text-warning mb-4">Cara Bermain</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">1. Siapkan Papan dan Kartu</h5>
              <p>Pasang papan dan komponen yang diperlukan dari box</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">2. Giliran Bermain</h5>
              <p>Pemain bergantian untuk menjalankan permainan sesuai dengan arah jarum jam.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">3. Bergerak dengan dadu</h5>
              <p>Pemain yang sedang berjalan melempar dadu untuk bergerak secara bertikal ataupun horizontal unutk mengeksplor peta dan membuka area peta baru melalui pintu.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">4. Ambil Koin dan kartu</h5>
              <p>Saat menginjak kotak koin, ambil koin lalu tukarkan langsung dengan kartu tanda tanya (kartu bagus/jelek).</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">5. Hadapi Rintangan!</h5>
              <p>Rintangan akan muncul silih berganti saat melakukan permainan yaitu hantu. Hantu akan muncul dari kartu, bergerak dengan dadu khusus dan mengejar pemain yang berada di peta yang sama dengan hantu.</p>
            </div>
          </div>
        </div>
                <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">6. Capai Kemenangan!</h5>
              <p>Kumpulkan 3 sesajen dan pergi ke Portal Finish untuk memenangkan permainan.</p>
            </div>
          </div>
      </div>
    </div>
  </section>

  <!-- Galeri -->
  <section id="galeri" class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold text-warning mb-4">Galeri Permainan</h2>

        <div class="row g-4">

            @foreach ($produk as $p)
                @php
                    $images = json_decode($p->gambar, true) ?? [];
                @endphp

                @foreach ($images as $img)
                    <div class="col-md-4">
                        <img src="{{ asset('storage/' . $img) }}"
                             class="img-fluid rounded shadow"
                             alt="{{ $p->nama_produk }}" width="300px" height="fill">
                    </div>
                @endforeach
            @endforeach

        </div>
    </div>
</section>

  <!-- Cara Memesan -->
  <section id="memesan" class="py-5 bg-light">
    <div class="container text-center">
      <h2 class="fw-bold text-warning mb-4">Cara Memesan</h2>
      <div class="row g-4">
       <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">1. Login</h5>
              <p>Login untuk mengakses akun dan melihat detail produk, jika belum memiliki akun silakan daftar terlebih dahulu. Untuk Login silakan klik tombol "Beli Sekarang" yang ada di bagian atas.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">2. Pergi ke Section Tentang apa itu Boardgame Sareupna</h5>
              <p>Tekan tombol Tentang yang ada dibagian atas untuk melihat section produk dan tekan tombol Selengkapnya untuk melihat detail produk.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">3. Tambahkan ke Keranjang</h5>
              <p>Setelah masuk ke halaman detail produk, klik tombol "Tambah ke Keranjang" untuk menambahkan produk yang ingin dibeli.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">4. Checkout</h5>
              <p>Setelah menambahkan produk ke keranjang, klik tombol "Checkout" untuk melanjutkan proses pembelian.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
              <h5 class="fw-semibold">5. Bayar</h5>
              <p>Setelah masuk ke halaman checkout, klik tombol "Bayar" untuk menampilkan pop-up midtrans dan menyelesaikan pembelian.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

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