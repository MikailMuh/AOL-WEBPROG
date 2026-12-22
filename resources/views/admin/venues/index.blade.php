@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.venue') }}</h3>

<a href="/admin/venue/create" class="btn btn-primary mb-3">+ {{ __('messages.tb_add') }}</a>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.name') }}</th>
                <th scope="col">{{ __('messages.city') }}</th>
                <th scope="col">{{ __('messages.capacity') }}</th>
                <th scope="col">{{ __('messages.action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venues as $v)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $v->name }}</td>
                <td>{{ $v->city }}</td>
                <td>{{ $v->capacity }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/admin/venue/edit/{{ $v->id }}" class="btn btn-warning">{{ __('messages.tb_edit') }}</a>

                        <form action="/admin/venue/delete/{{ $v->id }}" method="post">
                            @csrf
                            @method('delete')

                            <button type="submit" class="btn btn-danger" data-confirm="{{ __('messages.confirm_delete') }}" onclick="return confirm(this.dataset.confirm)">{{ __('messages.tb_delete') }}</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection