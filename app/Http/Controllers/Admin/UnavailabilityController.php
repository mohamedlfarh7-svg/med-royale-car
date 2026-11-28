<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarUnavailability;
use App\Services\UnavailabilityService;
use Illuminate\Http\Request;

class UnavailabilityController extends Controller
{
    public function __construct(private readonly UnavailabilityService $unavailabilityService)
    {
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:191'],
        ]);

        $this->unavailabilityService->createManualUnavailability($validated);

        return back()->with('success', 'تمت إضافة فترة عدم التوفر.');
    }

    public function destroy(CarUnavailability $unavailability)
    {
        $unavailability->delete();

        return back()->with('success', 'تم حذف فترة عدم التوفر.');
    }
}
