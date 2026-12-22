<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">{{ config('app.name') }}</a>

        {{-- buka tutup sidebar di layar HP --}}
        <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-md-3 col-lg-2 py-3 collapse d-md-block" id="sidebar">
            <div class="list-group mb-3">
                @if (auth()->user()->role == 'admin')
                    <a href="/admin" class="list-group-item list-group-item-action">{{ __('messages.dashboard') }}</a>
                    <a href="/admin/user" class="list-group-item list-group-item-action">{{ __('messages.user') }}</a>
                    <a href="/admin/category" class="list-group-item list-group-item-action">{{ __('messages.category') }}</a>
                    <a href="/admin/venue" class="list-group-item list-group-item-action">{{ __('messages.venue') }}</a>
                    <a href="/admin/concert" class="list-group-item list-group-item-action">{{ __('messages.concert') }}</a>
                    <a href="/admin/order" class="list-group-item list-group-item-action">{{ __('messages.order') }}</a>
                @else
                    <a href="/organizer" class="list-group-item list-group-item-action">{{ __('messages.dashboard') }}</a>
                    <a href="/organizer/concert" class="list-group-item list-group-item-action">{{ __('messages.concert') }}</a>
                @endif
                {{-- profil buat admin dan penyelenggara --}}
                <a href="/profile" class="list-group-item list-group-item-action">{{ __('messages.profile') }}</a>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('lang.switch', 'en') }}" class="btn btn-outline-dark">EN</a>
                <a href="{{ route('lang.switch', 'id') }}" class="btn btn-outline-dark">ID</a>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-danger">{{ __('messages.tb_logout') }}</button>
                </form>
            </div>
        </div>

        <div class="col-12 col-md-9 col-lg-10 py-3">
            @include('partials.alert')
            @yield('konten')
        </div>
    </div>
</div>

<script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>