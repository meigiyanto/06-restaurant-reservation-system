@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="overflow-hidden rounded-3xl bg-gradient-to-br from-amber-900 via-orange-800 to-amber-600 px-6 py-12 text-white shadow-lg sm:px-10">
    <p class="text-sm font-semibold uppercase tracking-widest text-amber-200">Restoran Nusantara · Demo Reservasi</p>
    <h1 class="mt-2 max-w-2xl text-4xl font-extrabold leading-tight sm:text-5xl">Senja yang hangat, meja yang pasti menunggu.</h1>
    <p class="mt-4 max-w-2xl text-amber-50">{{ config('restaurant.tagline') }} Pilih tanggal, jam, dan jumlah tamu — sistem hanya menawarkan meja berkapasitas cukup yang benar-benar bebas pada jam itu.</p>

    <form method="GET" action="{{ route('availability') }}" class="mt-8 grid gap-3 rounded-2xl bg-white/95 p-4 text-stone-800 shadow sm:grid-cols-4">
        <label class="text-sm font-medium">Tanggal
            <input type="date" name="date" required min="{{ now()->toDateString() }}" value="{{ now()->addDay()->toDateString() }}" class="mt-1 w-full rounded-lg border-stone-300 px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="text-sm font-medium">Jam mulai
            <select name="time" class="mt-1 w-full rounded-lg border-stone-300 px-3 py-2 ring-amber-500 focus:ring-2">
                @foreach($slots as $slot)<option value="{{ $slot }}" @selected($slot === '18:00')>{{ str_replace(':', '.', $slot) }}</option>@endforeach
            </select>
        </label>
        <label class="text-sm font-medium">Jumlah tamu
            <input type="number" name="guests" required min="1" max="20" value="2" class="mt-1 w-full rounded-lg border-stone-300 px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <button class="self-end rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white hover:bg-amber-800">Cek Meja Kosong</button>
    </form>
    <p class="mt-3 text-xs text-amber-100">Setiap reservasi berdurasi 2 jam. Tamu dapat memesan tanpa akun; masuk akun untuk mengelola reservasi Anda.</p>
</section>

<section class="mt-10">
    <h2 class="text-2xl font-bold">Pilihan meja kami</h2>
    <p class="mt-1 text-stone-500">Dari meja berdua di jendela sampai ruang privat untuk sepuluh orang.</p>
    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse($tables as $table)
            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">{{ $table->code }}</span>
                    <span class="text-xs font-medium text-stone-500">{{ $table->area }}</span>
                </div>
                <h3 class="mt-3 font-bold">{{ $table->name }}</h3>
                <p class="mt-1 text-sm text-stone-500">{{ $table->description }}</p>
                <p class="mt-3 text-sm font-semibold text-amber-800">Kapasitas {{ $table->capacity }} tamu</p>
            </article>
        @empty
            <p class="text-stone-500">Belum ada meja aktif. Jalankan seeder demo untuk mengisi data.</p>
        @endforelse
    </div>
</section>

<section class="mt-10 grid gap-4 md:grid-cols-3">
    @foreach([
        ['1 · Pilih waktu', 'Tentukan tanggal, jam mulai dari slot operasional, dan jumlah tamu.'],
        ['2 · Lihat meja bebas', 'Hanya meja aktif berkapasitas cukup dan bebas bentrok selama 2 jam yang ditampilkan.'],
        ['3 · Simpan kode booking', 'Reservasi berstatus menunggu sampai admin mengonfirmasi. Tunjukkan kode saat tiba.'],
    ] as [$title, $body])
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <h3 class="font-bold text-amber-900">{{ $title }}</h3>
            <p class="mt-1 text-sm text-stone-500">{{ $body }}</p>
        </div>
    @endforeach
</section>
@endsection
