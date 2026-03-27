<template>
  <div class="border-b border-gray-200 dark:border-gray-700">
    <nav class="-mb-px flex space-x-8 overflow-x-auto" aria-label="Tabs">
      <NuxtLink
        v-for="tab in tabs"
        :key="tab.to"
        :to="tab.to"
        :class="[
          'whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium transition-colors',
          isActive(tab.to)
            ? 'border-blue-500 text-blue-600 dark:border-blue-400 dark:text-blue-400'
            : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
        ]"
      >
        <span v-if="tab.icon" class="mr-2">
          <component :is="tab.icon" class="h-5 w-5 inline" />
        </span>
        {{ tab.label }}
        <span
          v-if="tab.count !== undefined"
          :class="[
            'ml-2 rounded-full px-2 py-0.5 text-xs font-medium',
            isActive(tab.to)
              ? 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400'
              : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
          ]"
        >
          {{ tab.count }}
        </span>
      </NuxtLink>
    </nav>
  </div>
</template>

<script setup lang="ts">
interface NavTab {
  to: string;
  label: string;
  icon?: Component;
  count?: number;
  exact?: boolean;
}

const props = defineProps<{
  tabs: NavTab[];
}>();

const route = useRoute();

function isActive(to: string): boolean {
  const tab = props.tabs.find((t) => t.to === to);
  if (tab?.exact) {
    return route.path === to;
  }
  return route.path === to || route.path.startsWith(to + '/');
}
</script>
