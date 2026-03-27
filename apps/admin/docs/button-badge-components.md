# Button & Badge Components Documentation

UI components for buttons and badges that can be used throughout the admin application.

---

## UButton

Flexible button component supporting multiple variants, sizes, and states. Can render as a button, link, or Nuxt link.

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `variant` | 'primary' \| 'secondary' \| 'outline' \| 'ghost' \| 'danger' \| 'success' | `'primary'` | Visual style variant |
| `size` | 'xs' \| 'sm' \| 'md' \| 'lg' \| 'xl' | `'md'` | Button size |
| `type` | 'button' \| 'submit' \| 'reset' | `'button'` | Button type (only when tag='button') |
| `disabled` | Boolean | `false` | Disable the button |
| `loading` | Boolean | `false` | Show loading spinner |
| `block` | Boolean | `false` | Full width button |
| `rounded` | 'none' \| 'sm' \| 'md' \| 'lg' \| 'full' | `'md'` | Border radius |
| `href` | String | - | URL (renders as <a> tag) |
| `to` | String \| Object | - | Nuxt route (renders as NuxtLink) |
| `tag` | 'button' \| 'a' \| 'NuxtLink' | `'button'` | HTML tag or component to render |

### Events

| Event | Payload | Description |
|-------|---------|-------------|
| `click` | MouseEvent | Emitted when button is clicked (not when disabled/loading) |

### Usage

```vue
<template>
  <!-- Basic button -->
  <UButton>Click me</UButton>

  <!-- Primary button with size -->
  <UButton variant="primary" size="lg">
    Large Primary
  </UButton>

  <!-- Secondary button -->
  <UButton variant="secondary">
    Secondary Action
  </UButton>

  <!-- Outline button -->
  <UButton variant="outline">
    Outline Style
  </UButton>

  <!-- Ghost button -->
  <UButton variant="ghost">
    Ghost Style
  </UButton>

  <!-- Danger button -->
  <UButton variant="danger" @click="handleDelete">
    Delete
  </UButton>

  <!-- Success button -->
  <UButton variant="success">
    Confirm
  </UButton>

  <!-- Small button -->
  <UButton size="sm">Small</UButton>

  <!-- Extra large button -->
  <UButton size="xl">Extra Large</UButton>

  <!-- Loading state -->
  <UButton :loading="isLoading" @click="submit">
    Submit
  </UButton>

  <!-- Disabled button -->
  <UButton disabled>
    Can't Click
  </UButton>

  <!-- Full width button -->
  <UButton block>
    Full Width
  </UButton>

  <!-- Fully rounded button -->
  <UButton rounded="full">
    Pill Button
  </UButton>

  <!-- Submit button in form -->
  <UButton type="submit" variant="primary">
    Save Changes
  </UButton>

  <!-- Link as button -->
  <UButton href="https://example.com" tag="a">
    External Link
  </UButton>

  <!-- Nuxt route link -->
  <UButton to="/dashboard" tag="NuxtLink">
    Go to Dashboard
  </UButton>

  <!-- With click handler -->
  <UButton @click="handleClick">
    Click Handler
  </UButton>
</template>

<script setup>
const isLoading = ref(false)

const submit = async () => {
  isLoading.value = true
  await someAsyncOperation()
  isLoading.value = false
}

const handleDelete = () => {
  console.log('Delete clicked')
}

const handleClick = (event) => {
  console.log('Button clicked', event)
}
</script>
```

### Button Variants

**Primary** - Main call-to-action buttons
```vue
<UButton variant="primary">Primary Action</UButton>
```

**Secondary** - Secondary actions
```vue
<UButton variant="secondary">Secondary Action</UButton>
```

**Outline** - Outlined buttons for less emphasis
```vue
<UButton variant="outline">Outline Button</UButton>
```

**Ghost** - Minimal styling, good for tertiary actions
```vue
<UButton variant="ghost">Ghost Button</UButton>
```

**Danger** - Destructive actions (delete, remove, etc.)
```vue
<UButton variant="danger">Delete Item</UButton>
```

**Success** - Confirmation actions
```vue
<UButton variant="success">Confirm</UButton>
```

