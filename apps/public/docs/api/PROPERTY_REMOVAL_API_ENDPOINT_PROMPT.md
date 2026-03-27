# Property Removal API Endpoint - Implementation Request

## Overview
This endpoint allows users to remove/archive their property listings from the site while collecting valuable data about why the property was removed and the final transaction price (if sold/rented).

## Endpoint Details

**Route:** `POST /api/private/v1/user/estate/{id}/remove`

**Authentication:** Required (Bearer Token)

**Description:** Remove a property listing and record removal statistics for later analysis.

## Request Parameters

### Path Parameters
- `id` (integer, required): The estate/property ID to remove

### Request Body (JSON)
```json
{
  "reason": "sold",
  "final_price": 45000000,
  "currency": "Ft",
  "notes": "Optional additional notes about the removal"
}
```

#### Fields:
- `reason` (string, required): The reason for removal. Must be one of:
  - `"sold"` - Property was successfully sold
  - `"rented"` - Property was successfully rented out
  - `"no_longer_available"` - Property no longer available for other reasons
  - `"changed_mind"` - Owner changed their mind about selling/renting
  - `"other"` - Other reason

- `final_price` (integer, nullable): The final selling/rental price
  - **Required** when `reason` is `"sold"` or `"rented"`
  - **Optional/Null** for other reasons
  - Must be a positive number

- `currency` (string, optional): The currency of the final price
  - Default: Property's original currency
  - Common values: `"Ft"`, `"EUR"`, `"USD"`
  - Used for accurate price comparison and statistics

- `notes` (string, nullable, optional): Additional notes or comments from the user
  - Max length: 1000 characters

### Headers
- `Authorization: Bearer {token}` (required)
- `Content-Type: application/json` (required)
- `Accept: application/json` (required)

## Response Structure

### Success Response (200 OK)
```json
{
  "success": true,
  "message": "A hirdetés sikeresen el lett távolítva.",
  "data": {
    "estate_id": 123,
    "removed_at": "2025-01-27T10:30:00.000000Z",
    "statistics": {
      "original_price": 42000000,
      "final_price": 45000000,
      "price_difference": 3000000,
      "price_change_percentage": 7.14,
      "days_listed": 45,
      "reason": "sold"
    }
  }
}
```

### Error Responses

**401 Unauthorized**
```json
{
  "success": false,
  "message": "Unauthorized",
  "error": "Authentication required"
}
```

**403 Forbidden**
```json
{
  "success": false,
  "message": "Forbidden",
  "error": "You are not authorized to remove this property"
}
```

**404 Not Found**
```json
{
  "success": false,
  "message": "Property not found",
  "error": "The requested property does not exist"
}
```

