<template>
  <div class="inline-flex rounded-full p-1 bg-gray-100">
    <!-- Visible buttons -->
    <button
      v-for="option in visibleOptions"
      :key="option.value"
      :class="[
        'px-6 py-2 rounded-full font-medium transition-all duration-200',
        modelValue === option.value ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
      ]"
      type="button"
      @click="handleSelect(option.value)"
    >
      {{ option.label }}
    </button>

    <!-- Overflow dropdown -->
    <Menu v-if="overflowOptions.length > 0" as="div" class="relative">
      <MenuButton
        :class="[
          'px-6 py-2 rounded-full font-medium transition-all duration-200 flex items-center gap-2',
          isSelectedInOverflow ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
        ]"
        type="button"
      >
        <span>{{ isSelectedInOverflow ? selectedOverflowLabel : 'Egyéb' }}</span>
        <LogoArrow class="w-3 rotate-90" />
      </MenuButton>

      <transition
        enter-active-class="transition duration-100 ease-out"
        enter-from-class="transform scale-95 opacity-0"
        enter-to-class="transform scale-100 opacity-100"
        leave-active-class="transition duration-75 ease-in"
        leave-from-class="transform scale-100 opacity-100"
        leave-to-class="transform scale-95 opacity-0"
      >
        <MenuItems
          class="absolute right-0 mt-2 w-56 origin-top-right rounded-2xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-10 py-1"
        >
          <MenuItem v-for="option in overflowOptions" :key="option.value" v-slot="{ active }">
            <button
              :class="[
                'w-full text-left px-4 py-2 text-sm transition-colors',
                active ? 'bg-gray-100' : '',
                modelValue === option.value ? 'bg-primary/10 text-primary font-medium' : 'text-gray-900',
              ]"
              type="button"
              @click="handleSelect(option.value)"
            >
              {{ option.label }}
            </button>
          </MenuItem>
        </MenuItems>
      </transition>
    </Menu>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Menu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue'

interface Option {
  label: string
  value: string | number
}

interface Props {
  modelValue: string | number
  options: Option[]
  maxVisibleItems?: number
}

const props = withDefaults(defineProps<Props>(), {
  maxVisibleItems: 10,
})

const emit = defineEmits<{
  'update:modelValue': [value: string | number]
}>()

// Split options into visible and overflow
const visibleOptions = computed(() => {
  // Handle null/undefined options
  if (!props.options || !Array.isArray(props.options)) {
    return []
  }

  // If selected item is in overflow, replace last visible with selected
  if (props.options.length <= props.maxVisibleItems) {
    return props.options
  }

  const selectedIndex = props.options.findIndex((opt) => opt.value === props.modelValue)

  if (selectedIndex >= props.maxVisibleItems) {
    // Selected is in overflow, show it in visible options
    const visible = props.options.slice(0, props.maxVisibleItems - 1)
    const selected = props.options[selectedIndex]
    // Only spread if selected exists
    if (selected) {
      return [...visible, selected]
    }
    return visible
  }

  return props.options.slice(0, props.maxVisibleItems)
})

const overflowOptions = computed(() => {
  // Handle null/undefined options
  if (!props.options || !Array.isArray(props.options)) {
    return []
  }

  if (props.options.length <= props.maxVisibleItems) {
    return []
  }

  const selectedIndex = props.options.findIndex((opt) => opt.value === props.modelValue)

  if (selectedIndex >= props.maxVisibleItems) {
    // Exclude the selected item from overflow since it's shown in visible
    return props.options.slice(props.maxVisibleItems).filter((opt) => opt.value !== props.modelValue)
  }

  return props.options.slice(props.maxVisibleItems)
})

const isSelectedInOverflow = computed(() => {
  if (!props.options || !Array.isArray(props.options)) {
    return false
  }
  return (
    overflowOptions.value.some((opt) => opt.value === props.modelValue) ||
    props.options.findIndex((opt) => opt.value === props.modelValue) >= props.maxVisibleItems
  )
})

const selectedOverflowLabel = computed(() => {
  if (!props.options || !Array.isArray(props.options)) {
    return 'Egyéb'
  }
  const selected = props.options.find((opt) => opt.value === props.modelValue)
  return selected?.label || 'Egyéb'
})

const handleSelect = (value: string | number) => {
  emit('update:modelValue', value)
}
</script>
