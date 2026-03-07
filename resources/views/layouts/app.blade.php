<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Styles -->
    <link href="/public/assets/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link href="/public/assets/css/app.css" rel="stylesheet">

</head>
<body>
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">


</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    OFF SEASON
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            @if(auth()->user()->role_id === 2)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin') }}">Админ панель</a>
                        </li>
                            @endif
                        @endauth

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('catalog') }}">{{ __('Каталог') }}</a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">

                          <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart') }}">{{ __('Корзина') }}</a>
                        </li>
                    </ul>

                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Авторизация') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Регистрация') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile') }}">Профиль</a>
                                        <li><a class="dropdown-item" href="{{ route('orders') }}">Мои заказы</a></li>
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                            <button type="submit" class="dropdown-item">Выйти</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    <!-- ФУТЕР -->
<footer class="py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center text-md-start">
                <h5 class="text-white mb-0">OFF SEASON</h5>
            </div>
            <div class="col-md-4 text-center">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item mx-2">
                        <a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Главная</a>
                    </li>
                    <li class="list-inline-item mx-2">
                        <a href="{{ route('catalog') }}" class="text-white-50 text-decoration-none">Каталог</a>
                    </li>
                    <li class="list-inline-item mx-2">
                        <a href="{{ route('cart') }}" class="text-white-50 text-decoration-none">Корзина</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <p class="text-white-50 small mb-0">&copy; {{ date('Y') }} OFF SEASON</p>
            </div>
        </div>
    </div>
</footer>
</body>
</html>