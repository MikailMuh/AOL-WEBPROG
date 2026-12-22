@extends('layouts.dashboard')

@section('konten')
<h3>{{ __('messages.concert') }}</h3>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.title') }}</th>
                <th scope="col">{{ __('messages.organizer') }}</th>
                <th scope="col">{{ __('messages.date') }}</th>
                <th scope="col">{{ __('messages.venue') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($concerts as $c)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $c->title }}</td>
                <td>{{ $c->user->name }}</td>
                <td>{{ $c->date->translatedFormat('d F Y, H:i') }}</td>
                <td>{{ $c->venue->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection