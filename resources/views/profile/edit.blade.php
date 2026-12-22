@extends(auth()->user()->role == 'customer' ? 'layouts.app' : 'layouts.dashboard')

@section('konten')
<div class="col-12 col-md-8 col-lg-6">
    <h3>{{ __('messages.profile') }}</h3>

    <form action="/profile/update" method="post" class="form-control">
        @csrf
        @method('put')

        <label for="profile_name" class="form-label">{{ __('messages.name') }}</label>
        <input type="text" name="profile_name" id="profile_name" class="form-control @error('profile_name') is-invalid @enderror" value="{{ old('profile_name', $user->name) }}">
        @error('profile_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <label for="profile_email" class="form-label">{{ __('messages.email') }}</label>
        <input type="email" name="profile_email" id="profile_email" class="form-control @error('profile_email') is-invalid @enderror" value="{{ old('profile_email', $user->email) }}">
        @error('profile_email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <hr>

        <label for="profile_password" class="form-label">{{ __('messages.new_password') }}</label>
        <input type="password" name="profile_password" id="profile_password" class="form-control @error('profile_password') is-invalid @enderror">
        <div class="form-text">{{ __('messages.password_hint') }}</div>
        @error('profile_password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <label for="profile_password_confirmation" class="form-label">{{ __('messages.password_confirmation') }}</label>
        <input type="password" name="profile_password_confirmation" id="profile_password_confirmation" class="form-control">

        <label for="current_password" class="form-label">{{ __('messages.current_password') }}</label>
        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror">
        <div class="form-text">{{ __('messages.current_password_hint') }}</div>
        @error('current_password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_save') }}</button>
    </form>
</div>
@endsection