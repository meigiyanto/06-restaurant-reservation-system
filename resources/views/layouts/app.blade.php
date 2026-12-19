<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Reservasi') — {{ config('restaurant.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-800 antialiased">
<header class="bg-gradient-to-r from-amber-900 via-amber-800 to-orange-700 text-white shadow">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-5 gap-y-2 px-4 py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-bold tracking-tight">
            <svg class="h-7 w-7 text-amber-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 17h16M5 17a7 7 0 0 1 14 0M12 10V8M10 6h4M3 21h18"/></svg>
            {{ config('restaurant.name') }}
        </a>
        <nav class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
            <a class="hover:text-amber-200" href="{{ route('availability') }}">Cek Ketersediaan</a>
            <a class="hover:text-amber-200" href="{{ route('waitlist.create') }}">Daftar Tunggu</a>
            @auth
                <a class="hover:text-amber-200" href="{{ route('my.reservations') }}">Reservasi Saya</a>
                @if(auth()->user()->isAdmin())
                    <a class="rounded-full bg-white/15 px-3 py-1 font-semibold hover:bg-white/25" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @endif
            @endauth
        </nav>
        <div class="ml-auto flex items-center gap-3 text-sm">
            @auth
                <span class="hidden sm:inline">Halo, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-full bg-white px-3 py-1 font-semibold text-amber-900 hover:bg-amber-100">Keluar</button>
                </form>
            @else
                <a class="hover:text-amber-200" href="{{ route('login') }}">Masuk</a>
                <a class="rounded-full bg-white px-3 py-1 font-semibold text-amber-900 hover:bg-amber-100" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl px-4 py-8">
    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-900">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-900">
            <p class="font-semibold">Periksa kembali isian berikut:</p>
            <ul class="mt-1 list-inside list-disc text-sm">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-t border-stone-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap gap-2 px-4 py-5 text-sm text-stone-500">
        <span>{{ config('restaurant.name') }} — restoran demo fiktif untuk portofolio.</span>
        <span class="ml-auto">Buka setiap hari 10.00–22.00 · Setiap reservasi berdurasi 2 jam.</span>
    </div>
</footer>
</body>
</html>
