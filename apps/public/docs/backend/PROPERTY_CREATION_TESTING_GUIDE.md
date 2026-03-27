# Property Creation - Testing Guide

This guide will help you test the complete property creation flow from frontend to backend.

## Prerequisites

Before testing, make sure you have:

1. ✅ Nuxt dev server running: `npm run dev`
2. ✅ Laravel backend running (e.g., `php artisan serve` or Valet/Herd)
3. ✅ Database migrations run: `php artisan migrate`
4. ✅ User logged in (via Google OAuth or regular login)
5. ✅ Categories and locations seeded in database

## Testing Checklist

### 1. Frontend Testing

#### Navigate to Property Sell Page
1. Go to `http://localhost:3000/property/sell`
2. Verify you're logged in (should see user info at top)
3. If not logged in, middleware should redirect to `/login`

#### Fill Out the Form
Fill in all required fields:

**Listing Type & Category:**
- [x] Select "Eladó" or "Kiadó"
- [x] Select property type (e.g., "Családi ház")
- [x] Verify that category-specific attributes appear

**Title & Description:**
- [x] Enter a descriptive title (e.g., "Gyönyörű családi ház Budapest II. kerületében")
- [x] Enter detailed description (minimum 50 characters)

**Price:**
- [x] Select price type: "Fixed Price" or "Auction"
- [x] Select currency: "HUF" or "EUR"
- [x] Enter price amount (e.g., 45000000)
- [x] Verify price preview appears correctly formatted

**Address:**
- [x] Search and select location from dropdown
- [x] Enter ZIP code
- [x] Enter street name
- [x] Enter house number (optional)
- [x] Enter plot number (optional)
- [x] Select address display mode
- [x] Verify map shows correct location

**Attributes:**
- [x] Fill in category-specific attributes (e.g., floor area, rooms, bathrooms)
- [x] Verify all required attributes are filled

**Photos:**
- [x] Upload or select photos (if implemented)
- [x] Or leave empty for now

### 2. Save as Draft

1. Click "Mentés piszkozatként" button
2. **Expected behavior:**
   - Button changes to "Mentés..." with disabled state
   - Green success notch appears: "Hirdetés sikeresen elmentve piszkozatként!"
   - After 2 seconds, redirects to `/dashboard/properties/{id}/edit`

3. **Check browser console:**
   ```
   Should see no errors
   ```

4. **Check Laravel logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```
   Should see successful property creation

### 3. Publish Listing

1. Fill out the form completely (ensure all required fields are filled)
2. Verify "Hirdetés közzététele" button is enabled (only when form is valid)
3. Click "Hirdetés közzététele" button
4. **Expected behavior:**
   - Button changes to "Közzététel..." with disabled state
   - Green success notch appears: "Hirdetés sikeresen közzétéve!"
   - After 2 seconds, redirects to `/property/{id}`

### 4. Error Handling Tests

#### Test Invalid Data
1. Fill form with invalid data (e.g., negative price, missing required fields)
2. Click publish button
3. **Expected:**
   - Red error notch appears with validation message
   - Form stays on page (no redirect)

#### Test Network Error
1. Stop Laravel backend
2. Try to save/publish
3. **Expected:**
   - Red error notch appears: "Hiba történt..."
   - No redirect
   - Form data preserved

#### Test Unauthenticated
1. Clear auth token (delete cookie or localStorage)
2. Try to access `/property/sell`
3. **Expected:**
   - Redirect to `/login` with middleware

### 5. Backend Validation

#### Check Database
After successfully creating a property:

```sql
-- Check properties table
SELECT * FROM properties ORDER BY id DESC LIMIT 1;

-- Verify relationships
SELECT p.*, c.name as category_name, l.name as location_name
FROM properties p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN locations l ON p.location_id = l.id
WHERE p.id = YOUR_PROPERTY_ID;
```

**Verify:**
- [x] `user_id` matches logged in user
- [x] `status` is correct ("draft" or "published")
- [x] `listing_type` is correct ("sale" or "rent")
- [x] `title`, `description`, `price` saved correctly
- [x] `address` is valid JSON
- [x] `attributes` is valid JSON
- [x] `slug` is auto-generated and unique
- [x] `created_at` and `updated_at` are set

#### Test API Endpoint Directly

Test with curl (replace YOUR_TOKEN with actual token):

```bash
# Get your auth token
# From browser console: document.cookie

# Test creating a draft
curl -X POST http://inki.api.test/api/properties \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "status": "draft",
    "listing_type": "sale",
    "category_id": 1,
    "title": "Test Property via API",
    "description": "This is a test property created directly via API endpoint",
    "price": 35000000,
    "price_type": "fixed",
    "currency": "HUF",
    "location_id": 1,
    "address": {
      "zip": "1024",
      "street": "Test utca",
      "house_number": "42",
      "display_mode": "exact"
    },
    "attributes": {
      "floor_area": 100,
      "rooms": 3
    }
  }'
```

**Expected response:**
```json
{
  "success": true,
  "message": "Ingatlan sikeresen elmentve piszkozatként!",
  "property": {
    "id": 123,
    "user_id": 1,
    "status": "draft",
    ...
  }
}
```

## Common Issues & Fixes

### Issue: "Route /api/properties not found"
**Fix:**
- Clear route cache: `php artisan route:clear`
- Verify route is registered: `php artisan route:list | grep properties`
- Check that PropertyController exists and is imported

### Issue: "Unauthenticated" error
**Fix:**
- Verify auth token is being sent in Authorization header
- Check Sanctum is configured correctly
- Verify token exists in `personal_access_tokens` table

### Issue: "SQLSTATE[42S02]: Base table or view not found"
**Fix:**
- Run migrations: `php artisan migrate`
- Verify database connection in `.env`

### Issue: "The category id field is required"
**Fix:**
- Make sure categories exist in database
- Seed categories: `php artisan db:seed --class=CategorySeeder`

### Issue: "The location id field is required"
**Fix:**
- Make sure locations exist in database
- Seed locations: `php artisan db:seed --class=LocationSeeder`

### Issue: CORS error in browser
**Fix:**
- Add to `config/cors.php`:
```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => ['http://localhost:3000'],
'supports_credentials' => true,
```

### Issue: Success message shows but redirect doesn't work
**Fix:**
- Check browser console for navigation errors
- Verify the redirect URL is valid
- Check that the property ID is returned in response

## Success Criteria

All tests pass when:

- ✅ User can save property as draft
- ✅ User can publish property
- ✅ Loading states show correctly
- ✅ Success messages appear in green notch
- ✅ Error messages appear in red notch
- ✅ Buttons disable during save/publish
- ✅ Redirects work correctly after success
- ✅ Property saved to database with correct data
- ✅ Relationships (category, location) linked correctly
- ✅ JSON fields (address, attributes) stored correctly
- ✅ Slug auto-generated uniquely
- ✅ No console errors
- ✅ No Laravel errors in logs

## Next Steps After Testing

Once basic creation works:

1. **Add photo upload** - Implement file upload for property photos
2. **Add property edit** - Allow users to edit their saved properties
3. **Add property list** - Show user's properties in dashboard
4. **Add validation** - More robust validation on both frontend and backend
5. **Add moderation** - Admin review queue for published properties
6. **Add notifications** - Email user when property is published/approved
