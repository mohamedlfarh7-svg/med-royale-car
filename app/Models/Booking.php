<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'reference',
        'car_id',
        'customer_name',
        'customer_phone',
        'pickup_location',
        'start_date',
        'end_date',
        'total_days',
        'daily_price',
        'total_price',
        'deposit_amount',
        'cin_image',
        'permis_image',
        'deposit_receipt',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'daily_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'total_days' => 'integer',
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function unavailability(): HasOne
    {
        return $this->hasOne(CarUnavailability::class);
    }
}