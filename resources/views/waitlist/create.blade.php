@extends('layouts.app')
@section('title', 'Daftar Tunggu')
@section('content')
<div class="mx-auto max-w-2xl">
    <h1 class="text-3xl font-extrabold">Gabung daftar tunggu</h1>
    <p class="mt-1 text-stone-500">Tidak kebagian meja? Tinggalkan nama dan nomor telepon — kami hubungi bila ada meja yang bebas pada jam pilihan Anda.</p>

    <form method="POST" action="{{ route('waitlist.store') }}" class="mt-6 space-y-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        @csrf
        <label class="block text-sm font-medium">Nama *
            <input name="name" required value="{{ old('name', auth()->user()?->name) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Nomor telepon / WhatsApp *
            <input name="phone" required value="{{ old('phone') }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2" placeholder="0812…">
        </label>
        <div class="grid gap-4 sm:grid-cols-3">
            <label class="block text-sm font-medium">Tanggal *
                <input type="date" name="date" required min="{{ now()->toDateString() }}" value="{{ old('date', $date) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
            </label>
            <label class="block text-sm font-medium">Jam *
                <select name="time" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
                    @foreach($slots as $slot)<option value="{{ $slot }}" @selected(old('time', $time) === $slot)>{{ str_replace(':', '.', $slot) }}</option>@endforeach
                </select>
            </label>
            <label class="block text-sm font-medium">Jumlah tamu *
                <input type="number" name="guests" required min="1" max="20" value="{{ old('guests', $guests) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
            </label>
        </div>
        <label class="block text-sm font-medium">Catatan (opsional)
            <textarea name="notes" rows="2" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2" placeholder="Mis. lebih suka meja teras">{{ old('notes') }}</textarea>
        </label>
        <button class="w-full rounded-lg bg-amber-700 px-4 py-3 font-semibold text-white hover:bg-amber-800">Masuk Daftar Tunggu</button>
    </form>
</div>
@endsection
