@extends('layouts.app')
@section('title', 'Buat Reservasi')
@section('content')
<div class="mx-auto max-w-2xl">
    <h1 class="text-3xl font-extrabold">Buat reservasi</h1>
    <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <p class="font-bold text-amber-900">{{ $table->code }} · {{ $table->name }} <span class="font-normal text-amber-800">({{ $table->area }}, kapasitas {{ $table->capacity }})</span></p>
        <p class="mt-1 text-sm text-amber-800">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }} · {{ str_replace(':', '.', $time) }}–{{ $endsAt->format('H.i') }} · {{ $guests }} tamu</p>
        <a class="mt-2 inline-block text-sm font-semibold text-amber-900 underline" href="{{ route('availability', ['date' => $date, 'time' => $time, 'guests' => $guests]) }}">← Pilih meja / jam lain</a>
    </div>

    <form method="POST" action="{{ route('reservations.store') }}" class="mt-6 space-y-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        @csrf
        <input type="hidden" name="restaurant_table_id" value="{{ $table->id }}">
        <input type="hidden" name="reservation_date" value="{{ $date }}">
        <input type="hidden" name="start_time" value="{{ $time }}">
        <input type="hidden" name="guests" value="{{ $guests }}">

        <label class="block text-sm font-medium">Nama pemesan *
            <input name="guest_name" required value="{{ old('guest_name', auth()->user()?->name) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2" placeholder="Nama lengkap">
        </label>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-sm font-medium">Nomor telepon / WhatsApp *
                <input name="guest_phone" required value="{{ old('guest_phone') }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2" placeholder="0812…">
            </label>
            <label class="block text-sm font-medium">Email (opsional)
                <input type="email" name="guest_email" value="{{ old('guest_email', auth()->user()?->email) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2" placeholder="nama@email.com">
            </label>
        </div>
        <label class="block text-sm font-medium">Catatan (opsional)
            <textarea name="notes" rows="3" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2" placeholder="Mis. kursi bayi, ulang tahun, alergi…">{{ old('notes') }}</textarea>
        </label>
        @guest
            <p class="text-sm text-stone-500">Anda memesan sebagai tamu. <a class="font-semibold text-amber-800 underline" href="{{ route('login') }}">Masuk akun</a> bila ingin mengelola reservasi dari halaman Reservasi Saya.</p>
        @endguest
        <button class="w-full rounded-lg bg-amber-700 px-4 py-3 font-semibold text-white hover:bg-amber-800">Kirim Reservasi</button>
        <p class="text-center text-xs text-stone-500">Meja dikunci saat formulir terkirim. Bila meja baru saja diambil tamu lain, kami akan memberi tahu dan Anda bisa memilih meja lain.</p>
    </form>
</div>
@endsection
