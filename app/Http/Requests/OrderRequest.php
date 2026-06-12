<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => ['sometimes', 'required'],
            'address' => ['sometimes', 'required'],
            'delivered_at' => ['sometimes', 'nullable', 'date'],
            'driver_id' => ['sometimes', 'required', 'exists:drivers,id'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
