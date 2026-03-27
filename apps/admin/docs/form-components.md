# U/Form Components Documentation

A collection of reusable form components for the admin application. All components support v-model binding, validation, and flexible configuration through props.

## Common Props

All form components share these common props:

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | varies | - | The v-model value for two-way binding |
| `label` | String | - | Label text for the input |
| `showLabel` | Boolean | `true` | Whether to display the label |
| `size` | 'sm' \| 'md' \| 'lg' | `'md'` | Size of the input |
| `disabled` | Boolean | `false` | Disable the input |
| `required` | Boolean | `false` | Mark as required (shows asterisk) |
| `error` | String | - | Error message to display |
| `hint` | String | - | Hint text to display below input |

---

## UFormText

Text input component supporting various input types.

### Additional Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `type` | 'text' \| 'email' \| 'password' \| 'number' \| 'tel' \| 'url' \| 'search' | `'text'` | Input type |
| `placeholder` | String | - | Placeholder text |
| `autocomplete` | String | `'off'` | Autocomplete attribute |

### Usage

```vue
<template>
  <!-- Basic text input -->
  <UFormText v-model="username" label="Username" />

  <!-- Email input with validation -->
  <UFormText
    v-model="email"
    type="email"
    label="Email Address"
    placeholder="you@example.com"
    required
    :error="emailError"
  />

  <!-- Password input -->
  <UFormText
    v-model="password"
    type="password"
    label="Password"
    size="lg"
    hint="Must be at least 8 characters"
  />

  <!-- Number input without label -->
  <UFormText
    v-model="age"
    type="number"
    :showLabel="false"
    placeholder="Enter your age"
  />
</template>

<script setup>
const username = ref('')
const email = ref('')
const password = ref('')
const age = ref(null)
const emailError = ref('')
</script>
```

---

## UFormSelect

Dropdown select component with flexible option handling.

### Additional Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `options` | Array | `[]` | Array of options (string, number, or objects) |
| `placeholder` | String | - | Placeholder option text |
| `valueKey` | String | `'value'` | Key to use for option value (when using objects) |
| `labelKey` | String | `'label'` | Key to use for option label (when using objects) |

### Usage

```vue
<template>
  <!-- Simple string options -->
  <UFormSelect
    v-model="country"
    label="Country"
    :options="['USA', 'Canada', 'Mexico']"
  />

  <!-- Object options with custom keys -->
  <UFormSelect
    v-model="selectedUser"
    label="Select User"
    :options="users"
    valueKey="id"
    labelKey="name"
  />

  <!-- With placeholder -->
  <UFormSelect
    v-model="category"
    label="Category"
    :options="categories"
    placeholder="Choose a category..."
  />
</template>

<script setup>
const country = ref('')
const selectedUser = ref(null)
const category = ref('')

const users = [
  { id: 1, name: 'John Doe' },
  { id: 2, name: 'Jane Smith' }
]

const categories = [
  { value: 'tech', label: 'Technology' },
  { value: 'design', label: 'Design' }
]
</script>
```

---

## UFormSelectMenu

Advanced dropdown select component with real-time search/filtering and keyboard navigation. Ideal for large option lists where users need to quickly find and select an option.

### Additional Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `options` | Array | `[]` | Array of options (string, number, or objects) |
| `placeholder` | String | - | Placeholder text when no option is selected |
| `valueKey` | String | `'value'` | Key to use for option value (when using objects) |
| `labelKey` | String | `'label'` | Key to use for option label (when using objects) |
| `searchable` | Boolean | `true` | Enable search/filter functionality |
| `clearable` | Boolean | `true` | Allow clearing the selection |
| `noResultsText` | String | `'No results found'` | Text shown when search yields no results |

### Features

- **Real-time Filtering**: Options are filtered as you type
- **Keyboard Navigation**: Use arrow keys to navigate, Enter to select, Escape to close
- **Click Outside**: Automatically closes when clicking outside the component
- **Highlighted Options**: Visual feedback for keyboard navigation and hover
- **Selected State**: Currently selected option is highlighted in the dropdown
- **No Results Message**: Friendly message when search returns no matches
- **Smooth Animations**: Dropdown appears/disappears with smooth transitions

### Usage

