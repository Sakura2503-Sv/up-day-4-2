<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Портал «Конференции.РФ»')</title>
    <link href="{{ asset('bootstrap/bootstrap.css') }}" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Навбар -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">Конференции.РФ</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Главная</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                        @if (Auth::user()->is_admin)
                            <li class="nav-item"><a class="nav-link text-warning" href="{{ route('admin.dashboard') }}">Админ-панель</a></li>
                        @endif
                    @endauth
                </ul>
                <div class="d-flex gap-2">
                    @auth
                        <span class="navbar-text text-white me-2">{{ Auth::user()->full_name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Выйти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Войти</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Регистрация</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="container my-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Подвал -->
    <footer class="bg-dark text-white py-3 mt-auto">
        <div class="container text-center">
            <small>© 2026 Портал «Конференции.РФ» — бронирование помещений для конференций</small>
        </div>
    </footer>

    <script src="{{ asset('bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>