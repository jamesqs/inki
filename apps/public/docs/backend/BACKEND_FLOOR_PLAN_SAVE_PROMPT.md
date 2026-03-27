# Floor Plan Data Storage - Backend Implementation

## Overview
Implement backend storage for floor plan data. Users can either upload a floor plan image OR draw a floor plan using an interactive canvas editor. The floor plan data needs to be saved and retrieved with each property.

## Database Schema

### Add Column to `estates` Table

```sql
ALTER TABLE estates
ADD COLUMN floor_plan_data JSON NULL COMMENT 'Floor plan data (uploaded image or drawn canvas data)';
```

## Floor Plan Data Structure

The `floor_plan_data` column stores a JSON object with one of two structures:

### Option 1: Uploaded Image Mode
```json
{
  "mode": "upload",
  "image_url": "https://cdn.example.com/floor-plans/estate-123.jpg",
  "uploaded_at": "2025-10-21T10:30:00Z"
}
```

### Option 2: Drawn Floor Plan Mode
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
        },
        {
          "type": "door",
          "points": [150, 200, 200, 200],
          "level": "level-1"
        },
        {
          "type": "window",
          "points": [250, 200, 280, 200],
          "level": "level-1"
        },
        {
          "type": "text",
          "x": 200,
          "y": 300,
          "text": "Nappali",
          "level": "level-1"
        },
        {
          "type": "bed",
          "x": 150,
          "y": 250,
          "width": 80,
          "height": 100,
          "rotation": 0,
          "level": "level-1"
        }
      ]
    },
    {
      "id": "level-2",
      "name": "Emelet",
      "shapes": [...]
    }
  ],
  "zoom": 1,
  "pan": { "x": 0, "y": 0 },
  "created_at": "2025-10-21T10:30:00Z",
  "updated_at": "2025-10-21T11:45:00Z"
}
```

## API Endpoints to Update

### 1. Get Property Details
**Endpoint**: `GET /api/private/v1/user/estate/{id}`

**Update Response**: Include `floor_plan_data` field

```php
public function show($id)
{
    $estate = Estate::findOrFail($id);

    // Ensure user owns this property or is admin
    if ($estate->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
        abort(403);
    }

    return response()->json([
        'success' => true,
        'estate' => [
            'id' => $estate->id,
            'name' => $estate->name,
            'description' => $estate->description,
            // ... other fields ...
            'floor_plan_data' => $estate->floor_plan_data, // Add this line
            'created_at' => $estate->created_at,
            'updated_at' => $estate->updated_at,
        ]
    ]);
}
```

### 2. Update Property
**Endpoint**: `PUT /api/private/v1/user/estate/{id}`

**Request Body**: Accept `floor_plan_data` in the update payload

```php
public function update(Request $request, $id)
{
    $estate = Estate::findOrFail($id);

    // Ensure user owns this property
    if ($estate->user_id !== auth()->id()) {
        abort(403, 'Unauthorized');
    }

    $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'description' => 'sometimes|string',
        'price' => 'sometimes|numeric|min:0',
        // ... other validation rules ...
        'floor_plan_data' => 'sometimes|nullable|json', // Add this line
    ]);

    // Update estate
    if (isset($validated['floor_plan_data'])) {
        $estate->floor_plan_data = $validated['floor_plan_data'];
    }

    // ... update other fields ...

    $estate->save();

    return response()->json([
        'success' => true,
        'message' => 'Property updated successfully',
        'estate' => $estate
    ]);
}
```

### 3. Create Property
**Endpoint**: `POST /api/private/v1/user/estate`

**Request Body**: Accept optional `floor_plan_data`

```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        // ... other validation rules ...
        'floor_plan_data' => 'nullable|json', // Add this line
    ]);

    $estate = new Estate();
    $estate->user_id = auth()->id();
    $estate->name = $validated['name'];
    $estate->description = $validated['description'] ?? null;
    $estate->price = $validated['price'];
    // ... set other fields ...
    $estate->floor_plan_data = $validated['floor_plan_data'] ?? null;

    $estate->save();

    return response()->json([
        'success' => true,
        'message' => 'Property created successfully',
        'property' => $estate
    ], 201);
}
```

## Floor Plan Image Upload (Optional Enhancement)

If the user uploads a floor plan image, you may want to handle it separately:

### Upload Floor Plan Image Endpoint
**Endpoint**: `POST /api/private/v1/user/estate/{id}/floor-plan-upload`

```php
public function uploadFloorPlan(Request $request, $id)
{
    $estate = Estate::findOrFail($id);

    // Ensure user owns this property
    if ($estate->user_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'floor_plan' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240' // 10MB max
    ]);

    // Delete old floor plan image if exists
    if ($estate->floor_plan_data && isset($estate->floor_plan_data['image_url'])) {
        $oldPath = str_replace(config('app.url') . '/storage/', '', $estate->floor_plan_data['image_url']);
        Storage::disk('public')->delete($oldPath);
    }

    // Store new floor plan image
    $path = $request->file('floor_plan')->store('floor-plans', 'public');
    $url = Storage::disk('public')->url($path);

    // Update estate with floor plan data
    $estate->floor_plan_data = [
        'mode' => 'upload',
        'image_url' => $url,
        'uploaded_at' => now()->toIso8601String()
    ];

    $estate->save();

    return response()->json([
        'success' => true,
        'message' => 'Floor plan uploaded successfully',
        'floor_plan_data' => $estate->floor_plan_data
    ]);
}
```

## Model Updates

### Estate Model (`app/Models/Estate.php` or `app/Modules/Estates/Models/Estate.php`)

```php
class Estate extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        // ... other fillable fields ...
        'floor_plan_data',
    ];

    protected $casts = [
        'floor_plan_data' => 'array', // Automatically cast JSON to array
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Optional: Accessor to ensure floor_plan_data is always valid
    public function getFloorPlanDataAttribute($value)
    {
        if (empty($value)) {
            return null;
        }

        return json_decode($value, true);
    }
}
```

## Validation Rules

Create a custom validation rule for floor plan data to ensure data integrity:

```php
// In your validation rules
'floor_plan_data' => [
    'nullable',
    function ($attribute, $value, $fail) {
        if ($value === null) {
            return;
        }

        $data = json_decode($value, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $fail('The floor plan data must be valid JSON.');
            return;
        }

        // Validate mode exists
        if (!isset($data['mode']) || !in_array($data['mode'], ['upload', 'draw'])) {
            $fail('The floor plan data must have a valid mode (upload or draw).');
            return;
        }

        // Validate upload mode structure
        if ($data['mode'] === 'upload') {
            if (!isset($data['image_url']) || !filter_var($data['image_url'], FILTER_VALIDATE_URL)) {
                $fail('Upload mode requires a valid image_url.');
            }
        }

        // Validate draw mode structure
        if ($data['mode'] === 'draw') {
            if (!isset($data['levels']) || !is_array($data['levels'])) {
                $fail('Draw mode requires a levels array.');
            }
        }
    }
],
```

## Security Considerations

1. **Authorization**: Always verify the user owns the property before allowing updates
2. **File Size Limits**: Limit uploaded floor plan images to reasonable sizes (10MB recommended)
3. **JSON Size**: Consider limiting the size of drawn floor plan data (e.g., max 1MB of JSON)
4. **Sanitization**: Validate all floor plan data to prevent XSS or injection attacks
5. **File Storage**: Store uploaded images in a secure location with proper permissions

## Testing Checklist

- [ ] Can create a property with null floor_plan_data
- [ ] Can create a property with uploaded floor plan image
- [ ] Can create a property with drawn floor plan data
- [ ] Can update floor_plan_data on existing property
- [ ] Can retrieve floor_plan_data when fetching property details
- [ ] Cannot update another user's property floor plan
- [ ] Admin can view all properties with floor plans
- [ ] Floor plan data is properly JSON encoded/decoded
- [ ] Uploaded floor plan images are stored securely
- [ ] Old floor plan images are deleted when replaced
- [ ] Invalid JSON in floor_plan_data is rejected
- [ ] Floor plan data survives property status changes (draft → pending → approved)

## Example Frontend Request

```javascript
// Update property with drawn floor plan
const updateData = {
  name: "Beautiful Family House",
  description: "...",
  price: 50000000,
  floor_plan_data: JSON.stringify({
    mode: "draw",
    levels: [
      {
        id: "level-1",
        name: "Földszint",
        shapes: [
          {
            type: "wall",
            points: [100, 200, 300, 200, 300, 400, 100, 400],
            level: "level-1"
          }
        ]
      }
    ],
    zoom: 1,
    pan: { x: 0, y: 0 },
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString()
  })
};

const response = await $fetch(`/api/private/v1/user/estate/${estateId}`, {
  method: 'PUT',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Content-Type': 'application/json'
  },
  body: updateData
});
```

## Response Format

```json
{
  "success": true,
  "message": "Property updated successfully",
  "estate": {
    "id": 123,
    "name": "Beautiful Family House",
    "description": "...",
    "floor_plan_data": {
      "mode": "draw",
      "levels": [...]
    },
    "created_at": "2025-10-21T10:00:00Z",
    "updated_at": "2025-10-21T11:45:00Z"
  }
}
```

## Notes

- The `floor_plan_data` field is completely optional
- Properties without floor plans will have `null` for this field
- The frontend determines whether to use upload or draw mode
- The backend simply stores the JSON data without modification
- Consider adding indexes if you need to query by floor plan existence
