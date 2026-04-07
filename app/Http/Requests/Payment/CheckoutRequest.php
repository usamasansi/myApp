<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route middleware handles auth
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price'       => ['required', 'numeric', 'min:1', 'max:999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.min' => 'Price must be at least $1.',
            'price.max' => 'Price cannot exceed $999,999.',
        ];
    }
}
