<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
</head>
<body>
    <h1>Edit Event</h1>

    <form action="{{ route('events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Judul:</label><br>
        <input type="text" name="title" id="title" value="{{ $event->title }}" required><br><br>

        <label for="description">Deskripsi:</label><br>
        <textarea name="description" id="description" rows="4" required>{{ $event->description }}</textarea><br><br>

        <label for="date">Tanggal:</label><br>
        <input type="date" name="date" id="date" value="{{ $event->date }}" required><br><br>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('events.index') }}">← Kembali</a>
</body>
</html>