### Button Sizes

```vue
<UButton size="xs">Extra Small</UButton>
<UButton size="sm">Small</UButton>
<UButton size="md">Medium</UButton>
<UButton size="lg">Large</UButton>
<UButton size="xl">Extra Large</UButton>
```

### Button Groups Example

```vue
<template>
  <div class="flex gap-2">
    <UButton variant="outline">Cancel</UButton>
    <UButton variant="primary">Save</UButton>
  </div>

  <div class="flex gap-2">
    <UButton size="sm">Left</UButton>
    <UButton size="sm">Middle</UButton>
    <UButton size="sm">Right</UButton>
  </div>
</template>
```

---

## UBadge

Badge component for labels, tags, status indicators, and counts.

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `variant` | 'primary' \| 'secondary' \| 'success' \| 'danger' \| 'warning' \| 'info' \| 'neutral' | `'primary'` | Visual style variant |
| `size` | 'xs' \| 'sm' \| 'md' \| 'lg' | `'md'` | Badge size |
| `rounded` | 'none' \| 'sm' \| 'md' \| 'lg' \| 'full' | `'md'` | Border radius |
| `outline` | Boolean | `false` | Use outline style instead of solid |
| `dot` | Boolean | `false` | Show with dot indicator |

### Usage

```vue
<template>
  <!-- Basic badge -->
  <UBadge>New</UBadge>

  <!-- Primary badge -->
  <UBadge variant="primary">Primary</UBadge>

  <!-- Secondary badge -->
  <UBadge variant="secondary">Secondary</UBadge>

  <!-- Success badge -->
  <UBadge variant="success">Active</UBadge>

  <!-- Danger badge -->
  <UBadge variant="danger">Error</UBadge>

  <!-- Warning badge -->
  <UBadge variant="warning">Warning</UBadge>

  <!-- Info badge -->
  <UBadge variant="info">Info</UBadge>

  <!-- Neutral badge -->
  <UBadge variant="neutral">Draft</UBadge>

  <!-- Outline badges -->
  <UBadge variant="primary" outline>Primary</UBadge>
  <UBadge variant="success" outline>Success</UBadge>
  <UBadge variant="danger" outline>Danger</UBadge>

  <!-- Different sizes -->
  <UBadge size="xs">Extra Small</UBadge>
  <UBadge size="sm">Small</UBadge>
  <UBadge size="md">Medium</UBadge>
  <UBadge size="lg">Large</UBadge>

  <!-- Fully rounded (pill) -->
  <UBadge rounded="full">Pill Badge</UBadge>

  <!-- With dot indicator -->
  <UBadge dot>
    <span class="w-2 h-2 rounded-full bg-current"></span>
    Online
  </UBadge>

  <!-- Count badge -->
  <UBadge variant="danger" rounded="full" size="sm">
    99+
  </UBadge>
</template>
```

### Badge Variants

**Primary** - Main/default badges
```vue
<UBadge variant="primary">Primary</UBadge>
```

**Secondary** - Secondary information
```vue
<UBadge variant="secondary">Secondary</UBadge>
```

**Success** - Positive status (active, completed, success)
```vue
<UBadge variant="success">Active</UBadge>
```

**Danger** - Negative status (error, failed, critical)
```vue
<UBadge variant="danger">Error</UBadge>
```

**Warning** - Warning status (pending, caution)
```vue
<UBadge variant="warning">Pending</UBadge>
```

**Info** - Informational
```vue
<UBadge variant="info">Info</UBadge>
```

**Neutral** - Neutral status (draft, inactive)
```vue
<UBadge variant="neutral">Draft</UBadge>
```

### Common Use Cases

**Status indicators**
```vue
<template>
  <div class="flex items-center gap-2">
    <span>Server Status:</span>
    <UBadge variant="success" size="sm">Running</UBadge>
  </div>
</template>
```

**Tags/Categories**
```vue
<template>
  <div class="flex gap-2">
    <UBadge variant="primary" outline>Vue.js</UBadge>
    <UBadge variant="primary" outline>TypeScript</UBadge>
    <UBadge variant="primary" outline>Nuxt</UBadge>
  </div>
</template>
```

