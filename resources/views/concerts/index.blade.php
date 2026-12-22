@extends('layouts.app')

@section('konten')
<h3 class="text-center mb-4">{{ __('messages.all_concert') }}</h3>

<form action="/concert" method="get" class="col-12 mb-4">
    <div class="row g-2">
        <div class="col-12 col-md-4">
            <label for="keyword" class="form-label">{{ __('messages.title') }}</label>
            <input type="text" name="keyword" id="keyword" class="form-control @error('keyword') is-invalid @enderror" value="{{ request('keyword') }}" placeholder="{{ __('messages.keyword_hint') }}">
            @error('keyword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-3">
            <label for="category_id" class="form-label">{{ __('messages.category') }}</label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">{{ __('messages.all') }}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @if (request('category_id') == $cat->id) selected @endif>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-3">
            <label for="city" class="form-label">{{ __('messages.city') }}</label>
            <select name="city" id="city" class="form-select @error('city') is-invalid @enderror">
                <option value="">{{ __('messages.all') }}</option>
                @foreach ($cities as $city)
                    <option value="{{ $city }}" @if (request('city') == $city) selected @endif>{{ $city }}</option>
                @endforeach
            </select>
            @error('city')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">{{ __('messages.tb_search') }}</button>
            <a href="/concert" class="btn btn-secondary">{{ __('messages.tb_reset') }}</a>
        </div>
    </div>
</form>

@if ($concerts->isEmpty())
    <p class="text-center text-muted">{{ __('messages.no_concert') }}</p>
@endif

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