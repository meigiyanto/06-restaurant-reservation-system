<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyReservationController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = $request->user()->reservations()
            ->with('restaurantTable')
            ->orderByDesc('starts_at')
            ->paginate(10);

        return view('reservations.mine', compact('reservations'));
    }

    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 403, 'Anda hanya bisa membatalkan reservasi milik sendiri.');

        if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Reservasi dengan status '.$reservation->statusLabel().' tidak bisa dibatalkan dari halaman ini.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', "Reservasi {$reservation->booking_code} berhasil dibatalkan. Meja kini bebas untuk tamu lain.");
    }
}
