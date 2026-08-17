<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mini ERP')</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ auth()->check() ? url('/dashboard') : url('/login') }}">
                MINI ERP
            </a>

            @auth
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarMain">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <!-- Menu khusus Bos/Manajer -->
                        @if (auth()->user()->isManager())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}"
                                   href="{{ url('/dashboard') }}">Dashboard Bos</a>
                            </li>
                        @endif

                        <!-- Menu Logistik -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('delivery_orders*') ? 'active' : '' }}"
                               href="{{ url('/delivery_orders') }}">Data Logistik</a>
                        </li>
                        
                        <!-- Menu Keuangan -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('fund_requests*') ? 'active' : '' }}"
                               href="{{ url('/fund_requests') }}">Data Keuangan</a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center">
                        <span class="text-light me-3">Siap, {{ auth()->user()->name }}!</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>