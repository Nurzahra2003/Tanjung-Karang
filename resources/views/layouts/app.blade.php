<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantai Tanjung Karang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            margin: 0;
            padding: 0;
            background: #eef2f7;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-custom{
            background: #021b45;
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .navbar-brand{
            color: white !important;
            font-size: 24px;
            font-weight: bold;
        }

        .navbar-brand i{
            margin-right: 8px;
        }

        .nav-link{
            color: rgba(255,255,255,0.85) !important;
            margin-left: 15px;
            transition: 0.3s;
            font-weight: 500;
        }

        .nav-link:hover{
            color: white !important;
        }

        .btn-logout{
            background: #0d6efd;
            border: none;
            padding: 8px 18px;
            border-radius: 10px;
            color: white !important;
        }

        .btn-logout:hover{
            background: #0b5ed7;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom">

    <div class="container">

        <a class="navbar-brand" href="/">
            <i class="bi bi-water"></i>
            Pantai Tanjung Karang
        </a>

        <button class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <!-- KANAN -->
            <ul class="navbar-nav ms-auto align-items-center">

                @guest

                    @if (Route::has('login'))

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Login
                            </a>
                        </li>

                    @endif

                    @if (Route::has('register'))

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                Register
                            </a>
                        </li>

                    @endif

                @else

                    <!-- MENU ADMIN -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin') }}">
                            <i class="bi bi-speedometer2"></i> Admin
                        </a>
                    </li>

                    <!-- USER DROPDOWN -->
                    <li class="nav-item dropdown">

                        <a id="navbarDropdown"
                           class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown">

                            {{ Auth::user()->name }}

                        </a>

                        <div class="dropdown-menu dropdown-menu-end">

                            <a class="dropdown-item"
                               href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">

                                Logout

                            </a>

                            <form id="logout-form"
                                  action="{{ route('logout') }}"
                                  method="POST"
                                  class="d-none">

                                @csrf

                            </form>

                        </div>

                    </li>

                @endguest

            </ul>

        </div>

    </div>

</nav>

<!-- CONTENT -->
<main>
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