```vue
<template>
  <!-- Basic searchable select -->
  <UFormSelectMenu
    v-model="selectedCounty"
    label="County"
    :options="counties"
    placeholder="Select a county"
  />

  <!-- With object options and custom keys -->
  <UFormSelectMenu
    v-model="selectedUser"
    label="Select User"
    :options="users"
    valueKey="id"
    labelKey="name"
    placeholder="Search users..."
  />

  <!-- With error and required -->
  <UFormSelectMenu
    v-model="selectedCategory"
    label="Category"
    :options="categories"
    placeholder="Choose a category..."
    required
    :error="categoryError"
    hint="Select the most relevant category"
  />

  <!-- Non-searchable (behaves like regular select) -->
  <UFormSelectMenu
    v-model="importance"
    label="Importance"
    :options="importanceOptions"
    :searchable="false"
    placeholder="Select importance level"
  />

  <!-- Large list example (ideal use case) -->
  <UFormSelectMenu
    v-model="selectedCity"
    label="City"
    :options="cities"
    placeholder="Search cities..."
    hint="Type to filter the list"
    size="lg"
  />
</template>

<script setup>
const selectedCounty = ref('')
const selectedUser = ref(null)
const selectedCategory = ref('')
const importance = ref('')
const selectedCity = ref('')
const categoryError = ref('')

// Simple array
const counties = [
  'Dublin', 'Cork', 'Galway', 'Limerick', 'Waterford'
]

// Object array with default keys
const categories = [
  { value: 'tech', label: 'Technology' },
  { value: 'design', label: 'Design' },
  { value: 'marketing', label: 'Marketing' },
  { value: 'sales', label: 'Sales' }
]

// Object array with custom keys
const users = [
  { id: 1, name: 'John Doe', email: 'john@example.com' },
  { id: 2, name: 'Jane Smith', email: 'jane@example.com' },
  { id: 3, name: 'Bob Johnson', email: 'bob@example.com' }
]

// Importance options
const importanceOptions = [
  { label: 'Minimal (0-39)', value: '20' },
  { label: 'Low (40-59)', value: '50' },
  { label: 'Medium (60-79)', value: '70' },
  { label: 'High (80-100)', value: '90' }
]

// Large list example
const cities = [
  'New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix',
  'Philadelphia', 'San Antonio', 'San Diego', 'Dallas', 'San Jose',
  // ... hundreds more
]
</script>
```

### Real-world Example: Location Form

```vue
<template>
  <div class="space-y-4">
    <UFormText
      v-model="form.name"
      label="Location Name"
      placeholder="Enter location name"
      required
      :error="errors.name"
    />

    <UFormSelectMenu
      v-model="form.county_id"
      label="County"
      :options="countyOptions"
      placeholder="Select a county"
      :error="errors.county_id"
    />

    <UFormSelectMenu
      v-model="form.importance"
      label="Importance"
      :options="importanceOptions"
      placeholder="Select importance level"
      required
      :error="errors.importance"
      hint="Used for prioritizing locations in search results"
    />
  </div>
</template>

<script setup lang="ts">
import { useCounties } from '~/composables/useCounties'

const { counties, fetchCounties } = useCounties()

const form = ref({
  name: '',
  county_id: '',
  importance: ''
})

const errors = ref({
  name: '',
  county_id: '',
  importance: ''
})

// Transform counties for SelectMenu
const countyOptions = computed(() => {
  if (!counties.value || counties.value.length === 0) {
    return []
  }
  return counties.value.map(county => ({
    label: county.name,
    value: String(county.id)
  }))
})

const importanceOptions = [
  { label: 'Minimal (0-39)', value: '20' },
  { label: 'Low (40-59)', value: '50' },
  { label: 'Medium (60-79)', value: '70' },
  { label: 'High (80-100)', value: '90' }
]

// Fetch counties on mount
onMounted(async () => {
  await fetchCounties()
})
</script>
```

### Keyboard Shortcuts

| Key | Action |
|-----|--------|
| **Click/Focus** | Opens the dropdown |
| **Arrow Down** | Navigate to next option |
| **Arrow Up** | Navigate to previous option |
| **Enter** | Select the highlighted option |
| **Escape** | Close the dropdown |
| **Type** | Filter options in real-time |

### When to Use SelectMenu vs Select

**Use UFormSelectMenu when:**
- You have more than 10-15 options
- Users need to search/filter through options
- Option list is dynamic or fetched from API
- You want better UX with keyboard navigation
- Users know what they're looking for (cities, names, etc.)

**Use UFormSelect when:**
- You have a small, fixed set of options (< 10)
- All options should be visible at once
- No search functionality needed
- Simple, straightforward selection

### Accessibility Notes

- Uses proper label associations
- Keyboard navigation fully supported
- Focus management for dropdown
- ARIA attributes for screen readers
- Visual feedback for all states (focused, selected, highlighted)

### Performance Tips

For very large option lists (100+):
- Consider implementing virtual scrolling in the future
- Use debouncing for API-based filtering
- Pre-filter options before passing to component
- Consider pagination for extremely large datasets

---

## UFormCheckbox

Checkbox input component for boolean values.

### Additional Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `layout` | 'inline' \| 'stacked' | `'inline'` | Layout orientation |

### Usage

```vue
<template>
  <!-- Basic checkbox -->
  <UFormCheckbox v-model="accepted" label="I accept the terms" />

  <!-- Large checkbox with stacked layout -->
  <UFormCheckbox
    v-model="newsletter"
    label="Subscribe to newsletter"
    size="lg"
    layout="stacked"
  />

  <!-- Required checkbox with error -->
  <UFormCheckbox
    v-model="confirmed"
    label="Confirm action"
    required
    :error="confirmError"
  />
</template>

<script setup>
const accepted = ref(false)
const newsletter = ref(false)
const confirmed = ref(false)
const confirmError = ref('')
</script>
```

---

## UFormRadio

Radio button group component for selecting one option from many.

