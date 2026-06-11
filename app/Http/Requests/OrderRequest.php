<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required'],
            'address' => ['required'],
            'delivered_at' => ['required', 'date'],
            'driver_id' => ['required', 'exists:drivers'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
