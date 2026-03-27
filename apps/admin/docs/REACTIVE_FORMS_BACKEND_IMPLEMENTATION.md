# Reactive Forms Backend Implementation Guide

## Overview

This document describes the backend implementation needed to support **reactive/conditional form fields** in the property creation system.

**New Approach**: Instead of child fields linking to parent fields, **parent fields (boolean/select types only) define which child fields to show** for each option/value.

## Key Concept

- Only **Boolean** and **Select** field types can trigger conditional display
- These parent fields can link to **ANY other field** (any type)
- Each option value has its own list of fields to show

## Use Cases

### Example 1: Boolean Field with Conditional Children
- **Parent Field**: "Has Parking" (boolean)
- **When TRUE**: Show ["Number of Parking Spaces", "Parking Type", "Covered Parking"]
- **When FALSE**: Show ["Alternative Transport Options"]

### Example 2: Select Field with Option-Specific Children
- **Parent Field**: "Property Type" (select: Apartment, House, Commercial)
- **When "Apartment"**: Show ["Floor Number", "Elevator Available", "Apartment Complex Name"]
- **When "House"**: Show ["Number of Floors", "Garden Size", "Fence Type"]
- **When "Commercial"**: Show ["Commercial License", "Operating Hours", "Parking Spaces"]

### Example 3: Complex Workflow
- **Parent**: "Has Special Features" (boolean)
- **When TRUE**: Show "Feature Type" (select)
  - **"Feature Type" = "Pool"**: Show ["Pool Size", "Pool Heating"]
  - **"Feature Type" = "Garden"**: Show ["Garden Size", "Irrigation System"]

---

## Database Schema Changes

### Add Columns to `attributes` Table

Add the following columns to store conditional display mappings and field settings:

```sql
ALTER TABLE `attributes`
ADD COLUMN `is_required` BOOLEAN DEFAULT FALSE COMMENT 'Whether this field is mandatory',
ADD COLUMN `is_searchable` BOOLEAN DEFAULT FALSE COMMENT 'Whether this field appears in search filters',
ADD COLUMN `conditional_fields_true` JSON NULL COMMENT 'Array of field IDs to show when boolean is TRUE',
ADD COLUMN `conditional_fields_false` JSON NULL COMMENT 'Array of field IDs to show when boolean is FALSE',
ADD COLUMN `conditional_fields_map` JSON NULL COMMENT 'Map of select option values to arrays of field IDs';
```

### Column Descriptions

| Column | Type | Description | Used By |
|--------|------|-------------|---------|
| `is_required` | BOOLEAN | Whether the field must be filled out (default: FALSE) | All field types |
| `is_searchable` | BOOLEAN | Whether the field appears in search/filter UI (default: FALSE) | All field types |
| `conditional_fields_true` | JSON | Array of field IDs `[1, 2, 5]` to show when value is TRUE | Boolean fields |
| `conditional_fields_false` | JSON | Array of field IDs `[3, 4]` to show when value is FALSE | Boolean fields |
| `conditional_fields_map` | JSON | Object mapping option values to field ID arrays `{"Apartment": [6, 7], "House": [8, 9]}` | Select fields |

### Data Structure Examples

**Boolean Field Example:**
```json
{
  "id": 1,
  "name": "Has Parking",
  "type": "boolean",
  "is_required": true,
  "is_searchable": true,
  "conditional_fields_true": [5, 6, 7],  // Show fields 5, 6, 7 when true
  "conditional_fields_false": [8],        // Show field 8 when false
  "conditional_fields_map": null          // Not used for boolean
}
```

**Select Field Example:**
```json
{
  "id": 2,
  "name": "Property Type",
  "type": "select",
  "options": ["Apartment", "House", "Commercial"],
  "is_required": true,
  "is_searchable": true,
  "conditional_fields_true": null,        // Not used for select
  "conditional_fields_false": null,       // Not used for select
  "conditional_fields_map": {
    "Apartment": [10, 11, 12],            // Show these when "Apartment" selected
    "House": [13, 14],                    // Show these when "House" selected
    "Commercial": [15, 16, 17, 18]        // Show these when "Commercial" selected
  }
}
```

---

## API Endpoint Modifications

### 1. GET `/public/v1/attribute` (List All Attributes)

