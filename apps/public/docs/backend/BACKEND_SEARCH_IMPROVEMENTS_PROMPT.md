# Backend Property Search API Improvements

## Overview

The frontend is being restructured to use semantic, SEO-friendly URLs for property search. The backend API needs to support filtering by location and category using **slugs** instead of IDs.

## Current API Endpoint

`GET /api/public/v1/estate`

**Current parameters:**
- `listing_type` - sale or rent
- `category_id` - numeric ID
- `location_id` - numeric ID
- `price_min`, `price_max`
- `attributes[field][min/max]` - for custom attributes
- `sort_by`, `sort_order` - sorting
- `per_page` - pagination limit
- `page` - current page

**New parameters to add:**
- `category_slug` - string slug (e.g., "lakas", "haz", "iroda")
- `location_slug` - string slug (e.g., "pecs", "budapest", "gyor")
- `area_min`, `area_max` - area range in m²
- `bedrooms` - minimum bedrooms (e.g., "3" means 3+)
- `bathrooms` - minimum bathrooms (e.g., "2" means 2+)
- `rooms` - minimum rooms (e.g., "4" means 4+)
- `sort` - combined sorting (newest, oldest, price_asc, price_desc, area_asc, area_desc)

## Required Changes

### 1. Add Slug-Based Filtering

The API should accept **both slugs AND IDs** for categories and locations.

**New parameters to support:**
- `category_slug` - string slug (e.g., "lakas", "haz", "iroda")
- `location_slug` - string slug (e.g., "pecs", "budapest", "gyor")

**Example requests:**
```
# Using slugs (NEW)
GET /api/public/v1/estate?listing_type=sale&category_slug=lakas&location_slug=pecs

# Using IDs (existing, keep for backward compatibility)
GET /api/public/v1/estate?listing_type=sale&category_id=18&location_id=5
```

### 2. Implementation in EstateController

**File:** `app/Modules/Estates/Http/Controllers/EstateController.php`

**In the `index()` method for public estates:**

```php
public function index(Request $request)
{
    $query = Estate::query()
        ->where('status', 'approved')
        ->where('published', 1);

    // Category filtering - support both ID and slug
    if ($request->has('category_id')) {
        $query->where('category_id', $request->category_id);
    } elseif ($request->has('category_slug')) {
        // Find category by slug and filter
        $category = \App\Models\Category::where('slug', $request->category_slug)->first();
        if ($category) {
            $query->where('category_id', $category->id);
        }
    }

    // Location filtering - support both ID and slug
    if ($request->has('location_id')) {
        $query->where('location_id', $request->location_id);
    } elseif ($request->has('location_slug')) {
        // Find location by slug and filter
        $location = \App\Models\Location::where('slug', $request->location_slug)->first();
        if ($location) {
            $query->where('location_id', $location->id);
        }
    }

    // Listing type filtering
    if ($request->has('listing_type')) {
        $query->where('listing_type', $request->listing_type);
    }

    // Price filtering
    if ($request->has('price_min')) {
        $query->where('price', '>=', $request->price_min);
    }
    if ($request->has('price_max')) {
        $query->where('price', '<=', $request->price_max);
    }

    // Area filtering (if you have an 'area' column directly on estates table)
    if ($request->has('area_min')) {
        $query->where('area', '>=', $request->area_min);
    }
    if ($request->has('area_max')) {
        $query->where('area', '<=', $request->area_max);
    }

    // Bedrooms filtering (if you have a 'bedrooms' column)
    if ($request->has('bedrooms')) {
        $query->where('bedrooms', '>=', $request->bedrooms);
    }

    // Bathrooms filtering (if you have a 'bathrooms' column)
    if ($request->has('bathrooms')) {
        $query->where('bathrooms', '>=', $request->bathrooms);
    }

    // Rooms filtering (if you have a 'rooms' column)
    if ($request->has('rooms')) {
        $query->where('rooms', '>=', $request->rooms);
    }

    // Custom attributes filtering
    // Example: attributes[alapterulet][min] = 50
    // Example: attributes[alapterulet][max] = 100
    // Note: If area/bedrooms/bathrooms/rooms are stored in custom_attributes JSON instead,
    // use this section instead of the direct column filters above
    if ($request->has('attributes')) {
        foreach ($request->attributes as $attrKey => $attrValue) {
            if (is_array($attrValue)) {
                // Range filter (min/max)
                if (isset($attrValue['min'])) {
                    $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.{$attrKey}') >= ?", [$attrValue['min']]);
                }
                if (isset($attrValue['max'])) {
                    $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.{$attrKey}') <= ?", [$attrValue['max']]);
                }
            } else {
                // Exact match
                $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.{$attrKey}') = ?", [$attrValue]);
            }
        }
    }

    // Alternative: If area/bedrooms/bathrooms/rooms are in custom_attributes JSON
    // Uncomment and use these instead of the direct column filters above:
    /*
    if ($request->has('area_min')) {
        $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.area') >= ?", [$request->area_min]);
    }
    if ($request->has('area_max')) {
        $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.area') <= ?", [$request->area_max]);
    }
    if ($request->has('bedrooms')) {
        $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.bedrooms') >= ?", [$request->bedrooms]);
    }
    if ($request->has('bathrooms')) {
        $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.bathrooms') >= ?", [$request->bathrooms]);
    }
    if ($request->has('rooms')) {
        $query->whereRaw("JSON_EXTRACT(custom_attributes, '$.rooms') >= ?", [$request->rooms]);
    }
    */

    // Sorting
    // Support both old format (sort_by + sort_order) and new format (sort)
    if ($request->has('sort')) {
        // New format: sort=newest, sort=price_asc, etc.
        $sortMap = [
            'newest' => ['created_at', 'desc'],
            'oldest' => ['created_at', 'asc'],
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
            'area_asc' => ['area', 'asc'],
            'area_desc' => ['area', 'desc'],
        ];

        $sortValue = $request->get('sort', 'newest');
        [$sortBy, $sortOrder] = $sortMap[$sortValue] ?? ['created_at', 'desc'];
        $query->orderBy($sortBy, $sortOrder);
    } else {
        // Old format: sort_by=price&sort_order=asc
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
    }

    // Pagination
    $perPage = $request->get('per_page', 20);
    $estates = $query->with(['category', 'location', 'photos'])->paginate($perPage);

    return EstateResource::collection($estates);
}
```

