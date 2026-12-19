<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\RestaurantTable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function window(string $date, string $time): array
    {
        $startsAt = Carbon::createFromFormat('Y-m-d H:i', $date.' '.$time);
        $endsAt = $startsAt->copy()->addMinutes((int) config('restaurant.duration_minutes', 120));

        return [$startsAt, $endsAt];
    }

    /**
     * Active tables that seat at least $guests people and have no blocking
     * reservation overlapping the requested 2-hour window.
     */
    public function availableTables(string $date, string $time, int $guests): Collection
    {
        [$startsAt, $endsAt] = $this->window($date, $time);

        return RestaurantTable::query()
            ->active()
            ->where('capacity', '>=', $guests)
            ->whereDoesntHave('reservations', function ($query) use ($startsAt, $endsAt) {
                $query->blocking()->overlapping($startsAt, $endsAt);
            })
            ->orderBy('capacity')
            ->orderBy('code')
            ->get();
    }

    /**
     * Create a reservation without double-booking the table.
     *
     * The table row is locked with lockForUpdate() inside a database
     * transaction and the overlap check is repeated inside that same
     * transaction, so two concurrent requests for the same table are
     * serialised: the second one re-checks after the first commits and
     * is rejected instead of silently overlapping.
     *
     * @throws ValidationException when the table is inactive, too small, or just taken
     */
    public function create(array $data): Reservation
    {
        [$startsAt, $endsAt] = $this->window($data['reservation_date'], $data['start_time']);

        return DB::transaction(function () use ($data, $startsAt, $endsAt) {
            $table = RestaurantTable::query()
                ->whereKey($data['restaurant_table_id'])
                ->lockForUpdate()
                ->first();

            if (! $table || ! $table->is_active) {
                throw ValidationException::withMessages([
                    'restaurant_table_id' => 'Meja yang dipilih tidak tersedia. Silakan pilih meja lain.',
                ]);
            }

            if ($data['guests'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'guests' => "Meja {$table->code} hanya menampung {$table->capacity} tamu. Silakan pilih meja yang lebih besar.",
                ]);
            }

            $conflict = Reservation::query()
                ->where('restaurant_table_id', $table->id)
                ->blocking()
                ->overlapping($startsAt, $endsAt)
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'restaurant_table_id' => 'Maaf, meja ini baru saja terisi pada jam tersebut. Silakan pilih meja atau jam lain, atau bergabung ke daftar tunggu.',
                ]);
            }

            return Reservation::create([
                'user_id' => $data['user_id'] ?? null,
                'restaurant_table_id' => $table->id,
                'booking_code' => $this->uniqueBookingCode($startsAt),
                'guest_name' => $data['guest_name'],
                'guest_phone' => $data['guest_phone'],
                'guest_email' => $data['guest_email'] ?? null,
                'reservation_date' => $startsAt->toDateString(),
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'guests' => $data['guests'],
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    private function uniqueBookingCode(Carbon $startsAt): string
    {
        do {
            $code = 'DS-'.$startsAt->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Reservation::where('booking_code', $code)->exists());

        return $code;
    }
}
