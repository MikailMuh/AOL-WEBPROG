@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.concert') }}</h3>

{{-- enctype wajib ada, kalau ga file poster ga kekirim --}}
<form action="/organizer/concert/process" method="post" enctype="multipart/form-data" class="form-control">
    @csrf

    <label for="concert_title" class="form-label">{{ __('messages.title') }}</label>
    <input type="text" name="concert_title" id="concert_title" class="form-control @error('concert_title') is-invalid @enderror" value="{{ old('concert_title') }}">
    @error('concert_title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="concert_date" class="form-label">{{ __('messages.date') }}</label>
    <input type="datetime-local" name="concert_date" id="concert_date" class="form-control @error('concert_date') is-invalid @enderror" value="{{ old('concert_date') }}">
    @error('concert_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="category_id" class="form-label">{{ __('messages.category') }}</label>
    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @if (old('category_id') == $c->id) selected @endif>{{ $c->name }}</option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="venue_id" class="form-label">{{ __('messages.venue') }}</label>
    <select name="venue_id" id="venue_id" class="form-select @error('venue_id') is-invalid @enderror">
        @foreach ($venues as $v)
            <option value="{{ $v->id }}" @if (old('venue_id') == $v->id) selected @endif>{{ $v->name }}, {{ $v->city }}</option>
        @endforeach
    </select>
    @error('venue_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="concert_poster" class="form-label">{{ __('messages.poster') }}</label>
    <input type="file" name="concert_poster" id="concert_poster" accept="image/png,image/jpeg" class="form-control @error('concert_poster') is-invalid @enderror">
    @error('concert_poster')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="concert_description" class="form-label">{{ __('messages.description') }}</label>
    <textarea name="concert_description" id="concert_description" rows="4" class="form-control @error('concert_description') is-invalid @enderror">{{ old('concert_description') }}</textarea>
    @error('concert_description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_save') }}</button>
</form>
@endsection