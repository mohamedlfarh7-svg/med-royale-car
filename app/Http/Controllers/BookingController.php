<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmDepositRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService)
    {
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $booking = $this->bookingService->createBooking(
            $request->validated(),
            $request->file('cin_image'),
            $request->file('permis_image')
        );

        return redirect()
            ->route('bookings.deposit.show', $booking->reference)
            ->with('success', 'تم إنشاء طلب الحجز بنجاح، يرجى إتمام خطوة التسبيق.');
    }

    public function showDeposit(string $reference): View
    {
        $booking = Booking::with('car')
            ->where('reference', $reference)
            ->firstOrFail();

        return view('bookings.deposit', compact('booking'));
    }

    public function confirmDeposit(ConfirmDepositRequest $request, string $reference): RedirectResponse
    {
        $booking = Booking::where('reference', $reference)->firstOrFail();

        $this->bookingService->attachDepositReceipt(
            $booking,
            $request->file('deposit_receipt'),
            $request->validated()
        );

        return redirect()
            ->route('bookings.deposit.show', $booking->reference)
            ->with('success', 'تم إرسال وصل التسبيق بنجاح وهو الآن قيد المراجعة.');
    }
}