@extends('layouts.app')
@section('title', 'Reservasi Saya')
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <h1 class="text-3xl font-extrabold">Reservasi saya</h1>
    <a href="{{ route('availability') }}" class="ml-auto rounded-lg bg-amber-700 px-4 py-2 font-semibold text-white hover:bg-amber-800">+ Reservasi Baru</a>
</div>

<div class="mt-6 overflow-x-auto rounded-2xl border border-stone-200 bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-100 text-stone-600"><tr>
            <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Meja</th><th class="px-4 py-3">Waktu</th>
            <th class="px-4 py-3">Tamu</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th>
        </tr></thead>
        <tbody class="divide-y divide-stone-100">
        @forelse($reservations as $reservation)
            <tr>
                <td class="px-4 py-3 font-mono font-semibold">{{ $reservation->booking_code }}</td>
                <td class="px-4 py-3">{{ $reservation->restaurantTable->code }} · {{ $reservation->restaurantTable->name }}</td>
                <td class="px-4 py-3">{{ $reservation->starts_at->translatedFormat('d M Y') }} · {{ $reservation->starts_at->format('H.i') }}–{{ $reservation->ends_at->format('H.i') }}</td>
                <td class="px-4 py-3">{{ $reservation->guests }}</td>
                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">{{ $reservation->statusLabel() }}</span></td>
                <td class="px-4 py-3 text-right">
                    @if(in_array($reservation->status, ['pending', 'confirmed']))
                        <form method="POST" action="{{ route('my.reservations.cancel', $reservation) }}" onsubmit="return confirm('Batalkan reservasi {{ $reservation->booking_code }}?')">
                            @csrf
                            <button class="rounded-lg border border-red-300 px-3 py-1.5 font-semibold text-red-700 hover:bg-red-50">Batalkan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-stone-500">Belum ada reservasi atas akun ini. <a class="font-semibold text-amber-800 underline" href="{{ route('availability') }}">Cek meja kosong</a> untuk mulai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reservations->links() }}</div>
@endsection
