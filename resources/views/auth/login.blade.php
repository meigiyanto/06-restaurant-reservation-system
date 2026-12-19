@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="mx-auto max-w-md rounded-3xl border border-stone-200 bg-white p-8 shadow-sm">
    <h1 class="text-2xl font-extrabold">Masuk</h1>
    <p class="mt-1 text-sm text-stone-500">Untuk mengelola reservasi Anda, atau masuk sebagai admin.</p>
    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf
        <label class="block text-sm font-medium">Email
            <input type="email" name="email" required autofocus value="{{ old('email') }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Kata sandi
            <input type="password" name="password" required class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="rounded"> Ingat saya</label>
        <button class="w-full rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white hover:bg-amber-800">Masuk</button>
    </form>
    <div class="mt-5 rounded-xl bg-amber-50 p-3 text-xs text-amber-900">
        Akun demo: <strong>admin@demo.test</strong> / password (admin) · <strong>customer@demo.test</strong> / password (pelanggan)
    </div>
    <p class="mt-4 text-center text-sm text-stone-500">Belum punya akun? <a class="font-semibold text-amber-800 underline" href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
