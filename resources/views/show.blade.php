@extends('layouts.app')

@section('content')
    <h1>{{ $event->name }}</h1>
    <p>{{ $event->description }}</p>
    <a href="{{ route('events.edit', $event) }}">Edit</a>
    <a href="{{ route('events.index') }}">Kembali</a>
@endsection
