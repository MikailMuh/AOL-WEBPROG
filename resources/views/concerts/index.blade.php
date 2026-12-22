@extends('layouts.app')

@section('konten')
<div class="col-12 mb-4">
    <h1 class="h2 mb-0">{{ __('messages.all_concert') }}</h1>
</div>

<form action="/concert" method="get" class="col-12 mb-4">
    <div class="filter-bar p-3">
        <div class="row g-2">
            <div class="col-12 col-lg-4">
                <label for="keyword" class="form-label small text-muted">{{ __('messages.title') }}</label>
                <input type="text" name="keyword" id="keyword" class="form-control @error('keyword') is-invalid @enderror" value="{{ request('keyword') }}" placeholder="{{ __('messages.keyword_hint') }}">
                @error('keyword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <label for="category_id" class="form-label small text-muted">{{ __('messages.category') }}</label>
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

            <div class="col-6 col-md-4 col-lg-3">
                <label for="city" class="form-label small text-muted">{{ __('messages.city') }}</label>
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

            <div class="col-12 col-md-4 col-lg-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-fill">{{ __('messages.tb_search') }}</button>
                <a href="/concert" class="btn btn-secondary flex-fill">{{ __('messages.tb_reset') }}</a>
            </div>
        </div>
    </div>
</form>

@if ($concerts->isEmpty())
    <p class="col-12 text-center text-muted py-5">{{ __('messages.no_concert') }}</p>
@endif

@foreach ($concerts as $c)
<div class="col-6 col-md-4 col-lg-3 mb-4">
    @include('partials.concert_card', ['c' => $c])
</div>
@endforeach
@endsection
