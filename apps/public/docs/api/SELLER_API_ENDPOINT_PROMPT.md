# Seller Profile API Endpoint - Implementation Request

## Endpoint Details

**Route:** `GET /api/public/v1/seller/{id}`

**Description:** Fetch seller/user profile information along with their active property listings.

## Request Parameters

### Path Parameters
- `id` (integer, required): The user/seller ID

### Query Parameters
- `include` (string, optional): Comma-separated list of relationships to include
  - Example: `include=properties,profile_picture`
  - Available includes: `properties`, `profile_picture`

## Response Structure

The endpoint should return a JSON response with the following structure:

```json
{
  "success": true,
  "data": {
    "seller": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "+36 20 123 4567",
      "type": "Magánszemély",
      "bio": "Brief description about the seller (optional)",
      "profile_picture": {
        "id": 123,
        "url": "https://example.com/storage/profile_pictures/user123.jpg",
        "name": "profile.jpg"
      },
      "created_at": "2023-01-15T10:30:00.000000Z",
      "updated_at": "2024-01-20T14:45:00.000000Z"
    },
    "properties": [
      {
        "id": 456,
        "name": "Szép 2 szobás lakás Budapest belvárosában",
        "listing_type": "sale",
        "price": 45000000,
        "formatted_price": "45 000 000 Ft",
        "status": "active",
        "category": {
          "id": 1,
          "name": "Lakás"
        },
        "location": {
          "id": 5,
          "name": "Budapest V. kerület"
        },
        "address": "Váci utca 12",
        "zip": "1052",
        "custom_attributes": {
          "alapterulet": "65",
          "egesz-szobak-szama": "2",
          "furdoszobak-szama": "1"
        },
        "photos": [
          {
            "id": 789,
            "url": "https://example.com/storage/properties/photo1.jpg",
            "order": 0
          }
        ],
        "created_at": "2024-01-10T09:00:00.000000Z",
        "updated_at": "2024-01-15T12:30:00.000000Z"
      }
    ]
  }
}
```

## Implementation Requirements

### 1. Controller Method
Create a method in the appropriate controller (e.g., `PublicSellerController` or `PublicUserController`):

```php
public function show(Request $request, $id)
{
    // Find the user/seller
    $seller = User::findOrFail($id);

    // Get active properties belonging to this seller
    $propertiesQuery = Estate::where('user_id', $id)
        ->where('status', 'active')
        ->with(['category', 'location', 'photos' => function($query) {
            $query->orderBy('order', 'asc');
        }]);

    // Handle includes
    $includes = explode(',', $request->query('include', ''));

    if (in_array('profile_picture', $includes)) {
        $seller->load('profilePicture'); // or media relation
    }

    $properties = $propertiesQuery->get();

    // Format the response
    return response()->json([
        'success' => true,
        'data' => [
            'seller' => [
                'id' => $seller->id,
                'name' => $seller->name,
                'email' => $seller->email, // Consider privacy - maybe hide for non-authenticated users
                'phone' => $seller->phone,
                'type' => $seller->type ?? 'Magánszemély',
                'bio' => $seller->bio,
                'profile_picture' => $seller->profilePicture ? [
                    'id' => $seller->profilePicture->id,
                    'url' => $seller->profilePicture->url,
                    'name' => $seller->profilePicture->name
                ] : null,
                'created_at' => $seller->created_at,
                'updated_at' => $seller->updated_at
            ],
            'properties' => $properties->map(function($property) {
                return [
                    'id' => $property->id,
                    'name' => $property->name,
                    'listing_type' => $property->listing_type,
                    'price' => $property->price,
                    'formatted_price' => $property->formatted_price,
                    'status' => $property->status,
                    'category' => $property->category ? [
                        'id' => $property->category->id,
                        'name' => $property->category->name
                    ] : null,
                    'location' => $property->location ? [
                        'id' => $property->location->id,
                        'name' => $property->location->name
                    ] : null,
                    'address' => $property->address,
                    'zip' => $property->zip,
                    'custom_attributes' => $property->custom_attributes,
                    'photos' => $property->photos->map(function($photo) {
                        return [
                            'id' => $photo->id,
                            'url' => $photo->url,
                            'order' => $photo->order
                        ];
                    }),
                    'created_at' => $property->created_at,
                    'updated_at' => $property->updated_at
                ];
            })
        ]
    ]);
}
```

### 2. Route Registration
Add the route to your `routes/api.php` file:

```php
Route::prefix('public/v1')->group(function () {
    // ... other routes
    Route::get('seller/{id}', [PublicSellerController::class, 'show']);
});
```

### 3. Privacy Considerations
- Consider hiding email addresses for non-authenticated users
- Only show active/published properties
- Ensure the seller's profile is public

### 4. Error Handling
Handle the following error cases:
- User/Seller not found (404)
- Invalid user ID format (400)
- Server errors (500)

Example error response:
```json
{
  "success": false,
  "message": "Seller not found",
  "error": "The requested seller does not exist"
}
```

## Testing
Test the endpoint with:
1. Valid seller ID with properties
2. Valid seller ID without properties
3. Invalid/non-existent seller ID
4. Different include parameters

## Notes
- Adjust field names based on your actual database schema
- The `profile_picture` relationship might be named differently in your User model (e.g., `media`, `avatar`, etc.)
- Consider adding pagination for sellers with many properties
- Consider adding filters (listing_type, category, etc.) as query parameters for the properties list
