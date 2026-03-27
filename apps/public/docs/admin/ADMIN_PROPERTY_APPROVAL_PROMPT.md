# Admin Property Approval System - Implementation Prompt

## Overview
Implement a complete property approval workflow for the admin panel. Administrators need to review user-submitted properties, check for inappropriate content, and approve or reject them with reasons.

## Property Status Workflow

Properties follow this lifecycle:
- `draft` - User is still editing, not submitted for review
- `pending_review` - User submitted for admin approval
- `approved` - Admin approved, visible on website
- `rejected` - Admin rejected, user must fix issues
- `archived` - Property is no longer active

## Backend API Endpoints (Already Implemented)

### Get Pending Properties
```
GET /api/admin/v1/estate/pending
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "estates": [
    {
      "id": 1,
      "name": "Property name",
      "status": "pending_review",
      "user": {
        "id": 1,
        "name": "User Name",
        "email": "user@example.com"
      },
      "location": {...},
      "category": {...},
      "price": 50000000,
      "currency": "Ft",
      "description": "...",
      "photos": [...],
      "created_at": "2025-10-21T10:00:00Z",
      "submitted_at": "2025-10-21T11:00:00Z"
    }
  ],
  "total": 10
}
```

### Get All Properties (with filters)
```
GET /api/admin/v1/estate?status=approved&page=1&per_page=20
Authorization: Bearer {admin_token}

Query Parameters:
- status: draft|pending_review|approved|rejected|archived (optional)
- page: Page number (default: 1)
- per_page: Items per page (default: 20)

Response: Same as pending endpoint with pagination
```

### Approve Property
```
POST /api/admin/v1/estate/{id}/approve
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "message": "Property approved successfully",
  "estate": {...}
}
```

### Reject Property
```
POST /api/admin/v1/estate/{id}/reject
Authorization: Bearer {admin_token}
Content-Type: application/json

Body:
{
  "reason": "Inappropriate images detected"
}

Response:
{
  "success": true,
  "message": "Property rejected",
  "estate": {...}
}
```

### Get Property Details
```
GET /api/admin/v1/estate/{id}
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "estate": {...full property details...}
}
```

## Admin Panel UI Requirements

### 1. Properties Management Page (`/admin/properties` or similar)

Create a comprehensive properties management interface with:

#### Filter Tabs
- **Összes** (All) - Show all properties with count
- **Felülvizsgálatra vár** (Pending Review) - Properties needing approval, with count badge
- **Jóváhagyva** (Approved) - Approved properties
- **Elutasítva** (Rejected) - Rejected properties
- **Piszkozat** (Draft) - Draft properties
- **Archivált** (Archived) - Archived properties

Use Heroicons for tab icons:
- All: `Squares2X2Icon`
- Pending: `ClockIcon` (with warning/amber color)
- Approved: `CheckCircleIcon` (green)
- Rejected: `XCircleIcon` (red)
- Draft: `DocumentTextIcon`
- Archived: `ArchiveBoxIcon`

#### Property List Display

For each property, show a card with:
- **Property Image** (first photo or placeholder)
- **Property Name**
- **Location** and **Category**
- **Price** (formatted with currency)
- **Status Badge** (color-coded)
- **Submitted By** (user name and email)
- **Submission Date** (if pending_review)
- **Action Buttons**: View Details, Approve (if pending), Reject (if pending)

#### Quick Actions
- **View Details** - Opens property detail modal or page
- **Approve** - Quick approve button for pending properties
- **Reject** - Opens rejection reason dialog

### 2. Property Detail View/Modal

When clicking "View Details", show:

#### Property Information
- All property details (name, description, location, category, price, etc.)
- **Photo Gallery** with full-size image viewer
- Property specifications (size, rooms, bathrooms, etc.)
- **User Information**: Who submitted it
- **Status History**: When submitted, by whom

#### Admin Actions Section
For `pending_review` properties:
- **Approve Button** (green, prominent)
  - Click to approve immediately
  - Show success toast: "Ingatlan jóváhagyva! A hirdetés most látható a weboldalon."

- **Reject Button** (red)
  - Opens a dialog/modal to enter rejection reason
  - Rejection reason is **required**
  - Placeholder: "Kérlek, add meg az elutasítás okát (pl. nem megfelelő képek, sértő tartalom, stb.)"
  - Show success toast: "Ingatlan elutasítva. A felhasználó értesítést kap az okról."

For already approved/rejected properties:
- Show current status with timestamp
- Option to change status if needed

### 3. Rejection Reason Dialog

Create a modal/dialog component with:
- **Title**: "Ingatlan elutasítása"
- **Property Name** display
- **Textarea** for rejection reason (required, minimum 10 characters)
- **Cancel Button**
- **Confirm Rejection Button** (red)

