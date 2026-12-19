<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\WaitlistEntry;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        $activeTables = RestaurantTable::active()->count();
        $todayReservations = Reservation::whereDate('reservation_date', $today)
            ->whereIn('status', ['pending', 'confirmed', 'checked_in', 'completed']);

        // Occupancy today = distinct active tables holding at least one
        // non-cancelled reservation today / total active tables.
        $occupiedTables = (clone $todayReservations)->distinct()->count('restaurant_table_id');

        return view('admin.dashboard', [
            'todayCount' => (clone $todayReservations)->count(),
            'pendingCount' => Reservation::where('status', 'pending')->count(),
            'activeTables' => $activeTables,
            'occupiedTables' => $occupiedTables,
            'occupancyPercent' => $activeTables > 0 ? round($occupiedTables / $activeTables * 100) : 0,
            'waitingCount' => WaitlistEntry::where('status', 'waiting')->whereDate('date', '>=', $today)->count(),
            'upcoming' => Reservation::with('restaurantTable')
                ->where('starts_at', '>=', now()->startOfDay())
                ->whereIn('status', Reservation::BLOCKING_STATUSES)
                ->orderBy('starts_at')
                ->limit(8)
                ->get(),
        ]);
    }
}