**Notification counts**
```vue
<template>
  <button class="relative">
    <span>Messages</span>
    <UBadge
      variant="danger"
      rounded="full"
      size="xs"
      class="absolute -top-2 -right-2"
    >
      3
    </UBadge>
  </button>
</template>
```

**Table status column**
```vue
<template>
  <table>
    <tr>
      <td>Order #1234</td>
      <td>
        <UBadge variant="success">Delivered</UBadge>
      </td>
    </tr>
    <tr>
      <td>Order #1235</td>
      <td>
        <UBadge variant="warning">Pending</UBadge>
      </td>
    </tr>
    <tr>
      <td>Order #1236</td>
      <td>
        <UBadge variant="danger">Cancelled</UBadge>
      </td>
    </tr>
  </table>
</template>
```

**Online status with dot**
```vue
<template>
  <div class="flex items-center gap-2">
    <img src="/avatar.jpg" class="w-10 h-10 rounded-full" />
    <div>
      <div>John Doe</div>
      <UBadge variant="success" size="xs" dot>
        <span class="w-2 h-2 rounded-full bg-green-500"></span>
        Online
      </UBadge>
    </div>
  </div>
</template>
```

---

## Complete Example

```vue
<template>
  <div class="space-y-6">
    <!-- Page header with badge -->
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-3">
        <h1>Dashboard</h1>
        <UBadge variant="info">Beta</UBadge>
      </div>
      <UButton variant="primary" @click="createNew">
        Create New
      </UButton>
    </div>

    <!-- Card with actions -->
    <div class="border rounded-lg p-6">
      <div class="flex items-start justify-between">
        <div>
          <div class="flex items-center gap-2">
            <h3>Project Name</h3>
            <UBadge variant="success" size="sm">Active</UBadge>
          </div>
          <p class="text-gray-600 mt-2">Project description here</p>
        </div>
        <div class="flex gap-2">
          <UButton variant="outline" size="sm">Edit</UButton>
          <UButton variant="danger" size="sm" @click="deleteProject">
            Delete
          </UButton>
        </div>
      </div>
    </div>

    <!-- Action buttons -->
    <div class="flex gap-3">
      <UButton variant="outline" @click="cancel">
        Cancel
      </UButton>
      <UButton
        variant="primary"
        :loading="isSaving"
        @click="save"
      >
        Save Changes
      </UButton>
    </div>

    <!-- List with badges -->
    <div class="space-y-2">
      <div class="flex items-center justify-between p-4 border rounded">
        <span>Task 1</span>
        <UBadge variant="success">Completed</UBadge>
      </div>
      <div class="flex items-center justify-between p-4 border rounded">
        <span>Task 2</span>
        <UBadge variant="warning">In Progress</UBadge>
      </div>
      <div class="flex items-center justify-between p-4 border rounded">
        <span>Task 3</span>
        <UBadge variant="neutral">Todo</UBadge>
      </div>
    </div>
  </div>
</template>

<script setup>
const isSaving = ref(false)

const createNew = () => {
  console.log('Create new')
}

const save = async () => {
  isSaving.value = true
  await saveData()
  isSaving.value = false
}

const cancel = () => {
  console.log('Cancelled')
}

const deleteProject = () => {
  if (confirm('Are you sure?')) {
    console.log('Deleted')
  }
}
</script>
```

---

## Styling Notes

Both components use Tailwind CSS classes for styling. You can customize by:

1. Modifying the computed class properties in each component
2. Adding utility classes when using the components
3. Creating wrapper components with custom styling
4. Overriding colors in your Tailwind config

---

## Accessibility

**UButton**:
- Uses semantic HTML (button/a tags)
- Includes focus states with ring styling
- Disabled state prevents interaction
- Loading state disables interaction

**UBadge**:
- Uses semantic span element
- Color variants provide sufficient contrast
- Can be enhanced with aria-label for screen readers

For production, consider:
- Adding aria-label to icon-only buttons
- Using aria-busy for loading states
- Ensuring color isn't the only indicator for status badges
