@extends('layouts.app')

@section('content')
    <h1>Edit Event</h1>
    <form action="{{ route('events.update', $event) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama:</label>
        <input type="text" name="name" value="{{ $event->name }}"><br>
        <label>Deskripsi:</label>
        <textarea name="description">{{ $event->description }}</textarea><br>
        <button type="submit">Update</button>
    </form>
@endsection
