<?php

namespace App\Http\Controllers;

use App\Models\WaitlistEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WaitlistController extends Controller
{
    public function create(Request $request): View
    {
        return view('waitlist.create', [
            'slots' => config('restaurant.slots'),
            'date' => $request->query('date', now()->addDay()->toDateString()),
            'time' => $request->query('time', '18:00'),
            'guests' => (int) $request->query('guests', 2),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', Rule::in(config('restaurant.slots'))],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'time.in' => 'Jam harus salah satu slot operasional (10.00–20.00).',
        ]);

        WaitlistEntry::create([
            ...$validated,
            'user_id' => $request->user()?->id,
            'status' => 'waiting',
        ]);

        return redirect()->route('home')
            ->with('success', 'Anda sudah masuk daftar tunggu. Kami akan menghubungi nomor telepon Anda bila ada meja kosong.');
    }
}
