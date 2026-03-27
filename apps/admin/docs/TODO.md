# Admin Panel TODO

## Backend Integration Tasks

### Locations - Server-side Features
When the backend API implements these features, update the frontend accordingly:

- [ ] **Search/Filter Support**
  - Add `search` query parameter to API endpoint
  - Update `useLocationsStore.fetchLocations()` to accept search parameter
  - Trigger API call on search input change (with debouncing)
  - Remove client-side search filtering in `locations.vue`
  - Files to update:
    - `/app/composables/useLocations.ts`
    - `/app/pages/listings/settings/locations.vue`

- [ ] **Sorting Support**
  - Add `sort` and `order` query parameters to API endpoint
  - Update `useLocationsStore.fetchLocations()` to accept sort parameters
  - Trigger API call when table column headers are clicked
  - Remove client-side sorting logic from UTable component for paginated data
  - Files to update:
    - `/app/composables/useLocations.ts`
    - `/app/pages/listings/settings/locations.vue`
    - `/app/components/U/Table.vue` (add server-side sorting mode)

- [ ] **Advanced Filtering**
  - Add filter query parameters (e.g., `county_id`, `importance_min`, `importance_max`)
  - Create filter UI components if needed
  - Update store to handle multiple filter parameters
  - Files to update:
    - `/app/composables/useLocations.ts`
    - `/app/pages/listings/settings/locations.vue`

- [ ] **Page Size Control**
  - Add `per_page` query parameter support if API allows
  - Enable page size selector in UPagination component
  - Update `locations.vue` to set `:show-page-size="true"`
  - Files to update:
    - `/app/composables/useLocations.ts`
    - `/app/pages/listings/settings/locations.vue`

### Counties - Server-side Features
Consider implementing the same features for counties if needed:

- [ ] Implement server-side pagination for counties (if dataset grows)
- [ ] Add search/filter support for counties
- [ ] Add sorting support for counties

### Other Data Tables
Apply similar patterns to other data tables in the admin:

- [ ] Review all pages using UTable component
- [ ] Identify which tables need server-side pagination
- [ ] Implement backend support for large datasets
- [ ] Update frontend stores and pages accordingly

## Component Enhancements

### Form Components
- [ ] Add loading states to UFormSelectMenu when options are being fetched
- [ ] Add "Select All" / "Deselect All" for multi-select scenarios
- [ ] Consider implementing virtual scrolling for very large option lists (1000+)

### Table Component
- [ ] Add support for server-side mode flag
  - When enabled, disable client-side sorting/filtering
  - Emit events for sort/filter changes
  - Parent component handles API calls
- [ ] Add loading state/skeleton for table
- [ ] Add column resize functionality
- [ ] Add column visibility toggle

### Pagination Component
- [ ] Add "Jump to page" input field
- [ ] Add "Show all" option (if API supports it)
- [ ] Improve mobile responsiveness

## Performance Optimizations

- [ ] Add debouncing to search inputs (300ms delay before API call)
- [ ] Implement request cancellation for rapid filter/sort changes
- [ ] Cache API responses in store with expiration time
- [ ] Add optimistic updates for create/edit/delete operations

## Future Features

### Bulk Operations
- [ ] Add row selection checkboxes to UTable
- [ ] Implement bulk delete for locations
- [ ] Implement bulk edit for common fields
- [ ] Add "Select all on all pages" functionality

### Export/Import
- [ ] Add CSV export for locations
- [ ] Add Excel export option
- [ ] Implement bulk import from CSV/Excel
- [ ] Add import validation and error reporting

### Advanced Search
- [ ] Create dedicated search modal with advanced filters
- [ ] Add saved search/filter presets
- [ ] Add search history

## Documentation Updates

- [ ] Update `docs/data-display-components.md` with server-side pagination examples
- [ ] Document the pattern for implementing server-side features
- [ ] Add API integration guide for stores
- [ ] Document debouncing and performance best practices

---

## Notes

### Current Limitations
- **Locations page**: Search and sorting are client-side only (limited to current page of 15 items)
- **API Response**: Uses Laravel pagination format with `data`, `meta`, and `links`
- **Search**: Filters only the current page data until backend implements `?search=` parameter
- **Sorting**: Sorts only the current page data until backend implements `?sort=` and `?order=` parameters

### API Response Format
The backend returns paginated data in this format:
```json
{
  "data": [...],
  "links": {
    "first": "...",
    "last": "...",
    "prev": null,
    "next": "..."
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 213,
    "per_page": 15,
    "to": 15,
    "total": 3184,
    "links": [...]
  }
}
```

### Store Pattern
The `useLocationsStore` already supports:
- ✅ Paginated and raw (unpaginated) data fetching
- ✅ `goToPage(page)`, `nextPage()`, `prevPage()` methods
- ✅ Getters for pagination state (`hasPagination`, `currentPage`, `totalPages`, etc.)
- ⏳ Ready to extend with search/sort/filter parameters

---

**Last Updated**: 2025-10-09
