<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function create(Request $request): View
    {
        $validated = $request->validate([
            'table_id' => ['required', 'integer', 'exists:restaurant_tables,id'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', Rule::in(config('restaurant.slots'))],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $table = RestaurantTable::findOrFail($validated['table_id']);
        abort_unless($table->is_active, 404);

        return view('reservations.create', [
            'table' => $table,
            'date' => $validated['date'],
            'time' => $validated['time'],
            'guests' => (int) $validated['guests'],
            'endsAt' => Carbon::createFromFormat('Y-m-d H:i', $validated['date'].' '.$validated['time'])->addMinutes(120),
        ]);
    }

    public function store(Request $request, ReservationService $service): RedirectResponse
    {
        $validated = $request->validate([
            'restaurant_table_id' => ['required', 'integer', 'exists:restaurant_tables,id'],
            'reservation_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', Rule::in(config('restaurant.slots'))],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
            'guest_name' => ['required', 'string', 'max:100'],
            'guest_phone' => ['required', 'string', 'min:8', 'max:20'],
            'guest_email' => ['nullable', 'email', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'reservation_date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'start_time.in' => 'Jam harus salah satu slot operasional (10.00–20.00).',
            'guests.min' => 'Jumlah tamu minimal 1 orang.',
            'guest_name.required' => 'Nama pemesan wajib diisi.',
            'guest_phone.required' => 'Nomor telepon wajib diisi agar kami bisa menghubungi Anda.',
        ]);

        $startsAt = Carbon::createFromFormat('Y-m-d H:i', $validated['reservation_date'].' '.$validated['start_time']);
        if ($startsAt->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam tersebut sudah lewat untuk tanggal yang dipilih. Silakan pilih jam berikutnya.',
            ]);
        }

        $reservation = $service->create([
            ...$validated,
            'user_id' => $request->user()?->id,
        ]);

        return redirect()
            ->route('reservations.success', $reservation->booking_code)
            ->with('success', 'Reservasi diterima. Tunjukkan kode booking saat tiba.');
    }

    public function success(string $bookingCode): View
    {
        $reservation = Reservation::with('restaurantTable')
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return view('reservations.success', compact('reservation'));
    }
}
