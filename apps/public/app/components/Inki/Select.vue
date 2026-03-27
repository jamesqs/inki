<template>
  <div ref="selectContainer" class="w-full">
    <label v-if="label" :for="selectId" class="block text-sm font-medium text-gray-700 mb-1">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>

    <div class="relative">
      <button
        :id="selectId"
        ref="buttonRef"
        type="button"
        :disabled="disabled"
        :class="[
          'block w-full rounded-xl border px-4 py-3 text-sm transition-all duration-200 text-left',
          'focus:outline-none focus:ring-2 focus:ring-offset-2',
          customClasses,
          disabled ? 'bg-gray-100 cursor-not-allowed text-gray-500' : 'bg-white cursor-pointer hover:bg-gray-50',
          error ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500',
          prefixIcon ? 'pl-13' : '',
          clearable && selectedOption ? 'pr-16' : '',
        ]"
        @click="toggleDropdown"
      >
        <!-- Prefix Icon -->
        <div
          v-if="prefixIcon"
          class="absolute left-1 top-1/2 -translate-y-1/2 pointer-events-none bg-secondary rounded-full border border-white p-2"
        >
          <component :is="prefixIcon" class="w-6 h-6 text-white" />
        </div>

        <span :class="selectedOption ? 'text-black' : 'text-gray-400'">
          {{ selectedOption ? selectedOption.label : placeholder }}
        </span>

        <!-- Clear Button -->
        <span
          v-if="clearable && selectedOption && !disabled"
          class="absolute right-10 top-1/2 -translate-y-1/2 p-1 hover:bg-gray-200 rounded-full transition-colors cursor-pointer"
          title="Törlés"
          @click.stop="clearSelection"
        >
          <svg class="w-4 h-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </span>

        <!-- Dropdown Arrow -->
        <span class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
          <LogoArrow class="w-2 rotate-270" />
        </span>
      </button>

      <!-- Dropdown using Teleport to body -->
      <Teleport to="body">
        <Transition
          enter-active-class="transition ease-out duration-100"
          enter-from-class="transform opacity-0 scale-95"
          enter-to-class="transform opacity-100 scale-100"
          leave-active-class="transition ease-in duration-75"
          leave-from-class="transform opacity-100 scale-100"
          leave-to-class="transform opacity-0 scale-95"
        >
          <div
            v-show="isOpen"
            ref="dropdownRef"
            :style="dropdownStyle"
            class="fixed z-[9999] bg-white border border-gray-200 rounded-2xl shadow-lg max-h-60 overflow-auto"
          >
            <div
              v-for="option in options || []"
              :key="option.value"
              :class="[
                'px-4 py-3 text-sm cursor-pointer transition-colors',
                option.value === modelValue ? 'bg-gray-100 font-medium' : 'hover:bg-gray-50',
              ]"
              @click="selectOption(option)"
            >
              {{ option.label }}
            </div>
            <div v-if="!options || options.length === 0" class="px-4 py-3 text-sm text-gray-500 text-center">
              No options available
            </div>
          </div>
        </Transition>
      </Teleport>
    </div>

    <!-- Error Message -->
    <p v-if="error" class="mt-1 text-sm text-red-500">{{ error }}</p>

    <!-- Helper Text -->
    <p v-else-if="helperText" class="mt-1 text-sm text-gray-500">{{ helperText }}</p>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, getCurrentInstance, nextTick } from 'vue'

const props = defineProps({
  modelValue: {
    type: [String, Number],
    default: null,
  },
  options: {
    type: Array,
    default: () => [],
    validator: (value) => {
      if (!value || !Array.isArray(value)) return true
      return value.every((option) => typeof option === 'object' && 'value' in option && 'label' in option)
    },
  },
  label: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: 'Válassz egy lehetőséget',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  required: {
    type: Boolean,
    default: false,
  },
  error: {
    type: String,
    default: '',
  },
  helperText: {
    type: String,
    default: '',
  },
  prefixIcon: {
    type: [Object, Function],
    default: null,
  },
  customClasses: {
    type: String,
    default: '',
  },
  clearable: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['update:modelValue', 'change'])

const isOpen = ref(false)
const selectContainer = ref(null)
const buttonRef = ref(null)
const dropdownRef = ref(null)
const dropdownStyle = ref({})

// Generate unique select ID to avoid conflicts
const instance = getCurrentInstance()
const selectId = `select-${instance?.uid || Math.random().toString(36).substr(2, 9)}`

const selectedOption = computed(() => {
  if (!props.options || !Array.isArray(props.options)) return null
  return props.options.find((option) => option.value === props.modelValue)
})

// Calculate dropdown position
const updateDropdownPosition = () => {
  if (!buttonRef.value) return

  const rect = buttonRef.value.getBoundingClientRect()
  const viewportHeight = window.innerHeight
  const spaceBelow = viewportHeight - rect.bottom
  const spaceAbove = rect.top
  const dropdownHeight = 240 // max-h-60 = 15rem = 240px

  // Determine if dropdown should open upward or downward
  const openUpward = spaceBelow < dropdownHeight && spaceAbove > spaceBelow

  dropdownStyle.value = {
    position: 'fixed',
    left: `${rect.left}px`,
    width: `${rect.width}px`,
    ...(openUpward ? { bottom: `${viewportHeight - rect.top + 8}px` } : { top: `${rect.bottom + 8}px` }),
  }
}

// Global registry to close other selects
const closeAllOtherSelects = () => {
  window.dispatchEvent(new CustomEvent('inki-select-close', { detail: selectId }))
}

const handleGlobalClose = (event) => {
  if (event.detail !== selectId) {
    isOpen.value = false
  }
}

const toggleDropdown = () => {
  if (!props.disabled) {
    if (!isOpen.value) {
      // Close all other selects first
      closeAllOtherSelects()
      // Update position before opening
      nextTick(() => {
        updateDropdownPosition()
        isOpen.value = true
      })
    } else {
      isOpen.value = false
    }
  }
}

const selectOption = (option) => {
  emit('update:modelValue', option.value)
  emit('change', option)
  isOpen.value = false
}

const clearSelection = () => {
  emit('update:modelValue', null)
  emit('change', null)
  isOpen.value = false
}

// Close on click outside - use mousedown for better responsiveness
const handleClickOutside = (event) => {
  // Check if click is outside both the button and the dropdown
  const clickedButton = buttonRef.value?.contains(event.target)
  const clickedDropdown = dropdownRef.value?.contains(event.target)

  if (!clickedButton && !clickedDropdown) {
    isOpen.value = false
  }
}

// Close on escape key
const handleEscape = (event) => {
  if (event.key === 'Escape' && isOpen.value) {
    isOpen.value = false
  }
}

// Update position on scroll/resize when open
const handleScrollResize = () => {
  if (isOpen.value) {
    updateDropdownPosition()
  }
}

onMounted(() => {
  // Use mousedown instead of click for better handling with dialogs
  document.addEventListener('mousedown', handleClickOutside, true)
  document.addEventListener('keydown', handleEscape)
  window.addEventListener('inki-select-close', handleGlobalClose)
  window.addEventListener('scroll', handleScrollResize, true)
  window.addEventListener('resize', handleScrollResize)
})

onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleClickOutside, true)
  document.removeEventListener('keydown', handleEscape)
  window.removeEventListener('inki-select-close', handleGlobalClose)
  window.removeEventListener('scroll', handleScrollResize, true)
  window.removeEventListener('resize', handleScrollResize)
})
</script>
