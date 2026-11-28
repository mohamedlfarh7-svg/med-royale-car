<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'deposit_receipt' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'payment_method' => ['nullable', 'string', 'in:rib,cashplus,wafacash'],
            'transfer_reference' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'deposit_receipt.required' => 'يرجى رفع صورة وصل أو سكرينشوت التسبيق.',
            'deposit_receipt.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'deposit_receipt.mimes' => 'الصيغ المسموحة للوصل هي: JPG, JPEG, PNG, WEBP.',
            'deposit_receipt.max' => 'حجم صورة الوصل يجب ألا يتجاوز 4 ميغابايت.',
        ];
    }
}