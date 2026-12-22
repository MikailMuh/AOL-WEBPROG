@extends('layouts.app')

@section('konten')
<div class="col">
    <h3>{{ __('messages.my_order') }}</h3>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('messages.concert') }}</th>
                    <th scope="col">{{ __('messages.ticket') }}</th>
                    <th scope="col">{{ __('messages.total') }}</th>
                    <th scope="col">{{ __('messages.status') }}</th>
                    <th scope="col">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $o)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $o->ticket->concert->title }}</td>
                    <td>{{ $o->ticket->name }} x {{ $o->quantity }}</td>
                    <td>Rp{{ number_format($o->total, 0, ',', '.') }}</td>
                    <td>{{ __('messages.status_'.$o->status) }}</td>
                    <td>
                        @if ($o->status == 'pending')
                            <a href="/order/payment/{{ $o->id }}" class="btn btn-warning">{{ __('messages.tb_pay') }}</a>
                        @else
                            <a href="/order/show/{{ $o->id }}" class="btn btn-primary">{{ __('messages.tb_detail') }}</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection