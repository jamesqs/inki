# Laravel API: Add Location Search Endpoint

## Problem
The current location endpoint returns all ~10,000 locations at once, causing severe performance issues in the frontend. We need to implement an efficient autocomplete search endpoint.

## Task
Create a new API endpoint for searching locations with the following specifications:

### Endpoint Details
- **Route**: `GET /api/public/v1/location/search`
- **Query Parameters**:
  - `q` (required, string, min: 2 characters) - The search query
  - `limit` (optional, integer, default: 50, max: 100) - Number of results to return

### Search Requirements
1. **Search should be case-insensitive**
2. **Search fields**: Search in the location `name` field
3. **Ordering**:
   - First, order by `importance` DESC (higher importance first)
   - Then, order by relevance (exact matches first, then starts-with matches, then contains)
4. **Performance**: Use database indexing for efficient search
5. **Limit results**: Default to 50 results, maximum 100

### Response Format
Return the same format as the existing location endpoint:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Budapest",
      "slug": "budapest",
      "importance": 100,
      "county_id": 1,
      "type": "city",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

### Validation Rules
- `q`: required, string, min:2, max:255
- `limit`: optional, integer, min:1, max:100

### Example Queries
- `/api/public/v1/location/search?q=buda` - Returns locations containing "buda" (Budapest, Budakeszi, etc.)
- `/api/public/v1/location/search?q=pécs&limit=10` - Returns max 10 locations matching "pécs"

### Database Optimization
Consider adding a database index on the `locations` table:
```sql
ALTER TABLE locations ADD INDEX idx_location_search (name, importance);
```

### Implementation Notes
1. Create a new controller method in `LocationController` or create a `LocationSearchController`
2. Use Laravel's query builder with `LIKE` or `whereRaw` for case-insensitive search
3. Apply the `limit` parameter to the query
4. Return consistent JSON response format with existing endpoints
5. Consider using Laravel's `SearchString` or `Scout` if available for better performance

### Error Handling
- Return 422 if validation fails
- Return empty array if no results found (not 404)
- Handle special characters in search query safely

### Testing Recommendations
Test with:
- Empty string (should fail validation)
- Single character (should fail validation)
- Hungarian characters (ő, ű, á, é, etc.)
- Special characters
- Very long strings
- Non-existent locations (should return empty array)

## Expected Behavior
When the user types "buda" in the search field, the API should return only the top 50 most relevant locations containing "buda", ordered by importance first, then by relevance.