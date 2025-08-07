@extends('layouts.app')

@section('content')
    <h1>Tambah Event</h1>
    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        <label>Nama:</label>
        <input type="text" name="name"><br>
        <label>Deskripsi:</label>
        <textarea name="description"></textarea><br>
        <button type="submit">Simpan</button>
    </form>
@endsection
