<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantai Tanjung Karang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        html{
            scroll-behavior: smooth;
        }

        body{
            background: #f5f7fa;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar{
            background: rgba(2,27,69,0.95);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .navbar-brand,
        .nav-link{
            color: white !important;
        }

        .nav-link:hover{
            color: #7fd3ff !important;
        }

        /* HERO */
        /* HERO */
        .hero{
            height: 500px;
            background-image:
            linear-gradient(
                rgba(2,27,69,0.55),
                rgba(2,27,69,0.55)
            ),
            url('{{ asset("images/pantai.png") }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;

            border-radius: 0 0 30px 30px;
        }

        .hero h1{
            font-size: 60px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero p{
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto;
        }

        .hero-btn{
            border-radius: 50px;
            padding: 14px 35px;
            font-weight: 600;
            margin-top: 20px;
        }

        /* SEARCH */
        .search-box{
            margin-top: -60px;
            position: relative;
            z-index: 100;
        }

        .search-card{
            border: none;
            border-radius: 20px;
            padding: 30px;
        }

        .search-card input{
            height: 55px;
            border-radius: 15px;
        }

        .search-card button{
            height: 55px;
            border-radius: 15px;
        }

        /* SECTION TITLE */
        .section-title{
            font-weight: 700;
            color: #021b45;
        }

        /* KATEGORI */
        .kategori-card{
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            overflow: hidden;
        }

        .kategori-card:hover{
            transform: translateY(-8px);
        }

        .icon-circle{
            width: 75px;
            height: 75px;
            border-radius: 50%;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            font-size:32px;
        }

        /* SOCIAL MEDIA */
        .social-icon{
            width: 45px;
            height: 45px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 22px;
            text-decoration: none;
            transition: 0.3s ease;
            background: white;
        }

        .social-icon:hover{
            transform: translateY(-5px);
        }

        /* Facebook */
        .social-icon.facebook{
            color: #1877F2;
        }

        .social-icon.facebook:hover{
            background: #1877F2;
            color: white;
        }

        /* Instagram */
        .social-icon.instagram{
            color: #E1306C;
        }

        .social-icon.instagram:hover{
            background: #E1306C;
            color: white;
        }

        /* YouTube */
        .social-icon.youtube{
            color: #FF0000;
        }

        .social-icon.youtube:hover{
            background: #FF0000;
            color: white;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-water"></i>
            Pantai Tanjung Karang
        </a>

        <button class="navbar-toggler bg-light"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link active" href="/">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#kategori">
                        Kategori
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#tempat">
                        Tempat Wisata
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#keunggulan">
                        Tentang
                    </a>
                </li>

                @guest

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('login') }}">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Login

                    </a>
                </li>

                @else

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       data-bs-toggle="dropdown">

                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item"
                               href="/admin">

                                Dashboard Admin

                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>

                            <a class="dropdown-item"
                               href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">

                                Logout

                            </a>

                        </li>

                    </ul>

                    <form id="logout-form"
                          action="{{ route('logout') }}"
                          method="POST"
                          class="d-none">

                        @csrf

                    </form>

                </li>

                @endguest

            </ul>

        </div>

    </div>

</nav>

<!-- HERO -->
<section class="hero">

    <div class="container">

        <h1>Pantai Tanjung Karang</h1>

        <p class="mt-3">
            Nikmati keindahan alam, kuliner,
            penginapan, dan berbagai aktivitas
            wisata terbaik.
        </p>

        <a href="#tempat"
           class="btn btn-primary hero-btn mt-3">

            <i class="bi bi-compass"></i>
            Jelajahi Sekarang

        </a>

    </div>

</section>

<!-- SEARCH -->
<div class="container search-box">

    <div class="card shadow-lg search-card">

        <div class="row align-items-center">

            <div class="col-md-9">

                <input type="text"
                       class="form-control form-control-lg"
                       placeholder="Cari wisata, kuliner, penginapan...">

            </div>

            <div class="col-md-3">

                <button class="btn btn-primary btn-lg w-100">

                    <i class="bi bi-search"></i>
                    Cari

                </button>

            </div>

        </div>

    </div>

</div>

<!-- KATEGORI -->
<div class="container mt-5" id="kategori">

    <h2 class="text-center section-title mb-5">

        Kategori Wisata

    </h2>

    <div class="row">

        @foreach($kategori as $item)

        <div class="col-md-4 mb-4">

            <div class="card kategori-card shadow p-4 h-100">

                <div class="d-flex align-items-center">

                    <div class="icon-circle bg-primary me-3">

                        <i class="bi bi-grid"></i>

                    </div>

                    <div>

                        <h4 class="fw-bold">

                            {{ $item->nama_kategori }}

                        </h4>

                        <p class="text-muted mb-2">

                            Jelajahi berbagai destinasi
                            dalam kategori ini.

                        </p>

                        <a href="/kategori/{{ $item->id }}"
                           class="text-decoration-none fw-semibold">

                            Lihat Kategori →

                        </a>

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- TEMPAT WISATA -->
<div class="container mt-5" id="tempat">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

        <h2 class="fw-bold mb-2 mb-md-0">
            <i class="bi bi-stars text-primary"></i>
            Rekomendasi Tempat
        </h2>

        <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill">
            Destinasi Terbaik
        </span>

    </div>

    <div class="row">

        @foreach($tempat->take(3) as $item)

        <div class="col-md-4 mb-4">

            <div class="card shadow-sm border-0 h-100 overflow-hidden"
                 style="border-radius:20px; transition:0.3s;"
                 onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 30px rgba(0,0,0,0.15)'"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow=''">

                @if($item->gambar)

                    <img src="{{ asset('images/' . $item->gambar) }}"
                         class="card-img-top"
                         alt="{{ $item->nama_tempat }}"
                         style="height:250px; width:100%; object-fit:cover;">

                @else

                    <img src="{{ asset('images/pantai.png') }}"
                         class="card-img-top"
                         alt="Pantai Tanjung Karang"
                         style="height:250px; width:100%; object-fit:cover;">

                @endif

                <div class="card-body d-flex flex-column p-4">

                    <span class="badge bg-primary mb-3 align-self-start rounded-pill">
                        {{ $item->kategori->nama_kategori }}
                    </span>

                    <h5 class="fw-bold mb-3" style="min-height:55px;">
                        {{ $item->nama_tempat }}
                    </h5>

                    <p class="text-muted flex-grow-1">
                        {{ Str::limit($item->deskripsi, 100) }}
                    </p>

                    <a href="/detail/{{ $item->id }}"
                       class="btn btn-primary rounded-pill mt-3">

                        <i class="bi bi-arrow-right-circle me-1"></i>
                        Lihat Detail

                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- STATISTIK -->
<div class="container mt-5">

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="card shadow border-0 text-center p-4">

                <div class="mb-3">

                    <i class="bi bi-tags-fill text-primary"
                       style="font-size:50px;"></i>

                </div>

                <h5>Total Kategori</h5>

                <h1 class="fw-bold text-primary">
                    {{ $kategori->count() }}
                </h1>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card shadow border-0 text-center p-4">

                <div class="mb-3">

                    <i class="bi bi-geo-alt-fill text-success"
                       style="font-size:50px;"></i>

                </div>

                <h5>Total Tempat Wisata</h5>

                <h1 class="fw-bold text-success">
                    {{ $tempat->count() }}
                </h1>

            </div>

        </div>

    </div>

</div>

<!-- KEUNGGULAN -->
<div class="container mt-5 mb-5" id="keunggulan">

    <h2 class="text-center section-title mb-5">

        Mengapa Memilih Pantai Tanjung Karang?

    </h2>

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 p-4 text-center h-100">

                <i class="bi bi-water text-primary mb-3"
                   style="font-size:50px;"></i>

                <h5 class="fw-bold">
                    Panorama Indah
                </h5>

                <p class="text-muted">

                    Menyuguhkan keindahan laut,
                    pasir putih, dan suasana yang menenangkan.

                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 p-4 text-center h-100">

                <i class="bi bi-emoji-smile-fill text-warning mb-3"
                   style="font-size:50px;"></i>

                <h5 class="fw-bold">
                    Ramah Keluarga
                </h5>

                <p class="text-muted">

                    Cocok sebagai destinasi wisata
                    bersama keluarga maupun teman.

                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 p-4 text-center h-100">

                <i class="bi bi-stars text-success mb-3"
                   style="font-size:50px;"></i>

                <h5 class="fw-bold">
                    Banyak Aktivitas
                </h5>

                <p class="text-muted">

                    Tersedia berbagai pilihan wisata,
                    kuliner, penginapan, dan aktivitas laut.

                </p>

            </div>

        </div>

    </div>

</div>

<!-- FOOTER -->
<footer class="footer">

    <div class="container">

        <div class="row text-start">

            <div class="col-md-4 mb-4">

                <h4 class="fw-bold">

                    Pantai Tanjung Karang

                </h4>

                <p>

                    Destinasi wisata pantai yang dikelola langsung oleh Dinas Pariwisata, Kebudayaan dan Ekonomi Kreatif Kab. Donggala

                </p>

            </div>

            <div class="col-md-4 mb-4">

                <h5 class="fw-bold">

                    Kontak

                </h5>

                <p>
                    <i class="bi bi-geo-alt-fill"></i>
                    Donggala, Sulawesi Tengah
                </p>

                <p>
                    <i class="bi bi-telephone-fill"></i>
                    +62 853 4047 7132
                </p>

              </div>

              <div class="col-md-4 mb-4">

                  <h5 class="fw-bold mb-3">
                      Ikuti Kami
                  </h5>

                  <a href="#"
                     class="social-icon facebook me-2"
                     title="Facebook">

                      <i class="bi bi-facebook"></i>

                  </a>

                  <a href="#"
                     class="social-icon instagram me-2"
                     title="Instagram">

                      <i class="bi bi-instagram"></i>

                  </a>

                  <a href="#"
                     class="social-icon youtube"
                     title="YouTube">

                      <i class="bi bi-youtube"></i>

                  </a>

              </div>

        </div>

        <hr class="bg-light">

        <div class="text-center">

            © 2026 DISPARBUDKRAF

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
