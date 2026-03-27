# Laravel Property Creation Endpoint

This guide provides the Laravel backend implementation for creating property listings.

## Endpoint Overview

**URL**: `POST /api/properties`
**Authentication**: Required (Bearer token)
**Purpose**: Create a new property listing (draft or published)

## Request Format

### Headers
```
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

### Request Body

```json
{
  "status": "draft",
  "listing_type": "sale",
  "category_id": 1,
  "title": "Gyönyörű családi ház Budapesten",
  "description": "Tágas, napfényes családi ház csendes környéken...",
  "price": 45000000,
  "price_type": "fixed",
  "currency": "HUF",
  "location_id": 123,
  "address": {
    "zip": "1024",
    "street": "Margit utca",
    "house_number": "12",
    "plot_number": "456/7",
    "display_mode": "exact",
    "coordinates": {
      "lat": 47.5162,
      "lng": 19.0342
    }
  },
  "attributes": {
    "floor_area": 120,
    "lot_size": 600,
    "rooms": 4,
    "bathrooms": 2,
    "condition": "excellent"
  },
  "photos": []
}
```

### Field Descriptions

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `status` | string | Yes | Either "draft" or "published" |
| `listing_type` | string | Yes | Either "sale" or "rent" |
| `category_id` | integer | Yes | ID of property category (e.g., house, apartment) |
| `title` | string | Yes | Property listing title (max 255 chars) |
| `description` | string | Yes | Detailed property description |
| `price` | number | Yes | Property price in the specified currency |
| `price_type` | string | Yes | Either "fixed" or "auction" |
| `currency` | string | Yes | Either "HUF" or "EUR" |
| `location_id` | integer | Yes | ID of the city/location |
| `address` | object | Yes | Address details (see below) |
| `attributes` | object | No | Category-specific attributes (JSON) |
| `photos` | array | No | Array of photo URLs or IDs |

### Address Object

```json
{
  "zip": "1024",
  "street": "Margit utca",
  "house_number": "12",
  "plot_number": "456/7",
  "display_mode": "exact",
  "coordinates": {
    "lat": 47.5162,
    "lng": 19.0342
  }
}
```

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `zip` | string | Yes | Postal code |
| `street` | string | Yes | Street name |
| `house_number` | string | No | House number |
| `plot_number` | string | No | Plot/parcel number |
| `display_mode` | string | Yes | "exact", "street_only", or "city_only" |
| `coordinates` | object | No | Geographic coordinates |

## Response Format

### Success Response (201 Created)

```json
{
  "success": true,
  "message": "Ingatlan sikeresen létrehozva",
  "property": {
    "id": 123,
    "user_id": 1,
    "status": "draft",
    "listing_type": "sale",
    "category_id": 1,
    "category": {
      "id": 1,
      "name": "Családi ház",
      "slug": "csaladi-haz"
    },
    "title": "Gyönyörű családi ház Budapesten",
    "slug": "gyonyoru-csaladi-haz-budapesten-123",
    "description": "Tágas, napfényes családi ház csendes környéken...",
    "price": 45000000,
    "price_type": "fixed",
    "currency": "HUF",
    "location_id": 123,
    "location": {
      "id": 123,
      "name": "Budapest",
      "type": "city"
    },
    "address": {
      "zip": "1024",
      "street": "Margit utca",
      "house_number": "12",
      "plot_number": "456/7",
      "display_mode": "exact",
      "coordinates": {
        "lat": 47.5162,
        "lng": 19.0342
      }
    },
    "attributes": {
      "floor_area": 120,
      "lot_size": 600,
      "rooms": 4,
      "bathrooms": 2,
      "condition": "excellent"
    },
    "photos": [],
    "views": 0,
    "created_at": "2024-01-15T10:30:00.000000Z",
    "updated_at": "2024-01-15T10:30:00.000000Z"
  }
}
```

### Error Responses

#### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

#### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title": ["The title field is required."],
    "price": ["The price must be a number."]
  }
}
```

#### 500 Server Error
```json
{
  "message": "Failed to create property.",
  "error": "Database connection error"
}
```

## Laravel Implementation

### 1. Create Migration

Create a new migration for the properties table:

