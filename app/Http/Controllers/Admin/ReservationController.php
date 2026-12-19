<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = Reservation::query()
            ->with(['restaurantTable', 'user'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('reservation_date', $request->date))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->search.'%';
                $q->where(fn ($inner) => $inner
                    ->where('booking_code', 'like', $term)
                    ->orWhere('guest_name', 'like', $term)
                    ->orWhere('guest_phone', 'like', $term));
            })
            ->orderByDesc('starts_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'statuses' => Reservation::LABELS,
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Reservation::STATUSES)],
        ]);

        if (! $reservation->canTransitionTo($validated['status'])) {
            $allowed = collect($reservation->allowedTransitions())
                ->map(fn ($s) => Reservation::LABELS[$s])->implode(', ');

            return back()->with('error', $allowed === ''
                ? "Reservasi {$reservation->booking_code} sudah berstatus akhir ({$reservation->statusLabel()}) dan tidak bisa diubah lagi."
                : "Perubahan dari {$reservation->statusLabel()} ke ".Reservation::LABELS[$validated['status']]." tidak diperbolehkan. Pilihan yang sah: {$allowed}.");
        }

        $reservation->update(['status' => $validated['status']]);

        return back()->with('success', "Reservasi {$reservation->booking_code} kini berstatus {$reservation->statusLabel()}.");
    }
}
