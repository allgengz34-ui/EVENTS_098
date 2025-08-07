@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📅 Daftar Event</h2>
        <a href="{{ route('events.create') }}" class="btn btn-primary">+ Tambah Event Baru</a>
    </div>

    @foreach ($events as $event)
        <div class="card mb-3">
            <div class="card-body">
                <h4 class="card-title">{{ $event->title }} <small class="text-muted">({{ $event->date }})</small></h4>
                <p class="card-text">{{ $event->description }}</p>
                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