Example rejection reasons to suggest:
- "Nem megfelelő vagy félrevezető képek"
- "Sértő vagy helytelenül megfogalmazott tartalom"
- "Hiányos vagy pontatlan információk"
- "Valós ingatlannak nem megfelelő hirdetés"

### 4. Statistics Dashboard

Show key metrics:
- **Felülvizsgálatra vár** - Count with warning indicator if > 10
- **Ma jóváhagyva** - Count of today's approvals
- **Ma elutasítva** - Count of today's rejections
- **Összes aktív hirdetés** - Total approved properties

## Design Guidelines

### Status Badge Colors
Use the existing InkiBadge component with variants:
- `draft` → variant="default" (gray)
- `pending_review` → variant="warning" (amber/yellow)
- `approved` → variant="success" (green)
- `rejected` → variant="error" (red)
- `archived` → variant="default" (gray)

### Status Labels (Hungarian)
- `draft` → "Piszkozat"
- `pending_review` → "Felülvizsgálat alatt"
- `approved` → "Közzétéve"
- `rejected` → "Elutasítva"
- `archived` → "Archivált"

### Toast Notifications
Use the existing toast system (`useToast` composable) for all feedback:
```typescript
const toast = useToast()

// Success
toast.success('Jóváhagyva!', 'A hirdetés most látható a weboldalon.')

// Rejection
toast.success('Elutasítva', 'A felhasználó értesítést kapott az elutasítás okáról.')

// Error
toast.error('Hiba történt', 'Nem sikerült feldolgozni a kérést.')
```

## Implementation Steps

1. **Create Admin Properties Page**
   - Set up route (e.g., `/admin/properties/index.vue`)
   - Add authentication middleware for admin users
   - Implement filter tabs with status counts

2. **Fetch Properties from API**
   - Use the admin API endpoints
   - Implement pagination
   - Add loading and error states

3. **Build Property Cards**
   - Show all relevant information
   - Add status badges
   - Include action buttons based on status

4. **Create Property Detail Modal/Page**
   - Full property information display
   - Photo gallery with viewer
   - Admin action section

5. **Implement Approval Flow**
   - Approve button → API call → Update UI → Show toast
   - Update property list without full refresh

6. **Implement Rejection Flow**
   - Reject button → Open dialog
   - Validate reason input
   - API call with reason → Update UI → Show toast

7. **Add Real-time Updates (Optional)**
   - Auto-refresh pending count
   - Notification when new properties submitted

## Authentication

The admin panel should:
- Check for admin role/permissions
- Use Bearer token authentication
- Redirect to login if not authenticated
- Show "Access Denied" if user is not admin

Example auth check:
```typescript
const { token, user, isAdmin } = useAuth()

if (!isAdmin.value) {
  navigateTo('/admin/login')
}
```

## Error Handling

Handle these scenarios:
- API request failures → Show error toast
- Network errors → Show retry option
- Invalid rejection reason → Show validation error
- Unauthorized access → Redirect to login

## Performance Considerations

- Implement pagination (20 items per page)
- Lazy load property images
- Cache approved/rejected properties client-side
- Debounce search/filter inputs if added

## Testing Checklist

- [ ] Filter tabs show correct counts
- [ ] Approve flow works and updates status
- [ ] Reject flow requires reason and saves it
- [ ] Toast notifications appear for all actions
- [ ] Property list updates after approve/reject
- [ ] Photo gallery displays all images
- [ ] Admin-only access is enforced
- [ ] Pagination works correctly
- [ ] Loading states display properly
- [ ] Error states are handled gracefully

## Example Code Structure

```
/admin/
├── pages/
│   └── properties/
│       ├── index.vue          # Main properties list with filters
│       └── [id]/
│           └── review.vue     # Detailed review page (optional)
├── components/
│   ├── PropertyReviewCard.vue # Property card for list
│   ├── PropertyDetailModal.vue # Property detail popup
│   ├── RejectReasonDialog.vue  # Rejection reason modal
│   └── AdminStats.vue          # Statistics dashboard
└── composables/
    └── useAdminProperties.ts   # Admin property management composable
```

## Additional Features (Optional)

- **Bulk Actions**: Approve/reject multiple properties at once
- **Search**: Search properties by name, location, or user
- **Sorting**: Sort by submission date, price, etc.
- **Notes**: Add internal admin notes to properties
- **History**: Track all status changes with timestamps
- **Email Notifications**: Auto-send emails to users on approve/reject
- **Image Moderation**: Flag specific images as inappropriate
- **Quick Filters**: "Submitted today", "Older than 3 days", etc.

## Notes

- The backend API is already fully implemented
- Use the existing Inki component library (InkiButton, InkiBadge, etc.)
- Follow the same design patterns as the user-facing properties list
- Ensure responsive design for mobile admin access
- Use Hungarian language for all UI text
- The toast notification system is already set up globally
