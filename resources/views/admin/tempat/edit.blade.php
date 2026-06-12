<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tempat Wisata</title>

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

        .form-control,
        .form-select{
            border-radius: 12px;
        }

        .btn{
            border-radius: 12px;
        }

        .preview-img{
            width: 200px;
            height: 130px;
            object-fit: cover;
            border-radius: 15px;
            border: 3px solid #dee2e6;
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
                    Edit Tempat Wisata
                </h2>

                <p class="mb-0">
                    Perbarui informasi tempat wisata Pantai Tanjung Karang.
                </p>

            </div>

            <div>

                <a href="{{ route('tempat.index') }}"
                   class="btn btn-light">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

    <!-- CARD -->
    <div class="card shadow">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-4">
                Form Edit Tempat Wisata
            </h4>

            <!-- ERROR VALIDASI -->
            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('tempat.update',$tempat->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Nama Tempat -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Nama Tempat
                    </label>

                    <input type="text"
                           name="nama_tempat"
                           class="form-control"
                           value="{{ old('nama_tempat', $tempat->nama_tempat) }}"
                           required>

                </div>

                <!-- Kategori -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <select name="kategori_id"
                            class="form-select"
                            required>

                        @foreach($kategori as $item)

                            <option value="{{ $item->id }}"
                                {{ $tempat->kategori_id == $item->id ? 'selected' : '' }}>

                                {{ $item->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Deskripsi -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi"
                              rows="5"
                              class="form-control"
                              required>{{ old('deskripsi', $tempat->deskripsi) }}</textarea>

                </div>

                <!-- Gambar Lama -->
                @if($tempat->gambar)

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Gambar Saat Ini
                    </label>

                    <br>

                    <img src="{{ asset('images/'.$tempat->gambar) }}"
                         class="preview-img">

                </div>

                @endif

                <!-- Upload Gambar Baru -->
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Ganti Gambar (Opsional)
                    </label>

                    <input type="file"
                           name="gambar"
                           class="form-control">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between">

                    <a href="{{ route('tempat.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>
                        Kembali

                    </a>

                    <button type="submit"
                            class="btn btn-warning fw-semibold">

                        <i class="bi bi-check-circle"></i>
                        Update Tempat

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
