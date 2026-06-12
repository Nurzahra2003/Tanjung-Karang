<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tempat Wisata</title>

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

        .table img{
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
        }

        .table tbody tr{
            transition: 0.3s;
        }

        .table tbody tr:hover{
            background: #f8fbff;
        }

        .badge-number{
            background: #0d6efd;
            color: white;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 10px;
        }

        .btn-action{
            border-radius: 10px;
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
                    <i class="bi bi-geo-alt-fill"></i>
                    Data Tempat Wisata
                </h2>

                <p class="mb-0">
                    Kelola seluruh data tempat wisata Pantai Tanjung Karang.
                </p>

            </div>

            <div class="mt-3 mt-md-0">

                <a href="/admin"
                   class="btn btn-light me-2">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

                <a href="{{ route('tempat.create') }}"
                   class="btn btn-warning text-dark fw-semibold">

                    <i class="bi bi-plus-circle"></i>
                    Tambah Tempat

                </a>

            </div>

        </div>

    </div>

    <!-- ALERT -->
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm">

            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <!-- CARD -->
    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th width="70">No</th>
                            <th>Gambar</th>
                            <th>Nama Tempat</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th width="180">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($tempat as $item)

                        <tr>

                            <td>

                                <span class="badge badge-number">

                                    {{ $loop->iteration }}

                                </span>

                            </td>

                            <td>

                                @if($item->gambar)

                                    <img src="{{ asset('images/'.$item->gambar) }}"
                                         alt="{{ $item->nama_tempat }}">

                                @else

                                    <span class="text-muted">
                                        Tidak ada gambar
                                    </span>

                                @endif

                            </td>

                            <td>

                                <strong>
                                    {{ $item->nama_tempat }}
                                </strong>

                            </td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ $item->kategori->nama_kategori }}

                                </span>

                            </td>

                            <td>

                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}

                            </td>

                            <td>

                                <a href="{{ route('tempat.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm btn-action">

                                    <i class="bi bi-pencil-square"></i>
                                    Edit

                                </a>

                                <form action="{{ route('tempat.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus tempat wisata ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm btn-action">

                                        <i class="bi bi-trash"></i>
                                        Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-folder-x display-5 text-secondary"></i>

                                <p class="mt-3 text-muted">

                                    Belum ada data tempat wisata.

                                </p>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
