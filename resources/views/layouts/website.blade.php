<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/png" href="https://upload.wikimedia.org/wikipedia/commons/8/87/PDF_file_icon.svg">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
          background: linear-gradient(135deg, #eef2ff, #f8fafc);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-wrapper {
            flex: 1;
        }

        .navbar {
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .btn-primary {
            border-radius: 6px;
            padding: 8px 16px;
        }

        footer {
            background: #111827;
            font-size: 14px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            📄 My Documents
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarContent">

            <ul class="navbar-nav align-items-center">

                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}" 
                           class="btn btn-outline-light px-4 rounded-pill fw-semibold">
                            Login
                        </a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item me-3">
                        <a href="{{ route('dashboard') }}" 
                           class="nav-link text-white fw-semibold">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-danger px-4 rounded-pill fw-semibold">
                                Logout
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>

        </div>

    </div>
</nav>

<div class="content-wrapper">
    <div class="container mt-5">
        @yield('content')
    </div>
</div>

<footer class="text-white text-center p-3">
    © {{ date('Y') }} My Website. All Rights Reserved.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
