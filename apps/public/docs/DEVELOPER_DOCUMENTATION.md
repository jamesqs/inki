# Inki v4 Developer Documentation

> **Last Updated**: 2025-10-16
> **Framework**: Nuxt 3 + Vue 3
> **Styling**: Tailwind CSS
> **API**: Laravel Backend

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Architecture](#architecture)
3. [Component System](#component-system)
4. [State Management](#state-management)
5. [API Integration](#api-integration)
6. [Styling Guidelines](#styling-guidelines)
7. [Development Workflow](#development-workflow)
8. [Testing](#testing)
9. [Deployment](#deployment)
10. [Common Tasks](#common-tasks)

---

## Project Overview

Inki is a modern real estate platform built with Nuxt 3, providing property search, listing, and management capabilities. The application features a clean, minimalist design with rounded elements and a black-and-white color scheme.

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
│   ├── Inki/        # UI component library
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

public/              # Static files served at root
```

---

## Architecture

### Component Architecture

The application follows a component-based architecture with three main layers:

1. **UI Components** (`components/Inki/`)
   - Reusable, presentation-only components
   - No business logic
   - Props-based API
   - Event emissions for interactions

2. **Feature Components** (`components/`)
   - Domain-specific components
   - Combine UI components
   - May contain business logic
   - Examples: `LocationSelector`, `PropertyCard`, `PropertyGallery`

3. **Page Components** (`pages/`)
   - Route-level components
   - Orchestrate feature components
   - Handle data fetching
   - SEO metadata

### Composition API Pattern

All components use Vue 3 Composition API with `<script setup>`:

```vue
<script setup>
import { ref, computed } from 'vue'

// Props
const props = defineProps({
  title: String,
  items: Array
})

// Emits
const emit = defineEmits(['update', 'close'])

// State
const isOpen = ref(false)

// Computed
const filteredItems = computed(() => {
  return props.items.filter(item => item.active)
})

// Methods
const handleClick = () => {
  emit('update', { isOpen: !isOpen.value })
}
</script>
```

---

## Component System

### Inki UI Component Library

Located in `app/components/Inki/`, this library provides the foundation for all UI elements.

#### Available Components

| Component | Purpose | Key Features |
|-----------|---------|--------------|
| `InkiBox` | Container | Rounded borders, overflow control |
| `InkiButton` | Actions | 7 variants, disabled states |
| `InkiInput` | Text input | Icon support, validation, helper text |
| `InkiSelect` | Dropdown | Custom styling, search capability |
| `InkiBadge` | Labels/Tags | Removable, clickable, color variants |
| `InkiNotch` | Icon buttons | Circular, multiple sizes, icon support |

#### Design System

**Colors**
```js
primary: '#000000'      // Black
secondary: '#6B7280'    // Gray
success: '#10B981'      // Green
warning: '#F59E0B'      // Amber
error: '#EF4444'        // Red
info: '#3B82F6'         // Blue
```

**Border Radius**
- Inputs/Buttons: `rounded-full`
- Containers: `rounded-2xl`
- Badges: `rounded-full`

**Spacing**
- Input padding: `px-4 py-3`
- Button padding: `px-6 py-3`
- Component gaps: `gap-2` or `gap-4`

**Transitions**
```css
transition-all duration-200
```

### Creating New Components

1. **Choose the right location**
   - UI component → `components/Inki/`
   - Feature component → `components/`

2. **Follow the template**
```vue
<template>
  <div class="component-wrapper">
    <!-- Component markup -->
  </div>
</template>

<script setup>
// Props, emits, state, methods
</script>

<style scoped>
/* Component-specific styles if needed */
</style>
```

3. **Document your component**
   - Add to README.md with props table
   - Include usage examples
   - Document events and slots

---

## State Management

### Composables

Shared state and logic are managed through composables in `app/composables/`.

#### useApi.ts

Handles all API interactions with the Laravel backend.

```js
const { fetchFeaturedProperties } = useApi()
const { data: properties } = await fetchFeaturedProperties()
```

**Available Methods**:
- `fetchFeaturedProperties()`
- `searchProperties(params)`
- `getPropertyById(id)`

#### useCategories.ts

Manages property categories (Lakás, Ház, Telek, etc.).

```js
const { categories, getCategoryLabel } = useCategories()
```

#### useLocations.ts

Handles location data and geographical information.

```js
const { fetchLocations, searchLocations } = useLocations()
```

### Creating Composables

```js
// app/composables/useMyFeature.ts
export const useMyFeature = () => {
  const state = ref(null)

  const fetchData = async () => {
    // Logic here
  }

  return {
    state,
    fetchData
  }
}
```

---

## API Integration

### API Configuration

API base URL is configured in `nuxt.config.ts`:

```js
runtimeConfig: {
  public: {
    apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://localhost:8000/api'
  }
}
```

### Making API Calls

#### Server-side (Recommended)

Create server routes in `server/api/`:

```js
// server/api/properties/[id].get.ts
export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  const config = useRuntimeConfig()

  const data = await $fetch(`${config.public.apiBase}/properties/${id}`)
  return data
})
```

#### Client-side

Use `$fetch` or `useApi` composable:

```js
const { data } = await $fetch('/api/properties/search', {
  method: 'GET',
  params: { location: 'Budapest', type: 'lakas' }
})
```

### Error Handling

```js
try {
  const data = await $fetch('/api/endpoint')
} catch (error) {
  console.error('API Error:', error)
  // Handle error (show notification, etc.)
}
```

---

## Styling Guidelines

### Tailwind CSS

All styling uses Tailwind CSS utility classes. Custom CSS is minimal.

#### Common Patterns

**Containers**
```html
<div class="container mx-auto px-4 py-8">
  <!-- Content -->
</div>
```

**Grid Layouts**
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
  <!-- Items -->
</div>
```

**Flexbox**
```html
<div class="flex items-center justify-between gap-4">
  <!-- Items -->
</div>
```

### Responsive Design

Use Tailwind breakpoints:
- `sm:` - 640px
- `md:` - 768px
- `lg:` - 1024px
- `xl:` - 1280px
- `2xl:` - 1536px

```html
<div class="text-sm md:text-base lg:text-lg">
  Responsive text
</div>
```

### Custom Styles

Only use scoped styles when absolutely necessary:

```vue
<style scoped>
.inline-box-title {
  display: inline;
  background-color: white;
  padding: 0.5rem 0.75rem;
  box-decoration-break: clone;
  -webkit-box-decoration-break: clone;
  line-height: 2;
  border-radius: 1rem;
}
</style>
```

---

## Development Workflow

### Setup

1. **Clone repository**
```bash
cd /Users/james/Documents/Development/inki/v4/public
```

2. **Install dependencies**
```bash
npm install
```

3. **Configure environment**
```bash
cp .env.example .env
# Edit .env with your settings
```

4. **Start development server**
```bash
npm run dev
```

### Git Workflow

```bash
# Create feature branch
git checkout -b feature/your-feature-name

# Make changes and commit
git add .
git commit -m "Add: Brief description of changes"

# Push to remote
git push origin feature/your-feature-name

# Create pull request on GitHub
```

### Commit Message Convention

- `Add:` - New feature or component
- `Update:` - Modification to existing feature
- `Fix:` - Bug fix
- `Refactor:` - Code refactoring
- `Docs:` - Documentation changes
- `Style:` - Formatting, no code change

---

## Testing

### Manual Testing Checklist

Before committing:

- [ ] Component renders correctly
- [ ] Responsive design works on mobile/tablet/desktop
- [ ] All interactions work (clicks, inputs, etc.)
- [ ] Error states display properly
- [ ] Loading states work
- [ ] Accessibility (keyboard navigation, screen readers)

### Browser Testing

Test on:
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Mobile Safari (iOS)
- Chrome Mobile (Android)

---

## Deployment

### Build for Production

```bash
npm run build
```

### Preview Production Build

```bash
npm run preview
```

### Environment Variables

Required for production:

```env
NUXT_PUBLIC_API_BASE=https://api.inki.hu
NUXT_PUBLIC_MAPBOX_TOKEN=your_mapbox_token
```

---

## Common Tasks

### Adding a New Page

1. Create file in `pages/` directory:
```vue
<!-- pages/my-page.vue -->
<template>
  <div class="container mx-auto px-4 py-8">
    <h1>My Page</h1>
  </div>
</template>

<script setup>
import { useSeoMeta } from '#imports'

useSeoMeta({
  title: 'My Page',
  description: 'Page description'
})
</script>
```

2. Page automatically available at `/my-page`

### Adding a New API Endpoint

1. Create server route:
```js
// server/api/my-endpoint.get.ts
export default defineEventHandler(async (event) => {
  // Your logic
  return { data: 'response' }
})
```

2. Use in component:
```js
const { data } = await $fetch('/api/my-endpoint')
```

### Creating a New Component

1. Create component file:
```vue
<!-- components/MyComponent.vue -->
<template>
  <div>{{ title }}</div>
</template>

<script setup>
const props = defineProps({
  title: String
})
</script>
```

2. Use in pages/components:
```vue
<template>
  <MyComponent title="Hello" />
</template>
```

### Adding Icons

1. Import from Heroicons:
```js
import { HomeIcon } from '@heroicons/vue/24/outline'
// or
import { HomeIcon } from '@heroicons/vue/24/solid'
```

2. Use as component:
```vue
<HomeIcon class="w-5 h-5" />
```

### Modifying Existing Components

1. **Read the component** first to understand structure
2. **Make focused changes** - avoid large refactors
3. **Test thoroughly** - check all usage locations
4. **Update documentation** if props/behavior changes

### Working with Forms

```vue
<template>
  <form @submit.prevent="handleSubmit">
    <InkiInput
      v-model="form.name"
      label="Name"
      :error="errors.name"
      required
    />

    <InkiButton type="submit" variant="primary">
      Submit
    </InkiButton>
  </form>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({
  name: ''
})

const errors = ref({})

const handleSubmit = async () => {
  errors.value = {}

  try {
    const result = await $fetch('/api/submit', {
      method: 'POST',
      body: form.value
    })
    // Handle success
  } catch (error) {
    errors.value.name = 'Validation error'
  }
}
</script>
```

---

## Troubleshooting

### Common Issues

**"Cannot find module"**
- Run `npm install` to ensure dependencies are installed

**"Port already in use"**
- Kill the process: `pkill -f "node.*nuxt"`
- Or use different port: `PORT=3001 npm run dev`

**Styles not updating**
- Clear Nuxt cache: `rm -rf .nuxt`
- Restart dev server

**API calls failing**
- Check `.env` for correct `NUXT_PUBLIC_API_BASE`
- Verify backend is running
- Check browser console for CORS errors

---

## Resources

- [Nuxt 3 Documentation](https://nuxt.com/docs)
- [Vue 3 Documentation](https://vuejs.org/guide/introduction.html)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Heroicons](https://heroicons.com/)
- [Mapbox GL JS](https://docs.mapbox.com/mapbox-gl-js/)

---

## Contact

For questions or issues, please contact the development team or create an issue in the repository.

---

**Happy Coding! 🚀**
