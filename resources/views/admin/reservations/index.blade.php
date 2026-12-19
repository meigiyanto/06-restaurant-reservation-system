@extends('layouts.app')
@section('title', 'Reservasi (Admin)')
@section('content')
<h1 class="text-3xl font-extrabold">Semua reservasi</h1>
@include('admin._nav')

<form method="GET" class="mb-5 grid gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:grid-cols-4">
    <label class="text-sm font-medium">Tanggal
        <input type="date" name="date" value="{{ request('date') }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
    </label>
    <label class="text-sm font-medium">Status
        <select name="status" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
            <option value="">Semua status</option>
            @foreach($statuses as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach
        </select>
    </label>
    <label class="text-sm font-medium">Cari kode / nama / telepon
        <input name="search" value="{{ request('search') }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2" placeholder="DS-…">
    </label>
    <div class="flex items-end gap-2">
        <button class="rounded-lg bg-amber-700 px-4 py-2.5 font-semibold text-white hover:bg-amber-800">Filter</button>
        <a href="{{ route('admin.reservations.index') }}" class="rounded-lg border border-stone-300 px-4 py-2.5 font-semibold hover:bg-stone-100">Reset</a>
    </div>
</form>

<div class="overflow-x-auto rounded-2xl border border-stone-200 bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-100 text-stone-600"><tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Tamu</th><th class="px-4 py-3">Meja</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Ubah status</th></tr></thead>
        <tbody class="divide-y divide-stone-100">
        @forelse($reservations as $reservation)
            <tr>
                <td class="px-4 py-3 font-mono font-semibold">{{ $reservation->booking_code }}</td>
                <td class="px-4 py-3">{{ $reservation->guest_name }}<span class="block text-xs text-stone-500">{{ $reservation->guest_phone }} · {{ $reservation->guests }} tamu</span>
                    @if($reservation->notes)<span class="block text-xs italic text-stone-500">{{ $reservation->notes }}</span>@endif
                </td>
                <td class="px-4 py-3">{{ $reservation->restaurantTable->code }} · {{ $reservation->restaurantTable->name }}</td>
                <td class="px-4 py-3">{{ $reservation->starts_at->translatedFormat('d M Y') }}<span class="block text-xs text-stone-500">{{ $reservation->starts_at->format('H.i') }}–{{ $reservation->ends_at->format('H.i') }}</span></td>
                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">{{ $reservation->statusLabel() }}</span></td>
                <td class="px-4 py-3">
                    @if($reservation->allowedTransitions())
                        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="rounded-lg px-2 py-1.5 text-sm ring-amber-500 focus:ring-2">
                                @foreach($reservation->allowedTransitions() as $next)
                                    <option value="{{ $next }}">{{ \App\Models\Reservation::LABELS[$next] }}</option>
                                @endforeach
                            </select>
                            <button class="rounded-lg bg-amber-700 px-3 py-1.5 font-semibold text-white hover:bg-amber-800">Simpan</button>
                        </form>
                    @else
                        <span class="text-xs text-stone-400">Status akhir</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-stone-500">Tidak ada reservasi yang cocok dengan filter.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reservations->links() }}</div>
<p class="mt-2 text-xs text-stone-500">Alur status: Menunggu → Terkonfirmasi → Check-in → Selesai. Dari Menunggu/Terkonfirmasi juga bisa Dibatalkan atau No-show. Status akhir tidak bisa diubah lagi.</p>
@endsection
