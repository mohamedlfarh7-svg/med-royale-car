<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'  => ['required', 'integer', 'exists:car_categories,id'],
            'name'         => ['required', 'string', 'max:191'],
            'brand'        => ['required', 'string', 'max:191'],
            'model'        => ['required', 'string', 'max:191'],
            'year'         => ['required', 'integer', 'min:1990', 'max:2030'],
            'description'  => ['nullable', 'string'],
            'fuel_type'    => ['required', 'in:Diesel,Essence,Hybride,Electrique'],
            'horsepower'   => ['required', 'integer', 'min:1'],
            'transmission' => ['required', 'in:Manuel,Automatique'],
            'seats'        => ['required', 'integer', 'min:1', 'max:50'],
            'doors'        => ['required', 'integer', 'min:1', 'max:10'],
            'features'     => ['nullable', 'string'],
            'daily_price'  => ['required', 'numeric', 'min:0'],
            'main_image'   => ['nullable', 'image', 'max:4096'],
            'gallery'      => ['nullable', 'array', 'min:3'],
            'gallery.*'    => ['image', 'max:4096'],
            'status'       => ['required', 'in:available,unavailable,archived'],
        ];
    }
}