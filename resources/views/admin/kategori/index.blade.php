<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>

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

        .table thead{
            background: #f8f9fa;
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
                    <i class="bi bi-tags-fill"></i>
                    Data Kategori
                </h2>

                <p class="mb-0">
                    Kelola seluruh kategori wisata Pantai Tanjung Karang.
                </p>

            </div>

            <div class="mt-3 mt-md-0">

                <a href="/admin"
                   class="btn btn-light me-2">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

                <a href="{{ route('kategori.create') }}"
                   class="btn btn-warning text-dark fw-semibold">

                    <i class="bi bi-plus-circle"></i>
                    Tambah Kategori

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

                <table class="table align-middle table-hover">

                    <thead>

                        <tr>
                            <th width="80">No</th>
                            <th>Nama Kategori</th>
                            <th width="220">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($kategori as $item)

                        <tr>

                            <td>

                                <span class="badge badge-number">

                                    {{ $loop->iteration }}

                                </span>

                            </td>

                            <td>

                                <strong>

                                    {{ $item->nama_kategori }}

                                </strong>

                            </td>

                            <td>

                                <!-- EDIT -->
                                <a href="{{ route('kategori.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm btn-action">

                                    <i class="bi bi-pencil-square"></i>
                                    Edit

                                </a>

                                <!-- HAPUS -->
                                <form action="{{ route('kategori.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm btn-action">

                                        <i class="bi bi-trash"></i>
                                        Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="3" class="text-center py-5">

                                <i class="bi bi-folder-x display-5 text-secondary"></i>

                                <p class="mt-3 text-muted">

                                    Belum ada data kategori.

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
