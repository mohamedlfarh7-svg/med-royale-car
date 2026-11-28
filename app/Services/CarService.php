<?php

namespace App\Services;

use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CarService
{
    public function createCar(array $data, UploadedFile $mainImage, array $gallery = []): Car
    {
        return DB::transaction(function () use ($data, $mainImage, $gallery) {
            $slug = $this->generateUniqueSlug($data['name']);
            $mainImagePath = $mainImage->store('cars', 'public');

            $car = Car::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'brand' => $data['brand'],
                'model' => $data['model'],
                'year' => $data['year'],
                'description' => $data['description'] ?? null,
                'fuel_type' => $data['fuel_type'],
                'horsepower' => $data['horsepower'],
                'transmission' => $data['transmission'],
                'seats' => $data['seats'],
                'doors' => $data['doors'],
                'features' => $this->normalizeFeatures($data['features'] ?? null),
                'daily_price' => $data['daily_price'],
                'main_image' => $mainImagePath,
                'status' => $data['status'],
            ]);

            foreach ($gallery as $file) {
                if ($file instanceof UploadedFile) {
                    CarImage::create([
                        'car_id' => $car->id,
                        'image_path' => $file->store('cars/gallery', 'public'),
                    ]);
                }
            }

            return $car;
        });
    }

    public function updateCar(Car $car, array $data, ?UploadedFile $mainImage = null, array $gallery = []): Car
    {
        return DB::transaction(function () use ($car, $data, $mainImage, $gallery) {
            $payload = [
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'brand' => $data['brand'],
                'model' => $data['model'],
                'year' => $data['year'],
                'description' => $data['description'] ?? null,
                'fuel_type' => $data['fuel_type'],
                'horsepower' => $data['horsepower'],
                'transmission' => $data['transmission'],
                'seats' => $data['seats'],
                'doors' => $data['doors'],
                'features' => array_key_exists('features', $data)
                    ? $this->normalizeFeatures($data['features'])
                    : $car->features,
                'daily_price' => $data['daily_price'],
                'status' => $data['status'],
            ];

            if ($mainImage instanceof UploadedFile) {
                if ($car->main_image) {
                    Storage::disk('public')->delete($car->main_image);
                }
                $payload['main_image'] = $mainImage->store('cars', 'public');
            }

            $car->update($payload);

            foreach ($gallery as $file) {
                if ($file instanceof UploadedFile) {
                    CarImage::create([
                        'car_id' => $car->id,
                        'image_path' => $file->store('cars/gallery', 'public'),
                    ]);
                }
            }

            return $car->fresh();
        });
    }

    public function deleteCar(Car $car): void
    {
        DB::transaction(function () use ($car) {
            if ($car->main_image) {
                Storage::disk('public')->delete($car->main_image);
            }

            foreach ($car->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }

            $car->delete();
        });
    }

    private function normalizeFeatures(mixed $features): array
    {
        if (is_array($features)) {
            return array_values(array_filter(array_map('trim', $features)));
        }

        if (! is_string($features) || trim($features) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $features))));
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : 'car';
        $counter = 1;

        while (Car::where('slug', $slug)->exists()) {
            $slug = ($base !== '' ? $base : 'car') . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