**No changes required** - The new fields will be automatically included in the response.

**Response Example:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Has Parking",
      "slug": "has-parking",
      "type": "boolean",
      "options": null,
      "has_conditional": false,
      "conditional_parent_id": null,
      "conditional_value": null,
      "created_at": "2025-01-01T00:00:00.000000Z",
      "updated_at": "2025-01-01T00:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Number of Parking Spaces",
      "slug": "parking-spaces",
      "type": "number",
      "options": null,
      "has_conditional": true,
      "conditional_parent_id": 1,
      "conditional_value": "true",
      "created_at": "2025-01-01T00:00:00.000000Z",
      "updated_at": "2025-01-01T00:00:00.000000Z"
    }
  ]
}
```

### 2. GET `/public/v1/attribute/{id}` (Get Single Attribute)

**No changes required** - The new fields will be automatically included.

### 3. POST `/private/v1/admin/attribute` (Create Attribute)

**Update validation and storage logic to accept new fields.**

**Request Body Examples:**

**Boolean Field with Conditionals:**
```json
{
  "name": "Has Parking",
  "type": "boolean",
  "options": [],
  "is_required": true,
  "is_searchable": true,
  "conditional_fields_true": [5, 6, 7],
  "conditional_fields_false": [8],
  "conditional_fields_map": null
}
```

**Select Field with Conditionals:**
```json
{
  "name": "Property Type",
  "type": "select",
  "options": ["Apartment", "House", "Commercial"],
  "is_required": true,
  "is_searchable": true,
  "conditional_fields_true": null,
  "conditional_fields_false": null,
  "conditional_fields_map": {
    "Apartment": [10, 11, 12],
    "House": [13, 14],
    "Commercial": [15, 16, 17, 18]
  }
}
```

**Regular Field (no conditionals):**
```json
{
  "name": "Floor Number",
  "type": "number",
  "options": [],
  "is_required": false,
  "is_searchable": false,
  "conditional_fields_true": null,
  "conditional_fields_false": null,
  "conditional_fields_map": null
}
```

**Validation Rules:**
```php
$rules = [
    'name' => 'required|string|max:255',
    'type' => 'required|string|in:string,number,boolean,select,multiple,checkbox,textarea',
    'options' => 'nullable|array',
    'options.*' => 'string',
    'is_required' => 'boolean',
    'is_searchable' => 'boolean',
    'conditional_fields_true' => 'nullable|array',
    'conditional_fields_true.*' => 'integer|exists:attributes,id',
    'conditional_fields_false' => 'nullable|array',
    'conditional_fields_false.*' => 'integer|exists:attributes,id',
    'conditional_fields_map' => 'nullable|array',
];

// Additional validation for conditional fields
if ($request->type === 'boolean') {
    // Boolean can have true/false arrays but not map
    if ($request->conditional_fields_map) {
        return response()->json([
            'success' => false,
            'message' => 'conditional_fields_map is not allowed for boolean fields'
        ], 422);
    }
} elseif ($request->type === 'select') {
    // Select can have map but not true/false arrays
    if ($request->conditional_fields_true || $request->conditional_fields_false) {
        return response()->json([
            'success' => false,
            'message' => 'conditional_fields_true/false are not allowed for select fields'
        ], 422);
    }

    // Validate map keys match options
    if ($request->conditional_fields_map) {
        $invalidKeys = array_diff(
            array_keys($request->conditional_fields_map),
            $request->options ?? []
        );
        if (!empty($invalidKeys)) {
            return response()->json([
                'success' => false,
                'message' => 'conditional_fields_map contains invalid option keys: ' . implode(', ', $invalidKeys)
            ], 422);
        }
    }
} else {
    // Other types cannot have conditional fields
    if ($request->conditional_fields_true || $request->conditional_fields_false || $request->conditional_fields_map) {
        return response()->json([
            'success' => false,
            'message' => 'Conditional fields are only allowed for boolean and select types'
        ], 422);
    }
}
```

**Storage Logic:**
```php
$attribute = new Attribute();
$attribute->name = $request->name;
$attribute->type = $request->type;
$attribute->slug = Str::slug($request->name);
$attribute->options = $request->options ? json_encode($request->options) : null;