```bash
php artisan make:migration create_properties_table
```

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->enum('listing_type', ['sale', 'rent']);
            $table->foreignId('category_id')->constrained('categories');

            // Basic info
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');

            // Price
            $table->decimal('price', 12, 2);
            $table->enum('price_type', ['fixed', 'auction'])->default('fixed');
            $table->string('currency', 3)->default('HUF');

            // Location
            $table->foreignId('location_id')->constrained('locations');
            $table->json('address');

            // Additional data
            $table->json('attributes')->nullable();
            $table->json('photos')->nullable();

            // Stats
            $table->integer('views')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('status');
            $table->index('listing_type');
            $table->index('category_id');
            $table->index('location_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
```

Run the migration:
```bash
php artisan migrate
```

### 2. Create the Property Model

Create the model:

```bash
php artisan make:model Property
```

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'status',
        'listing_type',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'price_type',
        'currency',
        'location_id',
        'address',
        'attributes',
        'photos',
        'views',
    ];

    protected $casts = [
        'address' => 'array',
        'attributes' => 'array',
        'photos' => 'array',
        'price' => 'decimal:2',
        'views' => 'integer',
    ];

    protected $appends = ['formatted_price'];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', ' ') . ' ' . $this->currency;
    }

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($property) {
            if (empty($property->slug)) {
                $property->slug = static::generateUniqueSlug($property->title);
            }
        });
    }

    protected static function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $count = static::whereRaw("slug REGEXP '^{$slug}(-[0-9]+)?$'")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeForSale($query)
    {
        return $query->where('listing_type', 'sale');
    }

    public function scopeForRent($query)
    {
        return $query->where('listing_type', 'rent');
    }
}
```

### 3. Create the Controller

Create the controller:

```bash
php artisan make:controller Api/PropertyController
```

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    /**
     * Store a new property listing
     */
    public function store(Request $request)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'status' => ['required', 'in:draft,published'],
                'listing_type' => ['required', 'in:sale,rent'],
                'category_id' => ['required', 'exists:categories,id'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
                'price' => ['required', 'numeric', 'min:0'],
                'price_type' => ['required', 'in:fixed,auction'],
                'currency' => ['required', 'in:HUF,EUR'],
                'location_id' => ['required', 'exists:locations,id'],
                'address' => ['required', 'array'],
                'address.zip' => ['required', 'string'],
                'address.street' => ['required', 'string'],
                'address.house_number' => ['nullable', 'string'],
                'address.plot_number' => ['nullable', 'string'],
                'address.display_mode' => ['required', 'in:exact,street_only,city_only'],
                'address.coordinates' => ['nullable', 'array'],
                'address.coordinates.lat' => ['nullable', 'numeric'],
                'address.coordinates.lng' => ['nullable', 'numeric'],
                'attributes' => ['nullable', 'array'],
                'photos' => ['nullable', 'array'],
            ]);

            // Add authenticated user ID
            $validated['user_id'] = $request->user()->id;

            // Create property
            $property = Property::create($validated);

            // Load relationships
            $property->load(['category', 'location']);

            return response()->json([
                'success' => true,
                'message' => $validated['status'] === 'published'
                    ? 'Ingatlan sikeresen közzétéve!'
                    : 'Ingatlan sikeresen elmentve piszkozatként!',
                'property' => $property
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Érvénytelen adatok.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Property creation error: ' . $e->getMessage(), [
                'user_id' => $request->user()->id ?? null,
                'data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Hiba történt az ingatlan létrehozása során.',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error'
            ], 500);
        }
    }
}
```

### 4. Add the Route

Add to `routes/api.php`:

```php
use App\Http\Controllers\Api\PropertyController;

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Property creation
    Route::post('/properties', [PropertyController::class, 'store']);
});
```

### 5. Test the Endpoint

You can test with curl:

```bash
curl -X POST http://inki.api.test/api/properties \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "status": "draft",
    "listing_type": "sale",
    "category_id": 1,
    "title": "Test Property",
    "description": "This is a test property listing",
    "price": 45000000,
    "price_type": "fixed",
    "currency": "HUF",
    "location_id": 1,
    "address": {
      "zip": "1024",
      "street": "Test Street",
      "house_number": "12",
      "display_mode": "exact"
    },
    "attributes": {
      "floor_area": 120,
      "rooms": 4
    }
  }'
```

## Security Considerations

1. ✅ **Authentication Required** - Only authenticated users can create properties
2. ✅ **User Association** - Properties automatically linked to authenticated user
3. ✅ **Input Validation** - All fields validated before saving
4. ✅ **SQL Injection Protection** - Using Eloquent ORM
5. ✅ **XSS Protection** - JSON casting prevents script injection
6. ✅ **Mass Assignment Protection** - Only fillable fields can be set

## Additional Features to Implement

After the basic endpoint is working, consider adding:

- [ ] Photo upload handling
- [ ] Property update endpoint (PUT/PATCH)
- [ ] Property delete endpoint (DELETE)
- [ ] Property listing endpoint (GET with filters)
- [ ] View count tracking
- [ ] Featured property promotion
- [ ] Property status changes (draft → published → archived)
- [ ] Email notifications on publish
- [ ] Admin moderation queue
