<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    private const DEPOSIT_RATE = 0.30;

    public function createBooking(
        array $data,
        ?UploadedFile $cinImage = null,
        ?UploadedFile $permisImage = null
    ): Booking {
        return DB::transaction(function () use ($data, $cinImage, $permisImage) {
            $car = Car::lockForUpdate()->findOrFail($data['car_id']);

            if (! $car->isAvailableBetween($data['start_date'], $data['end_date'])) {
                throw ValidationException::withMessages([
                    'start_date' => 'عذراً، هذه السيارة غير متاحة في التواريخ المختارة.',
                ]);
            }

            $start = Carbon::parse($data['start_date'])->startOfDay();
            $end = Carbon::parse($data['end_date'])->startOfDay();
            $totalDays = max(1, $start->diffInDays($end));
            $totalPrice = round($totalDays * (float) $car->daily_price, 2);
            $depositAmount = round($totalPrice * self::DEPOSIT_RATE, 2);

            $cinPath = $cinImage?->store('bookings/documents', 'private');
            $permisPath = $permisImage?->store('bookings/documents', 'private');

            $booking = Booking::create([
                'car_id' => $car->id,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'pickup_location' => $data['pickup_location'] ?? null,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'total_days' => $totalDays,
                'daily_price' => $car->daily_price,
                'total_price' => $totalPrice,
                'deposit_amount' => $depositAmount,
                'cin_image' => $cinPath,
                'permis_image' => $permisPath,
                'status' => 'awaiting_deposit',
            ]);

            $booking->update([
                'reference' => sprintf('MRC-%05d', $booking->id),
            ]);

            return $booking->fresh();
        });
    }

    public function attachDepositReceipt(Booking $booking, UploadedFile $receipt, array $extra = []): Booking
    {
        return DB::transaction(function () use ($booking, $receipt) {
            $receiptPath = $receipt->store('bookings/receipts', 'private');

            $booking->update([
                'deposit_receipt' => $receiptPath,
                'status' => 'pending',
            ]);

            return $booking->fresh();
        });
    }
}