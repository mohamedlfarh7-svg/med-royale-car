<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'brand',
        'model',
        'year',
        'description',
        'fuel_type',
        'horsepower',
        'transmission',
        'seats',
        'doors',
        'features',
        'daily_price',
        'main_image',
        'status',
    ];

    protected $casts = [
        'features' => 'array',
        'daily_price' => 'decimal:2',
        'year' => 'integer',
        'horsepower' => 'integer',
        'seats' => 'integer',
        'doors' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CarCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function unavailabilities(): HasMany
    {
        return $this->hasMany(CarUnavailability::class);
    }

    public function isAvailableBetween(string $startDate, string $endDate): bool
    {
        if ($this->status !== 'available') {
            return false;
        }

        $start = Carbon::parse($startDate)->toDateString();
        $end = Carbon::parse($endDate)->toDateString();

        $hasConflict = $this->unavailabilities()
            ->where(function ($query) use ($start, $end) {
                $query->where('start_date', '<=', $end)
                      ->where('end_date', '>=', $start);
            })
            ->exists();

        return ! $hasConflict;
    }
}