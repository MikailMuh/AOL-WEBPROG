<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">{{ config('app.name') }}</a>

        {{-- tombol menu di layar HP --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="/concert">{{ __('messages.concert') }}</a>
                @auth
                    @if (auth()->user()->role == 'customer')
                        <a class="nav-link" href="/order">{{ __('messages.my_order') }}</a>
                    @else
                        <a class="nav-link" href="/{{ auth()->user()->role }}">{{ __('messages.dashboard') }}</a>
                    @endif
                    <a class="nav-link" href="/profile">{{ __('messages.profile') }}</a>
                @endauth
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('lang.switch', 'en') }}" class="btn btn-outline-light">EN</a>
                <a href="{{ route('lang.switch', 'id') }}" class="btn btn-outline-light">ID</a>

                @if (Route::has('login'))
                    @auth
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-danger">{{ __('messages.tb_logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">{{ __('messages.tb_login') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-warning">{{ __('messages.tb_register') }}</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">
    @include('partials.alert')

    <div class="row">
        @yield('konten')
        {{-- dipakai view login dan register dari laravel/ui --}}
        @yield('content')
    </div>
</div>

<footer class="bg-light text-center text-muted py-3 mt-auto">{{ config('app.name') }} &copy; {{ date('Y') }}</footer>

<script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>