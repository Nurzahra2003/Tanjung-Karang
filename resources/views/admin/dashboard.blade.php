<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #f4f7fb;
        }

        /* SIDEBAR */
        .sidebar{
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg,#021b45,#0d6efd);
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .sidebar h3{
            font-weight: bold;
            margin-bottom: 5px;
        }

        .sidebar .admin-name{
            color: rgba(255,255,255,0.8);
            margin-bottom: 40px;
            font-size: 14px;
        }

        .sidebar a{
            display: block;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover{
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .sidebar a.active{
            background: white;
            color: #021b45;
            font-weight: bold;
        }

        .sidebar i{
            margin-right: 10px;
        }

        /* CONTENT */
        .content{
            margin-left: 260px;
            padding: 40px;
        }

        .welcome-box{
            background: linear-gradient(135deg,#021b45,#0d6efd);
            color: white;
            padding: 30px;
            border-radius: 25px;
            margin-bottom: 30px;
        }

        .card-box{
            border: none;
            border-radius: 20px;
            padding: 30px;
            transition: 0.3s;
        }

        .card-box:hover{
            transform: translateY(-5px);
        }

        .icon-stat{
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }

        .quick-card{
            border: none;
            border-radius: 20px;
        }

    </style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h3>
        <i class="bi bi-water"></i>
        Pantai Wisata
    </h3>

    <div class="admin-name">
        Login sebagai:
        <strong>{{ Auth::user()->name }}</strong>
    </div>

    <a href="/admin"
       class="{{ request()->is('admin') ? 'active' : '' }}">

        <i class="bi bi-speedometer2"></i>
        Dashboard

    </a>

    <a href="/admin/kategori"
       class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">

        <i class="bi bi-tags-fill"></i>
        Kelola Kategori

    </a>

    <a href="/admin/tempat"
       class="{{ request()->is('admin/tempat*') ? 'active' : '' }}">

        <i class="bi bi-geo-alt-fill"></i>
        Kelola Tempat

    </a>

    <a href="/">

        <i class="bi bi-globe"></i>
        Kembali ke Website

    </a>

</div>

<!-- CONTENT -->
<div class="content">

    <!-- WELCOME -->
    <div class="welcome-box shadow">

        <h2 class="fw-bold">
            Selamat Datang, {{ Auth::user()->name }} 👋
        </h2>

        <p class="mb-2">
            Kelola informasi wisata Pantai Tanjung Karang dengan mudah melalui dashboard admin.
        </p>

        <small>
            {{ date('d F Y') }}
        </small>

    </div>

    <!-- STATISTIK -->
    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="card shadow card-box">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Total Kategori
                        </h6>

                        <h1 class="fw-bold text-primary">
                            {{ $totalKategori }}
                        </h1>

                    </div>

                    <div class="icon-stat bg-primary">

                        <i class="bi bi-tags-fill"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card shadow card-box">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Total Tempat Wisata
                        </h6>

                        <h1 class="fw-bold text-success">
                            {{ $totalTempat }}
                        </h1>

                    </div>

                    <div class="icon-stat bg-success">

                        <i class="bi bi-geo-alt-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- AKSI CEPAT -->
    <div class="card shadow quick-card">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">
                <i class="bi bi-lightning-charge-fill text-warning"></i>
                Aksi Cepat
            </h4>

            <div class="d-flex flex-wrap gap-3">

                <a href="{{ route('kategori.create') }}"
                   class="btn btn-primary">

                    <i class="bi bi-plus-circle"></i>
                    Tambah Kategori

                </a>

                <a href="{{ route('tempat.create') }}"
                   class="btn btn-success">

                    <i class="bi bi-plus-circle"></i>
                    Tambah Tempat

                </a>

                <a href="/"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-house"></i>
                    Lihat Website

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
