@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.dashboard') }}</h3>

<div class="row">
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card card-body">
            {{ __('messages.user') }}
            <h3>{{ $total_user }}</h3>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card card-body">
            {{ __('messages.concert') }}
            <h3>{{ $total_concert }}</h3>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card card-body">
            {{ __('messages.order') }}
            <h3>{{ $total_order }}</h3>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3 mb-3">
        <div class="card card-body">
            {{ __('messages.income') }}
            <h3>Rp{{ number_format($total_income, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

@include('partials.sales')
@endsection