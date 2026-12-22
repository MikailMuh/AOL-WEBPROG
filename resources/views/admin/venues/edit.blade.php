@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.venue') }}</h3>

<form action="/admin/venue/update" method="post" class="form-control">
    @csrf
    @method('put')

    <input type="hidden" name="venue_id" value="{{ $venue->id }}">

    <label for="venue_name" class="form-label">{{ __('messages.name') }}</label>
    <input type="text" name="venue_name" id="venue_name" class="form-control @error('venue_name') is-invalid @enderror" value="{{ old('venue_name', $venue->name) }}">
    @error('venue_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="venue_city" class="form-label">{{ __('messages.city') }}</label>
    <input type="text" name="venue_city" id="venue_city" class="form-control @error('venue_city') is-invalid @enderror" value="{{ old('venue_city', $venue->city) }}">
    @error('venue_city')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="venue_capacity" class="form-label">{{ __('messages.capacity') }}</label>
    <input type="number" name="venue_capacity" id="venue_capacity" class="form-control @error('venue_capacity') is-invalid @enderror" value="{{ old('venue_capacity', $venue->capacity) }}">
    @error('venue_capacity')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_save') }}</button>
</form>
@endsection