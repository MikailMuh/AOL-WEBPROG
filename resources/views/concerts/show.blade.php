@extends('layouts.app')

@section('konten')
<div class="col-12 col-md-5 mb-3">
    <img src="{{ asset('storage/'.$concert->poster) }}" class="img-fluid rounded" alt="{{ $concert->title }}">
</div>

<div class="col-12 col-md-7">
    <span class="badge bg-primary">{{ $concert->category->name }}</span>
    <h3 class="mt-2">{{ $concert->title }}</h3>
    <p class="text-muted">by {{ $concert->user->name }}</p>
    <p>{{ $concert->date->translatedFormat('d F Y, H:i') }}<br>{{ $concert->venue->name }}, {{ $concert->venue->city }}</p>
    <p>{{ $concert->description }}</p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">{{ __('messages.ticket') }}</th>
                    <th scope="col">{{ __('messages.price') }}</th>
                    <th scope="col">{{ __('messages.quota') }}</th>
                    <th scope="col">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($concert->tickets as $t)
                <tr>
                    <td>{{ $t->name }}</td>
                    <td>Rp{{ number_format($t->price, 0, ',', '.') }}</td>
                    <td>{{ $t->quota }}</td>
                    <td>
                        @if ($t->quota < 1 || $concert->date->isPast())
                            <span class="badge bg-secondary">{{ __('messages.sold_out') }}</span>
                        @elseif (!auth()->check() || auth()->user()->role == 'customer')
                            {{-- belum login: dilempar ke login, lalu balik lagi ke checkout --}}
                            <a href="/order/checkout/{{ $t->id }}" class="btn btn-primary">{{ __('messages.tb_buy') }}</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection