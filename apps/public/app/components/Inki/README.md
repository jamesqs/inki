# Inki UI Component Library

A comprehensive Vue 3 component library for the Inki application. Built with Tailwind CSS and designed for consistency and reusability.

## Design Principles

- **Rounded design**: All components use rounded-full or rounded-2xl for a soft, modern look
- **Consistent spacing**: Standard padding (px-4 py-3) for inputs and buttons
- **Black & White theme**: Primary black (#000000) with white backgrounds
- **Transition animations**: All interactive elements have smooth 200ms transitions
- **Focus states**: Ring-based focus indicators for accessibility
- **Icon support**: Heroicons integration throughout

---

## Components

### InkiInput

A versatile text input component with icon support, validation, and multiple states.

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | String, Number | `''` | The v-model value |
| `type` | String | `'text'` | Input type (text, email, password, number, etc.) |
| `label` | String | `''` | Label text displayed above input |
| `placeholder` | String | `''` | Placeholder text |
| `disabled` | Boolean | `false` | Disables the input |
| `readonly` | Boolean | `false` | Makes input read-only |
| `required` | Boolean | `false` | Adds required asterisk to label |
| `error` | String | `''` | Error message to display |
| `helperText` | String | `''` | Helper text displayed below input |
| `prefixIcon` | Component | `null` | Icon component to display on the left |
| `suffixIcon` | Component | `null` | Icon component to display on the right |
| `inputClasses` | String | `''` | Additional CSS classes |

#### Events

- `update:modelValue` - Emitted on input change
- `blur` - Emitted when input loses focus
- `focus` - Emitted when input gains focus
- `enter` - Emitted when Enter key is pressed

#### Slots

- `prefix` - Custom prefix content (alternative to prefixIcon)
- `suffix` - Custom suffix content (alternative to suffixIcon)

#### Usage Example

```vue
<template>
  <InkiInput
    v-model="email"
    type="email"
    label="Email Address"
    placeholder="you@example.com"
    :prefix-icon="EnvelopeIcon"
    :error="emailError"
    required
    @blur="validateEmail"
  />
</template>

<script setup>
import { ref } from 'vue'
import { EnvelopeIcon } from '@heroicons/vue/24/outline'

const email = ref('')
const emailError = ref('')

const validateEmail = () => {
  if (!email.value.includes('@')) {
    emailError.value = 'Please enter a valid email'
  } else {
    emailError.value = ''
  }
}
</script>
```

---

### InkiTextarea

A multi-line text input component with character count, validation, and consistent styling.

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | String | `''` | The v-model value |
| `label` | String | `''` | Label text displayed above textarea |
| `placeholder` | String | `''` | Placeholder text |
| `disabled` | Boolean | `false` | Disables the textarea |
| `readonly` | Boolean | `false` | Makes textarea read-only |
| `required` | Boolean | `false` | Adds required asterisk to label |
| `rows` | Number | `4` | Number of visible text rows |
| `error` | String | `''` | Error message to display |
| `helperText` | String | `''` | Helper text displayed below textarea |
| `showCharCount` | Boolean | `false` | Shows character count below textarea |
| `maxLength` | Number | `null` | Maximum character limit (also shows count) |
| `textareaClasses` | String | `''` | Additional CSS classes |

#### Events

- `update:modelValue` - Emitted on input change
- `blur` - Emitted when textarea loses focus
- `focus` - Emitted when textarea gains focus

#### Features

- **Character count**: Display current character count with optional max length
- **Auto-resize**: Configurable number of rows
- **Validation**: Error and helper text support
- **Consistent design**: Matches InkiInput styling with rounded-3xl borders

#### Usage Example

```vue
<template>
  <div class="space-y-4">
    <!-- Basic textarea -->
    <InkiTextarea
      v-model="description"
      label="Description"
      placeholder="Enter a detailed description..."
      :rows="6"
      required
    />

    <!-- With character count -->
    <InkiTextarea
      v-model="shortBio"
      label="Short Bio"
      placeholder="Tell us about yourself"
      :rows="4"
      show-char-count
    />

    <!-- With max length limit -->
    <InkiTextarea
      v-model="propertyDescription"
      label="Property Description"
      placeholder="Describe your property..."
      :rows="8"
      :max-length="500"
      helper-text="Provide as much detail as possible"
      required
    />

    <!-- With error state -->
    <InkiTextarea
      v-model="notes"
      label="Additional Notes"
      :error="notesError"
      :rows="3"
    />
  </div>
</template>

<script setup>
import { ref } from 'vue'

const description = ref('')
const shortBio = ref('')
const propertyDescription = ref('')
const notes = ref('')
const notesError = ref('')
</script>
```

---

### InkiSelect

A dropdown select component with search capability and custom styling.

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | String, Number | `null` | The selected value |
| `options` | Array | `[]` | Array of `{ value, label }` objects |
| `label` | String | `''` | Label text displayed above select |
| `placeholder` | String | `'Select an option'` | Placeholder text |
| `disabled` | Boolean | `false` | Disables the select |
| `required` | Boolean | `false` | Adds required asterisk to label |
| `error` | String | `''` | Error message to display |
| `helperText` | String | `''` | Helper text displayed below select |
| `prefixIcon` | Component | `null` | Icon component to display on the left |
| `customClasses` | String | `''` | Additional CSS classes |

#### Events

- `update:modelValue` - Emitted when selection changes
- `change` - Emitted with the full option object

#### Usage Example

```vue
<template>
  <InkiSelect
    v-model="selectedCategory"
    :options="categoryOptions"
    label="Property Category"
    placeholder="Choose a category"
    :prefix-icon="HomeIcon"
    @change="handleCategoryChange"
  />
</template>

<script setup>
import { ref } from 'vue'
import { HomeIcon } from '@heroicons/vue/24/outline'

const selectedCategory = ref(null)
const categoryOptions = [
  { value: 'lakas', label: 'Lakás' },
  { value: 'haz', label: 'Ház' },
  { value: 'telek', label: 'Telek' }
]

const handleCategoryChange = (option) => {
  console.log('Selected:', option)
}
</script>
```

---

### InkiButtonSwitch

A toggle switch component with pill-style buttons for binary or multiple-choice selections. Supports overflow dropdown for many options.

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | String, Number | `null` | The selected value |
| `options` | Array | `[]` | Array of `{ value, label }` objects |
| `maxVisibleItems` | Number | `10` | Maximum number of visible buttons before overflow |

#### Events

- `update:modelValue` - Emitted when selection changes

#### Features

- **Overflow handling**: When options exceed `maxVisibleItems`, remaining items appear in a dropdown labeled "Egyéb"
- **Smart selection**: If selected item is in overflow, it becomes visible as a button and the dropdown shows other items
- **Responsive**: Adapts to available space

#### Usage Example

```vue
<template>
  <div>
    <!-- Simple binary switch -->
    <InkiButtonSwitch
      v-model="listingType"
      :options="[
        { label: 'Eladó', value: 'sell' },
        { label: 'Kiadó', value: 'rent' }
      ]"
    />

    <!-- Multiple options with overflow -->
    <InkiButtonSwitch
      v-model="category"
      :options="categoryOptions"
      :max-visible-items="4"
    />
  </div>
</template>

<script setup>
import { ref } from 'vue'

const listingType = ref('sell')
const category = ref('lakas')

// If there are more than 4 categories, remaining ones go into dropdown
const categoryOptions = [
  { label: 'Lakás', value: 'lakas' },
  { label: 'Ház', value: 'haz' },
  { label: 'Telek', value: 'telek' },
  { label: 'Iroda', value: 'iroda' },
  { label: 'Garázs', value: 'garazs' },  // This goes into "Egyéb" dropdown
  { label: 'Üzlet', value: 'uzlet' },    // This goes into "Egyéb" dropdown
]
</script>
```

---

### InkiBadge

A badge component for tags, labels, and removable items.

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `label` | String | `''` | Badge text content |
| `variant` | String | `'default'` | Color variant: `default`, `primary`, `success`, `warning`, `error`, `info` |
| `size` | String | `'md'` | Size: `sm`, `md`, `lg` |
| `removable` | Boolean | `false` | Shows remove button |
| `clickable` | Boolean | `false` | Makes badge clickable |
| `prefixIcon` | Component | `null` | Icon before text |
| `suffixIcon` | Component | `null` | Icon after text |

#### Events

- `click` - Emitted when badge is clicked (if clickable)
- `remove` - Emitted when remove button is clicked

#### Usage Example

```vue
<template>
  <div class="flex gap-2">
    <InkiBadge label="Budapest" removable @remove="handleRemove" />
    <InkiBadge label="Active" variant="success" />
    <InkiBadge label="Warning" variant="warning" :prefix-icon="ExclamationIcon" />
    <InkiBadge label="Click me" clickable @click="handleClick" />
  </div>
</template>

<script setup>
import { ExclamationTriangleIcon } from '@heroicons/vue/24/outline'

const handleRemove = () => {
  console.log('Badge removed')
}

const handleClick = () => {
  console.log('Badge clicked')
}
</script>
```

---

### InkiNotch

A circular notch component for icons, avatars, or compact actions.

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `label` | String | `''` | Optional text label |
| `icon` | Component | `null` | Icon component to display |
| `variant` | String | `'default'` | Style variant: `default`, `primary`, `secondary`, `outline`, `ghost` |
| `size` | String | `'md'` | Size: `sm`, `md`, `lg`, `xl` |
| `clickable` | Boolean | `false` | Makes notch clickable with hover effect |

#### Events

- `click` - Emitted when notch is clicked (if clickable)

#### Usage Example

```vue
<template>
  <div class="flex gap-2 items-center">
    <!-- Icon only -->
    <InkiNotch :icon="MapPinIcon" variant="primary" size="md" />

    <!-- Icon with label -->
    <InkiNotch :icon="UserIcon" label="Profile" variant="outline" clickable @click="goToProfile" />

    <!-- Custom content -->
    <InkiNotch size="lg">
      <img src="/avatar.jpg" class="w-full h-full rounded-full" />
    </InkiNotch>
  </div>
</template>

<script setup>
import { MapPinIcon, UserIcon } from '@heroicons/vue/24/solid'

const goToProfile = () => {
  console.log('Navigate to profile')
}
</script>
```

---

### InkiSeparator

A horizontal line separator with optional centered text, commonly used to divide sections or separate authentication methods.

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `label` | String | `''` | Text displayed in the center of the separator |
| `variant` | String | `'default'` | Style variant: `default`, `primary`, `light` |
| `spacing` | String | `'my-6'` | Vertical spacing: `my-2`, `my-4`, `my-6`, `my-8` |

#### Slots

- `default` - Custom content in the center (alternative to label prop)

#### Usage Example

```vue
<template>
  <div class="space-y-4">
    <!-- Simple separator with text -->
    <InkiSeparator label="vagy" />

    <!-- Light variant for subtle separation -->
    <InkiSeparator label="instant login" variant="light" spacing="my-4" />

    <!-- Primary variant for emphasis -->
    <InkiSeparator label="Más bejelentkezési módok" variant="primary" />

    <!-- Custom content with slot -->
    <InkiSeparator variant="light">
      <div class="flex items-center gap-2">
        <span class="text-sm">vagy</span>
        <InkiNotch :icon="LockIcon" size="sm" />
      </div>
    </InkiSeparator>
  </div>
</template>

<script setup>
import { LockClosedIcon } from '@heroicons/vue/24/outline'
</script>
```

---

### InkiButton

A button component with multiple variants and states (already exists).

#### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `variant` | String | `'primary'` | Style: `primary`, `secondary`, `outline`, `save`, `cancel`, `error`, `warning` |
| `disabled` | Boolean | `false` | Disables the button |

#### Usage Example

```vue
<template>
  <div class="flex gap-2">
    <InkiButton variant="primary">Save Changes</InkiButton>
    <InkiButton variant="secondary">Cancel</InkiButton>
    <InkiButton variant="outline">Learn More</InkiButton>
  </div>
</template>
```

---

### InkiBox

A container component with rounded borders (already exists).

#### Usage Example

```vue
<template>
  <InkiBox>
    <div class="p-6">
      <h3>Content Title</h3>
      <p>Your content here...</p>
    </div>
  </InkiBox>
</template>
```

---

## Common Patterns

### Authentication Pages (Login/Register)

The auth pages use a consistent glass morphism design with backdrop blur:

```vue
<template>
  <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
    <!-- Background image -->
    <img
      class="absolute w-full h-full object-cover"
      src="your-background-image.jpg"
      alt="Background"
    />

    <div class="max-w-md w-full relative z-10">
      <div class="bg-white/70 border-white border backdrop-blur-md px-8 py-12 rounded-3xl">
        <!-- Logo -->
        <div class="flex justify-center mb-8">
          <LogoWide class="h-12" />
        </div>

        <!-- Title -->
        <div class="mb-8">
          <h2 class="text-center text-3xl font-black text-gray-900">
            Bejelentkezés
          </h2>
        </div>

        <!-- Form -->
        <form class="space-y-4" @submit.prevent="handleSubmit">
          <div>
            <label class="text-black text-sm mb-1 block">E-mail Cím</label>
            <InkiInput
              v-model="form.email"
              type="email"
              placeholder="pelda@email.com"
              :prefix-icon="EnvelopeIcon"
              required
              input-classes="bg-white/50 border-white"
            />
          </div>

          <div class="pt-2">
            <InkiButton variant="primary" type="submit" class="w-full">
              Bejelentkezés
            </InkiButton>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
```

### Form Layout

```vue
<template>
  <form @submit.prevent="handleSubmit" class="space-y-4">
    <div>
      <label class="text-black text-sm mb-1 block">Full Name</label>
      <InkiInput
        v-model="form.name"
        placeholder="Enter your name"
        required
        :error="errors.name"
      />
    </div>

    <div>
      <label class="text-black text-sm mb-1 block">Email</label>
      <InkiInput
        v-model="form.email"
        type="email"
        placeholder="you@example.com"
        :prefix-icon="EnvelopeIcon"
        required
        :error="errors.email"
      />
    </div>

    <div>
      <label class="text-black text-sm mb-1 block">Category</label>
      <InkiSelect
        v-model="form.category"
        :options="categories"
        required
        :error="errors.category"
      />
    </div>

    <div class="flex gap-2 justify-end">
      <InkiButton variant="secondary" @click="handleCancel">Cancel</InkiButton>
      <InkiButton variant="primary" type="submit">Submit</InkiButton>
    </div>
  </form>
</template>
```

### Badge List with Removal

```vue
<template>
  <div class="flex flex-wrap gap-2">
    <InkiBadge
      v-for="item in selectedItems"
      :key="item.value"
      :label="item.label"
      removable
      @remove="removeItem(item.value)"
    />
  </div>
</template>
```

### Icon Grid

```vue
<template>
  <div class="flex gap-2">
    <InkiNotch
      v-for="action in actions"
      :key="action.id"
      :icon="action.icon"
      variant="primary"
      clickable
      @click="handleAction(action)"
    />
  </div>
</template>
```

---

## Styling Guidelines

### Colors

- **Primary**: Black (#000000)
- **Secondary**: Gray (#6B7280)
- **Success**: Green (#10B981)
- **Warning**: Amber (#F59E0B)
- **Error**: Red (#EF4444)
- **Info**: Blue (#3B82F6)

### Border Radius

- **Inputs/Buttons**: `rounded-full`
- **Containers**: `rounded-2xl`
- **Badges**: `rounded-full`

### Spacing

- **Input padding**: `px-4 py-3`
- **Button padding**: `px-6 py-3`
- **Component gaps**: `gap-2` (0.5rem) or `gap-4` (1rem)

### Transitions

All interactive components use:
```css
transition-all duration-200
```

---

## Accessibility

All components include:

- ✅ Proper ARIA labels
- ✅ Keyboard navigation support
- ✅ Focus indicators (ring-2)
- ✅ Disabled states
- ✅ Error message associations
- ✅ Required field indicators

---

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

---

## Contributing

When creating new components:

1. Follow the existing design patterns
2. Use Tailwind CSS classes
3. Include comprehensive props documentation
4. Add usage examples
5. Ensure accessibility compliance
6. Test on multiple screen sizes
