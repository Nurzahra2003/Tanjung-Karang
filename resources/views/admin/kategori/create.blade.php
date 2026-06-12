<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #f4f7fb;
        }

        .header-card{
            background: linear-gradient(135deg, #021b45, #0d6efd);
            color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 25px;
        }

        .card{
            border: none;
            border-radius: 20px;
        }

        .form-control{
            border-radius: 12px;
            padding: 12px;
        }

        .form-control:focus{
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,.15);
        }

        .btn{
            border-radius: 12px;
            padding: 10px 20px;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <!-- HEADER -->
            <div class="header-card shadow">

                <h2 class="fw-bold mb-2">
                    <i class="bi bi-plus-circle-fill"></i>
                    Tambah Kategori
                </h2>

                <p class="mb-0">
                    Tambahkan kategori wisata baru untuk dikelola pada website Pantai Tanjung Karang.
                </p>

            </div>

            <!-- FORM CARD -->
            <div class="card shadow">

                <div class="card-body p-4">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <strong>
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                Terjadi kesalahan:
                            </strong>

                            <ul class="mb-0 mt-2">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('kategori.store') }}" method="POST">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                <i class="bi bi-tags-fill text-primary"></i>
                                Nama Kategori

                            </label>

                            <input
                                type="text"
                                name="nama_kategori"
                                class="form-control"
                                placeholder="Contoh: Pantai, Penginapan, Kuliner"
                                value="{{ old('nama_kategori') }}"
                                required
                            >

                            <small class="text-muted">
                                Masukkan nama kategori wisata yang akan ditampilkan pada website.
                            </small>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('kategori.index') }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-arrow-left"></i>
                                Kembali

                            </a>

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-save"></i>
                                Simpan Kategori

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
