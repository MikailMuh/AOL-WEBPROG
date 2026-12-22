@extends('layouts.app')

@section('konten')
<div class="col-12 col-md-8 col-lg-6 mx-auto">
    <h3>{{ __('messages.payment') }}</h3>
    <p>
        {{ $order->ticket->concert->title }}<br>
        {{ $order->ticket->name }} x {{ $order->quantity }}<br>
        {{ __('messages.total') }}: <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
    </p>

    <form action="/order/pay" method="post" class="form-control mb-2">
        @csrf
        @method('put')

        <input type="hidden" name="order_id" value="{{ $order->id }}">

        <label for="payment_method" class="form-label">{{ __('messages.payment_method') }}</label>
        <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
            <option value="transfer">Transfer Bank</option>
            <option value="ewallet">E-Wallet</option>
            <option value="qris">QRIS</option>
        </select>
        @error('payment_method')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_pay') }}</button>
    </form>

    <form action="/order/cancel/{{ $order->id }}" method="post">
        @csrf
        @method('put')

        <button type="submit" class="btn btn-danger" data-confirm="{{ __('messages.confirm_cancel') }}" onclick="return confirm(this.dataset.confirm)">{{ __('messages.tb_cancel') }}</button>
    </form>
</div>
@endsection