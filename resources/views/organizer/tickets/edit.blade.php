@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.ticket') }}</h3>
<p class="text-muted">{{ $ticket->concert->title }}</p>

<form action="/organizer/ticket/update" method="post" class="form-control">
    @csrf
    @method('put')

    <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

    <label for="ticket_name" class="form-label">{{ __('messages.name') }}</label>
    <input type="text" name="ticket_name" id="ticket_name" class="form-control @error('ticket_name') is-invalid @enderror" value="{{ old('ticket_name', $ticket->name) }}">
    @error('ticket_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="ticket_price" class="form-label">{{ __('messages.price') }}</label>
    <input type="number" name="ticket_price" id="ticket_price" class="form-control @error('ticket_price') is-invalid @enderror" value="{{ old('ticket_price', $ticket->price) }}">
    @error('ticket_price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="ticket_quota" class="form-label">{{ __('messages.quota') }}</label>
    <input type="number" name="ticket_quota" id="ticket_quota" class="form-control @error('ticket_quota') is-invalid @enderror" value="{{ old('ticket_quota', $ticket->quota) }}">
    @error('ticket_quota')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_save') }}</button>
</form>
@endsection