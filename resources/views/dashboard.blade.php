@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Selamat datang di Dashboard</h1>
    <p>Anda berhasil login.</p>
    <a href="{{ route('events.index') }}" class="btn btn-primary">Lihat Event</a>
</div>
@endsection
