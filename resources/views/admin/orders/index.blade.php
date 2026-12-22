@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.order') }}</h3>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.name') }}</th>
                <th scope="col">{{ __('messages.concert') }}</th>
                <th scope="col">{{ __('messages.ticket') }}</th>
                <th scope="col">{{ __('messages.total') }}</th>
                <th scope="col">{{ __('messages.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $o)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $o->user->name }}</td>
                <td>{{ $o->ticket->concert->title }}</td>
                <td>{{ $o->ticket->name }} x {{ $o->quantity }}</td>
                <td>Rp{{ number_format($o->total, 0, ',', '.') }}</td>
                <td>{{ __('messages.status_'.$o->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection