{{-- kartu konser, dipakai di home dan daftar konser. Butuh variabel $c --}}
<div class="card concert-card h-100">
    <div class="poster-wrap">
        <img src="{{ asset('storage/'.$c->poster) }}" class="poster-img" alt="{{ $c->title }}">
        <span class="badge bg-primary poster-badge">{{ $c->category->name }}</span>
    </div>
    <div class="card-body d-flex flex-column p-3">
        <p class="concert-date mb-1">{{ $c->date->translatedFormat('d M Y, H:i') }}</p>
        <h5 class="card-title">{{ $c->title }}</h5>
        <p class="card-text text-muted small">{{ $c->venue->name }}, {{ $c->venue->city }}</p>
        {{-- stretched-link bikin seluruh kartu bisa diklik --}}
        <a href="/concert/{{ $c->id }}" class="btn btn-primary btn-sm w-100 mt-auto stretched-link">{{ __('messages.tb_detail') }}</a>
    </div>
</div>
