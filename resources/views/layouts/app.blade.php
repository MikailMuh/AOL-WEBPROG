<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.brand') }}</title>
    {{-- favicon pakai logo yang sama, ditulis sebagai data URI biar ga perlu file baru --}}
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 -6 28 28%27%3E%3Cpath d=%27M2 2 A12 12 0 0 0 26 2%27 fill=%27none%27 stroke=%27%23b8195a%27 stroke-width=%272.5%27 stroke-linecap=%27round%27/%3E%3Cpath d=%27M6 2 A8 8 0 0 0 22 2%27 fill=%27none%27 stroke=%27%23e0144c%27 stroke-width=%272.5%27 stroke-linecap=%27round%27/%3E%3Cpath d=%27M10 2 A4 4 0 0 0 18 2%27 fill=%27none%27 stroke=%27%23ff2e63%27 stroke-width=%272.5%27 stroke-linecap=%27round%27/%3E%3Crect x=%2711%27 y=%270%27 width=%276%27 height=%272.5%27 rx=%271%27 fill=%27%239a98a6%27/%3E%3C/svg%3E">
    <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="app-public d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-md navbar-dark navbar-stage sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">@include('partials.logo'){{ __('messages.brand') }}</a>

        {{-- tombol menu di layar HP --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            {{-- request()->is() buat nandain menu yang lagi dibuka --}}
            <div class="navbar-nav me-auto">
                <a class="nav-link {{ request()->is('concert*') ? 'active' : '' }}" href="/concert">{{ __('messages.concert') }}</a>
                @auth
                    @if (auth()->user()->role == 'customer')
                        <a class="nav-link {{ request()->is('order*') ? 'active' : '' }}" href="/order">{{ __('messages.my_order') }}</a>
                    @else
                        <a class="nav-link" href="/{{ auth()->user()->role }}">{{ __('messages.dashboard') }}</a>
                    @endif
                    <a class="nav-link {{ request()->is('profile*') ? 'active' : '' }}" href="/profile">{{ __('messages.profile') }}</a>
                @endauth
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 py-2 py-md-0">
                <a href="{{ route('lang.switch', 'en') }}" class="btn btn-sm btn-outline-light {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                <a href="{{ route('lang.switch', 'id') }}" class="btn btn-sm btn-outline-light {{ app()->getLocale() == 'id' ? 'active' : '' }}">ID</a>

                @if (Route::has('login'))
                    @auth
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-outline-light">{{ __('messages.tb_logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light">{{ __('messages.tb_login') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">{{ __('messages.tb_register') }}</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>

<div class="container py-4 py-md-5">
    @include('partials.alert')

    <div class="row">
        @yield('konten')
        {{-- dipakai view login dan register dari laravel/ui --}}
        @yield('content')
    </div>
</div>

<footer class="footer-stage text-center py-4 mt-auto">{{ __('messages.brand') }} &copy; {{ date('Y') }}</footer>

<script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
