
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Cat Island') | Cat Island Express</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/leaveflow.css') }}">

    <style>
        body {
            background: #f4f8fc;
            font-family: Arial, sans-serif;
        }

        .cat-navbar {
            background: #07549b;
            padding: 14px 25px;
        }

        .cat-brand {
            color: white;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .cat-brand:hover,
        .cat-nav-link:hover {
            color: #ffdc43;
        }

        .cat-nav-link {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .cat-content {
            max-width: 1200px;
            margin: auto;
            padding: 30px 20px 90px;
        }

        .cat-footer {
            background: #07549b;
            color: white;
            padding: 18px;
            text-align: center;
        }

        .cat-bottom-nav {
            display: none;
        }

        @media (max-width: 768px) {
            .cat-navbar {
                padding: 12px 15px;
            }

            .cat-nav-link {
                margin-left: 10px;
                font-size: 13px;
            }

            .cat-content {
                padding: 20px 15px 90px;
            }

            .cat-bottom-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background: white;
                border-top: 1px solid #ddd;
                justify-content: space-around;
                padding: 12px 5px;
                z-index: 1000;
            }

            .cat-bottom-nav a {
                text-decoration: none;
                color: #07549b;
                font-size: 12px;
                text-align: center;
            }

            .cat-bottom-nav i {
                display: block;
                font-size: 20px;
            }

            .cat-footer {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="cat-navbar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a href="{{ route('trips.search') }}" class="cat-brand">
            <i class="bi bi-bus-front-fill"></i> CAT ISLAND
        </a>

        <div class="d-flex align-items-center">
            @auth
                <a href="{{ route('dashboard') }}" class="cat-nav-link">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>

                <span class="cat-nav-link d-none d-sm-inline">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="ms-3">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-warning">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="cat-nav-link">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-warning ms-3">Register</a>
            @endauth
        </div>
    </div>
</nav>

<main class="cat-content">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h1 class="h4 fw-bold mb-4">@yield('heading', 'Dashboard')</h1>

    @yield('content')

</main>

<div class="cat-bottom-nav">
    <a href="{{ route('trips.search') }}">
        <i class="bi bi-house-door"></i>Home
    </a>

    <a href="#">
        <i class="bi bi-ticket-perforated"></i>My Bookings
    </a>

    <a href="{{ route('login') }}">
        <i class="bi bi-person-circle"></i>Login
    </a>
</div>

<footer class="cat-footer">
    &copy; {{ date('Y') }} Cat Island Express | Passenger Ticketing and Reservation System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
