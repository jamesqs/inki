# Backend Floor Plan Data Storage Issue - Debug & Fix

## Problem

The floor plan data is being saved to the database, but when retrieved, only `{mode: "draw"}` is returned instead of the full structure with levels, shapes, zoom, and pan.

**What frontend sends:**
```json
{
  "mode": "draw",
  "levels": [
    {
      "id": "level-1",
      "name": "Földszint",
      "shapes": [
        {
          "type": "wall",
          "points": [100, 200, 300, 200, 300, 400, 100, 400],
          "level": "level-1"
        }
      ]
    }
  ],
  "zoom": 1,
  "pan": {"x": 0, "y": 0},
  "created_at": "2025-10-21T17:57:01.671Z",
  "updated_at": "2025-10-21T17:57:01.671Z"
}
```

**What backend returns:**
```json
{
  "mode": "draw"
}
```

## Diagnostic Steps

### 1. Check Database Directly

Run this SQL query to see what's actually stored:

```sql
SELECT id, name, floor_plan_data
FROM estates
WHERE id = 129;
```

**Expected:** Should see full JSON with levels array
**If you see:** Only `{"mode":"draw"}` then the data is not being saved correctly

### 2. Check Estate Model

File: `app/Modules/Estates/Models/Estate.php`

Verify the `$casts` array includes:

```php
protected $casts = [
    'floor_plan_data' => 'array',  // or 'json'
    // ... other casts
];
```

**Important:** If using `'json'`, it might be automatically encoding/decoding. Try changing to `'array'` if there are issues.

### 3. Check Controller - Save Operation

File: `app/Modules/Estates/Http/Controllers/EstateController.php`

In the `update()` method, verify:

```php
public function update(EstateRequest $request, $id)
{
    $estate = Estate::findOrFail($id);

    // Get validated data
    $data = $request->validated();

    // Log the floor plan data before saving
    \Log::info('Floor plan data before save:', ['floor_plan_data' => $data['floor_plan_data'] ?? null]);

    // Update the estate
    $estate->update($data);

    // Log what was saved
    $estate->refresh();
    \Log::info('Floor plan data after save:', ['floor_plan_data' => $estate->floor_plan_data]);

    return new EstateResource($estate);
}
```

### 4. Check Validation Rules

File: `app/Modules/Estates/Http/Requests/EstateRequest.php`

The validation for `floor_plan_data` should be:

```php
'floor_plan_data' => ['nullable', 'array'],
'floor_plan_data.mode' => ['nullable', 'string', 'in:upload,draw'],
'floor_plan_data.levels' => ['nullable', 'array'],
'floor_plan_data.levels.*.id' => ['required_with:floor_plan_data.levels', 'string'],
'floor_plan_data.levels.*.name' => ['required_with:floor_plan_data.levels', 'string'],
'floor_plan_data.levels.*.shapes' => ['nullable', 'array'],
'floor_plan_data.zoom' => ['nullable', 'numeric'],
'floor_plan_data.pan' => ['nullable', 'array'],
```

**Important:** Make sure the validation is NOT stripping out the nested data!

### 5. Check Resource - Return Operation

File: `app/Modules/Estates/Http/Resources/EstateResource.php`

Verify floor_plan_data is being returned:

```php
public function toArray($request)
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        // ... other fields
        'floor_plan_data' => $this->floor_plan_data,  // Should return full array/object
        // ... more fields
    ];
}
```

## Common Issues & Solutions

### Issue 1: Data Being Truncated on Save

**Cause:** Validation rules might be stripping nested arrays

**Solution:** Update validation to allow nested arrays:

```php
'floor_plan_data' => ['nullable', 'json'],  // Accept as JSON string
```

Or allow full array structure:

```php
'floor_plan_data' => ['nullable', 'array'],
'floor_plan_data.*' => ['nullable'],  // Allow any nested structure
```

