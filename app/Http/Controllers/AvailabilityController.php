<?php

namespace App\Http\Controllers;

use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AvailabilityController extends Controller
{
    public function index(Request $request, ReservationService $service): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['nullable', Rule::in(config('restaurant.slots'))],
            'guests' => ['nullable', 'integer', 'min:1', 'max:20'],
        ], [
            'date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'time.in' => 'Jam harus salah satu slot operasional (10.00–20.00).',
            'guests.min' => 'Jumlah tamu minimal 1 orang.',
        ]);

        $date = $validated['date'] ?? now()->addDay()->toDateString();
        $time = $validated['time'] ?? '18:00';
        $guests = (int) ($validated['guests'] ?? 2);
        $searched = $request->hasAny(['date', 'time', 'guests']);

        return view('availability', [
            'date' => $date,
            'time' => $time,
            'guests' => $guests,
            'slots' => config('restaurant.slots'),
            'searched' => $searched,
            'tables' => $searched ? $service->availableTables($date, $time, $guests) : collect(),
            'endsAt' => Carbon::createFromFormat('Y-m-d H:i', $date.' '.$time)->addMinutes(120),
        ]);
    }
}
