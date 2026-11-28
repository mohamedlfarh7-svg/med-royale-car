<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $carsCount = Car::count();
        $availableCarsCount = Car::where('status', 'available')->count();
        $pendingBookingsCount = Booking::where('status', 'pending')->count();
        $totalRevenue = Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price');
        $unreadContactsCount = Contact::where('is_read', false)->count();

        return view('admin.dashboard', compact(
            'carsCount',
            'availableCarsCount',
            'pendingBookingsCount',
            'totalRevenue',
            'unreadContactsCount'
        ));
    }
}
