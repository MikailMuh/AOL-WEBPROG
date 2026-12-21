@extends('layouts.app')

@section('konten')
<div class="col-12 text-center mb-4">
    <h1>{{ __('messages.welcome') }}</h1>
    <a href="/concert" class="btn btn-primary">{{ __('messages.all_concert') }}</a>
</div>

@foreach ($concerts as $c)
<div class="col-12 col-md-6 col-lg-4 mb-4">
    <div class="card h-100">
        <img src="{{ asset('storage/'.$c->poster) }}" class="card-img-top" alt="{{ $c->title }}">
        <div class="card-body">
            <span class="badge bg-primary">{{ $c->category->name }}</span>
            <h5 class="card-title mt-2">{{ $c->title }}</h5>
            <p class="card-text">{{ $c->date->translatedFormat('d F Y, H:i') }}<br>{{ $c->venue->name }}, {{ $c->venue->city }}</p>
            <a href="/concert/{{ $c->id }}" class="btn btn-primary">{{ __('messages.tb_detail') }}</a>
        </div>
    </div>
</div>
@endforeach
@endsection