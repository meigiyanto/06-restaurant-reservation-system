@extends('layouts.app')
@section('title', 'Reservasi Diterima')
@section('content')
<div class="mx-auto max-w-xl rounded-3xl border border-emerald-200 bg-white p-8 text-center shadow-sm">
    <svg class="mx-auto h-14 w-14 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
    <h1 class="mt-3 text-3xl font-extrabold">Reservasi diterima!</h1>
    <p class="mt-2 text-stone-500">Status saat ini <strong>{{ $reservation->statusLabel() }}</strong> — admin akan mengonfirmasi. Simpan kode booking berikut dan tunjukkan saat tiba.</p>
    <p class="mt-5 inline-block rounded-2xl bg-amber-50 px-6 py-3 font-mono text-2xl font-bold tracking-wider text-amber-900">{{ $reservation->booking_code }}</p>
    <dl class="mx-auto mt-6 max-w-sm space-y-2 text-left text-sm">
        <div class="flex justify-between gap-4"><dt class="text-stone-500">Nama</dt><dd class="font-semibold">{{ $reservation->guest_name }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-stone-500">Meja</dt><dd class="font-semibold">{{ $reservation->restaurantTable->code }} · {{ $reservation->restaurantTable->name }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-stone-500">Waktu</dt><dd class="font-semibold">{{ $reservation->starts_at->translatedFormat('l, d F Y') }} · {{ $reservation->starts_at->format('H.i') }}–{{ $reservation->ends_at->format('H.i') }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-stone-500">Tamu</dt><dd class="font-semibold">{{ $reservation->guests }} orang</dd></div>
    </dl>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
        @auth<a href="{{ route('my.reservations') }}" class="rounded-lg bg-amber-700 px-4 py-2 font-semibold text-white hover:bg-amber-800">Lihat Reservasi Saya</a>@endauth
        <a href="{{ route('home') }}" class="rounded-lg border border-stone-300 px-4 py-2 font-semibold hover:bg-stone-100">Kembali ke Beranda</a>
    </div>
</div>
@endsection
