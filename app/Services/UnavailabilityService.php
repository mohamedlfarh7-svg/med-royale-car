<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\CarUnavailability;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UnavailabilityService
{
    public function confirmBooking(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            $car = $booking->car()->lockForUpdate()->firstOrFail();

            $hasConflict = $car->unavailabilities()
                ->where(function ($query) use ($booking) {
                    $query->where('start_date', '<=', $booking->end_date->toDateString())
                          ->where('end_date', '>=', $booking->start_date->toDateString());
                })
                ->where(function ($query) use ($booking) {
                    $query->whereNull('booking_id')
                          ->orWhere('booking_id', '!=', $booking->id);
                })
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'booking' => 'تعذر تأكيد الحجز لوجود تعارض مع فترة حجز أو صيانة أخرى.',
                ]);
            }

            $booking->update(['status' => 'confirmed']);

            CarUnavailability::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'car_id' => $booking->car_id,
                    'start_date' => $booking->start_date->toDateString(),
                    'end_date' => $booking->end_date->toDateString(),
                    'reason' => 'حجز مؤكد #' . $booking->id,
                ]
            );

            return $booking->fresh();
        });
    }

    public function releaseBooking(Booking $booking, string $status = 'rejected'): Booking
    {
        return DB::transaction(function () use ($booking, $status) {
            $booking->update(['status' => $status]);
            $booking->unavailability()->delete();

            return $booking->fresh();
        });
    }

    public function completeBooking(Booking $booking): Booking
    {
        $booking->update(['status' => 'completed']);

        return $booking->fresh();
    }

    public function createManualUnavailability(array $data): CarUnavailability
    {
        return CarUnavailability::create([
            'car_id' => $data['car_id'],
            'booking_id' => null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'reason' => $data['reason'],
        ]);
    }
}
