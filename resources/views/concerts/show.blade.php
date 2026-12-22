@extends('layouts.app')

@section('konten')
<div class="col-12 mb-4">
    <div class="concert-hero">
        {{-- poster yang sama dipakai sebagai latar buram --}}
        <img src="{{ asset('storage/'.$concert->poster) }}" class="concert-hero-bg" alt="" aria-hidden="true">

        <div class="row g-4 align-items-center position-relative p-3 p-md-4">
            <div class="col-8 col-sm-5 col-md-4 col-lg-3 mx-auto mx-md-0">
                <img src="{{ asset('storage/'.$concert->poster) }}" class="poster-detail rounded-3 shadow" alt="{{ $concert->title }}">
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                <span class="badge bg-primary">{{ $concert->category->name }}</span>
                <h1 class="h2 mt-2 mb-1">{{ $concert->title }}</h1>
                <p class="text-muted mb-4">{{ __('messages.by') }} {{ $concert->user->name }}</p>

                <div class="d-flex flex-wrap gap-4">
                    <div>
                        <span class="meta-label">{{ __('messages.date') }}</span>
                        <span class="meta-value">{{ $concert->date->translatedFormat('d F Y, H:i') }}</span>
                    </div>
                    <div>
                        <span class="meta-label">{{ __('messages.venue') }}</span>
                        <span class="meta-value">{{ $concert->venue->name }}, {{ $concert->venue->city }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12 col-lg-7 mb-4">
    <h2 class="h5 mb-3">{{ __('messages.ticket') }}</h2>

    @if ($concert->tickets->isEmpty())
        <p class="text-muted">{{ __('messages.no_ticket') }}</p>
    @else
    {{-- denah ilustrasi: tiket diurutin dari yang termahal ($i = 0), yang termahal paling dekat panggung.
         --ring dan --rings dipakai style.css buat ngitung ukuran tiap area lengkung --}}
    <div class="seatmap mb-2" role="img" aria-label="{{ __('messages.seat_map') }}">
        <div class="seatmap-zones">
            @foreach ($concert->tickets->sortByDesc('price')->values()->reverse() as $i => $t)
                <div class="zone zone-c{{ min($i, 4) }} @if ($t->quota < 1) zone-soldout @endif" style="--ring: {{ $i + 1 }}; --rings: {{ $concert->tickets->count() }}">
                    <span class="zone-label">{{ $t->name }}</span>
                </div>
            @endforeach
            <div class="stage">{{ __('messages.stage') }}</div>
        </div>
    </div>
    <p class="small text-muted mb-4">{{ __('messages.seat_map_note') }}</p>

    <div class="table-responsive">
        <table class="table ticket-table align-middle">
            <thead>
                <tr>
                    <th scope="col">{{ __('messages.ticket') }}</th>
                    <th scope="col">{{ __('messages.price') }}</th>
                    <th scope="col">{{ __('messages.quota') }}</th>
                    <th scope="col">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                {{-- urutan sama kayak denah, kotak warna nyambungin baris tabel ke area di denah --}}
                @foreach ($concert->tickets->sortByDesc('price')->values() as $i => $t)
                <tr>
                    <td class="ticket-name"><span class="zone-swatch zone-c{{ min($i, 4) }} @if ($t->quota < 1) zone-soldout @endif" aria-hidden="true"></span>{{ $t->name }}</td>
                    <td class="ticket-price">Rp{{ number_format($t->price, 0, ',', '.') }}</td>
                    <td class="text-muted">{{ $t->quota }}</td>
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
    @endif
</div>

<div class="col-12 col-lg-5 mb-4">
    <h2 class="h5 mb-3">{{ __('messages.about_concert') }}</h2>
    <p class="text-muted">{{ $concert->description }}</p>
</div>
@endsection
