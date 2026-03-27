# Modal Component Documentation

A flexible and customizable modal/dialog component for overlaying content on top of the main page.

---

## UModal

Full-featured modal component with header, body, and footer sections, backdrop, transitions, and keyboard support.

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `modelValue` | Boolean | `false` | Controls modal visibility (use with v-model) |
| `title` | String | - | Modal title (shown in header) |
| `size` | 'sm' \| 'md' \| 'lg' \| 'xl' \| 'full' | `'md'` | Modal size |
| `closable` | Boolean | `true` | Show close button and allow ESC to close |
| `closeOnBackdrop` | Boolean | `true` | Close modal when clicking backdrop |
| `showHeader` | Boolean | `true` | Show header section |
| `showFooter` | Boolean | `false` | Show footer section |
| `showCancelButton` | Boolean | `false` | Show cancel button in footer |
| `showConfirmButton` | Boolean | `false` | Show confirm button in footer |
| `cancelText` | String | `'Cancel'` | Cancel button text |
| `confirmText` | String | `'Confirm'` | Confirm button text |
| `loading` | Boolean | `false` | Loading state for confirm button |
| `bodyClass` | String | - | Additional classes for body section |
| `footerClass` | String | - | Additional classes for footer section |
| `backdropClass` | String | - | Additional classes for backdrop |

### Events

| Event | Payload | Description |
|-------|---------|-------------|
| `update:modelValue` | value: boolean | Emitted when modal visibility changes |
| `close` | - | Emitted when modal is closed |
| `cancel` | - | Emitted when cancel button is clicked |
| `confirm` | - | Emitted when confirm button is clicked |

### Slots

| Slot | Description |
|------|-------------|
| default | Modal body content |
| `header` | Custom header content (replaces title) |
| `footer` | Custom footer content (replaces buttons) |

### Features

- **Backdrop overlay** with blur effect
- **Smooth animations** for enter/leave transitions
- **ESC key** to close (when closable)
- **Body scroll prevention** when modal is open
- **Focus trap** behavior
- **Teleported to body** for proper z-index stacking
- **Responsive sizing** options

---

## Usage Examples

### Basic Modal

```vue
<template>
  <div>
    <UButton @click="showModal = true">Open Modal</UButton>

    <UModal v-model="showModal" title="Basic Modal">
      <p>This is a basic modal with title and content.</p>
    </UModal>
  </div>
</template>

<script setup>
const showModal = ref(false)
</script>
```

### Modal with Custom Header and Footer

```vue
<template>
  <UModal v-model="showModal">
    <template #header>
      <div class="flex items-center space-x-3">
        <Icon name="i-lucide-info" class="w-5 h-5 text-blue-500" />
        <h2 class="text-xl font-semibold">Custom Header</h2>
      </div>
    </template>

    <p>Modal content goes here.</p>

    <template #footer>
      <div class="flex justify-between w-full">
        <UButton variant="ghost" @click="showModal = false">
          Later
        </UButton>
        <div class="flex gap-2">
          <UButton variant="outline" @click="showModal = false">
            Cancel
          </UButton>
          <UButton variant="primary" @click="handleSave">
            Save
          </UButton>
        </div>
      </div>
    </template>
  </UModal>
</template>

<script setup>
const showModal = ref(false)

const handleSave = () => {
  console.log('Save clicked')
  showModal.value = false
}
</script>
```

### Confirmation Dialog

```vue
<template>
  <UModal
    v-model="showConfirm"
    title="Confirm Action"
    size="sm"
    show-footer
    show-cancel-button
    show-confirm-button
    confirm-text="Delete"
    cancel-text="Cancel"
    :loading="isDeleting"
    @confirm="handleDelete"
    @cancel="showConfirm = false"
  >
    <p>Are you sure you want to delete this item? This action cannot be undone.</p>
  </UModal>
</template>

<script setup>
const showConfirm = ref(false)
const isDeleting = ref(false)

const handleDelete = async () => {
  isDeleting.value = true
  try {
    await deleteItem()
    showConfirm.value = false
  } finally {
    isDeleting.value = false
  }
}
</script>
```

