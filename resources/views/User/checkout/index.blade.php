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
        display: flex;
        flex-direction: column;
        min-height: 100vh;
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
    footer {
        margin-top: auto;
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

{{-- Content --}}
<div class="container mt-5 pt-5">

    <h2>Checkout</h2>

    <div class="card p-3 mt-3">
        <h5>Data Pembeli</h5>
        <p>Nama: {{ $user->name }}</p>
        <p>Email: {{ $user->email }}</p>
        <p>Alamat: {{ $user->alamat }}</p>
        <p>No HP: {{ $user->no_hp }}</p>
    </div>

    <div class="card mt-3 p-3">
        <h5>Ringkasan Belanja</h5>

        @foreach ($cart as $item)
            <div class="d-flex justify-content-between border-bottom py-2">
                <span>{{ $item['nama_produk'] }} (x{{ $item['qty'] }})</span>
                <span>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
            </div>
        @endforeach

        <h4 class="mt-3">Total: Rp {{ number_format($total, 0, ',', '.') }}</h4>

<form id="checkoutForm">
    @csrf
    <button type="submit" id="pay-button" class="btn btn-warning btn-lg">Bayar Sekarang</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <script type="text/javascript" 
    src="https://app.sandbox.midtrans.com/snap/snap.js" 
    data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
</script>

<script type="text/javascript">
    $('#checkoutForm').submit(function(e) {
        e.preventDefault(); // Mencegah form submit biasa (page reload)
        
        $('#pay-button').prop('disabled', true).text('Memproses...');

        $.ajax({
            url: "{{ route('checkout.process.midtrans') }}",
            method: 'POST',
            data: $(this).serialize(), // Mengambil semua data form
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.snap_token) {
                    // 1. Token Diterima, Langsung Panggil Pop-up
                    snap.pay(response.snap_token, {
                        onSuccess: function(result) {
                            alert("Pembayaran berhasil!");
                            window.location.href = "{{ url('/order/status') }}/" + result.order_id;
                        },
                        onPending: function(result) {
                            alert("Menunggu pembayaran!");
                            window.location.href = "{{ url('/order/status') }}/" + result.order_id;
                        },
                        onError: function(result) {
                            alert("Pembayaran gagal!");
                            $('#pay-button').prop('disabled', false).text('Bayar Sekarang');
                        },
                        onClose: function() {
                            alert('Anda menutup jendela pembayaran.');
                            $('#pay-button').prop('disabled', false).text('Bayar Sekarang');
                        }
                    });
                }
            },
            error: function(xhr) {
                alert('Gagal memproses transaksi: ' + (xhr.responseJSON.error || 'Terjadi kesalahan server.'));
                $('#pay-button').prop('disabled', false).text('Bayar Sekarang');
            }
        });
    });
</script>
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