<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarCategory;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $categories = CarCategory::all();
        $query = Car::with('category')->where('status', 'available');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categorySlug = $request->string('category')->toString();
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = $request->date('start_date')->toDateString();
            $end = $request->date('end_date')->toDateString();

            $query->whereDoesntHave('unavailabilities', function ($q) use ($start, $end) {
                $q->where('start_date', '<=', $end)
                  ->where('end_date', '>=', $start);
            });
        }

        $cars = $query->latest()->paginate(9);

        return view('cars.index', compact('cars', 'categories'));
    }

    public function show(string $slug)
    {
        $car = Car::with(['category', 'images', 'unavailabilities'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('cars.show', compact('car'));
    }
}
