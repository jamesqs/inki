<?php

namespace App\Modules\Estates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SetFeaturedRequest extends FormRequest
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
            'featured_from' => 'nullable|date|before_or_equal:featured_until',
            'featured_until' => 'nullable|date|after_or_equal:featured_from',
            'featured_order' => 'nullable|integer|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'featured_from.before_or_equal' => 'A kezdő dátum nem lehet későbbi a lejárati dátumnál',
            'featured_until.after_or_equal' => 'A lejárati dátum nem lehet korábbi a kezdő dátumnál',
        ];
    }
}