### Form Modal

```vue
<template>
  <UModal
    v-model="showFormModal"
    title="Create New User"
    size="md"
  >
    <form @submit.prevent="handleSubmit" class="space-y-4">
      <UFormText
        v-model="form.name"
        label="Name"
        placeholder="Enter name"
        required
      />

      <UFormText
        v-model="form.email"
        type="email"
        label="Email"
        placeholder="Enter email"
        required
      />

      <UFormSelect
        v-model="form.role"
        label="Role"
        :options="roles"
        required
      />

      <div class="flex justify-end gap-3 pt-4">
        <UButton
          variant="outline"
          @click="showFormModal = false"
        >
          Cancel
        </UButton>
        <UButton
          type="submit"
          variant="primary"
          :loading="isSubmitting"
        >
          Create User
        </UButton>
      </div>
    </form>
  </UModal>
</template>

<script setup>
const showFormModal = ref(false)
const isSubmitting = ref(false)

const form = reactive({
  name: '',
  email: '',
  role: ''
})

const roles = ['Admin', 'User', 'Guest']

const handleSubmit = async () => {
  isSubmitting.value = true
  try {
    await createUser(form)
    showFormModal.value = false
  } finally {
    isSubmitting.value = false
  }
}
</script>
```

### Different Sizes

```vue
<template>
  <div class="flex gap-2">
    <UButton @click="showSmall = true">Small</UButton>
    <UButton @click="showMedium = true">Medium</UButton>
    <UButton @click="showLarge = true">Large</UButton>
    <UButton @click="showXLarge = true">XLarge</UButton>
    <UButton @click="showFull = true">Full</UButton>
  </div>

  <!-- Small Modal -->
  <UModal v-model="showSmall" title="Small Modal" size="sm">
    <p>This is a small modal (max-w-md)</p>
  </UModal>

  <!-- Medium Modal (Default) -->
  <UModal v-model="showMedium" title="Medium Modal" size="md">
    <p>This is a medium modal (max-w-lg)</p>
  </UModal>

  <!-- Large Modal -->
  <UModal v-model="showLarge" title="Large Modal" size="lg">
    <p>This is a large modal (max-w-2xl)</p>
  </UModal>

  <!-- Extra Large Modal -->
  <UModal v-model="showXLarge" title="XLarge Modal" size="xl">
    <p>This is an extra large modal (max-w-4xl)</p>
  </UModal>

  <!-- Full Screen Modal -->
  <UModal v-model="showFull" title="Full Screen Modal" size="full">
    <p>This is a full screen modal (95vw x 95vh)</p>
  </UModal>
</template>

<script setup>
const showSmall = ref(false)
const showMedium = ref(false)
const showLarge = ref(false)
const showXLarge = ref(false)
const showFull = ref(false)
</script>
```

### Non-Closable Modal

```vue
<template>
  <UModal
    v-model="showModal"
    title="Processing..."
    :closable="false"
    :close-on-backdrop="false"
  >
    <div class="flex items-center space-x-3">
      <div class="animate-spin w-6 h-6 border-2 border-blue-500 border-t-transparent rounded-full"></div>
      <p>Please wait while we process your request...</p>
    </div>
  </UModal>
</template>
```

### Modal with Scrollable Content

```vue
<template>
  <UModal
    v-model="showModal"
    title="Terms and Conditions"
    size="lg"
    show-footer
    show-cancel-button
    show-confirm-button
    cancel-text="Decline"
    confirm-text="Accept"
    @confirm="handleAccept"
  >
    <div class="space-y-4 max-h-96 overflow-y-auto">
      <h3 class="font-semibold">1. Introduction</h3>
      <p>Lorem ipsum dolor sit amet...</p>

      <h3 class="font-semibold">2. Terms of Service</h3>
      <p>Lorem ipsum dolor sit amet...</p>

      <!-- More sections -->
    </div>
  </UModal>
</template>
```

