<template>
  <div ref="containerRef" class="relative">
    <!-- Input wrapper with pills -->
    <div
      class="min-h-[42px] flex flex-wrap gap-1.5 px-3 py-2 rounded-lg border bg-white dark:bg-gray-900 cursor-text transition-colors"
      :class="isOpen ? 'border-purple-500 ring-2 ring-purple-500/20' : 'border-gray-300 dark:border-gray-600'"
      @click="focusInput"
    >
      <!-- Selected pills -->
      <span
        v-for="val in modelValue ?? []"
        :key="val"
        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-purple-100 dark:bg-purple-900/40 text-purple-800 dark:text-purple-200 text-xs font-medium"
      >
        {{ getLabelForValue(val) }}
        <button
          type="button"
          class="hover:text-purple-600 dark:hover:text-purple-300 leading-none"
          @click.stop="remove(val)"
        >
          <Icon name="i-lucide-x" class="w-3 h-3" />
        </button>
      </span>

      <!-- Search input -->
      <input
        ref="inputRef"
        v-model="searchQuery"
        type="text"
        :placeholder="(modelValue?.length ?? 0) === 0 ? placeholder : ''"
        class="flex-1 min-w-[100px] bg-transparent text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 outline-none"
        @focus="openDropdown"
        @keydown.backspace="handleBackspace"
        @keydown.esc="closeDropdown"
        @keydown.down.prevent="navigateDown"
        @keydown.up.prevent="navigateUp"
        @keydown.enter.prevent="selectHighlighted"
      />
    </div>

    <!-- Dropdown -->
    <Teleport to="body">
      <Transition name="dropdown">
        <div
          v-if="isOpen"
          ref="dropdownRef"
          class="fixed z-[9999] bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-xl max-h-48 overflow-y-auto"
          :style="dropdownStyle"
          @mousedown.prevent
        >
          <div v-if="filteredOptions.length === 0" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
            Nincs találat
          </div>
          <div
            v-for="(option, index) in filteredOptions"
            :key="option.value"
            class="px-3 py-2 text-sm cursor-pointer text-gray-900 dark:text-white transition-colors"
            :class="
              index === highlightedIndex
                ? 'bg-purple-100 dark:bg-purple-900/40'
                : 'hover:bg-gray-50 dark:hover:bg-gray-700/50'
            "
            @mousedown.prevent="add(option.value)"
            @mouseenter="highlightedIndex = index"
          >
            {{ option.label }}
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
interface Option {
  label: string;
  value: number;
}

const props = withDefaults(
  defineProps<{
    modelValue: number[];
    options: Option[];
    placeholder?: string;
  }>(),
  {
    placeholder: 'Keresés...',
  },
);

const emit = defineEmits<{
  'update:modelValue': [value: number[]];
}>();

const containerRef = ref<HTMLElement | null>(null);
const dropdownRef = ref<HTMLElement | null>(null);
const inputRef = ref<HTMLInputElement | null>(null);
const isOpen = ref(false);
const searchQuery = ref('');
const highlightedIndex = ref(0);

const getLabelForValue = (val: number) => {
  return props.options.find((o) => o.value === val)?.label ?? String(val);
};

const filteredOptions = computed(() => {
  const selected = props.modelValue ?? [];
  const unselected = props.options.filter((o) => !selected.includes(o.value));
  if (!searchQuery.value) return unselected;
  const q = searchQuery.value.toLowerCase();
  return unselected.filter((o) => o.label.toLowerCase().includes(q));
});

const dropdownStyle = computed(() => {
  if (!containerRef.value) return {};
  const rect = containerRef.value.getBoundingClientRect();
  const spaceBelow = window.innerHeight - rect.bottom - 8;
  const spaceAbove = rect.top - 8;
  const dropdownMaxH = 192;
  const openUpward = spaceBelow < dropdownMaxH && spaceAbove > spaceBelow;

  return openUpward
    ? { bottom: `${window.innerHeight - rect.top + 4}px`, left: `${rect.left}px`, width: `${rect.width}px` }
    : { top: `${rect.bottom + 4}px`, left: `${rect.left}px`, width: `${rect.width}px` };
});

const focusInput = () => {
  inputRef.value?.focus();
};

const openDropdown = () => {
  isOpen.value = true;
  highlightedIndex.value = 0;
};

const closeDropdown = () => {
  isOpen.value = false;
  searchQuery.value = '';
  highlightedIndex.value = 0;
};

const add = (val: number) => {
  if (!props.modelValue.includes(val)) {
    emit('update:modelValue', [...props.modelValue, val]);
  }
  searchQuery.value = '';
  highlightedIndex.value = 0;
  inputRef.value?.focus();
};

const remove = (val: number) => {
  emit(
    'update:modelValue',
    props.modelValue.filter((v) => v !== val),
  );
};

const handleBackspace = () => {
  const selected = props.modelValue ?? [];
  if (!searchQuery.value && selected.length > 0) {
    remove(selected[selected.length - 1]);
  }
};

const navigateDown = () => {
  if (highlightedIndex.value < filteredOptions.value.length - 1) highlightedIndex.value++;
};

const navigateUp = () => {
  if (highlightedIndex.value > 0) highlightedIndex.value--;
};

const selectHighlighted = () => {
  const opt = filteredOptions.value[highlightedIndex.value];
  if (opt) add(opt.value);
};

const handleClickOutside = (e: MouseEvent) => {
  if (!isOpen.value) return;
  const target = e.target as Node;
  const insideContainer = containerRef.value?.contains(target);
  const insideDropdown = dropdownRef.value?.contains(target);
  if (!insideContainer && !insideDropdown) closeDropdown();
};

onMounted(() => document.addEventListener('mousedown', handleClickOutside));
onUnmounted(() => document.removeEventListener('mousedown', handleClickOutside));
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
