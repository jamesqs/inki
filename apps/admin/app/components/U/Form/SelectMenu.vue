<template>
  <div :class="containerClass">
    <label v-if="showLabel && label" :for="inputId" :class="labelClass">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>

    <div ref="dropdownRef" class="relative">
      <!-- Input Field -->
      <div :class="inputWrapperClass" @mousedown.stop="toggleDropdown">
        <input
          :id="inputId"
          ref="searchInput"
          v-model="searchQuery"
          type="text"
          :placeholder="selectedLabel || placeholder"
          :disabled="disabled"
          :required="required"
          :class="inputClass"
          @focus="openDropdown"
          @input="handleInput"
          @keydown.down.prevent="navigateDown"
          @keydown.up.prevent="navigateUp"
          @keydown.enter.prevent="selectHighlighted"
          @keydown.esc="closeDropdown"
        />
        <Icon
          :name="isOpen ? 'i-lucide-chevron-up' : 'i-lucide-chevron-down'"
          class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none"
        />
      </div>
    </div>

    <!-- Dropdown (Teleported to body for proper z-index) -->
    <Teleport to="body">
      <Transition name="dropdown">
        <div
          v-if="isOpen && filteredOptions.length > 0"
          ref="dropdownMenuRef"
          :class="dropdownClass"
          :style="dropdownStyle"
          @mousedown.stop
        >
          <div
            v-for="(option, index) in filteredOptions"
            :key="getOptionValue(option)"
            :class="getOptionClass(option, index)"
            @mousedown.prevent="selectOption(option)"
            @mouseenter="highlightedIndex = index"
          >
            {{ getOptionLabel(option) }}
          </div>
        </div>
      </Transition>

      <!-- No Results -->
      <div
        v-if="isOpen && filteredOptions.length === 0 && searchQuery"
        ref="dropdownMenuRef"
        :class="dropdownClass"
        :style="dropdownStyle"
        @mousedown.stop
      >
        <div class="px-4 py-2 text-sm text-gray-500">
          {{ noResultsText }}
        </div>
      </div>
    </Teleport>

    <span v-if="error" class="text-red-500 text-sm">{{ error }}</span>
    <span v-if="hint" class="text-gray-500 text-sm">{{ hint }}</span>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, watch } from 'vue';

interface Option {
  label?: string;
  value?: string | number;
  [key: string]: unknown;
}

interface Props {
  modelValue?: string | number;
  label?: string;
  options?: (string | number | Option)[];
  placeholder?: string;
  disabled?: boolean;
  required?: boolean;
  showLabel?: boolean;
  size?: 'sm' | 'md' | 'lg';
  error?: string;
  hint?: string;
  valueKey?: string;
  labelKey?: string;
  searchable?: boolean;
  clearable?: boolean;
  noResultsText?: string;
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: undefined,
  label: undefined,
  showLabel: true,
  size: 'md',
  options: () => [],
  placeholder: undefined,
  disabled: false,
  required: false,
  error: undefined,
  hint: undefined,
  valueKey: 'value',
  labelKey: 'label',
  searchable: true,
  clearable: true,
  noResultsText: 'No results found',
});

const emit = defineEmits<{
  'update:modelValue': [value: string | number];
}>();

const dropdownRef = ref(null);
const dropdownMenuRef = ref(null);
const searchInput = ref(null);
const isOpen = ref(false);
const searchQuery = ref('');
const highlightedIndex = ref(0);

const inputId = computed(() => `selectmenu-${Math.random().toString(36).slice(2, 11)}`);

const containerClass = computed(() => 'flex flex-col gap-1');

const labelClass = computed(() => 'font-medium text-black dark:text-white');

const inputWrapperClass = computed(() => 'relative cursor-pointer');

const inputClass = computed(() => {
  const base =
    'border rounded-full bg-white dark:bg-gray-700 px-3 py-2 pr-10 w-full text-black dark:text-white cursor-pointer placeholder:text-gray-400';
  const sizes = {
    sm: 'text-sm',
    md: 'text-base',
    lg: 'text-lg',
  };
  const state = props.error ? 'border-red-500' : 'border-gray-300 dark:border-gray-600';
  const disabled = props.disabled ? 'bg-gray-100 dark:bg-gray-800 cursor-not-allowed' : '';

  return `${base} ${sizes[props.size]} ${state} ${disabled}`;
});

const dropdownClass = computed(() => {
  return 'fixed z-[9999] bg-white/40 dark:bg-gray-800/80 border border-gray-300 dark:border-gray-600 rounded-2xl shadow-lg max-h-60 overflow-y-auto backdrop-blur-md text-black dark:text-white';
});

