<template>
  <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <!-- Breadcrumb -->
      <nav v-if="breadcrumbs && breadcrumbs.length" class="mb-2 flex items-center gap-2 text-sm">
        <a href="/" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
            />
          </svg>
        </a>
        <template v-for="(crumb, index) in breadcrumbs" :key="crumb.to || index">
          <span class="text-gray-400">/</span>
          <a
            v-if="crumb.to"
            :href="crumb.to"
            class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
            @click.prevent="$emit('navigate', crumb.to)"
          >
            {{ crumb.label }}
          </a>
          <span v-else class="text-gray-700 dark:text-gray-200">{{ crumb.label }}</span>
        </template>
      </nav>

      <!-- Title -->
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white sm:text-3xl">{{ title }}</h1>
      <p v-if="subtitle" class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ subtitle }}</p>
    </div>

    <!-- Actions -->
    <div v-if="$slots.actions" class="flex flex-wrap gap-2">
      <slot name="actions" />
    </div>
  </div>
</template>

<script setup lang="ts">
interface Breadcrumb {
  label: string
  to?: string
}

withDefaults(
  defineProps<{
    title: string
    subtitle?: string
    breadcrumbs?: Breadcrumb[]
  }>(),
  {
    subtitle: undefined,
    breadcrumbs: () => [],
  },
)

defineEmits(['navigate'])
</script>
