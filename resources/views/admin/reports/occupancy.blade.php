@extends('layouts.app')
@section('title', 'Laporan Okupansi')
@section('content')
<h1 class="text-3xl font-extrabold">Laporan okupansi</h1>
@include('admin._nav')

<form method="GET" class="mb-5 flex flex-wrap items-end gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
    <label class="text-sm font-medium">Tanggal
        <input type="date" name="date" value="{{ $date }}" class="mt-1 block rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
    </label>
    <button class="rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white hover:bg-amber-800">Lihat Laporan</button>
</form>

<div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
    <strong>Cara membaca:</strong> okupansi harian = meja aktif berbeda yang memiliki minimal satu reservasi
    berstatus Menunggu/Terkonfirmasi/Check-in/Selesai pada tanggal itu, dibagi total meja aktif ({{ $activeTables }} meja).
    Baris per slot menghitung meja berbeda yang jendela reservasinya tumpang tindih dengan slot 2 jam tersebut,
    jadi satu reservasi dapat terhitung di dua slot berurutan.
</div>

<div class="mt-5 grid gap-4 sm:grid-cols-4">
    @foreach([
        ['Okupansi '.$date, $occupancyPercent.'%', $occupiedTables.' dari '.$activeTables.' meja'],
        ['Total reservasi', $totalReservations, 'Tidak termasuk batal / no-show'],
        ['Total tamu', $totalGuests, 'Jumlah orang dari reservasi terhitung'],
        ['Meja aktif', $activeTables, 'Penyebut okupansi'],
    ] as [$label, $value, $hint])
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-stone-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-extrabold text-amber-900">{{ $value }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ $hint }}</p>
        </div>
    @endforeach
</div>

<h2 class="mt-8 text-xl font-bold">Per slot jam — {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</h2>
<div class="mt-3 overflow-x-auto rounded-2xl border border-stone-200 bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-100 text-stone-600"><tr><th class="px-4 py-3">Slot</th><th class="px-4 py-3">Reservasi</th><th class="px-4 py-3">Tamu</th><th class="px-4 py-3">Meja terpakai</th><th class="px-4 py-3">Okupansi slot</th><th class="px-4 py-3 w-48"></th></tr></thead>
        <tbody class="divide-y divide-stone-100">
        @foreach($slots as $row)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ str_replace(':', '.', $row['slot']) }}–{{ str_replace(':', '.', $row['ends']) }}</td>
                <td class="px-4 py-3">{{ $row['reservations'] }}</td>
                <td class="px-4 py-3">{{ $row['guests'] }}</td>
                <td class="px-4 py-3">{{ $row['tables'] }} / {{ $activeTables }}</td>
                <td class="px-4 py-3 font-bold text-amber-900">{{ $row['percent'] }}%</td>
                <td class="px-4 py-3"><div class="h-2.5 overflow-hidden rounded-full bg-stone-200"><div class="h-full rounded-full bg-amber-600" style="width: {{ $row['percent'] }}%"></div></div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<h2 class="mt-8 text-xl font-bold">7 hari terakhir (s.d. {{ $date }})</h2>
<div class="mt-3 overflow-x-auto rounded-2xl border border-stone-200 bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-100 text-stone-600"><tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Reservasi</th><th class="px-4 py-3">Tamu</th><th class="px-4 py-3">Meja terpakai</th><th class="px-4 py-3">Okupansi</th></tr></thead>
        <tbody class="divide-y divide-stone-100">
        @foreach($week as $row)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ \Carbon\Carbon::parse($row['date'])->translatedFormat('l, d M Y') }}</td>
                <td class="px-4 py-3">{{ $row['reservations'] }}</td>
                <td class="px-4 py-3">{{ $row['guests'] }}</td>
                <td class="px-4 py-3">{{ $row['tables'] }} / {{ $activeTables }}</td>
                <td class="px-4 py-3 font-bold text-amber-900">{{ $row['percent'] }}%</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
