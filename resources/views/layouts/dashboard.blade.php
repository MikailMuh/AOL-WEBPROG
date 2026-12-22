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
<body class="app-dashboard">
<nav class="navbar navbar-dark navbar-stage">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="/">@include('partials.logo'){{ __('messages.brand') }}</a>

        {{-- buka tutup sidebar di layar HP --}}
        <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-md-3 col-lg-2 py-3 px-3 sidebar collapse d-md-block" id="sidebar">
            {{-- request()->is() buat nandain menu yang lagi dibuka --}}
            <div class="list-group mb-3">
                @if (auth()->user()->role == 'admin')
                    <a href="/admin" class="list-group-item list-group-item-action {{ request()->is('admin') ? 'active' : '' }}">{{ __('messages.dashboard') }}</a>
                    <a href="/admin/user" class="list-group-item list-group-item-action {{ request()->is('admin/user*') ? 'active' : '' }}">{{ __('messages.user') }}</a>
                    <a href="/admin/category" class="list-group-item list-group-item-action {{ request()->is('admin/category*') ? 'active' : '' }}">{{ __('messages.category') }}</a>
                    <a href="/admin/venue" class="list-group-item list-group-item-action {{ request()->is('admin/venue*') ? 'active' : '' }}">{{ __('messages.venue') }}</a>
                    <a href="/admin/concert" class="list-group-item list-group-item-action {{ request()->is('admin/concert*') ? 'active' : '' }}">{{ __('messages.concert') }}</a>
                    <a href="/admin/order" class="list-group-item list-group-item-action {{ request()->is('admin/order*') ? 'active' : '' }}">{{ __('messages.order') }}</a>
                @else
                    <a href="/organizer" class="list-group-item list-group-item-action {{ request()->is('organizer') ? 'active' : '' }}">{{ __('messages.dashboard') }}</a>
                    {{-- halaman tiket bagian dari menu konser --}}
                    <a href="/organizer/concert" class="list-group-item list-group-item-action {{ request()->is('organizer/concert*', 'organizer/ticket*') ? 'active' : '' }}">{{ __('messages.concert') }}</a>
                @endif
                {{-- profil buat admin dan penyelenggara --}}
                <a href="/profile" class="list-group-item list-group-item-action {{ request()->is('profile*') ? 'active' : '' }}">{{ __('messages.profile') }}</a>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('lang.switch', 'en') }}" class="btn btn-sm btn-outline-light {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                <a href="{{ route('lang.switch', 'id') }}" class="btn btn-sm btn-outline-light {{ app()->getLocale() == 'id' ? 'active' : '' }}">ID</a>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">{{ __('messages.tb_logout') }}</button>
                </form>
            </div>
        </div>

        <div class="col-12 col-md-9 col-lg-10 py-4 px-md-4">
            @include('partials.alert')
            @yield('konten')
        </div>
    </div>
</div>

<script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
