@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.ticket') }}</h3>
<p class="text-muted">{{ $concert->title }}</p>

<div class="d-flex gap-2 mb-3">
    <a href="/organizer/concert" class="btn btn-secondary">{{ __('messages.tb_back') }}</a>
    <a href="/organizer/ticket/create/{{ $concert->id }}" class="btn btn-primary">+ {{ __('messages.tb_add') }}</a>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.name') }}</th>
                <th scope="col">{{ __('messages.price') }}</th>
                <th scope="col">{{ __('messages.quota') }}</th>
                <th scope="col">{{ __('messages.action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tickets as $t)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $t->name }}</td>
                <td>Rp{{ number_format($t->price, 0, ',', '.') }}</td>
                <td>{{ $t->quota }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/organizer/ticket/edit/{{ $t->id }}" class="btn btn-warning">{{ __('messages.tb_edit') }}</a>

                        <form action="/organizer/ticket/delete/{{ $t->id }}" method="post">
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