### 3. Ensure Slugs Exist in Database

**Categories table:**
```sql
-- Check if slug column exists
SHOW COLUMNS FROM categories LIKE 'slug';

-- If not, add it
ALTER TABLE categories ADD COLUMN slug VARCHAR(255) AFTER name;
ALTER TABLE categories ADD UNIQUE KEY unique_slug (slug);
```

**Locations table:**
```sql
-- Check if slug column exists
SHOW COLUMNS FROM locations LIKE 'slug';

-- If not, add it
ALTER TABLE locations ADD COLUMN slug VARCHAR(255) AFTER name;
ALTER TABLE locations ADD UNIQUE KEY unique_slug (slug);
```

### 4. Generate Slugs for Existing Records

Create a migration or run in tinker:

```php
// For Categories
use App\Models\Category;
use Illuminate\Support\Str;

Category::all()->each(function ($category) {
    if (!$category->slug) {
        $category->slug = Str::slug($category->name);
        $category->save();
    }
});

// For Locations
use App\Models\Location;

Location::all()->each(function ($location) {
    if (!$location->slug) {
        $location->slug = Str::slug($location->name);
        $location->save();
    }
});
```

**Expected slugs:**
- "Lakás" → "lakas"
- "Ház" → "haz"
- "Iroda" → "iroda"
- "Pécs" → "pecs"
- "Budapest" → "budapest"
- "Nyíregyháza" → "nyiregyhaza"

### 5. Update Category/Location Models

**File:** `app/Models/Category.php`

```php
class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        // ... other fields
    ];

    // Automatically generate slug when creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (!$category->slug) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name') && !$category->isDirty('slug')) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
```

**File:** `app/Models/Location.php`

```php
class Location extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'county_id',
        'importance',
        // ... other fields
    ];

    // Automatically generate slug when creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($location) {
            if (!$location->slug) {
                $location->slug = Str::slug($location->name);
            }
        });

        static::updating(function ($location) {
            if ($location->isDirty('name') && !$location->isDirty('slug')) {
                $location->slug = Str::slug($location->name);
            }
        });
    }
}
```

### 6. Update API Resources to Return Slugs

**File:** `app/Modules/Estates/Http/Resources/EstateResource.php`

Ensure the resource returns slugs for category and location:

```php
public function toArray($request)
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        // ... other fields
        'category' => [
            'id' => $this->category->id,
            'name' => $this->category->name,
            'slug' => $this->category->slug,  // ADD THIS
        ],
        'location' => [
            'id' => $this->location->id,
            'name' => $this->location->name,
            'slug' => $this->location->slug,  // ADD THIS
        ],
        // ... other fields
    ];
}
```

