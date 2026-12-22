@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.user') }}</h3>

<form action="/admin/user/update" method="post" class="form-control">
    @csrf
    @method('put')

    <input type="hidden" name="user_id" value="{{ $user->id }}">

    <label for="user_name" class="form-label">{{ __('messages.name') }}</label>
    <input type="text" name="user_name" id="user_name" class="form-control @error('user_name') is-invalid @enderror" value="{{ old('user_name', $user->name) }}">
    @error('user_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="user_email" class="form-label">{{ __('messages.email') }}</label>
    <input type="email" name="user_email" id="user_email" class="form-control @error('user_email') is-invalid @enderror" value="{{ old('user_email', $user->email) }}">
    @error('user_email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="user_password" class="form-label">{{ __('messages.password') }}</label>
    <input type="password" name="user_password" id="user_password" class="form-control @error('user_password') is-invalid @enderror">
    <div class="form-text">{{ __('messages.password_hint') }}</div>
    @error('user_password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="user_role" class="form-label">{{ __('messages.role') }}</label>
    <select name="user_role" id="user_role" class="form-select @error('user_role') is-invalid @enderror">
        @foreach (['customer', 'organizer', 'admin'] as $r)
            <option value="{{ $r }}" @if (old('user_role', $user->role) == $r) selected @endif>{{ __('messages.role_'.$r) }}</option>
        @endforeach
    </select>
    @error('user_role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_save') }}</button>
</form>
@endsection