// Store field settings
$attribute->is_required = $request->is_required ?? false;
$attribute->is_searchable = $request->is_searchable ?? false;

// Store conditional fields as JSON
$attribute->conditional_fields_true = $request->conditional_fields_true ?
    json_encode($request->conditional_fields_true) : null;
$attribute->conditional_fields_false = $request->conditional_fields_false ?
    json_encode($request->conditional_fields_false) : null;
$attribute->conditional_fields_map = $request->conditional_fields_map ?
    json_encode($request->conditional_fields_map) : null;

$attribute->save();
```

### 4. PUT `/private/v1/admin/attribute/{id}` (Update Attribute)

**Same validation and update logic as POST.**

**Update Logic:**
```php
$attribute = Attribute::findOrFail($id);
$attribute->name = $request->name;
$attribute->type = $request->type;
$attribute->slug = Str::slug($request->name);
$attribute->options = $request->options ? json_encode($request->options) : null;

// Update field settings
$attribute->is_required = $request->is_required ?? false;
$attribute->is_searchable = $request->is_searchable ?? false;

// Update conditional fields as JSON
$attribute->conditional_fields_true = $request->conditional_fields_true ?
    json_encode($request->conditional_fields_true) : null;
$attribute->conditional_fields_false = $request->conditional_fields_false ?
    json_encode($request->conditional_fields_false) : null;
$attribute->conditional_fields_map = $request->conditional_fields_map ?
    json_encode($request->conditional_fields_map) : null;

$attribute->save();
```

### 5. DELETE `/private/v1/admin/attribute/{id}` (Delete Attribute)

**Add logic to handle cascading effects.**

**Before deletion, check if any other attributes link to this field:**

```php
$attribute = Attribute::findOrFail($id);

// Check if any boolean fields link to this field
$linkedInBoolean = Attribute::where('type', 'boolean')
    ->where(function($query) use ($id) {
        $query->whereJsonContains('conditional_fields_true', $id)
              ->orWhereJsonContains('conditional_fields_false', $id);
    })
    ->get();

// Check if any select fields link to this field
$linkedInSelect = Attribute::where('type', 'select')
    ->whereRaw("JSON_SEARCH(conditional_fields_map, 'one', ?) IS NOT NULL", [$id])
    ->get();

$allLinked = $linkedInBoolean->merge($linkedInSelect);

if ($allLinked->count() > 0) {
    return response()->json([
        'success' => false,
        'message' => 'Cannot delete this field because it is used in conditional logic',
        'linked_in_fields' => $allLinked->pluck('name')
    ], 422);
}