### Alert/Notification Modal

```vue
<template>
  <UModal
    v-model="showAlert"
    size="sm"
    show-footer
    show-confirm-button
    confirm-text="Got it"
    @confirm="showAlert = false"
  >
    <template #header>
      <div class="flex items-center space-x-3">
        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
          <Icon name="i-lucide-check" class="w-6 h-6 text-green-600" />
        </div>
        <div>
          <h2 class="text-lg font-semibold">Success!</h2>
          <p class="text-sm text-gray-500">Your changes have been saved</p>
        </div>
      </div>
    </template>

    <p>Your profile has been updated successfully.</p>
  </UModal>
</template>
```

### Nested Component Modal (like County Create)

```vue
<template>
  <UModal
    v-model="showModal"
    title="Create New County"
    size="md"
    @close="handleClose"
  >
    <CountiesNew
      @county-created="handleCountyCreated"
      @cancel="handleCancel"
    />
  </UModal>
</template>

<script setup>
const showModal = ref(false)

const handleCountyCreated = () => {
  showModal.value = false
  // Refresh data
}

const handleCancel = () => {
  showModal.value = false
}

const handleClose = () => {
  // Additional cleanup if needed
}
</script>
```

---

## Size Reference

| Size | Max Width | Use Case |
|------|-----------|----------|
| `sm` | 448px (28rem) | Alerts, simple confirmations |
| `md` | 512px (32rem) | Standard forms, content modals |
| `lg` | 672px (42rem) | Complex forms, detailed content |
| `xl` | 896px (56rem) | Large forms, data tables |
| `full` | 95vw x 95vh | Full-screen experiences |

---

## Styling Notes

The modal component uses:
- Tailwind CSS for styling
- Backdrop blur effect for modern look
- Smooth transitions for enter/leave animations
- Responsive max-height with scrollable body
- Clean border separation between sections

Customize by:
1. Using `bodyClass`, `footerClass`, `backdropClass` props
2. Adding custom classes to slotted content
3. Modifying the component styles directly
4. Creating wrapper components with preset styles

---

## Accessibility

The modal includes:
- `role="dialog"` for screen readers
- `aria-modal="true"` attribute
- ESC key to close (when closable)
- Focus management (auto-focus on open)
- Body scroll lock when open

Consider adding:
- `aria-labelledby` pointing to title
- `aria-describedby` pointing to description
- Focus trap to prevent tabbing outside modal
- Announcement of modal open/close to screen readers

---

## Best Practices

1. **Always use v-model**: Bind the modal's visibility to a reactive variable
2. **Provide a title**: Either via prop or header slot for context
3. **Handle close events**: Clean up form data or state when modal closes
4. **Use appropriate size**: Don't make modals too large or too small
5. **Loading states**: Show loading spinner for async operations
6. **Validation**: Validate forms before closing modal
7. **Escape routes**: Always provide a way to close (unless intentionally locked)
8. **Mobile friendly**: Test modals on smaller screens

---

## Common Patterns

### Confirmation Dialog Pattern

```vue
const showDeleteConfirm = async (item) => {
  // Show modal with item details
  // Wait for user confirmation
  // Perform action
  // Close modal
}
```

### Form Submission Pattern

```vue
const handleFormSubmit = async () => {
  isSubmitting.value = true
  try {
    await submitData()
    showModal.value = false
  } catch (error) {
    // Show error, keep modal open
  } finally {
    isSubmitting.value = false
  }
}
```

### Multi-Step Modal Pattern

```vue
const currentStep = ref(1)
const totalSteps = 3

const nextStep = () => {
  if (currentStep.value < totalSteps) {
    currentStep.value++
  } else {
    handleSubmit()
  }
}
```
