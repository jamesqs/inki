<?php

namespace App\Modules\Estates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstateRequest extends FormRequest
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
        // Detect if this is an update request (PUT, PATCH, _method spoofing, or POST to /update endpoint)
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH') || $this->input('_method') === 'PUT' || str_ends_with($this->path(), '/update');

        if ($isUpdate) {
            // For updates, most fields are optional - only validate what's provided
            return [
                // Basic info - all optional for updates
                'status' => 'nullable|in:draft,pending_review,approved,rejected,archived',
                'listing_type' => 'nullable|in:sale,rent',
                'is_new_building' => 'nullable|boolean',
                'category_id' => 'nullable|exists:categories,id',
                'subcategory_id' => 'nullable|exists:subcategories,id',
                'title' => 'nullable|string|max:255',
                'name' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:65000',

                // Price
                'price' => 'nullable|numeric|min:0',
                'price_type' => 'nullable|in:fixed,auction',
                'currency' => 'nullable|in:HUF,EUR',

                // Location
                'location_id' => 'nullable|exists:locations,id',

                // Address - support both nested array and flat string formats
                'address' => 'nullable',  // Can be array (mobile app) or string (admin panel - street name)
                'address.zip' => 'nullable|string',
                'address.street' => 'nullable|string',
                'address.house_number' => 'nullable|string',
                'address.plot_number' => 'nullable|string',
                'address.display_mode' => 'nullable|in:exact,street,street_only,city_only,hidden',
                'address.coordinates' => 'nullable|array',
                'address.coordinates.lat' => 'nullable|numeric',
                'address.coordinates.lng' => 'nullable|numeric',

                // Flat address fields (admin panel format)
                'zip_code' => 'nullable|string',
                'house_number' => 'nullable|string',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'show_address_on_map' => 'nullable',
                'show_exact_address' => 'nullable',

                // Slug
                'slug' => 'nullable|string|max:255',

                // Attributes
                'attributes' => 'nullable|array',

                // Owner data
                'owner_data' => 'nullable|array',
                'owner_data.name' => 'nullable|string|max:255',
                'owner_data.phone' => 'nullable|string|max:50',
                'owner_data.email' => 'nullable|string|email|max:255',
                'owner_data.notes' => 'nullable|string|max:2000',

                // Photos
                'photos' => 'nullable|array',
                'deleted_photos' => 'nullable|array',

                // Floor plan data
                'floor_plan_data' => 'nullable|array',

                // YouTube video URL
                'youtube_url' => 'nullable|url|max:255',

                // AI metadata
                'ai_meta' => 'nullable|array',
                'ai_meta.is_description_ai_generated' => 'nullable|boolean',
                'ai_meta.is_title_ai_generated' => 'nullable|boolean',
                'ai_meta.ai_description_generated_at' => 'nullable|date',
                'ai_meta.ai_title_generated_at' => 'nullable|date',

                // Admin action flags
                'approve' => 'nullable|boolean',
            ];
        }

        // Original strict rules for POST (create)
        return [
            // Basic info
            'status' => 'required|in:draft,pending_review,approved,rejected,archived',
            'listing_type' => 'required|in:sale,rent',
            'is_new_building' => 'nullable|boolean',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|min:50|max:65000',

            // Price
            'price' => 'required|numeric|min:0',
            'price_type' => 'required|in:fixed,auction',
            'currency' => 'required|in:HUF,EUR',

            // Location
            'location_id' => 'required|exists:locations,id',

            // Address
            'address' => 'required|array',
            'address.zip' => 'required|string',
            'address.street' => 'required|string',
            'address.house_number' => 'nullable|string',
            'address.plot_number' => 'nullable|string',
            'address.display_mode' => 'required|in:exact,street,street_only,city_only,hidden',
            'address.coordinates' => 'nullable|array',
            'address.coordinates.lat' => 'nullable|numeric',
            'address.coordinates.lng' => 'nullable|numeric',

            // Attributes
            'attributes' => 'nullable|array',

            // Owner data
            'owner_data' => 'nullable|array',
            'owner_data.name' => 'nullable|string|max:255',
            'owner_data.phone' => 'nullable|string|max:50',
            'owner_data.email' => 'nullable|string|email|max:255',
            'owner_data.notes' => 'nullable|string|max:2000',

            // Photos
            'photos' => 'nullable|array',

            // Floor plan data - accept any valid array structure
            'floor_plan_data' => 'nullable|array',

            // YouTube video URL
            'youtube_url' => 'nullable|url|max:255',

            // AI metadata
            'ai_meta' => 'nullable|array',
            'ai_meta.is_description_ai_generated' => 'nullable|boolean',
            'ai_meta.is_title_ai_generated' => 'nullable|boolean',
            'ai_meta.ai_description_generated_at' => 'nullable|date',
            'ai_meta.ai_title_generated_at' => 'nullable|date',

            // Optional fields for backward compatibility
            'slug' => 'nullable|string|max:255|unique:estates,slug,' . ($this->estate->id ?? 'null') . ',id',
            'name' => 'nullable|string|max:255',  // Can use 'title' or 'name'
        ];
    }


}
