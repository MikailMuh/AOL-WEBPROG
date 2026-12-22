@extends('layouts.app')

@section('konten')
<div class="col-12 col-md-8 col-lg-6 mx-auto">
    <div class="card">
        <div class="card-header">{{ __('messages.status') }}: {{ __('messages.status_'.$order->status) }}</div>
        <div class="card-body">
            <h4 class="card-title">{{ $order->ticket->concert->title }}</h4>
            <p class="card-text">
                {{ $order->ticket->concert->date->translatedFormat('d F Y, H:i') }}<br>
                {{ $order->ticket->concert->venue->name }}, {{ $order->ticket->concert->venue->city }}<br>
                {{ $order->ticket->name }} x {{ $order->quantity }}<br>
                {{ __('messages.total') }}: Rp{{ number_format($order->total, 0, ',', '.') }}
            </p>

            {{-- e-tiket cuma muncul kalau udah dibayar --}}
            @if ($order->status == 'paid')
                <div class="alert alert-success text-center mb-0">
                    E-Ticket<br>
                    <strong class="fs-3">{{ $order->ticket_code }}</strong>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection