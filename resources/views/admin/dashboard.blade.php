@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="text-3xl font-extrabold">Dashboard admin</h1>
<p class="mt-1 text-stone-500">{{ now()->translatedFormat('l, d F Y') }} · Ringkasan operasional hari ini.</p>
@include('admin._nav')

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    @foreach([
        ['Reservasi hari ini', $todayCount, 'Tidak termasuk batal / no-show'],
        ['Menunggu konfirmasi', $pendingCount, 'Perlu ditindaklanjuti'],
        ['Meja aktif', $activeTables, 'Siap ditawarkan ke tamu'],
        ['Okupansi hari ini', $occupancyPercent.'%', $occupiedTables.' dari '.$activeTables.' meja terpakai hari ini'],
        ['Daftar tunggu', $waitingCount, 'Menunggu, tanggal hari ini ke depan'],
    ] as [$label, $value, $hint])
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-stone-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-extrabold text-amber-900">{{ $value }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ $hint }}</p>
        </div>
    @endforeach
</div>
<p class="mt-3 text-xs text-stone-500">Definisi okupansi: jumlah meja aktif berbeda yang memiliki minimal satu reservasi tidak-batal pada tanggal tersebut, dibagi total meja aktif. Rincian per slot ada di Laporan Okupansi.</p>

<h2 class="mt-8 text-xl font-bold">Reservasi aktif terdekat</h2>
<div class="mt-3 overflow-x-auto rounded-2xl border border-stone-200 bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-100 text-stone-600"><tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Tamu</th><th class="px-4 py-3">Meja</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Status</th></tr></thead>
        <tbody class="divide-y divide-stone-100">
        @forelse($upcoming as $reservation)
            <tr>
                <td class="px-4 py-3 font-mono font-semibold">{{ $reservation->booking_code }}</td>
                <td class="px-4 py-3">{{ $reservation->guest_name }} ({{ $reservation->guests }} orang)</td>
                <td class="px-4 py-3">{{ $reservation->restaurantTable->code }} · {{ $reservation->restaurantTable->name }}</td>
                <td class="px-4 py-3">{{ $reservation->starts_at->translatedFormat('d M') }} · {{ $reservation->starts_at->format('H.i') }}–{{ $reservation->ends_at->format('H.i') }}</td>
                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">{{ $reservation->statusLabel() }}</span></td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-stone-500">Belum ada reservasi aktif.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
