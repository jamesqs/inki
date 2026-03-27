# Inki v4 - API Documentation

> **Audience**: Backend developers and frontend developers integrating with the API
> **Last Updated**: October 16, 2025
> **Base URL**: `https://api.inki.hu/public/v1`

---

## Table of Contents

1. [Overview](#overview)
2. [Authentication](#authentication)
3. [Endpoints](#endpoints)
4. [Data Models](#data-models)
5. [Error Handling](#error-handling)
6. [Frontend Integration](#frontend-integration)

---

## Overview

### Base URL
```
Production: https://api.inki.hu/public/v1
Development: http://localhost:8000/public/v1
```

### Response Format

**Success Response:**
```json
{
  "data": [...],
  "meta": {
    "current_page": 1,
    "last_page": 10,
    "per_page": 15,
    "total": 150
  }
}
```

**Error Response:**
```json
{
  "error": {
    "message": "Error description",
    "code": "ERROR_CODE"
  }
}
```

---

## Authentication

Public API endpoints do not require authentication.

Admin endpoints require Bearer token:
```
Authorization: Bearer {token}
```

---

## Endpoints

### Properties

#### List Properties
```http
GET /estate
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `page` | integer | Page number (default: 1) |
| `limit` | integer | Items per page (default: 15) |
| `category` | string | Filter by category slug |
| `location` | string | Filter by location |
| `min_price` | integer | Minimum price |
| `max_price` | integer | Maximum price |
| `bedrooms` | integer | Minimum bedrooms |
| `bathrooms` | integer | Minimum bathrooms |
| `min_area` | integer | Minimum area (m²) |
| `max_area` | integer | Maximum area (m²) |
| `featured` | boolean | Only featured properties |
| `selling_type` | string | `sell` or `rent` |
| `sort_by` | string | `newest`, `price-low`, `price-high`, `area-large`, `area-small` |

**Example Request:**
```http
GET /estate?category=lakas&location=budapest&min_price=20000000&featured=true
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Beautiful Apartment in Budapest",
      "slug": "beautiful-apartment-budapest",
      "price": 45000000,
      "category": {
        "id": 1,
        "name": "Lakás",
        "slug": "lakas"
      },
      "location": {
        "id": 1,
        "name": "Budapest",
        "district": "V. kerület"
      },
      "bedrooms": 2,
      "bathrooms": 1,
      "area": 65,
      "images": [
        {
          "id": 1,
          "url": "https://example.com/image1.jpg",
          "is_primary": true
        }
      ],
      "features": ["balcony", "parking", "elevator"],
      "description": "...",
      "selling_type": "sell",
      "featured": true,
      "created_at": "2025-10-15T10:00:00Z",
      "updated_at": "2025-10-16T12:30:00Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 73
  }
}
```

---

#### Get Property
```http
GET /estate/{id}
```

**Response:**
```json
{
  "data": {
    "id": 1,
    "title": "Beautiful Apartment in Budapest",
    "slug": "beautiful-apartment-budapest",
    "price": 45000000,
    "category": {...},
    "location": {...},
    "bedrooms": 2,
    "bathrooms": 1,
    "area": 65,
    "images": [...],
    "features": [...],
    "description": "...",
    "agent": {
      "id": 1,
      "name": "John Doe",
      "email": "john@inki.hu",
      "phone": "+36 20 123 4567",
      "avatar": "https://example.com/avatar.jpg"
    },
    "similar_properties": [...]
  }
}
```

---

### Categories

#### List Categories
```http
GET /category
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `raw` | boolean | Return raw data without pagination |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Lakás",
      "slug": "lakas",
      "icon": "home",
      "properties_count": 150
    },
    {
      "id": 2,
      "name": "Ház",
      "slug": "haz",
      "icon": "building",
      "properties_count": 89
    }
  ]
}
```

---

#### Get Category Attributes
```http
GET /category/{id}/attributes
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Condition",
      "key": "condition",
      "type": "select",
      "options": ["new", "renovated", "good", "needs_renovation"]
    },
    {
      "id": 2,
      "name": "Floor",
      "key": "floor",
      "type": "number"
    }
  ]
}
```

---

### Locations

#### List Locations
```http
GET /location
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `raw` | boolean | Return raw data without pagination |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Budapest",
      "type": "city",
      "districts": [
        {
          "id": 1,
          "name": "I. kerület",
          "properties_count": 25
        }
      ],
      "coordinates": {
        "lat": 47.4979,
        "lng": 19.0402
      }
    }
  ]
}
```

---

#### Search Locations
```http
GET /location/search
```

**Query Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `q` | string | Yes | Search query |
| `limit` | integer | No | Results limit (default: 50) |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Budapest, V. kerület",
      "type": "district",
      "parent": "Budapest"
    }
  ]
}
```

