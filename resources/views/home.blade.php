@extends('layouts.app')

@section('konten')
<div class="col-12 mb-5">
    <div class="hero p-4 p-md-5">
        <p class="hero-eyebrow mb-2">{{ __('messages.welcome') }}</p>
        <h1 class="display-5 fw-bold mb-3">{{ __('messages.hero_title') }}</h1>
        <p class="lead text-muted mb-4">{{ __('messages.hero_subtitle') }}</p>
        <a href="/concert" class="btn btn-primary btn-lg">{{ __('messages.all_concert') }}</a>
    </div>
</div>

<div class="col-12 d-flex justify-content-between align-items-end mb-3">
    <h2 class="h4 mb-0">{{ __('messages.upcoming') }}</h2>
    <a href="/concert" class="small fw-bold">{{ __('messages.all_concert') }}</a>
</div>

@if ($concerts->isEmpty())
    <p class="col-12 text-center text-muted py-5">{{ __('messages.no_concert') }}</p>
@endif

@foreach ($concerts as $c)
<div class="col-6 col-md-4 mb-4">
    @include('partials.concert_card', ['c' => $c])
</div>
@endforeach
@endsection
