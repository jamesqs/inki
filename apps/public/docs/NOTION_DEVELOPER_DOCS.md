# Inki v4 - Developer Documentation
*Last Updated: October 16, 2025*

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Recent Updates](#recent-updates)
3. [UI Component Library](#ui-component-library)
4. [API Integration](#api-integration)
5. [Page Structure](#page-structure)
6. [Mobile Navigation](#mobile-navigation)
7. [Blog System](#blog-system)
8. [Styling System](#styling-system)
9. [Common Patterns](#common-patterns)

---

## Project Overview

### Tech Stack
- **Frontend**: Nuxt 3 (Vue 3 Composition API)
- **Styling**: Tailwind CSS
- **Icons**: Heroicons
- **Maps**: Mapbox GL JS
- **Backend API**: Laravel (separate repo)
- **Package Manager**: npm

### Project Structure
```
app/
├── assets/           # Static assets (CSS, images)
├── components/       # Vue components
│   ├── Inki/        # UI component library ⭐ NEW
│   └── ...          # Feature components
├── composables/     # Reusable composition functions
├── layouts/         # Page layouts
├── pages/           # File-based routing
├── plugins/         # Nuxt plugins
└── types/           # TypeScript definitions

server/
├── api/             # Server API routes
├── data/            # Mock data
└── utils/           # Server utilities
```

---

## Recent Updates

### ✨ New Features (October 2025)

#### 1. Inki UI Component Library
Complete redesign with new component system:
- `InkiInput` - Text input with icon support
- `InkiSelect` - Custom dropdown with LogoArrow
- `InkiBadge` - Tag/label component
- `InkiButton` - Enhanced button component
- `InkiNotch` - Circular icon button
- `InkiBox` - Container component
- `InkiButtonSwitch` - Toggle switch for binary/multiple choices

#### 2. Authentication Pages Redesign
Login and registration pages redesigned with:
- Glass morphism design (bg-white/70 with backdrop-blur-md)
- Background images with full-screen cover
- LogoWide branding
- InkiInput components with icons
- Hungarian language interface
- Consistent spacing and rounded-3xl containers

#### 3. Brand Colors
New CSS custom properties:
```css
--color-primary: #7199BA    /* Blue */
--color-secondary: #B02929  /* Red */
```

Usage:
```html
<div class="text-primary bg-primary border-primary">
<div class="text-secondary bg-secondary border-secondary">
```

#### 4. LogoArrow Component
Enhanced with color variants:
```vue
<LogoArrow color="blue" />   <!-- Default -->
<LogoArrow color="red" />
<LogoArrow color="white" />
```

#### 5. LogoArrowCircle Component
New circular variant with arrow cutout:
```vue
<LogoArrowCircle :rotation="180" color="white" />
```

Props:
- `color`: 'blue' | 'red' | 'white'
- `rotation`: 0 | 90 | 180 | 270
- `size`: CSS size string (default: '64px')

#### 6. Mobile Menu
Fancy slide-in mobile menu with:
- Smooth animations
- Gradient header
- Staggered menu items
- Quick action buttons
- Escape key support

#### 7. Blog System
Complete blog implementation:
- Index page with featured posts
- Detail page with related posts
- Category filtering
- Pagination
- Laravel API integration

---

## UI Component Library

### InkiInput

Text input with icon support and validation.

**Props:**
```typescript
{
  modelValue: string | number
  type: string = 'text'
  label: string
  placeholder: string
  disabled: boolean = false
  readonly: boolean = false
  required: boolean = false
  error: string
  helperText: string
  prefixIcon: Component
  suffixIcon: Component
  inputClasses: string
}
```

**Example:**
```vue
<InkiInput
  v-model="email"
  type="email"
  label="Email Address"
  placeholder="you@example.com"
  :prefix-icon="EnvelopeIcon"
  :error="emailError"
  required
/>
```

### InkiSelect

Custom dropdown with LogoArrow indicator.

**Props:**
```typescript
{
  modelValue: string | number
  options: Array<{ label: string, value: any }>
  label: string
  placeholder: string = 'Select an option'
  disabled: boolean = false
  required: boolean = false
  error: string
  helperText: string
  prefixIcon: Component
  customClasses: string
}
```

**Example:**
```vue
<InkiSelect
  v-model="category"
  :options="categoryOptions"
  label="Property Type"
  placeholder="Choose a type"
  :prefix-icon="HomeIcon"
/>
```

### InkiBadge

Tag/label component with remove functionality.

**Props:**
```typescript
{
  label: string
  variant: 'default' | 'primary' | 'success' | 'warning' | 'error' | 'info'
  size: 'sm' | 'md' | 'lg'
  removable: boolean = false
  clickable: boolean = false
  prefixIcon: Component
  suffixIcon: Component
}
```

**Example:**
```vue
<InkiBadge
  label="Featured"
  variant="primary"
  removable
  @remove="handleRemove"
/>
```

### InkiNotch

Circular icon button.

**Props:**
```typescript
{
  label: string
  icon: Component
  variant: 'default' | 'primary' | 'secondary' | 'outline' | 'ghost'
  size: 'sm' | 'md' | 'lg' | 'xl'
  clickable: boolean = false
}
```

**Example:**
```vue
<InkiNotch
  :icon="MapPinIcon"
  variant="primary"
  clickable
  @click="handleClick"
/>
```

### InkiButton

Enhanced button with multiple variants.

**Props:**
```typescript
{
  variant: 'primary' | 'secondary' | 'outline' | 'save' | 'cancel' | 'error' | 'warning'
  disabled: boolean = false
}
```

**Example:**
```vue
<InkiButton variant="primary">Save Changes</InkiButton>
```

---

## API Integration

### useApi Composable

Located: `app/composables/useApi.ts`

**Available Methods:**

#### Properties
```typescript
fetchCategories()              // Get property categories
fetchLocations()               // Get all locations
searchLocations(query)         // Search locations
fetchCategoryAttributes(id)    // Get category attributes
searchProperties(params)       // Search properties
fetchFeaturedProperties()      // Get featured properties
fetchProperty(id)              // Get single property
```

#### Blog
```typescript
fetchBlogPosts(params?)        // Get blog posts (paginated)
fetchBlogPost(slug)            // Get single blog post
fetchLatestBlogPosts(limit)    // Get latest posts
```

### API Endpoints

Base URL: `${API_URL}/public/v1`

#### Properties
- `GET /estate` - List properties
- `GET /estate/{id}` - Get property
- `GET /category` - List categories
- `GET /location` - List locations

#### Blog
- `GET /blog` - List blog posts (paginated)
- `GET /blog/{slug}` - Get blog post
- `GET /blog/latest` - Latest posts

### Usage Example

```typescript
import { useApi } from '~/composables/useApi'

const { fetchBlogPosts, fetchProperty } = useApi()

// Fetch blog posts
const blogResponse = await fetchBlogPosts({ page: 1, limit: 10 })
const posts = blogResponse?.data?.data || []

// Fetch property
const property = await fetchProperty(123)
```

---

## Page Structure

### Homepage (`/`)
- Hero section with search form
- Featured properties grid
- Blog preview section
- Responsive design

**Key Features:**
- Quick search with InkiSelect components
- Category filters
- Location selector
- Price range selector

### Blog Index (`/blog`)
- Featured post (large card)
- Side posts (2 smaller cards)
- All posts grid (3 columns)
- Category filtering
- Pagination

**API Integration:**
```typescript
const { fetchBlogPosts } = useApi()
const response = await fetchBlogPosts()
const posts = response?.data?.data || []
```

### Blog Detail (`/blog/[slug]`)
- Article header with author
- Featured image
- Content (HTML)
- Tags
- Social sharing
- Related posts
- Newsletter subscription

**API Integration:**
```typescript
const { fetchBlogPost } = useApi()
const post = await fetchBlogPost(slug)
```

### Property Search (`/property/search`)
- Advanced filters sidebar
- Grid/List/Map views
- Pagination
- Results count

### Login Page (`/login`)
- Glass morphism design with backdrop blur
- Background image with overlay
- LogoWide branding
- InkiInput components for email and password
- Remember me checkbox
- Forgot password link
- Demo account information
- Link to registration page

**Design Pattern:**
```vue
<div class="bg-white/70 border-white border backdrop-blur-md px-8 py-12 rounded-3xl">
  <!-- Form content with InkiInput components -->
</div>
```

### Registration Page (`/register`)
- Glass morphism design matching login page
- Background image with overlay
- Form fields: name, email, password, confirm password, phone
- Terms & conditions checkbox
- InkiInput components with icon prefixes
- Link to login page

**Key Components Used:**
- `InkiInput` with prefix icons (UserIcon, EnvelopeIcon, LockClosedIcon, PhoneIcon)
- `InkiButton` for submit
- `LogoWide` for branding

---

## Mobile Navigation

### MobileMenu Component

Located: `app/components/MobileMenu.vue`

**Features:**
- Slide-in animation from right
- Gradient blue header
- Decorative background circles
- Staggered menu item animations
- Quick action cards
- Auth buttons at bottom

**Sections:**
1. **Main Navigation** - Primary pages with icons
2. **Quick Actions** - Featured actions (Sell Property, Blog)
3. **Auth Buttons** - Login/Register

**Behavior:**
- Opens on hamburger button click
- Closes on outside click or Escape key
- Prevents body scroll when open
- Mobile-only display (`md:hidden`)

---

## Blog System

### Architecture

```
Blog Index → Blog Detail → Related Posts
    ↓            ↓              ↓
  API         API            API
```

### Components

#### BlogCard (in index)
- Image with category badge
- Title with hover effect
- Excerpt
- Author info
- Read time
- Date

#### Featured Post
- Large hero card
- Overlay gradient
- White text
- LogoArrowCircle button

#### Side Posts
- Colored backgrounds (primary/secondary)
- White text overlay
- Background image with opacity

### Category System

Categories are dynamic from API. Currently includes:
- Tippek (Tips)
- Design
- Vásárlás (Buying)
- Piac (Market)
- Technológia (Technology)
- Pénzügyek (Finance)

### Pagination

```vue
<button
  v-for="page in visiblePages"
  :key="page"
  @click="currentPage = page"
  :class="page === currentPage ? 'bg-primary text-white' : 'bg-gray-100'"
>
  {{ page }}
</button>
```

---

## Styling System

### Brand Colors

```css
:root {
  --color-primary: #7199BA;    /* Blue */
  --color-secondary: #B02929;  /* Red */
}

.text-primary { color: var(--color-primary); }
.bg-primary { background-color: var(--color-primary); }
.text-secondary { color: var(--color-secondary); }
.bg-secondary { background-color: var(--color-secondary); }
```

### Design Tokens

**Border Radius:**
- Inputs/Buttons: `rounded-full`
- Containers: `rounded-2xl` or `rounded-3xl`
- Badges: `rounded-full`

**Spacing:**
- Input padding: `px-4 py-3`
- Button padding: `px-6 py-3`
- Container padding: `p-6` or `p-8`
- Component gaps: `gap-2` or `gap-4`

**Typography:**
- Headings: Urbanist font-family (`class="urbanist"`)
- Body: System default
- Featured text: Serif italic

**Transitions:**
All interactive elements use:
```css
transition-all duration-200
```

### Responsive Breakpoints

Tailwind defaults:
- `sm:` - 640px
- `md:` - 768px
- `lg:` - 1024px
- `xl:` - 1280px
- `2xl:` - 1536px

### Custom Utilities

**Inline Box Title** (for multi-line backgrounds):
```css
.inline-box-title {
  display: inline;
  background-color: white;
  padding: 0.5rem 0.75rem;
  box-decoration-break: clone;
  -webkit-box-decoration-break: clone;
  line-height: 1.4;
}
```

**Line Clamp:**
```css
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
```

---

## Common Patterns

### Form with InkiComponents

```vue
<template>
  <form @submit.prevent="handleSubmit" class="space-y-4">
    <InkiInput
      v-model="form.name"
      label="Name"
      placeholder="Enter your name"
      required
      :error="errors.name"
    />

    <InkiSelect
      v-model="form.category"
      :options="categoryOptions"
      label="Category"
      required
    />

    <InkiButton variant="primary" type="submit">
      Submit
    </InkiButton>
  </form>
</template>

<script setup>
const form = ref({
  name: '',
  category: null
})

const errors = ref({})

const handleSubmit = async () => {
  // Handle form submission
}
</script>
```

### API Data Fetching with Error Handling

```vue
<script setup>
import { useApi } from '~/composables/useApi'

const { fetchBlogPosts } = useApi()

let blogResponse
try {
  blogResponse = await fetchBlogPosts()
} catch (error) {
  console.error('Failed to fetch:', error)
  blogResponse = { data: [] }
}

const posts = computed(() => {
  const data = blogResponse?.data?.data || blogResponse?.data || []
  return Array.isArray(data) ? data : []
})
</script>
```

### Safe Property Access

```vue
<script setup>
const post = computed(() => {
  const rawPost = posts.value[0]
  if (!rawPost) return null

  return {
    ...rawPost,
    author: rawPost.author || {
      name: 'Ismeretlen',
      avatar: 'https://ui-avatars.com/api/?name=Unknown'
    }
  }
})
</script>
```

### Pagination Logic

```typescript
const currentPage = ref(1)
const itemsPerPage = 9

const filteredItems = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  return allItems.value.slice(start, start + itemsPerPage)
})

const totalPages = computed(() =>
  Math.ceil(allItems.value.length / itemsPerPage)
)

const visiblePages = computed(() => {
  const pages = []
  const start = Math.max(1, currentPage.value - 2)
  const end = Math.min(totalPages.value, start + 4)
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  return pages
})
```

### Category Filtering

```typescript
const selectedCategory = ref<string | null>(null)

const filteredPosts = computed(() => {
  let posts = allPosts.value

  if (selectedCategory.value) {
    posts = posts.filter(p => p.category === selectedCategory.value)
  }

  return posts
})

// Reset pagination on category change
watch(selectedCategory, () => {
  currentPage.value = 1
})
```

---

## Development Workflow

### Setup

```bash
cd /Users/james/Documents/Development/inki/v4/public
npm install
npm run dev
```

### Environment Variables

Required in `.env`:
```env
NUXT_PUBLIC_API_URL=https://api.inki.hu
NUXT_PUBLIC_MAPBOX_TOKEN=your_token_here
```

### Git Workflow

```bash
# Create feature branch
git checkout -b feature/feature-name

# Make changes and commit
git add .
git commit -m "Add: Description"

# Push and create PR
git push origin feature/feature-name
```

### Commit Conventions

- `Add:` - New feature
- `Update:` - Modification
- `Fix:` - Bug fix
- `Refactor:` - Code refactoring
- `Docs:` - Documentation
- `Style:` - Formatting

---

## Troubleshooting

### Common Issues

**API Returns Paginated Data:**
```typescript
// Handle Laravel pagination
const data = response?.data?.data || response?.data || []
```

**Missing Author Information:**
```typescript
post.author = post.author || {
  name: 'Ismeretlen',
  avatar: 'https://ui-avatars.com/api/?name=Unknown'
}
```

**Component Not Auto-Imported:**
```vue
// Manually import if needed
import ComponentName from '~/components/ComponentName.vue'
```

**Styles Not Updating:**
```bash
rm -rf .nuxt
npm run dev
```

---

## Resources

- [Nuxt 3 Documentation](https://nuxt.com/docs)
- [Vue 3 Documentation](https://vuejs.org/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Heroicons](https://heroicons.com/)
- [Mapbox GL JS](https://docs.mapbox.com/mapbox-gl-js/)

---

## Contact

For questions or issues:
- Check existing documentation
- Review component examples
- Consult API documentation
- Create GitHub issue

---

**Last Updated**: October 16, 2025
**Version**: 4.0
**Author**: Development Team
