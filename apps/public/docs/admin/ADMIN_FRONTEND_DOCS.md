# Inki v4 - Admin Frontend Documentation

> **Audience**: Frontend developers working on the admin panel
> **Last Updated**: October 16, 2025
> **Status**: 🚧 In Development

---

## Table of Contents

1. [Overview](#overview)
2. [Authentication](#authentication)
3. [Admin Components](#admin-components)
4. [Property Management](#property-management)
5. [Blog Management](#blog-management)
6. [User Management](#user-management)
7. [Analytics](#analytics)

---

## Overview

### Admin Panel Structure

```
admin/
├── components/
│   ├── AdminSidebar.vue
│   ├── AdminHeader.vue
│   ├── DataTable.vue
│   ├── ImageUploader.vue
│   └── RichTextEditor.vue
├── pages/
│   ├── dashboard.vue
│   ├── properties/
│   │   ├── index.vue
│   │   ├── create.vue
│   │   └── [id]/edit.vue
│   ├── blog/
│   │   ├── index.vue
│   │   ├── create.vue
│   │   └── [id]/edit.vue
│   └── users/
│       ├── index.vue
│       └── [id].vue
└── middleware/
    └── admin-auth.ts
```

### Access

Admin panel is available at:
- Production: `https://admin.inki.hu`
- Development: `http://localhost:3000/admin`

---

## Authentication

### Login

Admin users must authenticate before accessing admin features.

**Login Component:**
```vue
<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
      <h2 class="text-2xl font-bold mb-6">Admin Login</h2>

      <form @submit.prevent="handleLogin">
        <InkiInput
          v-model="credentials.email"
          type="email"
          label="Email"
          placeholder="admin@inki.hu"
          required
        />

        <InkiInput
          v-model="credentials.password"
          type="password"
          label="Password"
          placeholder="••••••••"
          required
        />

        <InkiButton variant="primary" type="submit" class="w-full">
          Login
        </InkiButton>
      </form>
    </div>
  </div>
</template>

<script setup>
const credentials = ref({
  email: '',
  password: ''
})

const handleLogin = async () => {
  try {
    await $fetch('/api/admin/login', {
      method: 'POST',
      body: credentials.value
    })

    navigateTo('/admin/dashboard')
  } catch (error) {
    console.error('Login failed:', error)
  }
}
</script>
```

### Auth Middleware

**File:** `middleware/admin-auth.ts`

```typescript
export default defineNuxtRouteMiddleware((to, from) => {
  const token = useCookie('admin_token')

  if (!token.value && to.path.startsWith('/admin')) {
    return navigateTo('/admin/login')
  }
})
```

---

## Admin Components

### AdminSidebar

Navigation sidebar for admin panel.

**Features:**
- Collapsible sections
- Active route highlighting
- User profile section
- Logout button

**Usage:**
```vue
<AdminSidebar />
```

---

### DataTable

Reusable data table with sorting, filtering, and pagination.

**Usage:**
```vue
<DataTable
  :columns="columns"
  :data="properties"
  :loading="loading"
  @sort="handleSort"
  @filter="handleFilter"
  @paginate="handlePaginate"
>
  <template #actions="{ row }">
    <InkiButton variant="outline" size="sm" @click="edit(row.id)">
      Edit
    </InkiButton>
    <InkiButton variant="error" size="sm" @click="delete(row.id)">
      Delete
    </InkiButton>
  </template>
</DataTable>
```

---

### ImageUploader

Image upload component with preview and cropping.

**Features:**
- Drag & drop
- Multiple file upload
- Image preview
- Crop/resize
- Progress indicator

**Usage:**
```vue
<ImageUploader
  v-model="images"
  :max-files="10"
  :max-size="5242880"
  accept="image/*"
  @upload="handleUpload"
/>
```

---

### RichTextEditor

WYSIWYG editor for blog posts and descriptions.

**Usage:**
```vue
<RichTextEditor
  v-model="content"
  :toolbar="['bold', 'italic', 'link', 'image', 'heading']"
/>
```

---

## Property Management

### Property List

**Route:** `/admin/properties`

**Features:**
- List all properties
- Filter by status, category, location
- Search by title
- Sort by date, price, views
- Bulk actions (publish, unpublish, delete)

**Example:**
```vue
<template>
  <div>
    <div class="flex justify-between mb-6">
      <h1 class="text-3xl font-bold">Properties</h1>
      <InkiButton variant="primary" @click="createNew">
        Add Property
      </InkiButton>
    </div>

    <div class="filters mb-6">
      <InkiSelect
        v-model="filters.category"
        :options="categoryOptions"
        placeholder="All Categories"
      />

      <InkiSelect
        v-model="filters.status"
        :options="statusOptions"
        placeholder="All Statuses"
      />

      <InkiInput
        v-model="filters.search"
        placeholder="Search properties..."
        :prefix-icon="MagnifyingGlassIcon"
      />
    </div>

    <DataTable
      :columns="columns"
      :data="properties"
      :loading="loading"
    >
      <template #actions="{ row }">
        <NuxtLink :to="`/admin/properties/${row.id}/edit`">
          <InkiButton variant="outline" size="sm">
            Edit
          </InkiButton>
        </NuxtLink>
      </template>
    </DataTable>
  </div>
</template>
```

---

### Create/Edit Property

**Routes:**
- Create: `/admin/properties/create`
- Edit: `/admin/properties/:id/edit`

**Form Sections:**
1. Basic Information
   - Title
   - Description
   - Category
   - Selling Type (sell/rent)

2. Location
   - Address
   - District
   - Coordinates (map picker)

3. Details
   - Price
   - Area
   - Bedrooms
   - Bathrooms
   - Floor
   - Features (checkboxes)

4. Images
   - Primary image
   - Gallery images (up to 20)

5. SEO
   - Meta title
   - Meta description
   - Slug

**Example Form:**
```vue
<template>
  <form @submit.prevent="handleSubmit">
    <!-- Basic Info -->
    <section class="mb-8">
      <h2 class="text-2xl font-bold mb-4">Basic Information</h2>

      <InkiInput
        v-model="form.title"
        label="Title"
        required
        :error="errors.title"
      />

      <RichTextEditor
        v-model="form.description"
        label="Description"
      />

      <InkiSelect
        v-model="form.category_id"
        :options="categoryOptions"
        label="Category"
        required
      />
    </section>

    <!-- Location -->
    <section class="mb-8">
      <h2 class="text-2xl font-bold mb-4">Location</h2>

      <InkiInput
        v-model="form.address"
        label="Address"
        required
      />

      <LocationPicker
        v-model="form.coordinates"
        :address="form.address"
      />
    </section>

    <!-- Details -->
    <section class="mb-8">
      <h2 class="text-2xl font-bold mb-4">Property Details</h2>

      <div class="grid grid-cols-2 gap-4">
        <InkiInput
          v-model="form.price"
          type="number"
          label="Price (Ft)"
          required
        />

        <InkiInput
          v-model="form.area"
          type="number"
          label="Area (m²)"
          required
        />

        <InkiInput
          v-model="form.bedrooms"
          type="number"
          label="Bedrooms"
        />

        <InkiInput
          v-model="form.bathrooms"
          type="number"
          label="Bathrooms"
        />
      </div>

      <FeaturesSelector
        v-model="form.features"
        :available-features="availableFeatures"
      />
    </section>

    <!-- Images -->
    <section class="mb-8">
      <h2 class="text-2xl font-bold mb-4">Images</h2>

      <ImageUploader
        v-model="form.images"
        :max-files="20"
      />
    </section>

    <!-- Actions -->
    <div class="flex justify-end gap-4">
      <InkiButton variant="secondary" @click="cancel">
        Cancel
      </InkiButton>
      <InkiButton variant="save" type="submit">
        Save Property
      </InkiButton>
    </div>
  </form>
</template>

<script setup>
const form = ref({
  title: '',
  description: '',
  category_id: null,
  address: '',
  coordinates: { lat: null, lng: null },
  price: null,
  area: null,
  bedrooms: null,
  bathrooms: null,
  features: [],
  images: []
})

const handleSubmit = async () => {
  try {
    if (isEdit) {
      await updateProperty(propertyId, form.value)
    } else {
      await createProperty(form.value)
    }

    navigateTo('/admin/properties')
  } catch (error) {
    console.error('Error saving property:', error)
  }
}
</script>
```

---

## Blog Management

### Blog Post List

**Route:** `/admin/blog`

**Features:**
- List all blog posts
- Filter by category, status
- Search by title
- Sort by date, views
- Quick publish/unpublish

---

### Create/Edit Blog Post

**Routes:**
- Create: `/admin/blog/create`
- Edit: `/admin/blog/:id/edit`

**Form Sections:**
1. Content
   - Title
   - Excerpt
   - Content (rich text editor)
   - Featured image

2. Metadata
   - Category
   - Tags (multi-select)
   - Author
   - Read time (auto-calculated)

3. SEO
   - Meta title
   - Meta description
   - Slug

4. Publishing
   - Status (draft/published)
   - Publish date
   - Featured post checkbox

**Example:**
```vue
<template>
  <form @submit.prevent="handleSubmit">
    <InkiInput
      v-model="form.title"
      label="Title"
      required
    />

    <InkiInput
      v-model="form.excerpt"
      label="Excerpt"
      type="textarea"
      rows="3"
    />

    <RichTextEditor
      v-model="form.content"
      label="Content"
    />

    <ImageUploader
      v-model="form.image"
      :max-files="1"
      label="Featured Image"
    />

    <InkiSelect
      v-model="form.category"
      :options="blogCategories"
      label="Category"
    />

    <TagsInput
      v-model="form.tags"
      label="Tags"
    />

    <div class="flex justify-end gap-4">
      <InkiButton variant="secondary">
        Save as Draft
      </InkiButton>
      <InkiButton variant="primary" type="submit">
        Publish
      </InkiButton>
    </div>
  </form>
</template>
```

---

## User Management

### User List

**Route:** `/admin/users`

**Features:**
- List all users
- Filter by role (admin, agent, user)
- Search by name/email
- Sort by registration date
- Activate/deactivate accounts

---

### User Detail

**Route:** `/admin/users/:id`

**Sections:**
- User information
- Properties assigned (for agents)
- Activity log
- Permissions

---

## Analytics

### Dashboard

**Route:** `/admin/dashboard`

**Widgets:**
1. **Overview Cards**
   - Total properties
   - Active listings
   - Total views this month
   - New inquiries

2. **Charts**
   - Property views over time (line chart)
   - Properties by category (pie chart)
   - Monthly revenue (bar chart)

3. **Recent Activity**
   - Latest properties
   - Recent inquiries
   - New blog posts

**Example:**
```vue
<template>
  <div class="grid grid-cols-4 gap-6 mb-8">
    <StatsCard
      title="Total Properties"
      :value="stats.total_properties"
      icon="HomeIcon"
      color="blue"
    />

    <StatsCard
      title="Active Listings"
      :value="stats.active_listings"
      icon="CheckCircleIcon"
      color="green"
    />

    <StatsCard
      title="Views This Month"
      :value="stats.monthly_views"
      icon="EyeIcon"
      color="purple"
    />

    <StatsCard
      title="New Inquiries"
      :value="stats.new_inquiries"
      icon="EnvelopeIcon"
      color="red"
    />
  </div>

  <div class="grid grid-cols-2 gap-6">
    <ChartCard title="Property Views">
      <LineChart :data="viewsData" />
    </ChartCard>

    <ChartCard title="Properties by Category">
      <PieChart :data="categoryData" />
    </ChartCard>
  </div>
</template>
```

---

## Admin API Endpoints

### Properties

```typescript
// List properties
GET /api/admin/properties

// Create property
POST /api/admin/properties

// Update property
PUT /api/admin/properties/:id

// Delete property
DELETE /api/admin/properties/:id

// Upload images
POST /api/admin/properties/:id/images
```

### Blog

```typescript
// List posts
GET /api/admin/blog

// Create post
POST /api/admin/blog

// Update post
PUT /api/admin/blog/:id

// Delete post
DELETE /api/admin/blog/:id
```

### Users

```typescript
// List users
GET /api/admin/users

// Get user
GET /api/admin/users/:id

// Update user
PUT /api/admin/users/:id

// Delete user
DELETE /api/admin/users/:id
```

---

## Best Practices

### Security

1. **Always validate admin token**
2. **Use CSRF protection**
3. **Implement role-based access control**
4. **Log all admin actions**
5. **Sanitize user input**

### UI/UX

1. **Show loading states**
2. **Confirm destructive actions**
3. **Provide clear error messages**
4. **Auto-save drafts**
5. **Keyboard shortcuts for common actions**

### Performance

1. **Lazy load admin components**
2. **Paginate large datasets**
3. **Cache frequently accessed data**
4. **Optimize image uploads**
5. **Use debouncing for search inputs**

---

## Keyboard Shortcuts

| Action | Shortcut |
|--------|----------|
| Save | `Cmd/Ctrl + S` |
| New Property | `Cmd/Ctrl + N` |
| Search | `Cmd/Ctrl + K` |
| Close Modal | `Esc` |

---

## Future Enhancements

- [ ] Bulk import properties from CSV
- [ ] Advanced analytics dashboard
- [ ] Email templates editor
- [ ] Multi-language support
- [ ] API key management
- [ ] Webhook configuration

---

**For Public Frontend**: See `PUBLIC_FRONTEND_DOCS.md`
**For API Integration**: See `API_DOCUMENTATION.md`
