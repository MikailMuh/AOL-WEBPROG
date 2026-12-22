@extends('layouts.app')

@section('konten')
<div class="col-12 col-md-8 col-lg-6 mx-auto">
    <h3>{{ $ticket->concert->title }}</h3>
    <p>{{ $ticket->name }}, Rp{{ number_format($ticket->price, 0, ',', '.') }} ({{ __('messages.quota') }}: {{ $ticket->quota }})</p>

    <form action="/order/process" method="post" class="form-control">
        @csrf

        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

        <label for="order_quantity" class="form-label">{{ __('messages.quantity') }}</label>
        <input type="number" name="order_quantity" id="order_quantity" min="1" max="5" class="form-control @error('order_quantity') is-invalid @enderror" value="{{ old('order_quantity', 1) }}">
        @error('order_quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <p class="mt-2">{{ __('messages.total') }}: <strong id="total"></strong></p>

        <button type="submit" class="btn btn-primary">{{ __('messages.tb_checkout') }}</button>
    </form>
</div>

<script>
    const quantity = document.getElementById('order_quantity');

    function showTotal(){
        document.getElementById('total').innerText = 'Rp' + (quantity.value * {{ $ticket->price }}).toLocaleString('id-ID');
    }

    quantity.addEventListener('input', showTotal);
    showTotal();
</script>
@endsection