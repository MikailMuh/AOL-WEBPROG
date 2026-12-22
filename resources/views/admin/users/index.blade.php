@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.user') }}</h3>

<a href="/admin/user/create" class="btn btn-primary mb-3">+ {{ __('messages.tb_add') }}</a>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.name') }}</th>
                <th scope="col">{{ __('messages.email') }}</th>
                <th scope="col">{{ __('messages.role') }}</th>
                <th scope="col">{{ __('messages.action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ __('messages.role_'.$u->role) }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/admin/user/edit/{{ $u->id }}" class="btn btn-warning">{{ __('messages.tb_edit') }}</a>

                        <form action="/admin/user/delete/{{ $u->id }}" method="post">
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