@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.category') }}</h3>

<form action="/admin/category/update" method="post" class="form-control">
    @csrf
    @method('put')

    <input type="hidden" name="category_id" value="{{ $category->id }}">

    <label for="category_name" class="form-label">{{ __('messages.name') }}</label>
    <input type="text" name="category_name" id="category_name" class="form-control @error('category_name') is-invalid @enderror" value="{{ old('category_name', $category->name) }}">
    @error('category_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_save') }}</button>
</form>
@endsection