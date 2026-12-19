@extends('layouts.app')
@section('title', 'Cek Ketersediaan')
@section('content')
<h1 class="text-3xl font-extrabold">Cek ketersediaan meja</h1>
<p class="mt-1 text-stone-500">Meja yang tampil adalah meja aktif berkapasitas cukup dan bebas bentrok selama 2 jam dari jam mulai pilihan Anda.</p>

<form method="GET" action="{{ route('availability') }}" class="mt-6 grid gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:grid-cols-4">
    <label class="text-sm font-medium">Tanggal
        <input type="date" name="date" required min="{{ now()->toDateString() }}" value="{{ $date }}" class="mt-1 w-full rounded-lg border-stone-300 px-3 py-2 ring-amber-500 focus:ring-2">
    </label>
    <label class="text-sm font-medium">Jam mulai
        <select name="time" class="mt-1 w-full rounded-lg border-stone-300 px-3 py-2 ring-amber-500 focus:ring-2">
            @foreach($slots as $slot)<option value="{{ $slot }}" @selected($slot === $time)>{{ str_replace(':', '.', $slot) }}</option>@endforeach
        </select>
    </label>
    <label class="text-sm font-medium">Jumlah tamu
        <input type="number" name="guests" required min="1" max="20" value="{{ $guests }}" class="mt-1 w-full rounded-lg border-stone-300 px-3 py-2 ring-amber-500 focus:ring-2">
    </label>
    <button class="self-end rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white hover:bg-amber-800">Cari Meja</button>
</form>

@if($searched)
    <h2 class="mt-8 text-xl font-bold">
        {{ $tables->count() }} meja tersedia
        <span class="font-normal text-stone-500">· {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }} · {{ str_replace(':', '.', $time) }}–{{ $endsAt->format('H.i') }} · {{ $guests }} tamu</span>
    </h2>

    @if($tables->isEmpty())
        <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-6">
            <p class="font-semibold text-amber-900">Maaf, belum ada meja yang cocok pada jam tersebut.</p>
            <p class="mt-1 text-sm text-amber-800">Coba jam lain, atau bergabung ke daftar tunggu — kami hubungi bila ada meja yang bebas.</p>
            <a href="{{ route('waitlist.create', ['date' => $date, 'time' => $time, 'guests' => $guests]) }}" class="mt-4 inline-block rounded-lg bg-amber-700 px-4 py-2 font-semibold text-white hover:bg-amber-800">Gabung Daftar Tunggu</a>
        </div>
    @else
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($tables as $table)
                <article class="flex flex-col rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">{{ $table->code }}</span>
                        <span class="text-xs font-medium text-stone-500">{{ $table->area }}</span>
                    </div>
                    <h3 class="mt-3 font-bold">{{ $table->name }}</h3>
                    <p class="mt-1 flex-1 text-sm text-stone-500">{{ $table->description }}</p>
                    <p class="mt-3 text-sm font-semibold text-amber-800">Kapasitas {{ $table->capacity }} tamu</p>
                    <a href="{{ route('reservations.create', ['table_id' => $table->id, 'date' => $date, 'time' => $time, 'guests' => $guests]) }}" class="mt-4 rounded-lg bg-amber-700 px-4 py-2 text-center font-semibold text-white hover:bg-amber-800">Reservasi Meja Ini</a>
                </article>
            @endforeach
        </div>
    @endif
@endif
@endsection
