<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #f4f7fb;
        }

        .page-header{
            background: linear-gradient(135deg,#021b45,#0d6efd);
            color: white;
            padding: 30px;
            border-radius: 20px;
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

        .btn{
            border-radius: 12px;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="page-header shadow">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h2 class="fw-bold mb-2">
                    <i class="bi bi-pencil-square"></i>
                    Edit Kategori
                </h2>

                <p class="mb-0">
                    Perbarui data kategori wisata Pantai Tanjung Karang.
                </p>

            </div>

            <div class="mt-3 mt-md-0">

                <a href="{{ route('kategori.index') }}"
                   class="btn btn-light">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">
                        Form Edit Kategori
                    </h4>

                    <!-- ERROR VALIDASI -->
                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <strong>Terjadi kesalahan:</strong>

                            <ul class="mb-0 mt-2">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <!-- FORM -->
                    <form action="{{ route('kategori.update', $kategori->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Nama Kategori
                            </label>

                            <input
                                type="text"
                                name="nama_kategori"
                                class="form-control"
                                value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                                placeholder="Masukkan nama kategori"
                                required
                            >

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('kategori.index') }}"
                               class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>
                                Kembali

                            </a>

                            <button type="submit"
                                    class="btn btn-warning text-dark fw-semibold">

                                <i class="bi bi-check-circle"></i>
                                Update Kategori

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
