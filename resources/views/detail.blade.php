<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tempat->nama_tempat }} - Pantai Tanjung Karang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #f5f7fa;
        }

        .hero-image{
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 25px;
        }

        .detail-card{
            border: none;
            border-radius: 25px;
            overflow: hidden;
        }

        .badge-kategori{
            background: linear-gradient(135deg,#0d6efd,#0b5ed7);
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 14px;
        }

        .tempat-title{
            color: #021b45;
            font-weight: 700;
        }

        .deskripsi{
            color: #555;
            line-height: 2;
            text-align: justify;
            font-size: 17px;
        }

        .info-box{
            background: #f8fbff;
            border-radius: 15px;
            padding: 20px;
            border-left: 5px solid #0d6efd;
        }

        .btn-kembali{
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-kembali:hover{
            transform: translateY(-3px);
        }

        .footer{
            background: #021b45;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
        }

        @media(max-width:768px){

            .hero-image{
                height: 280px;
            }

            .tempat-title{
                font-size: 28px;
            }

        }

    </style>

</head>
<body>

<div class="container py-5">

    <!-- Tombol Kembali -->
    <div class="mb-4">

        <a href="/"
           class="btn btn-outline-primary btn-kembali">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Beranda

        </a>

    </div>

    <!-- Card Detail -->
    <div class="card detail-card shadow-lg">

        <!-- Gambar -->
        @if($tempat->gambar)

            <img src="{{ asset('images/' . $tempat->gambar) }}"
                 class="hero-image"
                 alt="{{ $tempat->nama_tempat }}">

        @else

            <img src="https://via.placeholder.com/1200x500?text=Pantai+Tanjung+Karang"
                 class="hero-image">

        @endif

        <div class="card-body p-5">

            <!-- Kategori -->
            <span class="badge badge-kategori mb-3">

                <i class="bi bi-tag-fill"></i>
                {{ $tempat->kategori->nama_kategori }}

            </span>

            <!-- Nama Tempat -->
            <h1 class="tempat-title mb-4">
                {{ $tempat->nama_tempat }}
            </h1>

            <!-- Informasi -->
            <div class="info-box mb-4">

                <h5 class="fw-bold mb-2">
                    <i class="bi bi-info-circle-fill text-primary"></i>
                    Informasi Destinasi
                </h5>

                <p class="mb-0 text-muted">
                    Jelajahi keindahan dan pengalaman terbaik yang ditawarkan destinasi wisata ini di kawasan Pantai Tanjung Karang.
                </p>

            </div>

            <!-- Deskripsi -->
            <h4 class="fw-bold mb-3">
                Deskripsi
            </h4>

            <p class="deskripsi">
                {{ $tempat->deskripsi }}
            </p>

            <!-- Tombol -->
            <div class="mt-5">

                <a href="/"
                   class="btn btn-primary btn-kembali me-2">

                    <i class="bi bi-house-fill"></i>
                    Beranda

                </a>

                <a href="/kategori/{{ $tempat->kategori->id }}"
                   class="btn btn-outline-primary btn-kembali">

                    <i class="bi bi-grid-fill"></i>
                    Lihat Kategori

                </a>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->
<div class="footer">

    © 2026 Pantai Tanjung Karang | Sistem Informasi Wisata

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
