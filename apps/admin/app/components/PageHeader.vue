<template>
  <div class="mb-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center space-x-4">
        <!-- Back button -->
        <button
          v-if="showBackButton"
          class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors"
          title="Go back"
          @click="goBack"
        >
          <Icon name="i-lucide-arrow-left" class="w-5 h-5 text-slate-600 dark:text-slate-400" />
        </button>

        <div>
          <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ title }}</h1>
          <p v-if="description" class="text-slate-600 dark:text-slate-400 mt-1">{{ description }}</p>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center space-x-3">
        <slot name="actions"></slot>

        <!-- Primary Action Button -->
        <button
          v-if="primaryAction"
          class="bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium px-4 py-2 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all duration-200 flex items-center space-x-2"
          @click="$emit('primary-action')"
        >
          <Icon v-if="primaryAction.icon" :name="primaryAction.icon" class="w-4 h-4" />
          <span>{{ primaryAction.label }}</span>
        </button>
      </div>
    </div>

    <!-- Filters/Search Bar -->
    <div
      v-if="showSearch || $slots.filters"
      class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700/60 p-4 mb-6"
    >
      <div class="flex items-center justify-between space-x-4">
        <!-- Search -->
        <div v-if="showSearch" class="flex-1 max-w-md">
          <div class="relative">
            <Icon
              name="i-lucide-search"
              class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3 top-1/2 transform -translate-y-1/2"
            />
            <input
              :value="searchValue"
              :placeholder="searchPlaceholder"
              class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:focus:border-blue-400 transition-colors"
              @input="$emit('update:searchValue', $event.target.value)"
            />
          </div>
        </div>

        <!-- Custom Filters -->
        <div v-if="$slots.filters" class="flex items-center space-x-3">
          <slot name="filters"></slot>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
interface PrimaryAction {
  label: string;
  icon?: string;
}

interface Props {
  title: string;
  description?: string;
  primaryAction?: PrimaryAction;
  showSearch?: boolean;
  searchValue?: string;
  searchPlaceholder?: string;
  showBackButton?: boolean;
  backUrl?: string;
}

const props = defineProps<Props>();
defineEmits<{
  'primary-action': [];
  'update:searchValue': [value: string];
}>();

const router = useRouter();

const goBack = () => {
  if (props.backUrl) {
    router.push(props.backUrl);
  } else {
    router.back();
  }
};
</script>