**File:** `app/Http/Resources/CategoryResource.php`

```php
public function toArray($request)
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        'slug' => $this->slug,  // ADD THIS
        'description' => $this->description,
    ];
}
```

**File:** `app/Http/Resources/LocationResource.php`

```php
public function toArray($request)
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        'slug' => $this->slug,  // ADD THIS
        'county_id' => $this->county_id,
        'importance' => $this->importance,
    ];
}
```

## Testing

### Test 1: Category slug filtering
```bash
curl -X GET "http://api.url/api/public/v1/estate?category_slug=lakas&listing_type=sale"
```
**Expected:** Returns only apartments (lakás) for sale

### Test 2: Location slug filtering
```bash
curl -X GET "http://api.url/api/public/v1/estate?location_slug=pecs"
```
**Expected:** Returns only properties in Pécs

### Test 3: Combined filters with slugs
```bash
curl -X GET "http://api.url/api/public/v1/estate?category_slug=lakas&location_slug=pecs&listing_type=sale&price_min=10000000&price_max=50000000"
```
**Expected:** Returns apartments for sale in Pécs between 10M and 50M HUF

### Test 4: Area and bedroom filters
```bash
curl -X GET "http://api.url/api/public/v1/estate?category_slug=lakas&location_slug=pecs&area_min=50&area_max=100&bedrooms=2"
```
**Expected:** Returns apartments in Pécs with 50-100 m² area and 2+ bedrooms

### Test 5: New sort parameter
```bash
curl -X GET "http://api.url/api/public/v1/estate?category_slug=lakas&sort=price_asc"
```
**Expected:** Returns apartments sorted by price (ascending)

### Test 6: All new parameters combined
```bash
curl -X GET "http://api.url/api/public/v1/estate?category_slug=lakas&location_slug=budapest&listing_type=rent&price_min=100000&price_max=300000&area_min=60&bedrooms=2&bathrooms=1&sort=newest&page=1&limit=12"
```
**Expected:** Returns apartments for rent in Budapest with all filters applied, sorted by newest

### Test 7: Backward compatibility with IDs
```bash
curl -X GET "http://api.url/api/public/v1/estate?category_id=18&location_id=5"
```
**Expected:** Still works with numeric IDs

### Test 8: Old sort format
```bash
curl -X GET "http://api.url/api/public/v1/estate?sort_by=price&sort_order=asc"
```
**Expected:** Still works with old sort_by + sort_order format

### Test 9: Check slugs in response
```bash
curl -X GET "http://api.url/api/public/v1/estate/128"
```
**Expected response includes:**
```json
{
  "id": 128,
  "title": "Example Property",
  "category": {
    "id": 18,
    "name": "lakás",
    "slug": "lakas"
  },
  "location": {
    "id": 5,
    "name": "Pécs",
    "slug": "pecs"
  },
  "price": 45000000,
  "area": 75,
  "bedrooms": 2,
  "bathrooms": 1
}
```

## Summary of Changes

### Database Changes
1. ✅ Add `slug` column to `categories` table
2. ✅ Add `slug` column to `locations` table
3. ✅ Generate slugs for existing records

### Model Changes
4. ✅ Update Category model to auto-generate slugs
5. ✅ Update Location model to auto-generate slugs

### Controller Changes
6. ✅ Update EstateController to accept `category_slug` and `location_slug` parameters
7. ✅ Add support for `area_min`, `area_max` filtering
8. ✅ Add support for `bedrooms`, `bathrooms`, `rooms` filtering
9. ✅ Add new `sort` parameter format (while maintaining backward compatibility)
10. ✅ Keep support for old `sort_by` + `sort_order` format

### API Resource Changes
11. ✅ Update EstateResource to return slugs for category and location
12. ✅ Update CategoryResource to return slug
13. ✅ Update LocationResource to return slug

### Testing
14. ✅ Test slug-based filtering
15. ✅ Test area/bedroom/bathroom filtering
16. ✅ Test new sort parameter
17. ✅ Ensure backward compatibility with ID-based filtering
18. ✅ Ensure backward compatibility with old sort format

## Benefits

- ✅ SEO-friendly URLs on frontend
- ✅ Human-readable API parameters
- ✅ Backward compatible (ID-based filtering still works)
- ✅ Automatic slug generation for new categories/locations
- ✅ Frontend can build semantic URLs easily

---

**Implementation Priority:** HIGH - Required for frontend search restructure