---

### Blog

#### List Blog Posts
```http
GET /blog
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `page` | integer | Page number (default: 1) |
| `limit` | integer | Items per page (default: 15) |
| `category` | string | Filter by category |
| `tag` | string | Filter by tag |
| `author` | string | Filter by author ID |

**Response:**
```json
{
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Álom otthon a fotókon",
        "slug": "alom-otthon-a-fotokon",
        "excerpt": "Szeretnéd gyorsabban eladni...",
        "content": "<p>Full HTML content...</p>",
        "category": "Tippek",
        "tags": ["homestaging", "eladás"],
        "author": {
          "id": 1,
          "name": "Nagy Katalin",
          "avatar": "https://example.com/avatar.jpg",
          "bio": "Real estate expert..."
        },
        "image": "https://example.com/blog1.jpg",
        "read_time": 6,
        "views": 150,
        "published_at": "2025-10-15T10:00:00Z",
        "created_at": "2025-10-14T09:00:00Z",
        "updated_at": "2025-10-15T10:00:00Z"
      }
    ],
    "meta": {
      "current_page": 1,
      "last_page": 3,
      "per_page": 15,
      "total": 42
    }
  }
}
```

---

#### Get Blog Post
```http
GET /blog/{slug}
```

**Response:**
```json
{
  "data": {
    "id": 1,
    "title": "Álom otthon a fotókon",
    "slug": "alom-otthon-a-fotokon",
    "excerpt": "...",
    "content": "<p>Full HTML content...</p>",
    "category": "Tippek",
    "tags": ["homestaging", "eladás"],
    "author": {...},
    "image": "...",
    "read_time": 6,
    "views": 150,
    "related_posts": [
      {
        "id": 2,
        "title": "...",
        "slug": "...",
        "image": "...",
        "category": "..."
      }
    ]
  }
}
```

---

#### Get Latest Blog Posts
```http
GET /blog/latest
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `limit` | integer | Number of posts (default: 3) |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "...",
      "slug": "...",
      "excerpt": "...",
      "image": "...",
      "category": "...",
      "published_at": "..."
    }
  ]
}
```

---

#### Track Blog Post View
```http
POST /blog/{slug}/view
```

Increments view counter for analytics.

**Response:**
```json
{
  "success": true,
  "views": 151
}
```

---

## Data Models

### Property

```typescript
interface Property {
  id: number
  title: string
  slug: string
  description: string
  price: number
  currency: string
  category: Category
  location: Location
  address: string
  coordinates: {
    lat: number
    lng: number
  }
  bedrooms: number
  bathrooms: number
  area: number
  area_unit: string
  floor: number
  total_floors: number
  features: string[]
  images: Image[]
  agent: Agent
  selling_type: 'sell' | 'rent'
  status: 'active' | 'pending' | 'sold'
  featured: boolean
  views: number
  created_at: string
  updated_at: string
}
```

### Category

```typescript
interface Category {
  id: number
  name: string
  slug: string
  icon: string
  description: string
  properties_count: number
}
```

### Location

```typescript
interface Location {
  id: number
  name: string
  type: 'city' | 'district' | 'neighborhood'
  parent: string | null
  coordinates: {
    lat: number
    lng: number
  }
  properties_count: number
}
```

### BlogPost

```typescript
interface BlogPost {
  id: number
  title: string
  slug: string
  excerpt: string
  content: string
  category: string
  tags: string[]
  author: Author
  image: string
  read_time: number
  views: number
  published_at: string
  created_at: string
  updated_at: string
}
```

### Author

```typescript
interface Author {
  id: number
  name: string
  email: string
  avatar: string
  bio: string
}
```

---

## Error Handling

### HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

### Error Response Format

```json
{
  "error": {
    "message": "The given data was invalid.",
    "code": "VALIDATION_ERROR",
    "errors": {
      "email": ["The email field is required."],
      "password": ["The password must be at least 8 characters."]
    }
  }
}
```

---

## Frontend Integration

### useApi Composable

**Location:** `app/composables/useApi.ts`

**Usage:**
```typescript
import { useApi } from '~/composables/useApi'

