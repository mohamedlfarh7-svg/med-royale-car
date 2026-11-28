<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use App\Models\CarCategory;
use App\Services\CarService;

class CarController extends Controller
{
    public function __construct(private readonly CarService $carService)
    {
    }

    public function index()
    {
        $cars = Car::with(['category', 'unavailabilities'])->latest()->get();
        $categories = CarCategory::all();

        return view('admin.cars', compact('cars', 'categories'));
    }

    public function store(StoreCarRequest $request)
    {
        $this->carService->createCar(
            $request->validated(),
            $request->file('main_image'),
            $request->file('gallery', [])
        );

        return back()->with('success', 'تمت إضافة السيارة بنجاح.');
    }

    public function update(UpdateCarRequest $request, Car $car)
    {
        $this->carService->updateCar(
            $car,
            $request->validated(),
            $request->file('main_image'),
            $request->file('gallery', [])
        );

        return back()->with('success', 'تم تحديث بيانات السيارة.');
    }
    public function create()
{
    $categories = CarCategory::all();
    return view('admin.cars.create', compact('categories'));
}

public function edit(Car $car)
{
    $categories = CarCategory::all();
    return view('admin.cars.edit', compact('car', 'categories'));
}
    public function destroy(Car $car)
    {
        $this->carService->deleteCar($car);

        return back()->with('success', 'تم حذف السيارة.');
    }
}
