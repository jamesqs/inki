<?php

namespace App\Modules\Estates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFeaturedOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Protected by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'orders' => 'required|array',
            'orders.*.id' => 'required|integer|exists:estates,id',
            'orders.*.order' => 'required|integer|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'orders.required' => 'A sorrend adatok kötelezőek',
            'orders.array' => 'A sorrend adatoknak tömbnek kell lenniük',
            'orders.*.id.required' => 'Az ingatlan ID kötelező',
            'orders.*.id.exists' => 'Az ingatlan nem található',
            'orders.*.order.required' => 'A sorrend érték kötelező',
            'orders.*.order.integer' => 'A sorrend értéknek egész számnak kell lennie',
            'orders.*.order.min' => 'A sorrend érték nem lehet negatív',
        ];
    }
}
