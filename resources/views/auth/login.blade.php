@extends('layouts.app')

@section('content')

<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{
        font-family:'Segoe UI',sans-serif;
        background:#eef4fb;
    }

    .login-wrapper{
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:40px 15px;
    }

    .login-card{
        width:100%;
        max-width:1100px;
        background:rgba(255,255,255,0.95);
        border-radius:30px;
        overflow:hidden;
        box-shadow:0 20px 50px rgba(0,0,0,0.12);
        backdrop-filter:blur(10px);
    }

    .login-left{
        background:
        linear-gradient(rgba(2,27,69,0.75),
        rgba(2,27,69,0.75)),
        url('{{ asset("images/pantai.png") }}');

        background-size:cover;
        background-position:center;

        min-height:650px;

        display:flex;
        flex-direction:column;
        justify-content:center;

        padding:60px;
        color:white;
    }

    .logo-circle{
        width:90px;
        height:90px;
        border-radius:50%;
        background:rgba(255,255,255,0.2);
        display:flex;
        justify-content:center;
        align-items:center;
        font-size:40px;
        margin-bottom:25px;
    }

    .login-left h1{
        font-size:48px;
        font-weight:700;
        margin-bottom:20px;
    }

    .login-left p{
        font-size:18px;
        line-height:1.8;
        opacity:0.95;
    }

    .back-home{
        margin-top:30px;
    }

    .back-home a{
        color:white;
        text-decoration:none;
        border:1px solid rgba(255,255,255,0.4);
        padding:12px 20px;
        border-radius:12px;
        display:inline-block;
        transition:0.3s;
    }

    .back-home a:hover{
        background:white;
        color:#021b45;
    }

    .login-right{
        padding:70px 60px;
        display:flex;
        flex-direction:column;
        justify-content:center;
    }

    .login-title{
        font-size:38px;
        font-weight:700;
        color:#021b45;
        margin-bottom:10px;
    }

    .login-subtitle{
        color:#6c757d;
        margin-bottom:40px;
    }

    .form-label{
        font-weight:600;
        color:#021b45;
        margin-bottom:10px;
    }

    .input-group-text{
        border-radius:12px 0 0 12px;
        background:#f8f9fa;
    }

    .form-control{
        height:55px;
        border-radius:0 12px 12px 0;
        border:1px solid #d6dce5;
    }

    .form-control:focus{
        border-color:#0d6efd;
        box-shadow:0 0 0 0.15rem rgba(13,110,253,0.15);
    }

    .btn-login{
        height:55px;
        border:none;
        border-radius:12px;
        font-size:16px;
        font-weight:600;
        transition:0.3s;
    }

    .btn-login:hover{
        transform:translateY(-2px);
    }

    .remember-area{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:30px;
    }

    .forgot-link{
        text-decoration:none;
        color:#0d6efd;
    }

    .forgot-link:hover{
        text-decoration:underline;
    }

    .footer-login{
        margin-top:30px;
        text-align:center;
        color:#999;
        font-size:14px;
    }

    @media(max-width:768px){

        .login-left{
            min-height:320px;
            text-align:center;
            padding:40px;
        }

        .login-left h1{
            font-size:34px;
        }

        .logo-circle{
            margin:auto auto 25px;
        }

        .login-right{
            padding:40px 30px;
        }

    }

</style>

<div class="container-fluid login-wrapper">

    <div class="login-card">

        <div class="row g-0">

            <!-- KIRI -->
            <div class="col-md-6">

                <div class="login-left">

                    <div class="logo-circle">
                        🌊
                    </div>

                    <h1>Pantai Tanjung Karang</h1>

                    <p>
                        Sistem Informasi Wisata untuk mengelola kategori,
                        destinasi, dan berbagai informasi wisata Pantai
                        Tanjung Karang secara modern dan profesional.
                    </p>

                    <div class="back-home">
                        <a href="/">
                            ← Kembali ke Beranda
                        </a>
                    </div>

                </div>

            </div>

            <!-- KANAN -->
            <div class="col-md-6">

                <div class="login-right">

                    <h2 class="login-title">
                        Login Admin
                    </h2>

                    <p class="login-subtitle">
                        Masuk untuk mengakses Dashboard Administrator.
                    </p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- EMAIL -->
                        <div class="mb-4">

                            <label class="form-label">
                                Email
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    📧
                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Masukkan email"
                                    required
                                >

                            </div>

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

                            <div class="input-group">

                                <span class="input-group-text">
                                    🔒
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password"
                                    required
                                >

                            </div>

                            @error('password')
                                <span class="invalid-feedback d-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <!-- REMEMBER -->
                        <div class="remember-area">

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="remember"
                                    id="remember"
                                    {{ old('remember') ? 'checked' : '' }}
                                >

                                <label class="form-check-label" for="remember">
                                    Remember Me
                                </label>

                            </div>

                            @if(Route::has('password.request'))

                                <a href="{{ route('password.request') }}"
                                   class="forgot-link">

                                    Lupa Password?

                                </a>

                            @endif

                        </div>

                        <!-- BUTTON -->
                        <div class="d-grid">

                            <button type="submit"
                                    class="btn btn-primary btn-login">

                                Login Sekarang

                            </button>

                        </div>

                    </form>

                    <div class="footer-login">
                        © 2026 Pantai Tanjung Karang
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