**422 Validation Error**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "reason": ["The reason field is required"],
    "final_price": ["The final price is required when the property is sold or rented"]
  }
}
```

## Database Schema Requirements

### New Table: `estate_removal_statistics`
Create a new table to store removal data for statistics:

```sql
CREATE TABLE estate_removal_statistics (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estate_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,

    -- Original estate data (snapshot)
    original_price DECIMAL(15, 2) NOT NULL,
    original_currency VARCHAR(10) NOT NULL DEFAULT 'Ft',
    listing_type ENUM('sale', 'rent') NOT NULL,
    category_id BIGINT UNSIGNED,
    location_id BIGINT UNSIGNED,

    -- Removal data
    removal_reason ENUM('sold', 'rented', 'no_longer_available', 'changed_mind', 'other') NOT NULL,
    final_price DECIMAL(15, 2) NULL,
    final_currency VARCHAR(10) NULL,
    notes TEXT NULL,

    -- Calculated statistics
    price_difference DECIMAL(15, 2) NULL,
    price_change_percentage DECIMAL(5, 2) NULL,
    days_listed INT NULL,

    -- Timestamps
    removed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Foreign keys
    FOREIGN KEY (estate_id) REFERENCES estates(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL,

    -- Indexes
    INDEX idx_user_id (user_id),
    INDEX idx_removal_reason (removal_reason),
    INDEX idx_removed_at (removed_at),
    INDEX idx_category_location (category_id, location_id)
);
```

### Update Estates Table
Add a soft delete column if not already present:

```sql
ALTER TABLE estates
ADD COLUMN deleted_at TIMESTAMP NULL,
ADD COLUMN removal_reason ENUM('sold', 'rented', 'no_longer_available', 'changed_mind', 'other') NULL;
```

## Implementation Guide

### Controller Method (EstateController.php)

```php
<?php

namespace App\Http\Controllers\Api\Private\V1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Estate;
use App\Models\EstateRemovalStatistic;
use Carbon\Carbon;

class EstateController extends Controller
{
    public function remove(Request $request, $id)
    {
        // Validate request
        $validated = $request->validate([
            'reason' => 'required|in:sold,rented,no_longer_available,changed_mind,other',
            'final_price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'notes' => 'nullable|string|max:1000'
        ]);

        // Find the estate
        $estate = Estate::findOrFail($id);

        // Check ownership
        if ($estate->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden',
                'error' => 'You are not authorized to remove this property'
            ], 403);
        }

        // Validate final_price is required for sold/rented
        if (in_array($validated['reason'], ['sold', 'rented']) && empty($validated['final_price'])) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => [
                    'final_price' => ['The final price is required when the property is sold or rented']
                ]
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Calculate statistics
            $originalPrice = $estate->price;
            $finalPrice = $validated['final_price'] ?? null;
            $priceDifference = $finalPrice ? ($finalPrice - $originalPrice) : null;
            $priceChangePercentage = ($finalPrice && $originalPrice > 0)
                ? (($finalPrice - $originalPrice) / $originalPrice) * 100
                : null;

            $createdAt = Carbon::parse($estate->created_at);
            $daysListed = $createdAt->diffInDays(Carbon::now());

            // Create removal statistics record
            $statistic = EstateRemovalStatistic::create([
                'estate_id' => $estate->id,
                'user_id' => Auth::id(),
                'original_price' => $originalPrice,
                'original_currency' => $estate->currency ?? 'Ft',
                'listing_type' => $estate->listing_type,
                'category_id' => $estate->category_id,
                'location_id' => $estate->location_id,
                'removal_reason' => $validated['reason'],
                'final_price' => $finalPrice,
                'final_currency' => $validated['currency'] ?? $estate->currency ?? 'Ft',
                'notes' => $validated['notes'] ?? null,
                'price_difference' => $priceDifference,
                'price_change_percentage' => $priceChangePercentage,
                'days_listed' => $daysListed,
                'removed_at' => Carbon::now()
            ]);

            // Soft delete the estate (or hard delete if preferred)
            $estate->removal_reason = $validated['reason'];
            $estate->deleted_at = Carbon::now();
            $estate->save();

            // Or use soft delete:
            // $estate->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'A hirdetés sikeresen el lett távolítva.',
                'data' => [
                    'estate_id' => $estate->id,
                    'removed_at' => $statistic->removed_at,
                    'statistics' => [
                        'original_price' => $originalPrice,
                        'final_price' => $finalPrice,
                        'price_difference' => $priceDifference,
                        'price_change_percentage' => $priceChangePercentage ? round($priceChangePercentage, 2) : null,
                        'days_listed' => $daysListed,
                        'reason' => $validated['reason']
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Estate removal failed', [
                'estate_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing the property',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
```

### Model (EstateRemovalStatistic.php)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstateRemovalStatistic extends Model
{
    protected $fillable = [
        'estate_id',
        'user_id',
        'original_price',
        'original_currency',
        'listing_type',
        'category_id',
        'location_id',
        'removal_reason',
        'final_price',
        'final_currency',
        'notes',
        'price_difference',
        'price_change_percentage',
        'days_listed',
        'removed_at'
    ];

    protected $casts = [
        'original_price' => 'decimal:2',
        'final_price' => 'decimal:2',
        'price_difference' => 'decimal:2',
        'price_change_percentage' => 'decimal:2',
        'days_listed' => 'integer',
        'removed_at' => 'datetime'
    ];

    // Relationships
    public function estate()
    {
        return $this->belongsTo(Estate::class);
    }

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
}
```

### Route Registration (routes/api.php)

```php
Route::prefix('private/v1')->middleware('auth:sanctum')->group(function () {
    Route::prefix('user/estate')->group(function () {
        // ... other routes
        Route::post('{id}/remove', [EstateController::class, 'remove']);
    });
});
```

## Statistics & Reporting Queries

Here are some example queries for generating statistics from the removal data:

### 1. Average Days to Sell by Category
```sql
SELECT
    c.name as category,
    AVG(ers.days_listed) as avg_days_to_sell,
    COUNT(*) as total_sold
FROM estate_removal_statistics ers
JOIN categories c ON ers.category_id = c.id
WHERE ers.removal_reason = 'sold'
GROUP BY c.id, c.name
ORDER BY avg_days_to_sell ASC;
```

### 2. Average Price Difference (Sold Properties)
```sql
SELECT
    AVG(price_change_percentage) as avg_price_change_percentage,
    AVG(price_difference) as avg_price_difference,
    COUNT(*) as total_properties
FROM estate_removal_statistics
WHERE removal_reason = 'sold' AND final_price IS NOT NULL;
```

### 3. Removal Reasons Distribution
```sql
SELECT
    removal_reason,
    COUNT(*) as count,
    ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM estate_removal_statistics)), 2) as percentage
FROM estate_removal_statistics
GROUP BY removal_reason
ORDER BY count DESC;
```

### 4. Success Rate by Location
```sql
SELECT
    l.name as location,
    COUNT(CASE WHEN removal_reason IN ('sold', 'rented') THEN 1 END) as successful,
    COUNT(*) as total,
    ROUND((COUNT(CASE WHEN removal_reason IN ('sold', 'rented') THEN 1 END) * 100.0 / COUNT(*)), 2) as success_rate
FROM estate_removal_statistics ers
JOIN locations l ON ers.location_id = l.id
GROUP BY l.id, l.name
ORDER BY success_rate DESC;
```

## Testing Checklist

- [ ] Test with valid `sold` reason and final_price
- [ ] Test with valid `rented` reason and final_price
- [ ] Test with `other` reason without final_price
- [ ] Test validation error when final_price is missing for sold/rented
- [ ] Test unauthorized access (different user trying to remove another user's property)
- [ ] Test with non-existent property ID (404)
- [ ] Test without authentication (401)
- [ ] Verify database record is created in `estate_removal_statistics`
- [ ] Verify estate is soft deleted or archived
- [ ] Test price calculations are correct (difference and percentage)
- [ ] Test days_listed calculation
- [ ] Verify transaction rollback on error

## Notes

- Consider adding email notifications to users when their property is successfully sold/rented
- Consider generating a PDF report/certificate for successful sales
- The statistics data can be used for platform analytics and insights
- You may want to add an admin endpoint to view aggregated removal statistics
- Consider adding a grace period where users can restore removed properties
