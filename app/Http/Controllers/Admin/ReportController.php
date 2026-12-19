<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Occupancy definition (also explained in the UI and README):
     * for a given date, occupancy = distinct active tables that hold at
     * least one non-cancelled / non-no-show reservation that day, divided
     * by the total number of active tables. Per-slot rows count distinct
     * tables whose reservation window overlaps that 2-hour slot window.
     */
    public function occupancy(Request $request): View
    {
        $date = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ])['date'] ?? now()->toDateString();

        $activeTables = RestaurantTable::active()->count();
        $counted = ['pending', 'confirmed', 'checked_in', 'completed'];

        $day = Reservation::whereDate('reservation_date', $date)->whereIn('status', $counted);
        $occupiedTables = (clone $day)->distinct()->count('restaurant_table_id');

        $slots = collect(config('restaurant.slots'))->map(function (string $slot) use ($date, $counted, $activeTables) {
            $start = Carbon::createFromFormat('Y-m-d H:i', $date.' '.$slot);
            $end = $start->copy()->addMinutes(120);
            $query = Reservation::whereIn('status', $counted)->overlapping($start, $end);
            $tables = (clone $query)->distinct()->count('restaurant_table_id');

            return [
                'slot' => $slot,
                'ends' => $end->format('H:i'),
                'reservations' => (clone $query)->count(),
                'guests' => (int) (clone $query)->sum('guests'),
                'tables' => $tables,
                'percent' => $activeTables > 0 ? round($tables / $activeTables * 100) : 0,
            ];
        });

        $week = collect(range(6, 0))->map(function (int $daysAgo) use ($date, $counted, $activeTables) {
            $dayDate = Carbon::parse($date)->subDays($daysAgo)->toDateString();
            $query = Reservation::whereDate('reservation_date', $dayDate)->whereIn('status', $counted);
            $tables = (clone $query)->distinct()->count('restaurant_table_id');

            return [
                'date' => $dayDate,
                'reservations' => (clone $query)->count(),
                'guests' => (int) (clone $query)->sum('guests'),
                'tables' => $tables,
                'percent' => $activeTables > 0 ? round($tables / $activeTables * 100) : 0,
            ];
        });

        return view('admin.reports.occupancy', [
            'date' => $date,
            'activeTables' => $activeTables,
            'occupiedTables' => $occupiedTables,
            'occupancyPercent' => $activeTables > 0 ? round($occupiedTables / $activeTables * 100) : 0,
            'totalReservations' => (clone $day)->count(),
            'totalGuests' => (int) (clone $day)->sum('guests'),
            'slots' => $slots,
            'week' => $week,
        ]);
    }
}
