<?php

namespace App\Modules\Categories\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubcategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $subcategoryId = $this->route('subcategory')?->id;
        $categoryId = $this->input('category_id');

        return [
            'category_id' => 'required|exists:categories,id',
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('subcategories', 'name')
                    ->where('category_id', $categoryId)
                    ->ignore($subcategoryId),
            ],
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Ez a neve már létezik ebben a kategóriában.',
        ];
    }
}
