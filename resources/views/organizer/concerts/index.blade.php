@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.concert') }}</h3>

<a href="/organizer/concert/create" class="btn btn-primary mb-3">+ {{ __('messages.tb_add') }}</a>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.title') }}</th>
                <th scope="col">{{ __('messages.date') }}</th>
                <th scope="col">{{ __('messages.venue') }}</th>
                <th scope="col">{{ __('messages.category') }}</th>
                <th scope="col">{{ __('messages.action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($concerts as $c)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $c->title }}</td>
                <td>{{ $c->date->translatedFormat('d F Y, H:i') }}</td>
                <td>{{ $c->venue->name }}</td>
                <td>{{ $c->category->name }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/organizer/ticket/{{ $c->id }}" class="btn btn-primary">{{ __('messages.ticket') }}</a>
                        <a href="/organizer/concert/edit/{{ $c->id }}" class="btn btn-warning">{{ __('messages.tb_edit') }}</a>

                        <form action="/organizer/concert/delete/{{ $c->id }}" method="post">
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