# Property Search URL Restructure Plan

## Current State

**File:** `/app/pages/[...search].vue`

**Current URL Structure:**
- `/sell` or `/rent` → selling type only
- `/sell/lakas` → selling type + property type
- `/sell/lakas/pecs+budapest` → + locations

**Problems:**
1. Not semantic/SEO-friendly (English path segments)
2. Uses Nuxt UI components (not available in public project)
3. URL structure doesn't match your requirement

## Target URL Structure

**Format:** `/ingatlanok/{listing-type}/{category}/{location}?{other-params}`

**Examples:**
- `/ingatlanok/elado` → All properties for sale (any category, any location)
- `/ingatlanok/elado/lakas` → Apartments for sale (any location)
- `/ingatlanok/elado/lakas/pecs` → Apartments for sale in Pécs
- `/ingatlanok/kiado/iroda/budapest` → Offices for rent in Budapest
- `/ingatlanok/elado/lakas/pecs?price_min=10000000&price_max=50000000&rooms=3` → With filters

**URL Segments (in order):**
1. `/ingatlanok` (static) - "properties" in Hungarian
2. `/{listing_type}` - `elado` (sale) or `kiado` (rent) or `osszes` (all)
3. `/{category}` (optional) - category slug (e.g., `lakas`, `haz`, `iroda`)
4. `/{location}` (optional) - location slug (e.g., `pecs`, `budapest`)
5. Query parameters for filters: price, area, rooms, bedrooms, bathrooms, etc.

## Hungarian Mappings

### Listing Types
```javascript
{
  'elado': 'sale',  // Eladó
  'kiado': 'rent',  // Kiadó
  'osszes': null    // Összes (all types)
}
```

### Categories (from database)
Use `slug` field from categories table:
- `lakas` → lakás (apartment)
- `haz` → ház (house)
- `iroda` → iroda (office)
- `uzlet` → üzlet (shop)
- etc.

### Locations (from database)
Use `slug` field from locations table:
- `pecs` → Pécs
- `budapest` → Budapest
- `gyor` → Győr
- etc.

## Implementation Steps

### 1. Update Route File Structure

Keep `/app/pages/[...search].vue` but update parsing logic:

```javascript
// Expected URL: /ingatlanok/elado/lakas/pecs
const segments = route.params.search // ['ingatlanok', 'elado', 'lakas', 'pecs']

// Parse:
// segments[0] = 'ingatlanok' (static, validate this)
// segments[1] = listing type ('elado', 'kiado', 'osszes')
// segments[2] = category slug (optional)
// segments[3] = location slug (optional)
```

### 2. URL Building Logic

```javascript
const buildSearchURL = (filters) => {
  const segments = ['ingatlanok']

  // Add listing type (required)
  const listingType = filters.listing_type || 'osszes'
  const hungarianType = listingType === 'sale' ? 'elado' :
                        listingType === 'rent' ? 'kiado' : 'osszes'
  segments.push(hungarianType)

  // Add category slug (optional)
  if (filters.category_id) {
    const category = categories.find(c => c.id === filters.category_id)
    if (category) segments.push(category.slug)
  }

  // Add location slug (optional)
  if (filters.location_id) {
    const location = locations.find(l => l.id === filters.location_id)
    if (location) segments.push(location.slug)
  }

  // Build query params for other filters
  const query = {}
  if (filters.price_min) query.price_min = filters.price_min
  if (filters.price_max) query.price_max = filters.price_max
  // ... etc

  return {
    path: '/' + segments.join('/'),
    query
  }
}
```

### 3. Replace Nuxt UI Components

**Component Mapping:**
- `USelectMenu` → `InkiSelect`
- `UInput` → `InkiInput`
- `UCheckbox` → Use HTML checkbox with custom styling or create InkiCheckbox
- `UBadge` → `InkiBadge` (create if doesn't exist)
- `UPagination` → Create custom pagination or use InkiButton

### 4. Update Links Throughout Site

**Files to update:**
- `/app/pages/index.vue` - Homepage search buttons
- `/app/pages/sell.vue` - "Eladó ingatlanok" page
- `/app/pages/rent.vue` - "Kiadó ingatlanok" page
- `/app/components/AppHeader.vue` - Navigation links
- `/app/components/PropertyCard.vue` - Category/location filter links

**Example update:**
```vue
<!-- OLD -->
<NuxtLink to="/sell">Eladó ingatlanok</NuxtLink>

<!-- NEW -->
<NuxtLink to="/ingatlanok/elado">Eladó ingatlanok</NuxtLink>
```

### 5. Add Redirects for Old URLs

Create `/app/middleware/search-redirect.global.ts`:

```typescript
export default defineNuxtRouteMiddleware((to, from) => {
  // Redirect old /property/search URLs to new format
  if (to.path === '/property/search') {
    const listingType = to.query.sellingType === 'sell' ? 'elado' :
                       to.query.sellingType === 'rent' ? 'kiado' : 'osszes'

    return navigateTo({
      path: `/ingatlanok/${listingType}`,
      query: to.query
    })
  }

  // Redirect old catch-all format
  if (to.path.startsWith('/sell') || to.path.startsWith('/rent')) {
    // Parse and redirect...
  }
})
```

### 6. Create URL Builder Composable

`/app/composables/usePropertySearch.ts`:

```typescript
export const usePropertySearch = () => {
  const { categories } = useCategories()
  const { locations } = useLocations()

  const buildSearchURL = (filters: SearchFilters) => {
    // ... URL building logic
  }

  const parseSearchURL = (route: RouteLocationNormalized) => {
    // ... URL parsing logic
  }

  return {
    buildSearchURL,
    parseSearchURL
  }
}
```

## SEO Benefits

### Before:
- `/property/search?sellingType=sell&category=apartment&location=pecs`
- Not human-readable
- Query params not SEO-friendly
- English segments

### After:
- `/ingatlanok/elado/pecs/lakas`
- Human-readable Hungarian
- SEO-friendly path segments
- Clean URLs for sharing
- Query params only for filters (price, area, etc.)

## Example URL Transformations

| Old URL | New URL |
|---------|---------|
| `/property/search?sellingType=sell` | `/ingatlanok/elado` |
| `/sell/lakas` | `/ingatlanok/elado/lakas` |
| `/sell/lakas/pecs` | `/ingatlanok/elado/lakas/pecs` |
| `/rent/iroda/budapest?price=100000-200000` | `/ingatlanok/kiado/iroda/budapest?price_min=100000&price_max=200000` |

## Testing Checklist

- [ ] `/ingatlanok/elado` shows all properties for sale
- [ ] `/ingatlanok/kiado` shows all properties for rent
- [ ] `/ingatlanok/osszes` shows all properties
- [ ] `/ingatlanok/elado/lakas` filters by category (all locations)
- [ ] `/ingatlanok/elado/lakas/pecs` filters by category + location
- [ ] Query params work (`?price_min=1000000`)
- [ ] Changing filters updates URL correctly
- [ ] Browser back/forward works
- [ ] Direct URL access works
- [ ] Links from homepage work
- [ ] Links from property cards work
- [ ] Old URLs redirect to new format

## Migration Notes

1. **Gradual rollout:** Keep old routes working with redirects
2. **Sitemap update:** Update sitemap.xml with new URLs
3. **Analytics:** Update goal tracking URLs
4. **Social sharing:** Old shared links still work via redirects
5. **Google Search Console:** Submit new URL structure

---

Ready to implement?
