<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaitlistEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WaitlistController extends Controller
{
    public function index(Request $request): View
    {
        $entries = WaitlistEntry::query()
            ->when($request->filled('date'), fn ($q) => $q->whereDate('date', $request->date))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('date')->orderBy('time')
            ->paginate(12)
            ->withQueryString();

        return view('admin.waitlist.index', [
            'entries' => $entries,
            'statuses' => WaitlistEntry::LABELS,
        ]);
    }

    public function updateStatus(Request $request, WaitlistEntry $entry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(WaitlistEntry::STATUSES)],
        ]);

        $entry->update(['status' => $validated['status']]);

        return back()->with('success', "Daftar tunggu atas nama {$entry->name} kini berstatus {$entry->statusLabel()}.");
    }
}
