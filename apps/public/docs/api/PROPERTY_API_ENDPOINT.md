# Property Creation API Endpoint

## Correct Endpoint Structure

Following the existing API structure in your Laravel backend:

### Create Property (Estate)

**Endpoint:** `POST /private/v1/user/estate`

**Full URL:** `http://inki.api.test/api/private/v1/user/estate`

**Authentication:** Required (Bearer token via Sanctum)

**Authorization:** User role required (role: 'user')

## Request Format

### Headers
```
Authorization: Bearer {your_auth_token}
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
    "rooms": 4,
    "bathrooms": 2
  },
  "photos": []
}
```

## Response Format

### Success (201 Created)
```json
{
  "success": true,
  "message": "Ingatlan sikeresen közzétéve!",
  "property": {
    "id": 123,
    "user_id": 1,
    "name": "Gyönyörű családi ház Budapesten",
    "slug": "gyonyoru-csaladi-haz-budapesten-abc123",
    "status": "published",
    "listing_type": "sale",
    "price": 45000000.00,
    "price_type": "fixed",
    "currency": "HUF",
    "formatted_price": "45 000 000 HUF",
    "location_id": 123,
    "category_id": 1,
    "address_data": {
      "zip": "1024",
      "street": "Margit utca",
      "house_number": "12",
      "display_mode": "exact",
      "coordinates": {
        "lat": 47.5162,
        "lng": 19.0342
      }
    },
    "custom_attributes": {
      "floor_area": 120,
      "rooms": 4
    },
    "photos": [],
    "views": 0,
    "created_at": "2024-10-19T10:30:00.000000Z",
    "updated_at": "2024-10-19T10:30:00.000000Z",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "category": {
      "id": 1,
      "name": "Családi ház"
    },
    "location": {
      "id": 123,
      "name": "Budapest"
    }
  }
}
```

### Error (403 Forbidden)
```json
{
  "message": "Unauthorized. Insufficient permissions."
}
```

### Error (401 Unauthorized)
```json
{
  "message": "Unauthenticated."
}
```

### Error (422 Validation Error)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title": ["The title field is required."],
    "price": ["The price must be a number."]
  }
}
```

## API Structure Overview

```
/api
  /register                       - POST (public)
  /login                          - POST (public)
  /logout                         - POST (auth required)
  /user                           - GET (auth required)

  /auth/google                    - POST (public)
  /auth/facebook                  - POST (public)

  /public/v1                      - Public endpoints
    /estate                       - GET (list all published)
    /estate/{id}                  - GET (view single)
    /category                     - GET
    /location                     - GET

  /private/v1/user               - User endpoints (role: user)
    /estate                       - POST (create)
    /estate/my                    - GET (list user's estates)
    /estate/{id}                  - PUT (update)
    /estate/{id}                  - DELETE (delete)

  /private/v1/admin              - Admin endpoints (role: admin)
    /estate                       - POST, PUT, DELETE
    /category                     - POST, PUT, DELETE
    /location                     - POST, PUT, DELETE
```

## Frontend Integration

In your Nuxt app, the API calls should use:

```typescript
const config = useRuntimeConfig()
const { token } = useAuth()

const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate`, {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token.value}`,
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: propertyData
})
```

## Environment Variables

### Nuxt (.env)
```env
NUXT_PUBLIC_API_URL=http://inki.api.test/api
```

### Laravel (.env)
```env
APP_URL=http://inki.api.test
SANCTUM_STATEFUL_DOMAINS=localhost:3000
```

## Testing

### Using curl
```bash
curl -X POST http://inki.api.test/api/private/v1/user/estate \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "status": "draft",
    "listing_type": "sale",
    "category_id": 1,
    "title": "Test Property",
    "description": "This is a test description that is longer than 50 characters",
    "price": 35000000,
    "price_type": "fixed",
    "currency": "HUF",
    "location_id": 1,
    "address": {
      "zip": "1024",
      "street": "Test utca",
      "display_mode": "exact"
    }
  }'
```

## Notes

- **estates** and **properties** refer to the same thing
- The backend uses "estate" in routes and models
- Users are created with `role='user'` by default
- The `CheckRole` middleware verifies user permissions
- All user estate routes require authentication AND role='user'
