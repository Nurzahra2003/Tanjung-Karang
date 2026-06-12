<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kategori->nama_kategori }} - Pantai Tanjung Karang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #f5f7fa;
        }

        .header-kategori{
            background: linear-gradient(135deg,#021b45,#0d6efd);
            color: white;
            padding: 40px;
            border-radius: 25px;
            margin-bottom: 40px;
        }

        .tempat-card{
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
        }

        .tempat-card:hover{
            transform: translateY(-8px);
        }

        .tempat-card img{
            height: 230px;
            object-fit: cover;
        }

        .badge-kategori{
            background: linear-gradient(135deg,#0d6efd,#0b5ed7);
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 13px;
        }

        .btn-detail{
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-kembali{
            border-radius: 10px;
            font-weight: 600;
        }

        .empty-box{
            background: white;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
        }

        .footer{
            background: #021b45;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
        }

    </style>

</head>
<body>

<div class="container py-5">

    <!-- HEADER -->
    <div class="header-kategori shadow">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h1 class="fw-bold mb-2">
                    <i class="bi bi-grid-fill"></i>
                    {{ $kategori->nama_kategori }}
                </h1>

                <p class="mb-0">
                    Temukan berbagai destinasi menarik dalam kategori ini.
                </p>

            </div>

            <div class="mt-3 mt-md-0">

                <span class="badge bg-light text-primary fs-6 p-3">

                    <i class="bi bi-geo-alt-fill"></i>
                    {{ $tempat->count() }} Destinasi

                </span>

            </div>

        </div>

    </div>

    <!-- DATA TEMPAT -->
    <div class="row">

        @forelse($tempat as $item)

        <div class="col-md-4 mb-4">

            <div class="card tempat-card shadow h-100">

                @if($item->gambar)

                    <img src="{{ asset('images/' . $item->gambar) }}"
                         class="card-img-top"
                         alt="{{ $item->nama_tempat }}">

                @else

                    <img src="https://via.placeholder.com/400x230?text=Pantai+Tanjung+Karang"
                         class="card-img-top">

                @endif

                <div class="card-body d-flex flex-column">

                    <span class="badge badge-kategori mb-3">

                        <i class="bi bi-tag-fill"></i>
                        {{ $kategori->nama_kategori }}

                    </span>

                    <h5 class="fw-bold">
                        {{ $item->nama_tempat }}
                    </h5>

                    <p class="text-muted flex-grow-1">
                        {{ Str::limit($item->deskripsi, 100) }}
                    </p>

                    <a href="/detail/{{ $item->id }}"
                       class="btn btn-primary btn-detail">

                        <i class="bi bi-eye-fill"></i>
                        Lihat Detail

                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="empty-box shadow">

                <i class="bi bi-folder-x display-1 text-secondary"></i>

                <h4 class="mt-4">
                    Belum Ada Destinasi
                </h4>

                <p class="text-muted">
                    Data tempat wisata pada kategori ini belum tersedia.
                </p>

            </div>

        </div>

        @endforelse

    </div>

    <!-- TOMBOL KEMBALI -->
    <div class="mt-4">

        <a href="/"
           class="btn btn-outline-primary btn-kembali">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Beranda

        </a>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">

    © 2026 Pantai Tanjung Karang | Sistem Informasi Wisata

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
