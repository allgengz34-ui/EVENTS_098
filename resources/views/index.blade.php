@extends('layouts.app')

@section('content')
    <h1>Daftar Event</h1>
    <a href="{{ route('events.create') }}">Tambah Event</a>
    <ul>
        @foreach ($events as $event)
            <li>
                <a href="{{ route('events.show', $event) }}">{{ $event->name }}</a>
                <a href="{{ route('events.edit', $event) }}">Edit</a>
                <form action="{{ route('events.destroy', $event) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