const dropdownStyle = computed(() => {
  if (!dropdownRef.value) return {};

  const rect = (dropdownRef.value as HTMLElement).getBoundingClientRect();
  const dropdownMaxHeight = 240; // max-h-60 = 15rem = 240px
  const spaceBelow = window.innerHeight - rect.bottom - 8;
  const spaceAbove = rect.top - 8;
  const openUpward = spaceBelow < dropdownMaxHeight && spaceAbove > spaceBelow;

  if (openUpward) {
    return {
      bottom: `${window.innerHeight - rect.top + 4}px`,
      left: `${rect.left}px`,
      width: `${rect.width}px`,
    };
  }

  return {
    top: `${rect.bottom + 4}px`,
    left: `${rect.left}px`,
    width: `${rect.width}px`,
  };
});

const getOptionValue = (option: string | number | Option): string | number => {
  if (typeof option === 'object') {
    return option[props.valueKey] ?? option.value ?? '';
  }
  return option;
};

const getOptionLabel = (option: string | number | Option): string => {
  if (typeof option === 'object') {
    return option[props.labelKey] ?? option.label ?? String(option.value ?? '');
  }
  return String(option);
};

const selectedLabel = computed(() => {
  if (!props.modelValue) return '';
  const selected = props.options.find((opt) => getOptionValue(opt) === props.modelValue);
  return selected ? getOptionLabel(selected) : '';
});

const filteredOptions = computed(() => {
  if (!searchQuery.value || !props.searchable) {
    return props.options;
  }

  const query = searchQuery.value.toLowerCase();
  return props.options.filter((option) => {
    const label = getOptionLabel(option).toLowerCase();
    return label.includes(query);
  });
});

const getOptionClass = (option: string | number | Option, index: number) => {
  const base = 'px-4 py-2 cursor-pointer transition-colors rounded-full m-1';
  const isSelected = getOptionValue(option) === props.modelValue;
  const isHighlighted = index === highlightedIndex.value;

  let classes = base;
  if (isSelected) {
    classes += ' bg-blue-100 text-blue-700 font-medium';
  } else if (isHighlighted) {
    classes += ' bg-blue-500/80 backdrop-blur-md rounded-full';
  } else {
    classes += ' hover:bg-gray-50';
  }

  return classes;
};

const openDropdown = () => {
  if (!props.disabled && !isOpen.value) {
    isOpen.value = true;
    highlightedIndex.value = 0;
  }
};

const closeDropdown = () => {
  isOpen.value = false;
  searchQuery.value = '';
  highlightedIndex.value = 0;
  // Blur the search input so the cursor stops blinking after selection
  if (searchInput.value) {
    (searchInput.value as HTMLInputElement).blur();
  }
};

const toggleDropdown = (event: Event) => {
  event.stopPropagation();
  if (isOpen.value) {
    closeDropdown();
  } else {
    openDropdown();
  }
};

const selectOption = (option: string | number | Option) => {
  const value = getOptionValue(option);
  emit('update:modelValue', value);
  closeDropdown();
};

const selectHighlighted = () => {
  if (filteredOptions.value.length > 0 && highlightedIndex.value >= 0) {
    selectOption(filteredOptions.value[highlightedIndex.value]);
  }
};

const navigateDown = () => {
  if (highlightedIndex.value < filteredOptions.value.length - 1) {
    highlightedIndex.value++;
  }
};

const navigateUp = () => {
  if (highlightedIndex.value > 0) {
    highlightedIndex.value--;
  }
};

const handleInput = () => {
  if (!isOpen.value) {
    openDropdown();
  }
  highlightedIndex.value = 0;
};

// Close dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
  if (!isOpen.value) return;

  const target = event.target as Node;
  const isClickInsideInput = dropdownRef.value && (dropdownRef.value as HTMLElement).contains(target);
  const isClickInsideDropdown = dropdownMenuRef.value && (dropdownMenuRef.value as HTMLElement).contains(target);

  if (!isClickInsideInput && !isClickInsideDropdown) {
    closeDropdown();
  }
};

// Watch for model value changes to update display
watch(
  () => props.modelValue,
  () => {
    searchQuery.value = '';
  },
);

onMounted(() => {
  // Use mousedown instead of click to detect outside clicks before the toggle handler fires
  document.addEventListener('mousedown', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('mousedown', handleClickOutside);
});
</script>

<style scoped>
.dropdown-enter-active,
.dropdown-leave-active {
  transition:
    opacity 0.15s ease,
    transform 0.15s ease;
}

.dropdown-enter-from,
.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>
