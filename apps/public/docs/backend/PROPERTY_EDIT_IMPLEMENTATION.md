# Property Edit Implementation

## Overview

Complete property editing interface with tabbed navigation for managing all aspects of a property listing after initial creation.

## User Flow

1. User creates property on `/property/sell`
2. After save (draft or publish), redirects to `/dashboard/properties/[id]/edit`
3. User can edit:
   - Basic information (title, description, price, status)
   - Category-specific attributes
   - Photos (coming soon)
   - Floor plan (coming soon)

## Frontend Implementation

### Page Location

**Path:** `/app/pages/dashboard/properties/[id]/edit.vue`

**Route:** `http://localhost:3000/dashboard/properties/123/edit`

### Features

#### 1. **Page Header**
- Back button → Returns to `/dashboard/properties`
- Property title display
- Status badge (Published/Draft)
- Preview button (placeholder)
- Save button with loading state

#### 2. **Tabbed Interface**

Four main tabs:

**Tab 1: Alapadatok (Basic Info)**
- Property title (editable)
- Description (textarea with character count)
- Price (amount, currency, type)
- Status selector (draft/published/archived)

**Tab 2: Jellemzők (Attributes)**
- Dynamically loaded based on property category
- Different input types:
  - Text inputs
  - Number inputs
  - Select dropdowns
  - Boolean checkboxes
- Required fields marked with *
- Auto-saves to `custom_attributes`

**Tab 3: Fotók (Photos)**
- Placeholder upload area
- Drag & drop zone
- File format info (JPG, PNG, WEBP)
- Max 20 photos
- 📸 "Coming soon" message

**Tab 4: Alaprajz (Floor Plan)**
- Floor plan editor placeholder
- "Create floor plan" button
- 🏗️ "Coming soon" message

#### 3. **Save Functionality**
- Saves all changes across all tabs
- Shows success message on save
- Refreshes data after save
- Auto-clears success message after 3 seconds

### Components Used

- `InkiButton` - Actions
- `InkiNotch` - Status badges and messages
- Heroicons - Icons
- Native HTML form elements

### State Management

```typescript
const estate = ref<any>(null)           // Current estate data
const loading = ref(true)                // Initial load state
const error = ref('')                    // Error messages
const saving = ref(false)                // Save state
const successMessage = ref('')           // Success feedback
const saveError = ref('')                // Save errors
const attributes = ref<Record<string, any>>({})  // Attribute values
const categoryAttributes = ref([])       // Attribute definitions
const loadingAttributes = ref(false)     // Attributes load state
const activeTab = ref('basic')          // Current tab
```

## Backend Implementation

### Endpoints

#### 1. Get Estate for Editing

**URL:** `GET /api/private/v1/user/estate/{id}`

**Method:** `showForUser()`

**Authorization:** User must own the estate

**Response:**
```json
{
  "id": 128,
  "user_id": 3,
  "name": "Property Title",
  "description": "...",
  "price": 45000000,
  "price_type": "fixed",
  "currency": "HUF",
  "listing_type": "sale",
  "status": "published",
  "category_id": 1,
  "location_id": 5,
  "address_data": {
    "zip": "1024",
    "street": "Test utca",
    "house_number": "40",
    "display_mode": "street",
    "coordinates": null
  },
  "custom_attributes": {
    "floor_area": 120,
    "rooms": 4
  },
  "photos": [],
  "category": {...},
  "location": {...},
  "user": {...}
}
```

#### 2. Update Estate

**URL:** `PUT /api/private/v1/user/estate/{id}`

**Method:** `update()`

**Authorization:** User must own the estate

**Request Body:**
```json
{
  "name": "Updated Title",
  "title": "Updated Title",
  "description": "Updated description",
  "price": 50000000,
  "price_type": "fixed",
  "currency": "HUF",
  "status": "published",
  "listing_type": "sale",
  "category_id": 1,
  "location_id": 5,
  "address": {
    "zip": "1024",
    "street": "Test utca",
    "house_number": "40",
    "display_mode": "street"
  },
  "attributes": {
    "floor_area": 150,
    "rooms": 5,
    "bathrooms": 2
  },
  "photos": []
}
```

**Response:**
```json
{
  "success": true,
  "message": "Hirdetés sikeresen frissítve!",
  "property": {
    ...estate with relationships...
  }
}
```

**Error (403 Forbidden):**
```json
{
  "message": "Nincs jogosultságod módosítani ezt a hirdetést."
}
```

### Controller Changes

**File:** `app/Modules/Estates/Http/Controllers/EstateController.php`

**Added Methods:**

