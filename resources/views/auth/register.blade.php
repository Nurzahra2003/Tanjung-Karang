@extends('layouts.app')

@section('content')

<style>

    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body{
        background: linear-gradient(135deg,#021b45,#0d6efd);
        font-family: 'Segoe UI', sans-serif;
    }

    .register-section{
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 15px;
    }

    .register-card{
        width: 100%;
        max-width: 1100px;
        border: none;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        transition: 0.4s;
    }

    .register-card:hover{
        transform: translateY(-5px);
    }

    .register-left{
        background:
        linear-gradient(rgba(2,27,69,0.75),
        rgba(2,27,69,0.75)),
        url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');

        background-size: cover;
        background-position: center;

        color: white;

        display: flex;
        flex-direction: column;
        justify-content: center;

        padding: 60px;
    }

    .logo-circle{
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: white;
        color: #021b45;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 40px;
        margin-bottom: 25px;
    }

    .register-left h1{
        font-size: 46px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .register-left p{
        line-height: 1.8;
        opacity: 0.95;
    }

    .back-home{
        display: inline-block;
        margin-top: 30px;
        padding: 12px 20px;
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 12px;
        color: white;
        text-decoration: none;
        transition: 0.3s;
        width: fit-content;
    }

    .back-home:hover{
        background: white;
        color: #021b45;
    }

    .register-right{
        background: white;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .register-title{
        font-size: 38px;
        font-weight: 700;
        color: #021b45;
        margin-bottom: 10px;
    }

    .register-subtitle{
        color: #6c757d;
        margin-bottom: 35px;
    }

    .form-label{
        font-weight: 600;
        color: #021b45;
        margin-bottom: 10px;
    }

    .form-control{
        height: 55px;
        border-radius: 12px;
        border: 1px solid #d6dce5;
        padding-left: 15px;
    }

    .form-control:focus{
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.15rem rgba(13,110,253,0.15);
    }

    .btn-register{
        height: 55px;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        transition: 0.3s;
    }

    .btn-register:hover{
        transform: translateY(-2px);
    }

    @media(max-width:768px){

        .register-left{
            text-align: center;
            padding: 40px;
        }

        .register-right{
            padding: 35px 25px;
        }

        .register-left h1{
            font-size: 36px;
        }

    }

</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="container-fluid register-section">

    <div class="card register-card">

        <div class="row g-0">

            <!-- BAGIAN KIRI -->
            <div class="col-md-6">

                <div class="register-left">

                    <div class="logo-circle">
                        🌊
                    </div>

                    <h1>Pantai Tanjung Karang</h1>

                    <p class="fs-5">
                        Sistem Informasi Wisata Pantai Tanjung Karang.
                    </p>

                    <p>
                        Halaman registrasi admin untuk mengelola kategori,
                        tempat wisata, kuliner, penginapan, dan berbagai
                        fasilitas wisata secara modern.
                    </p>

                    <a href="/" class="back-home">
                        <i class="bi bi-arrow-left"></i>
                        Kembali ke Website
                    </a>

                </div>

            </div>

            <!-- BAGIAN KANAN -->
            <div class="col-md-6">

                <div class="register-right">

                    <h2 class="register-title">
                        <i class="bi bi-person-plus-fill"></i>
                        Register Admin
                    </h2>

                    <p class="register-subtitle">
                        Silakan isi data berikut untuk membuat akun admin.
                    </p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- NAMA -->
                        <div class="mb-4">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                id="name"
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                autofocus
                            >

                            @error('name')
                                <span class="invalid-feedback d-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <!-- EMAIL -->
                        <div class="mb-4">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                            >

                            @error('email')
                                <span class="invalid-feedback d-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <!-- PASSWORD -->
                        <div class="mb-4">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="Masukkan password"
                                required
                            >

                            @error('password')
                                <span class="invalid-feedback d-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <!-- KONFIRMASI PASSWORD -->
                        <div class="mb-4">

                            <label class="form-label">
                                Konfirmasi Password
                            </label>

                            <input
                                id="password-confirm"
                                type="password"
                                class="form-control"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                required
                            >

                        </div>

                        <!-- BUTTON -->
                        <div class="d-grid mb-3">

                            <button type="submit"
                                    class="btn btn-primary btn-register">

                                <i class="bi bi-person-plus-fill"></i>
                                Register Sekarang

                            </button>

                        </div>

                        <div class="text-center">

                            Sudah punya akun?

                            <a href="{{ route('login') }}"
                               class="text-decoration-none fw-semibold">

                                Login di sini

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
