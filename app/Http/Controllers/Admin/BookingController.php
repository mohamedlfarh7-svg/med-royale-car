<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\UnavailabilityService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function __construct(private readonly UnavailabilityService $unavailabilityService)
    {
    }

    public function index()
    {
        $bookings = Booking::with('car')->latest()->get();

        return view('admin.bookings', compact('bookings'));
    }

    public function confirm(Booking $booking)
    {
        $this->unavailabilityService->confirmBooking($booking);

        return back()->with('success', 'تم تأكيد الحجز وحظر التواريخ في التقويم.');
    }

    public function reject(Booking $booking)
    {
        $this->unavailabilityService->releaseBooking($booking, 'rejected');

        return back()->with('success', 'تم رفض الحجز.');
    }

    public function complete(Booking $booking)
    {
        $this->unavailabilityService->completeBooking($booking);

        return back()->with('success', 'تم إغلاق الحجز كمكتمل.');
    }

    public function document(Booking $booking, string $type): StreamedResponse
    {
        $column = match ($type) {
            'cin' => 'cin_image',
            'permis' => 'permis_image',
            'receipt' => 'deposit_receipt',
            default => abort(404),
        };

        $path = $booking->{$column};

        abort_if(! $path || ! Storage::disk('private')->exists($path), 404);

        return Storage::disk('private')->response($path);
    }
}