### Issue 2: JSON Column Type Mismatch

**Cause:** Database column might be TEXT instead of JSON

**Solution:** Update migration:

```php
$table->json('floor_plan_data')->nullable();
```

Run migration:

```bash
php artisan migrate:fresh  # WARNING: This drops all tables!
# OR manually alter the table:
```

```sql
ALTER TABLE estates MODIFY COLUMN floor_plan_data JSON NULL;
```

### Issue 3: Model Cast Not Working

**Cause:** Laravel might not be casting properly

**Solution:** In Estate model, try:

```php
protected $casts = [
    'floor_plan_data' => 'array',  // Changed from 'json' to 'array'
];

// Add accessor method as backup
public function getFloorPlanDataAttribute($value)
{
    if (is_string($value)) {
        return json_decode($value, true);
    }
    return $value;
}

// Add mutator method as backup
public function setFloorPlanDataAttribute($value)
{
    $this->attributes['floor_plan_data'] = is_array($value)
        ? json_encode($value)
        : $value;
}
```

### Issue 4: Validation Failing Silently

**Cause:** Deep nested validation might be failing

**Solution:** Temporarily disable floor_plan_data validation:

```php
'floor_plan_data' => ['nullable'],  // Allow anything for testing
```

Then check if full data is saved. If yes, the validation was too strict.

## Testing Steps

### Test 1: Direct Database Insert

```php
// In tinker: php artisan tinker
$estate = Estate::find(129);
$estate->floor_plan_data = [
    'mode' => 'draw',
    'levels' => [
        [
            'id' => 'level-1',
            'name' => 'Test Floor',
            'shapes' => [
                ['type' => 'wall', 'points' => [0, 0, 100, 100]]
            ]
        ]
    ],
    'zoom' => 1,
    'pan' => ['x' => 0, 'y' => 0]
];
$estate->save();

// Check if it saved
$estate->refresh();
dd($estate->floor_plan_data);
```

**Expected:** Should dump the full array structure
**If not:** Issue is with model casts or database column type

### Test 2: API Save

Use Postman or curl:

```bash
curl -X PUT http://your-api-url/api/private/v1/user/estate/129 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Property",
    "floor_plan_data": {
      "mode": "draw",
      "levels": [
        {
          "id": "level-1",
          "name": "Ground Floor",
          "shapes": [
            {"type": "wall", "points": [0, 0, 100, 100]}
          ]
        }
      ],
      "zoom": 1,
      "pan": {"x": 0, "y": 0}
    }
  }'
```

Check the response and logs.

## Quick Fix (Most Likely Solution)

Based on experience, the issue is usually **validation being too strict**.

**In `EstateRequest.php`, change:**

```php
// From:
'floor_plan_data' => ['nullable', 'array'],
'floor_plan_data.mode' => ['nullable', 'string', 'in:upload,draw'],
// ... many nested rules

// To:
'floor_plan_data' => ['nullable', 'array'],
```

**Just those two lines.** Remove all the nested validation rules for `floor_plan_data.levels`, `floor_plan_data.levels.*.shapes`, etc.

This allows Laravel to accept the entire nested structure without validating every single nested field.

## After Fix

Once fixed, the API should return:

```json
{
  "id": 129,
  "name": "Property Name",
  "floor_plan_data": {
    "mode": "draw",
    "levels": [
      {
        "id": "level-1",
        "name": "Földszint",
        "shapes": [...]
      }
    ],
    "zoom": 1,
    "pan": {"x": 0, "y": 0}
  }
}
```

## Logs to Check

After making changes, check Laravel logs:

```bash
tail -f storage/logs/laravel.log
```

Look for:
- Validation errors
- Database query logs
- Any JSON encoding/decoding errors

---

**TL;DR:** The most likely fix is to simplify the validation rules in `EstateRequest.php` to just `'floor_plan_data' => ['nullable', 'array']` without any nested validation rules.
