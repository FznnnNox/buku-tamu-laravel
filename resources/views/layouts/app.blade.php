<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Buku Tamu')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    * {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
    }
</style>

<body class="text-gray-800 min-h-screen flex flex-col">
    <nav class="glass-effect p-6 shadow-md flex justify-between items-center">
        <h1 class="text-xl font-bold bg-gradient-to-r from-sky-600 to-red-500 bg-clip-text text-transparent">
            📖 Buku Tamu Admin
        </h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('dashboard') }}" class="text-gray-700 font-medium hover:text-sky-600 transition">
                Dashboard
            </a>
            <a href="{{ route('tamu.index') }}" class="text-gray-700 font-medium hover:text-sky-600 transition">
                Daftar Tamu
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                    class="bg-gradient-to-r from-sky-500 to-red-500 text-white px-4 py-2 rounded-lg shadow hover:from-orange-600 hover:to-red-600 transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    {{-- Content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    @stack('script')
</body>

</html>
