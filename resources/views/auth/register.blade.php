@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="mx-auto max-w-md rounded-3xl border border-stone-200 bg-white p-8 shadow-sm">
    <h1 class="text-2xl font-extrabold">Buat akun</h1>
    <p class="mt-1 text-sm text-stone-500">Dengan akun, reservasi Anda tersimpan dan bisa dibatalkan sendiri.</p>
    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf
        <label class="block text-sm font-medium">Nama
            <input name="name" required autofocus value="{{ old('name') }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Email
            <input type="email" name="email" required value="{{ old('email') }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Kata sandi (min. 8 karakter)
            <input type="password" name="password" required class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Ulangi kata sandi
            <input type="password" name="password_confirmation" required class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <button class="w-full rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white hover:bg-amber-800">Daftar</button>
    </form>
    <p class="mt-4 text-center text-sm text-stone-500">Sudah punya akun? <a class="font-semibold text-amber-800 underline" href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
