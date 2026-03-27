# Backend Estate Update - Status Validation Fix

## Problem

Users cannot update their approved estates (e.g., to add floor plan data) because the status validation is rejecting the "approved" status.

**Error message:**
```json
{
    "message": "The selected status is invalid.",
    "errors": {
        "status": [
            "The selected status is invalid."
        ]
    }
}
```

**What's happening:**
1. User has an estate with `status: "approved"` (approved by admin)
2. User wants to update the estate (add floor plan, change description, etc.)
3. Frontend sends the estate data with `status: "approved"` (current status)
4. Backend validation rejects it because users aren't allowed to set status to "approved"

**What should happen:**
- Users should be able to update their estates without changing the status
- If the estate is already approved/rejected/archived, the status should remain unchanged
- Only admins can change status to approved/rejected/archived
- Users can only set status to draft/pending_review

## Solution

Update the validation in `EstateRequest` to handle status updates intelligently.

### File: `app/Modules/Estates/Http/Requests/EstateRequest.php`

Replace the current status validation with context-aware validation:

```php
public function rules()
{
    $rules = [
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'price' => ['required', 'numeric', 'min:0'],
        'price_type' => ['required', 'in:fixed,negotiable,on_request'],
        'currency' => ['required', 'in:HUF,EUR,USD'],
        'listing_type' => ['required', 'in:sale,rent'],
        'category_id' => ['required', 'exists:categories,id'],
        'location_id' => ['required', 'exists:locations,id'],
        'floor_plan_data' => ['nullable', 'array'],
        // ... other fields
    ];

    // Handle status validation based on context
    if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
        // Update mode - check if user is trying to change status
        $estate = $this->route('estate'); // Get the estate being updated

        if ($estate) {
            $currentStatus = $estate->status;
            $newStatus = $this->input('status');

            // If status is not changing, allow it
            if ($currentStatus === $newStatus) {
                $rules['status'] = ['required', 'in:draft,pending_review,approved,rejected,archived'];
            }
            // If user is trying to change status
            else {
                // Users can only set to draft or pending_review
                // Admins can set to any status (handled by admin-specific requests)
                $rules['status'] = ['required', 'in:draft,pending_review'];
            }
        } else {
            $rules['status'] = ['required', 'in:draft,pending_review'];
        }
    } else {
        // Create mode - users can only create drafts or pending review
        $rules['status'] = ['required', 'in:draft,pending_review'];
    }

    return $rules;
}
```

### Alternative Simpler Solution

If the above is too complex, simply allow all status values but preserve the existing status if user doesn't have permission:

**In `EstateRequest.php`:**

```php
public function rules()
{
    return [
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'price' => ['required', 'numeric', 'min:0'],
        'price_type' => ['required', 'in:fixed,negotiable,on_request'],
        'currency' => ['required', 'in:HUF,EUR,USD'],
        'status' => ['required', 'in:draft,pending_review,approved,rejected,archived'],
        'listing_type' => ['required', 'in:sale,rent'],
        'category_id' => ['required', 'exists:categories,id'],
        'location_id' => ['required', 'exists:locations,id'],
        'floor_plan_data' => ['nullable', 'array'],
        // ... other fields
    ];
}
```

**Then in `EstateController.php` update method:**

```php
public function update(EstateRequest $request, $id)
{
    $estate = Estate::findOrFail($id);

    // Check authorization
    if ($estate->user_id !== auth()->id()) {
        abort(403, 'Unauthorized');
    }

    $data = $request->validated();

    // Protect status changes - users can't change approved/rejected/archived status
    if (in_array($estate->status, ['approved', 'rejected', 'archived'])) {
        // If trying to change status to something other than current
        if ($data['status'] !== $estate->status) {
            // Prevent unauthorized status change - keep original status
            $data['status'] = $estate->status;
        }
    }

    // Users can only set status to draft or pending_review
    if (!in_array($data['status'], ['draft', 'pending_review', $estate->status])) {
        $data['status'] = $estate->status; // Keep original
    }

    $estate->update($data);

    return new EstateResource($estate);
}
```

## Testing

After implementing the fix, test these scenarios:

### Test 1: Update approved estate without changing status
```bash
curl -X PUT http://api.url/private/v1/user/estate/128 \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated name",
    "status": "approved",
    "floor_plan_data": {...},
    ...other fields
  }'
```

**Expected:** Success - estate updates but status remains "approved"

### Test 2: Try to change approved estate to draft
```bash
curl -X PUT http://api.url/private/v1/user/estate/128 \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated name",
    "status": "draft",
    ...other fields
  }'
```

**Expected:** Success - but status should remain "approved" (protected)

### Test 3: Update draft estate to pending_review
```bash
curl -X PUT http://api.url/private/v1/user/estate/129 \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated name",
    "status": "pending_review",
    ...other fields
  }'
```

**Expected:** Success - status changes to "pending_review"

## Summary

The fix allows users to update their estates regardless of status, while protecting admin-controlled status values (approved, rejected, archived) from being changed by users.

**Recommended approach:** Use the **Alternative Simpler Solution** which allows all status values in validation, but protects status changes in the controller logic.