const {
  // Properties
  fetchCategories,
  fetchLocations,
  searchLocations,
  searchProperties,
  fetchFeaturedProperties,
  fetchProperty,

  // Blog
  fetchBlogPosts,
  fetchBlogPost,
  fetchLatestBlogPosts
} = useApi()

// Fetch data
const properties = await fetchFeaturedProperties()
const post = await fetchBlogPost('my-slug')
```

### Example: Fetch Properties

```vue
<script setup>
import { useApi } from '~/composables/useApi'

const { searchProperties } = useApi()

const filters = {
  category: 'lakas',
  location: 'budapest',
  min_price: 20000000,
  max_price: 50000000,
  bedrooms: 2,
  page: 1,
  limit: 15
}

let response
try {
  response = await searchProperties(filters)
} catch (error) {
  console.error('Error fetching properties:', error)
  response = { data: [], meta: {} }
}

const properties = computed(() => response?.data || [])
const totalPages = computed(() => response?.meta?.last_page || 1)
</script>
```

### Example: Fetch Blog Posts

```vue
<script setup>
import { useApi } from '~/composables/useApi'

const { fetchBlogPosts } = useApi()

let blogResponse
try {
  blogResponse = await fetchBlogPosts({ page: 1, limit: 9 })
} catch (error) {
  console.error('Error fetching blog posts:', error)
  blogResponse = { data: { data: [] } }
}

const posts = computed(() => {
  const data = blogResponse?.data?.data || blogResponse?.data || []
  return Array.isArray(data) ? data : []
})
</script>
```

### Error Handling

```typescript
try {
  const data = await fetchData()
  // Handle success
} catch (error) {
  if (error.status === 404) {
    // Handle not found
  } else if (error.status === 422) {
    // Handle validation errors
    const errors = error.data?.error?.errors
  } else {
    // Handle other errors
  }
}
```

### Pagination

```vue
<script setup>
const currentPage = ref(1)
const perPage = 15

const fetchPage = async (page) => {
  const response = await searchProperties({
    ...filters,
    page,
    limit: perPage
  })

  return {
    data: response.data,
    total: response.meta.total,
    lastPage: response.meta.last_page
  }
}

watch(currentPage, async (newPage) => {
  const result = await fetchPage(newPage)
  // Update UI
})
</script>
```

---

## Rate Limiting

Public API: 60 requests per minute per IP
Authenticated API: 300 requests per minute per user

**Rate Limit Headers:**
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1634567890
```

---

## Best Practices

1. **Always handle errors gracefully**
2. **Cache responses when appropriate**
3. **Use pagination for large datasets**
4. **Respect rate limits**
5. **Validate user input before API calls**
6. **Use TypeScript interfaces for type safety**

---

## Support

For API issues or questions:
- Email: dev@inki.hu
- Documentation: https://docs.inki.hu
- Changelog: https://docs.inki.hu/changelog
