# Inki v4 - Public Frontend Documentation

> **Audience**: Frontend developers working on the public-facing website
> **Last Updated**: October 16, 2025
> **Tech Stack**: Nuxt 3, Vue 3, Tailwind CSS

---

## Table of Contents

1. [Getting Started](#getting-started)
2. [UI Component Library](#ui-component-library)
3. [Page Components](#page-components)
4. [Styling System](#styling-system)
5. [Mobile Experience](#mobile-experience)
6. [Common Patterns](#common-patterns)
7. [Best Practices](#best-practices)

---

## Getting Started

### Project Structure

```
app/
├── components/
│   ├── Inki/              # UI Component Library
│   │   ├── Input.vue
│   │   ├── Select.vue
│   │   ├── Badge.vue
│   │   ├── Button.vue
│   │   ├── Notch.vue
│   │   └── Box.vue
│   ├── AppHeader.vue      # Site header
│   ├── AppFooter.vue      # Site footer
│   ├── MobileMenu.vue     # Mobile navigation
│   ├── PropertyCard.vue   # Property card
│   └── LocationSelector.vue
├── pages/
│   ├── index.vue          # Homepage
│   ├── blog/
│   │   ├── index.vue      # Blog listing
│   │   └── [slug].vue     # Blog detail
│   └── property/
│       ├── [id].vue       # Property detail
│       └── search.vue     # Property search
├── layouts/
│   ├── default.vue        # Default layout
│   └── selling.vue        # Selling page layout
└── composables/
    └── useApi.ts          # API integration
```

### Setup

```bash
# Install dependencies
npm install

# Start dev server
npm run dev

# Build for production
npm run build
```

### Environment Variables

```env
NUXT_PUBLIC_API_URL=https://api.inki.hu
NUXT_PUBLIC_MAPBOX_TOKEN=your_token_here
```

---

## UI Component Library

### InkiInput

Text input component with icon support and validation.

**Usage:**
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

**Props:**
| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | String/Number | `''` | v-model value |
| `type` | String | `'text'` | Input type |
| `label` | String | `''` | Label text |
| `placeholder` | String | `''` | Placeholder |
| `disabled` | Boolean | `false` | Disabled state |
| `required` | Boolean | `false` | Required field |
| `error` | String | `''` | Error message |
| `helperText` | String | `''` | Helper text |
| `prefixIcon` | Component | `null` | Left icon |
| `suffixIcon` | Component | `null` | Right icon |

**Events:**
- `update:modelValue` - Value changed
- `blur` - Input lost focus
- `focus` - Input gained focus
- `enter` - Enter key pressed

---

### InkiSelect

Dropdown select with custom styling.

**Usage:**
```vue
<InkiSelect
  v-model="category"
  :options="[
    { label: 'Lakás', value: 'lakas' },
    { label: 'Ház', value: 'haz' }
  ]"
  label="Property Type"
  placeholder="Válassz típust"
  :prefix-icon="HomeIcon"
/>
```

**Props:**
| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | String/Number | `null` | Selected value |
| `options` | Array | `[]` | Options array |
| `label` | String | `''` | Label text |
| `placeholder` | String | `'Select an option'` | Placeholder |
| `disabled` | Boolean | `false` | Disabled state |
| `prefixIcon` | Component | `null` | Left icon |
| `customClasses` | String | `''` | Additional classes |

**Options Format:**
```typescript
{ label: string, value: any }[]
```

---

### InkiBadge

Tag/label component for categories and filters.

**Usage:**
```vue
<InkiBadge
  label="Featured"
  variant="primary"
  removable
  @remove="handleRemove"
/>
```

**Props:**
| Prop | Type | Default | Options |
|------|------|---------|---------|
| `label` | String | `''` | Badge text |
| `variant` | String | `'default'` | `default`, `primary`, `success`, `warning`, `error`, `info` |
| `size` | String | `'md'` | `sm`, `md`, `lg` |
| `removable` | Boolean | `false` | Show remove button |
| `clickable` | Boolean | `false` | Make clickable |

**Events:**
- `click` - Badge clicked (if clickable)
- `remove` - Remove button clicked

---

### InkiButton

Button component with multiple variants.

**Usage:**
```vue
<InkiButton variant="primary" @click="handleClick">
  Save Changes
</InkiButton>
```

**Variants:**
- `primary` - Black background, white text
- `secondary` - Gray background
- `outline` - Transparent with border
- `save` - Green (success action)
- `cancel` - Gray (cancel action)
- `error` - Red (destructive action)
- `warning` - Amber (warning action)

---

### InkiNotch

Circular icon button.

**Usage:**
```vue
<InkiNotch
  :icon="MapPinIcon"
  label="Location"
  variant="primary"
  size="md"
  clickable
  @click="handleClick"
/>
```

**Props:**
| Prop | Type | Default | Options |
|------|------|---------|---------|
| `icon` | Component | `null` | Icon component |
| `label` | String | `''` | Optional label |
| `variant` | String | `'default'` | `default`, `primary`, `secondary`, `outline`, `ghost` |
| `size` | String | `'md'` | `sm`, `md`, `lg`, `xl` |

---

### InkiBox

Container component with rounded borders.

**Usage:**
```vue
<InkiBox>
  <div class="p-6">
    <!-- Your content -->
  </div>
</InkiBox>
```

---

### LogoArrow

Brand arrow component.

**Usage:**
```vue
<LogoArrow class="h-12 rotate-180" color="blue" />
<LogoArrow class="h-12 rotate-180" color="red" />
<LogoArrow class="h-12 rotate-180" color="white" />
```

**Props:**
- `color`: `'blue'` | `'red'` | `'white'`

**Rotations:**
- `rotate-0` - Right
- `rotate-90` - Down
- `rotate-180` - Left
- `rotate-270` - Up

---

### LogoArrowCircle

Circular logo with arrow cutout.

**Usage:**
```vue
<LogoArrowCircle
  :rotation="180"
  color="white"
  size="64px"
/>
```

**Props:**
- `color`: `'blue'` | `'red'` | `'white'`
- `rotation`: `0` | `90` | `180` | `270`
- `size`: CSS size string (e.g., `'64px'`, `'4rem'`)

---

## Page Components

### Homepage (`pages/index.vue`)

**Sections:**
1. **Hero Banner** - Featured image with search form
2. **Quick Search** - Property type, location, price range
3. **Featured Properties** - Grid of featured listings
4. **Blog Preview** - Latest blog posts

**Key Features:**
- Integrated search with InkiSelect components
- LocationSelector for multi-select locations
- Responsive grid layout
- Dynamic property cards

**Data Fetching:**
```vue
<script setup>
import { useApi } from '~/composables/useApi'

const { fetchFeaturedProperties } = useApi()
const { data: featuredProperties } = await fetchFeaturedProperties()
</script>
```

---

### Blog Index (`pages/blog/index.vue`)

**Layout:**
- Featured post (large hero card)
- 2 side posts (colored backgrounds)
- Grid of all posts (3 columns)
- Category filter badges
- Pagination

**Key Features:**
- Category filtering
- Paginated results (9 per page)
- Hover animations
- Responsive design

**Data Fetching:**
```vue
<script setup>
const { fetchBlogPosts } = useApi()
const response = await fetchBlogPosts()
const posts = response?.data?.data || []
</script>
```

---

### Blog Detail (`pages/blog/[slug].vue`)

**Sections:**
1. Header with author info
2. Featured image
3. Article content
4. Tags
5. Social sharing buttons
6. Related posts
7. Newsletter signup

**Data Fetching:**
```vue
<script setup>
const { fetchBlogPost } = useApi()
const slug = route.params.slug
const post = await fetchBlogPost(slug)
</script>
```

---

### Property Detail (`pages/property/[id].vue`)

**Sections:**
- Image gallery
- Property details
- Location map
- Contact form
- Similar properties

---

### Property Search (`pages/property/search.vue`)

**Features:**
- Advanced filters sidebar
- Grid/List/Map view toggle
- Sorting options
- Pagination
- Results count

---

## Styling System

### Brand Colors

```css
/* CSS Variables */
--color-primary: #7199BA;    /* Blue */
--color-secondary: #B02929;  /* Red */

/* Utility Classes */
.text-primary      /* Blue text */
.bg-primary        /* Blue background */
.border-primary    /* Blue border */

.text-secondary    /* Red text */
.bg-secondary      /* Red background */
.border-secondary  /* Red border */
```

### Design Tokens

**Border Radius:**
```vue
<!-- Inputs, Buttons, Badges -->
<div class="rounded-full">

<!-- Containers, Cards -->
<div class="rounded-2xl">
<div class="rounded-3xl">
```

**Spacing:**
```vue
<!-- Inputs -->
<input class="px-4 py-3">

<!-- Buttons -->
<button class="px-6 py-3">

<!-- Containers -->
<div class="p-6">
<div class="p-8">

<!-- Gaps -->
<div class="gap-2">  <!-- 0.5rem -->
<div class="gap-4">  <!-- 1rem -->
```

**Typography:**
```vue
<!-- Headings with Urbanist font -->
<h1 class="urbanist font-black">

<!-- Body text -->
<p class="font-light">
<p class="font-medium">
<p class="font-bold">

<!-- Italic serif for featured text -->
<h1 class="font-serif italic">
```

**Transitions:**
```vue
<!-- Standard transition -->
<div class="transition-all duration-200">

<!-- Hover effects -->
<div class="hover:scale-105 transition-transform duration-300">
```

### Custom Utility Classes

**Inline Box Title** (multi-line backgrounds):
```vue
<h2>
  <span class="inline-box-title">
    Text with background on each line
  </span>
</h2>
```

**Line Clamp:**
```vue
<p class="line-clamp-2">
  Long text that will be truncated after 2 lines...
</p>
```

### Responsive Design

**Breakpoints:**
```vue
<!-- Mobile first -->
<div class="text-sm md:text-base lg:text-lg">

<!-- Hide on mobile -->
<div class="hidden md:block">

<!-- Show only on mobile -->
<div class="md:hidden">

<!-- Grid responsive -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
```

---

## Mobile Experience

### MobileMenu Component

**Features:**
- Hamburger button in top-right
- Slide-in from right animation
- Gradient blue header
- Staggered menu animations
- Quick action cards
- Auth buttons

**Usage:**
```vue
<MobileMenu />
```

Automatically handles:
- Click outside to close
- Escape key to close
- Body scroll lock when open
- Only visible on mobile (`md:hidden`)

### Mobile-Specific Patterns

**Responsive Images:**
```vue
<img class="h-48 md:h-96 object-cover" />
```

**Mobile Padding:**
```vue
<div class="px-4 md:px-8 lg:px-12">
```

**Flex Direction:**
```vue
<div class="flex flex-col md:flex-row">
```

---

## Common Patterns

### Form with Validation

```vue
<template>
  <form @submit.prevent="handleSubmit" class="space-y-4">
    <InkiInput
      v-model="form.name"
      label="Name"
      placeholder="Enter your name"
      :error="errors.name"
      required
    />

    <InkiSelect
      v-model="form.category"
      :options="categoryOptions"
      label="Category"
      :error="errors.category"
      required
    />

    <div class="flex gap-2">
      <InkiButton variant="secondary" @click="handleCancel">
        Cancel
      </InkiButton>
      <InkiButton variant="primary" type="submit">
        Submit
      </InkiButton>
    </div>
  </form>
</template>

<script setup>
const form = ref({
  name: '',
  category: null
})

const errors = ref({})

const handleSubmit = async () => {
  errors.value = {}

  // Validate
  if (!form.value.name) {
    errors.value.name = 'Name is required'
    return
  }

  // Submit
  try {
    await submitForm(form.value)
  } catch (error) {
    errors.value.general = 'Submission failed'
  }
}
</script>
```

### API Data Fetching

```vue
<script setup>
import { useApi } from '~/composables/useApi'

const { fetchBlogPosts } = useApi()

// Fetch with error handling
let response
try {
  response = await fetchBlogPosts()
} catch (error) {
  console.error('Failed to fetch:', error)
  response = { data: [] }
}

// Parse response
const posts = computed(() => {
  const data = response?.data?.data || response?.data || []
  return Array.isArray(data) ? data : []
})
</script>
```

### Pagination

```vue
<template>
  <div class="flex justify-center space-x-2">
    <button
      v-for="page in visiblePages"
      :key="page"
      @click="currentPage = page"
      :class="[
        'px-4 py-2 rounded-full transition-colors',
        page === currentPage
          ? 'bg-primary text-white'
          : 'bg-gray-100 hover:bg-gray-200'
      ]"
    >
      {{ page }}
    </button>
  </div>
</template>

<script setup>
const currentPage = ref(1)
const itemsPerPage = 9

const paginatedItems = computed(() => {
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
</script>
```

### Category Filtering

```vue
<template>
  <div>
    <!-- Filter Badges -->
    <div class="flex gap-2 mb-6">
      <InkiBadge
        v-for="category in categories"
        :key="category"
        :label="category"
        :variant="selectedCategory === category ? 'primary' : 'default'"
        clickable
        @click="toggleCategory(category)"
      />
    </div>

    <!-- Filtered Results -->
    <div class="grid grid-cols-3 gap-6">
      <div v-for="item in filteredItems" :key="item.id">
        {{ item.title }}
      </div>
    </div>
  </div>
</template>

<script setup>
const selectedCategory = ref(null)

const filteredItems = computed(() => {
  if (!selectedCategory.value) return allItems.value
  return allItems.value.filter(
    item => item.category === selectedCategory.value
  )
})

const toggleCategory = (category) => {
  selectedCategory.value =
    selectedCategory.value === category ? null : category
}
</script>
```

---

## Best Practices

### Component Usage

✅ **DO:**
- Use Inki components for all forms
- Apply proper spacing with Tailwind utilities
- Use brand colors (primary/secondary)
- Add transitions for interactive elements
- Handle loading and error states
- Test on mobile devices

❌ **DON'T:**
- Create custom input components
- Use inline styles
- Ignore mobile breakpoints
- Skip error handling
- Mix different button styles

### Performance

**Image Optimization:**
```vue
<!-- Use Unsplash with auto format and crop -->
<img src="https://images.unsplash.com/photo-123?q=80&auto=format&fit=crop" />

<!-- Add loading attribute -->
<img loading="lazy" />
```

**Lazy Load Components:**
```vue
<!-- Lazy load heavy components -->
<LazyLogoArrowCircle />
<LazyPropertyMap />
```

### Accessibility

**Always Include:**
```vue
<!-- Labels for inputs -->
<InkiInput label="Email" />

<!-- Alt text for images -->
<img :alt="property.title" />

<!-- ARIA labels for icon buttons -->
<button aria-label="Close menu">
  <XIcon />
</button>

<!-- Keyboard navigation -->
<div @keydown.enter="handleEnter" tabindex="0">
```

### Code Organization

**Component Structure:**
```vue
<template>
  <!-- Template here -->
</template>

<script setup>
// 1. Imports
import { ref } from 'vue'

// 2. Props
const props = defineProps({...})

// 3. Emits
const emit = defineEmits([...])

// 4. State
const state = ref(null)

// 5. Computed
const computed = computed(() => {...})

// 6. Methods
const method = () => {...}

// 7. Lifecycle hooks
onMounted(() => {...})
</script>

<style scoped>
/* Scoped styles (use sparingly) */
</style>
```

---

## Troubleshooting

### Component Not Rendering

**Check:**
1. Component is auto-imported (in `components/` directory)
2. Props are correctly passed
3. v-model is properly bound
4. No console errors

### Styles Not Applied

**Solutions:**
```bash
# Clear Nuxt cache
rm -rf .nuxt

# Restart dev server
npm run dev
```

### API Errors

**Handle gracefully:**
```vue
<script setup>
let data = null
try {
  data = await fetchData()
} catch (error) {
  console.error('Error:', error)
  // Show user-friendly message
}
</script>
```

---

## Quick Reference

### Import Heroicons
```vue
<script setup>
import { HomeIcon } from '@heroicons/vue/24/outline'
import { HeartIcon } from '@heroicons/vue/24/solid'
</script>
```

### Fetch Data
```vue
<script setup>
const { fetchBlogPosts } = useApi()
const { data } = await fetchBlogPosts()
</script>
```

### Navigate
```vue
<script setup>
// Programmatic navigation
navigateTo('/blog')
navigateTo({ path: '/search', query: { q: 'test' } })
</script>
```

### SEO
```vue
<script setup>
useSeoMeta({
  title: 'Page Title',
  description: 'Page description'
})
</script>
```

---

**For API Integration Details**: See `API_DOCUMENTATION.md`
**For Admin Features**: See `ADMIN_FRONTEND_DOCS.md`
