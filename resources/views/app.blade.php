<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Event Planner')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Tambahkan Tailwind CSS jika pakai Vite -->
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Event Planner</h1>
        @yield('content')
    </div>
</body>
</html>
