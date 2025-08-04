<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
    <!-- Pilih salah satu cara berikut: -->
    
    <!-- Cara 1: Menggunakan Vite (rekomendasi Laravel 9+) -->
    @vite(['resources/css/app.css'])
    
    <!-- Atau Cara 2: Menggunakan asset() -->
    <!-- <link href="{{ asset('build/assets/app.css') }}" rel="stylesheet"> -->
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        @yield('content')
    </div>
    
    <!-- Scripts -->
    @vite(['resources/js/app.js'])
</body>
</html>