### Additional Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `options` | Array | `[]` | Array of options (string, number, or objects) |
| `name` | String | auto-generated | Name attribute for radio group |
| `layout` | 'horizontal' \| 'vertical' | `'vertical'` | Layout orientation |
| `valueKey` | String | `'value'` | Key to use for option value (when using objects) |
| `labelKey` | String | `'label'` | Key to use for option label (when using objects) |

### Usage

```vue
<template>
  <!-- Basic radio group -->
  <UFormRadio
    v-model="gender"
    label="Gender"
    :options="['Male', 'Female', 'Other']"
  />

  <!-- Horizontal layout with objects -->
  <UFormRadio
    v-model="plan"
    label="Select Plan"
    :options="plans"
    layout="horizontal"
  />

  <!-- Custom object keys -->
  <UFormRadio
    v-model="selectedRole"
    label="Role"
    :options="roles"
    valueKey="id"
    labelKey="title"
  />
</template>

<script setup>
const gender = ref('')
const plan = ref('')
const selectedRole = ref(null)

const plans = [
  { value: 'free', label: 'Free' },
  { value: 'pro', label: 'Pro' },
  { value: 'enterprise', label: 'Enterprise' }
]

const roles = [
  { id: 'admin', title: 'Administrator' },
  { id: 'user', title: 'User' }
]
</script>
```

---

## UFormTextarea

Multi-line text input component.

### Additional Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `rows` | Number | `4` | Number of visible text rows |
| `placeholder` | String | - | Placeholder text |

### Usage

```vue
<template>
  <!-- Basic textarea -->
  <UFormTextarea v-model="bio" label="Bio" />

  <!-- Large textarea with custom rows -->
  <UFormTextarea
    v-model="description"
    label="Description"
    rows="8"
    placeholder="Enter a detailed description..."
    size="lg"
  />

  <!-- With hint and error -->
  <UFormTextarea
    v-model="message"
    label="Message"
    required
    hint="Maximum 500 characters"
    :error="messageError"
  />
</template>

<script setup>
const bio = ref('')
const description = ref('')
const message = ref('')
const messageError = ref('')
</script>
```

---

## UFormToggle

Toggle/switch component for boolean values.

### Additional Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `layout` | 'inline' \| 'stacked' | `'inline'` | Layout orientation |

### Usage

```vue
<template>
  <!-- Basic toggle -->
  <UFormToggle v-model="enabled" label="Enable feature" />

  <!-- Large toggle with stacked layout -->
  <UFormToggle
    v-model="notifications"
    label="Push notifications"
    size="lg"
    layout="stacked"
  />

  <!-- Small toggle without label -->
  <UFormToggle
    v-model="isDark"
    :showLabel="false"
    size="sm"
  />
</template>

<script setup>
const enabled = ref(false)
const notifications = ref(true)
const isDark = ref(false)
</script>
```

---

## Complete Form Example

```vue
<template>
  <form @submit.prevent="handleSubmit">
    <UFormText
      v-model="form.name"
      label="Full Name"
      required
      :error="errors.name"
    />

    <UFormText
      v-model="form.email"
      type="email"
      label="Email"
      required
      :error="errors.email"
    />

    <UFormText
      v-model="form.password"
      type="password"
      label="Password"
      required
      hint="Minimum 8 characters"
    />

    <UFormSelect
      v-model="form.country"
      label="Country"
      :options="countries"
      placeholder="Select your country"
    />

    <UFormRadio
      v-model="form.role"
      label="Account Type"
      :options="['Personal', 'Business']"
      layout="horizontal"
    />

    <UFormTextarea
      v-model="form.bio"
      label="Bio"
      rows="5"
      hint="Tell us about yourself"
    />

    <UFormCheckbox
      v-model="form.terms"
      label="I agree to the terms and conditions"
      required
      :error="errors.terms"
    />

    <UFormToggle
      v-model="form.newsletter"
      label="Subscribe to newsletter"
    />

    <button type="submit">Submit</button>
  </form>
</template>

<script setup>
const form = reactive({
  name: '',
  email: '',
  password: '',
  country: '',
  role: '',
  bio: '',
  terms: false,
  newsletter: false
})

const errors = reactive({
  name: '',
  email: '',
  terms: ''
})

const countries = ['USA', 'Canada', 'UK', 'Australia']

const handleSubmit = () => {
  // Form validation and submission logic
}
</script>
```

---

## Styling Notes

All components use basic Tailwind CSS classes for minimal styling. You can customize the appearance by:

1. Modifying the computed class properties in each component
2. Adding global styles targeting the form components
3. Creating wrapper components with your own styling
4. Using Tailwind's @apply directive in scoped styles

---

## TypeScript Support

All components are written with TypeScript and provide full type safety for props and emits. The components use the Vue 3 Composition API with `<script setup>`.

---

## Accessibility

Components include basic accessibility features:
- Proper label associations with inputs
- Required field indicators
- ARIA attributes for toggle switches
- Error message associations

For production use, consider adding:
- aria-describedby for hints and errors
- aria-invalid for error states
- Focus management
- Keyboard navigation improvements