// Safe to delete
$attribute->delete();
```

---

## Model Changes (Laravel Example)

### Attribute Model (`app/Models/Attribute.php`)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'options',
        'is_required',
        'is_searchable',
        'conditional_fields_true',
        'conditional_fields_false',
        'conditional_fields_map',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'is_searchable' => 'boolean',
        'conditional_fields_true' => 'array',
        'conditional_fields_false' => 'array',
        'conditional_fields_map' => 'array', // Object/map will be decoded as associative array
    ];

    /**
     * Get all child field IDs that should be shown for a given value
     *
     * @param mixed $value The current value of this field
     * @return array Array of attribute IDs to show
     */
    public function getConditionalFieldsForValue($value): array
    {
        if ($this->type === 'boolean') {
            // Convert value to boolean
            $boolValue = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            return $boolValue
                ? ($this->conditional_fields_true ?? [])
                : ($this->conditional_fields_false ?? []);
        }

        if ($this->type === 'select') {
            // Return fields mapped to this specific option value
            return $this->conditional_fields_map[$value] ?? [];
        }

        return [];
    }

    /**
     * Get all attributes that should be visible based on form values
     *
     * @param array $attributes All available attributes
     * @param array $formValues Current form values [slug => value]
     * @return array Array of attribute IDs that should be visible
     */
    public static function getVisibleAttributeIds(array $attributes, array $formValues): array
    {
        $visible = [];

        // Start with all non-conditional fields
        foreach ($attributes as $attr) {
            // If this is a boolean or select, check if it triggers any children
            if ($attr->type === 'boolean' || $attr->type === 'select') {
                $currentValue = $formValues[$attr->slug] ?? null;
                if ($currentValue !== null) {
                    $childIds = $attr->getConditionalFieldsForValue($currentValue);
                    $visible = array_merge($visible, $childIds);
                }
            }
        }

        return array_unique($visible);
    }

    /**
     * Check if this attribute should be displayed based on form values
     *
     * @param array $allAttributes All attributes
     * @param array $formValues Current form values
     * @return bool
     */
    public function shouldDisplay(array $allAttributes, array $formValues): bool
    {
        // Check if any parent field includes this field in their conditional logic
        foreach ($allAttributes as $parentAttr) {
            if ($parentAttr->type === 'boolean') {
                $parentValue = $formValues[$parentAttr->slug] ?? null;
                if ($parentValue !== null) {
                    $boolValue = filter_var($parentValue, FILTER_VALIDATE_BOOLEAN);
                    $shownFields = $boolValue
                        ? ($parentAttr->conditional_fields_true ?? [])
                        : ($parentAttr->conditional_fields_false ?? []);

                    if (in_array($this->id, $shownFields)) {
                        // This field is shown by the parent's current value
                        return true;
                    }
                }
            } elseif ($parentAttr->type === 'select') {
                $parentValue = $formValues[$parentAttr->slug] ?? null;
                if ($parentValue && isset($parentAttr->conditional_fields_map[$parentValue])) {
                    if (in_array($this->id, $parentAttr->conditional_fields_map[$parentValue])) {
                        return true;
                    }
                }
            }
        }

        // If not shown by any parent, check if it's a standalone field (not in any conditional list)
        $allConditionalFields = [];
        foreach ($allAttributes as $attr) {
            if ($attr->conditional_fields_true) {
                $allConditionalFields = array_merge($allConditionalFields, $attr->conditional_fields_true);
            }
            if ($attr->conditional_fields_false) {
                $allConditionalFields = array_merge($allConditionalFields, $attr->conditional_fields_false);
            }
            if ($attr->conditional_fields_map) {
                foreach ($attr->conditional_fields_map as $fields) {
                    $allConditionalFields = array_merge($allConditionalFields, $fields);
                }
            }
        }

        // If this field is not in any conditional list, it's always visible
        return !in_array($this->id, array_unique($allConditionalFields));
    }
}
```

---

## Field Settings (is_required & is_searchable)

### Purpose

Two new boolean fields enhance the attribute functionality:

1. **`is_required`**: Marks a field as mandatory in property forms
   - Frontend should display a visual indicator (e.g., asterisk or "Required" label)
   - Form validation should prevent submission if required fields are empty
   - Useful for critical property information like "Property Type" or "Price"

2. **`is_searchable`**: Marks a field as available in search/filter UI
   - Frontend should include these fields in the search filter sidebar
   - Enables users to filter properties by these specific attributes
   - Examples: "Number of Bedrooms", "Has Parking", "Property Type"

### Frontend Implementation

**Required Field Validation:**
```javascript
const validateForm = () => {
  const errors = {}

  allAttributes.forEach(attr => {
    if (attr.is_required && !formData[attr.slug]) {
      errors[attr.slug] = `${attr.name} is required`
    }
  })

  return errors
}
```

**Search Filter Generation:**
```javascript
const searchableAttributes = computed(() => {
  return allAttributes.filter(attr => attr.is_searchable)
})

// Render these in the search/filter UI
searchableAttributes.forEach(attr => {
  // Create appropriate filter input based on attr.type
  // - boolean: Toggle/Checkbox
  // - select: Dropdown
  // - number: Range slider or min/max inputs
  // - string: Text search
})
```

### Use Cases

**Required Fields Example:**
- Property Type (select) - `is_required: true`
- Price (number) - `is_required: true`
- Description (textarea) - `is_required: true`

**Searchable Fields Example:**
- Number of Bedrooms (number) - `is_searchable: true`
- Has Parking (boolean) - `is_searchable: true`
- Property Type (select) - `is_searchable: true`
- Heating Type (select) - `is_searchable: true`

**Non-Searchable Fields Example:**
- Internal Notes (textarea) - `is_searchable: false`
- Agent Commission (number) - `is_searchable: false`
- Private Contact Info (string) - `is_searchable: false`

---

## Frontend Integration on Property Form

When rendering the property creation form, the frontend needs to:

1. **Load all attributes** with their conditional logic
2. **Render fields based on parent values**
3. **Watch parent field changes** and show/hide children dynamically

### Example Vue.js Implementation

```vue
<template>
  <div v-for="attribute in visibleAttributes" :key="attribute.id">
    <UFormText
      v-if="attribute.type === 'string'"
      v-model="formData[attribute.slug]"
      :label="attribute.name"
    />

    <UFormToggle
      v-if="attribute.type === 'boolean'"
      v-model="formData[attribute.slug]"
      :label="attribute.name"
    />

    <UFormSelectMenu
      v-if="attribute.type === 'select'"
      v-model="formData[attribute.slug]"
      :label="attribute.name"
      :options="attribute.options"
    />
  </div>
</template>

<script setup>
const allAttributes = ref([])
const formData = ref({})

// Compute which attributes should be visible
const visibleAttributes = computed(() => {
  return allAttributes.value.filter(attr => {
    if (!attr.has_conditional) {
      return true // Always show non-conditional fields
    }

    // Find parent attribute
    const parent = allAttributes.value.find(a => a.id === attr.conditional_parent_id)
    if (!parent) return false

    const parentValue = formData.value[parent.slug]

    // Check condition based on parent type
    if (parent.type === 'boolean') {
      return String(parentValue) === attr.conditional_value
    }

    if (parent.type === 'select') {
      return parentValue === attr.conditional_value
    }

    if (parent.type === 'multiple') {
      if (!Array.isArray(parentValue)) return false
      return parentValue.includes(attr.conditional_value)
    }

    return false
  })
})
</script>
```

---

## Testing Checklist

### Database
- [ ] Migration runs successfully
- [ ] Foreign key constraint works
- [ ] Cascade delete behavior is correct

### API Endpoints
- [ ] GET `/public/v1/attribute` returns new fields
- [ ] POST creates attributes with conditional logic
- [ ] PUT updates conditional logic
- [ ] DELETE prevents deletion of parent fields with children
- [ ] Validation errors are clear and helpful

### Frontend
- [ ] Conditional section UI displays correctly
- [ ] Parent field dropdown shows only boolean/select/multiple fields
- [ ] Quick create field modal works
- [ ] Created field automatically links as parent
- [ ] Preview shows correct display rule
- [ ] Form saves with conditional data

### Integration
- [ ] Property form shows/hides fields based on conditions
- [ ] Boolean conditions work (true/false)
- [ ] Select conditions work (specific value)
- [ ] Multiple select conditions work (array contains value)
- [ ] Nested conditions work (child of child)

---

## Example SQL Data

```sql
-- Parent field: Has Parking (boolean)
INSERT INTO `attributes` (`name`, `slug`, `type`, `options`, `has_conditional`, `conditional_parent_id`, `conditional_value`, `created_at`, `updated_at`)
VALUES ('Has Parking', 'has-parking', 'boolean', NULL, 0, NULL, NULL, NOW(), NOW());

-- Get the ID of the parent (let's say it's 1)
SET @parent_id = LAST_INSERT_ID();

-- Child field: Number of Parking Spaces (shows when Has Parking = true)
INSERT INTO `attributes` (`name`, `slug`, `type`, `options`, `has_conditional`, `conditional_parent_id`, `conditional_value`, `created_at`, `updated_at`)
VALUES ('Number of Parking Spaces', 'parking-spaces', 'number', NULL, 1, @parent_id, '["true"]', NOW(), NOW());
```

---

## Additional Notes

1. **JSON Storage**: The `conditional_value` is stored as JSON to support both single values (string) and multiple values (array for `multiple` type parents).

2. **Circular Dependencies**: Add validation to prevent circular dependencies (e.g., Field A depends on Field B, which depends on Field A).

3. **Performance**: Consider caching attribute relationships if you have many attributes.

4. **Versioning**: If you version your property schemas, include conditional logic in the version data.

5. **Migration Path**: For existing attributes, the new columns will default to `NULL`/`FALSE`, meaning no conditional logic - existing forms continue to work.

---

## Questions or Issues?

If you encounter any issues during implementation, check:
- Database column types and constraints
- JSON encoding/decoding in your API
- Frontend reactive computations
- Parent field existence before saving conditional logic