1. `showForUser($id)` - Get single estate for authenticated user
   - Verifies ownership (user_id match)
   - Loads relationships
   - Returns full estate data

2. Updated `update()` - Enhanced update method
   - Verifies ownership
   - Handles title/name mapping
   - Handles address_data
   - Handles custom_attributes
   - Returns success response with data

### Routes

**File:** `routes/api.php`

```php
Route::prefix('private/v1/user')->middleware(['auth:sanctum', 'role:user'])->group(function () {
    Route::prefix('estate')->group(function () {
        Route::post('/', [EstateController::class, 'store']);
        Route::get('/my', [EstateController::class, 'myEstates']);
        Route::get('/{id}', [EstateController::class, 'showForUser']);  // ← NEW
        Route::put('/{estate}', [EstateController::class, 'update']);    // ← UPDATED
        Route::delete('/{estate}', [EstateController::class, 'destroy']);
    });
});
```

## Data Flow

### Loading Estate

1. User navigates to `/dashboard/properties/123/edit`
2. Frontend extracts ID from route params
3. Calls `GET /private/v1/user/estate/123`
4. Backend verifies ownership and returns data
5. Frontend populates form fields
6. Fetches category attributes based on `category_id`
7. Populates attributes from `custom_attributes`

### Saving Changes

1. User modifies data in any tab
2. Clicks "Módosítások mentése"
3. Frontend collects all data from `estate` ref and `attributes` ref
4. Calls `PUT /private/v1/user/estate/123` with update data
5. Backend verifies ownership
6. Backend updates estate
7. Backend returns updated data
8. Frontend shows success message
9. Frontend refreshes estate data

## Security

✅ **Ownership Verification** - User can only edit their own properties
✅ **Authentication Required** - Sanctum middleware
✅ **Role Check** - User role required
✅ **Validation** - EstateRequest validates all inputs
✅ **SQL Injection Protection** - Eloquent ORM
✅ **XSS Protection** - JSON casting

## Next Steps

### Photo Upload Implementation

When ready to implement:

1. Create upload component in `/components/PhotoUploader.vue`
2. Add backend endpoint: `POST /private/v1/user/estate/{id}/photos`
3. Use DigitalOcean Spaces or similar for storage
4. Store photo URLs in `photos` JSON field
5. Add drag & drop, preview, and delete functionality

### Floor Plan Editor

When ready to integrate from other project:

1. Create floor plan component
2. Add backend endpoint: `POST /private/v1/user/estate/{id}/floorplan`
3. Store floor plan data (SVG or JSON)
4. Display floor plan on property view page

### Additional Features

- **Preview Mode** - View property as it will appear on site
- **Auto-save** - Save changes automatically
- **Validation** - Real-time validation feedback
- **Image Optimization** - Resize and optimize uploaded images
- **SEO Fields** - Meta title, description, keywords
- **Duplicate Property** - Clone existing property
- **History** - Track changes and revisions

## Testing

### Manual Test Flow

1. Create a property at `/property/sell`
2. Click "Mentés piszkozatként" or "Hirdetés közzététele"
3. Should redirect to `/dashboard/properties/[id]/edit`
4. Verify all fields are populated correctly
5. Switch between tabs
6. Modify title, description, price
7. Edit attributes if available
8. Click "Módosítások mentése"
9. Should see success message
10. Refresh page - changes should persist

### Test Ownership

1. Login as User A
2. Create property (ID: 123)
3. Logout, login as User B
4. Try to access `/dashboard/properties/123/edit`
5. Should get error or redirect

### Test Attributes

1. Create property with category that has attributes
2. Go to edit page
3. Switch to "Jellemzők" tab
4. Should see category-specific fields
5. Fill in attributes
6. Save
7. Refresh - attributes should persist

## Files Modified/Created

### Frontend
- ✅ `app/pages/property/sell.vue` (updated redirect)
- ✅ `app/pages/dashboard/properties/[id]/edit.vue` (new file)

### Backend
- ✅ `app/Modules/Estates/Http/Controllers/EstateController.php` (added methods)
- ✅ `routes/api.php` (added route)

### Documentation
- ✅ `docs/PROPERTY_EDIT_IMPLEMENTATION.md` (this file)

## Summary

✅ Property creation redirects to edit page
✅ Complete edit interface with 4 tabs
✅ Basic info editing functional
✅ Category attributes editing functional
✅ Photo upload placeholder ready
✅ Floor plan placeholder ready
✅ Backend endpoints implemented
✅ Ownership verification in place
✅ Save functionality working
✅ Success/error messaging

**Status:** Core editing functionality complete! Ready for photo upload and floor plan integration. 🎉
