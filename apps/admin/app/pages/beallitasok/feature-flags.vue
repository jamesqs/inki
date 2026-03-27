<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div>
      <nav class="mb-2">
        <ol class="flex items-center gap-2 text-sm">
          <li>
            <NuxtLink to="/" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
              Kezdolap
            </NuxtLink>
          </li>
          <li class="text-gray-400 dark:text-gray-500">/</li>
          <li class="text-blue-600 dark:text-blue-400">Funkcio kapcsolok</li>
        </ol>
      </nav>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Funkcio kapcsolok</h1>
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">A publikus weboldal funkcioianak be- es kikapcsolasa</p>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="rounded-xl border border-gray-200 bg-white p-12 dark:border-gray-700 dark:bg-gray-800">
      <div class="flex items-center justify-center gap-3 text-gray-500 dark:text-gray-400">
        <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span>Betoltes...</span>
      </div>
    </div>

    <!-- Error State -->
    <div
      v-else-if="error"
      class="rounded-xl border border-red-200 bg-red-50 p-6 dark:border-red-800 dark:bg-red-900/20"
    >
      <p class="text-sm text-red-600 dark:text-red-400">{{ error }}</p>
      <button
        class="mt-3 text-sm font-medium text-red-600 underline hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
        @click="loadFlags"
      >
        Ujraproba
      </button>
    </div>

    <!-- Empty State -->
    <div
      v-else-if="Object.keys(groupedFlags).length === 0"
      class="rounded-xl border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800"
    >
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
        />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
      <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Nincsenek funkcio kapcsolok</h3>
      <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
        Meg nincsenek funkcio kapcsolok beallitva a rendszerben.
      </p>
    </div>

    <!-- Grouped Feature Flags -->
    <div v-else class="space-y-6">
      <div
        v-for="(groupFlags, group) in groupedFlags"
        :key="group"
        class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800"
      >
        <!-- Group Header -->
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ group }}</h2>
        </div>

        <!-- Flags List -->
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
          <div v-for="flag in groupFlags" :key="flag.key" class="flex items-center justify-between gap-4 px-6 py-4">
            <div class="min-w-0 flex-1">
              <div class="font-medium text-gray-900 dark:text-white">{{ flag.label }}</div>
              <p v-if="flag.description" class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                {{ flag.description }}
              </p>
              <code class="mt-1 inline-block text-xs text-gray-400 dark:text-gray-500">{{ flag.key }}</code>
            </div>

            <button
              :class="[
                'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800',
                flag.enabled ? 'bg-blue-600' : 'bg-gray-200 dark:bg-gray-600',
                togglingKeys.has(flag.key) && 'opacity-50 cursor-wait',
              ]"
              :disabled="togglingKeys.has(flag.key)"
              role="switch"
              :aria-checked="flag.enabled"
              @click="toggleFlag(flag)"
            >
              <span
                :class="[
                  'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
                  flag.enabled ? 'translate-x-5' : 'translate-x-0',
                ]"
              />
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const authStore = useAuthStore();
const toast = useToast();

interface FeatureFlag {
  key: string;
  label: string;
  description: string | null;
  group: string;
  enabled: boolean;
}

const loading = ref(true);
const error = ref<string | null>(null);
const flags = ref<FeatureFlag[]>([]);
const togglingKeys = ref<Set<string>>(new Set());

const groupedFlags = computed(() => {
  const groups: Record<string, FeatureFlag[]> = {};
  for (const flag of flags.value) {
    const group = flag.group || 'Egyeb';
    if (!groups[group]) {
      groups[group] = [];
    }
    groups[group].push(flag);
  }
  return groups;
});

async function loadFlags() {
  loading.value = true;
  error.value = null;

  try {
    const response = await fetch('/api/feature-flags', {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      throw new Error(errorData.message || `HTTP hiba: ${response.status}`);
    }

    const data = await response.json();
    flags.value = data.data || data || [];
  } catch (err) {
    console.error('Error loading feature flags:', err);
    error.value = err instanceof Error ? err.message : 'Nem sikerult betolteni a funkcio kapcsolokat';
  } finally {
    loading.value = false;
  }
}

async function toggleFlag(flag: FeatureFlag) {
  togglingKeys.value.add(flag.key);

  try {
    const response = await fetch(`/api/feature-flags/${flag.key}/toggle`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({ enabled: !flag.enabled }),
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      throw new Error(errorData.message || `HTTP hiba: ${response.status}`);
    }

    flag.enabled = !flag.enabled;

    toast.add({
      title: 'Sikeres',
      description: `${flag.label} ${flag.enabled ? 'bekapcsolva' : 'kikapcsolva'}`,
      color: 'success',
    });
  } catch (err) {
    console.error('Error toggling feature flag:', err);
    toast.add({
      title: 'Hiba',
      description: err instanceof Error ? err.message : 'Nem sikerult modositani a kapcsolot',
      color: 'error',
    });
  } finally {
    togglingKeys.value.delete(flag.key);
  }
}

onMounted(() => {
  loadFlags();
});
</script>
