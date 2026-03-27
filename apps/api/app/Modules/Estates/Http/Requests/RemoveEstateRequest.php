<?php

namespace App\Modules\Estates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RemoveEstateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled in the controller
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reason' => ['required', Rule::in(['sold', 'rented', 'no_longer_available', 'changed_mind', 'other'])],
            'final_price' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if (in_array($this->input('reason'), ['sold', 'rented']) && empty($value)) {
                        $fail('The final price is required when the property is sold or rented.');
                    }
                }
            ],
            'notes' => ['nullable', 'string', 'max:1000']
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'The reason field is required.',
            'reason.in' => 'The selected reason is invalid.',
            'final_price.numeric' => 'The final price must be a number.',
            'final_price.min' => 'The final price must be at least 0.',
            'notes.max' => 'The notes may not be greater than 1000 characters.'
        ];
    }
}
