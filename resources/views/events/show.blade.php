@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Event</h1>

    <div class="card">
        <div class="card-body">
            <h3 class="card-title">{{ $event->title }}</h3>
            <p class="card-text">{{ $event->description }}</p>
            <p class="card-text"><strong>Tanggal:</strong> {{ $event->date }}</p>
        </div>
    </div>

    <a href="{{ route('events.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar</a>
</div>
@endsection
