<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Kiemelési típusok kezelése"
      description="Ingatlanok kiemelése különböző típusok szerint (Központi, Főoldali)"
      :breadcrumbs="[{ label: 'Ingatlanok', to: '/ingatlan' }, { label: 'Kiemelési típusok' }]"
    />

    <!-- Statistics Cards -->
    <div v-if="statistics" class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div
        v-for="stat in statistics"
        :key="stat.id"
        class="cursor-pointer transition-all duration-200 rounded-xl"
        :class="{ 'ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-gray-900': selectedType?.id === stat.id }"
        @click="selectedType = stat"
      >
        <UIStatsCard
          :label="stat.name"
          :value="stat.active_estates_count"
          :subtitle="`Összesen: ${stat.estates_count}`"
        >
          <template #icon>
            <svg
              class="w-6 h-6"
              :class="stat.slug === 'homepage' ? 'text-blue-600' : 'text-purple-600'"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
              />
            </svg>
          </template>
        </UIStatsCard>
      </div>
    </div>

    <!-- Estates List for Selected Type -->
    <UICard v-if="selectedType" no-padding>
      <template #header>
        <div class="flex items-center justify-between w-full">
          <div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ selectedType.name }}</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ selectedType.description }}</p>
          </div>
          <UIButton variant="primary" @click="openAddDialog">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Ingatlan hozzáadása
          </UIButton>
        </div>
      </template>

      <!-- Loading State -->
      <div v-if="loading" class="p-12 text-center">
        <svg class="w-12 h-12 animate-spin text-blue-600 mx-auto" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        <p class="mt-4 text-gray-600 dark:text-gray-400">Betöltés...</p>
      </div>

      <!-- Estates Table -->
      <div v-else-if="estates.length > 0" class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
          <thead class="bg-gray-50 dark:bg-gray-800">
            <tr>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
              >
                Sorrend
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
              >
                Ingatlan
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
              >
                Kategória
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
              >
                Ár
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
              >
                Kezdés
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
              >
                Lejárat
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
              >
                Műveletek
              </th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
            <tr v-for="(estate, index) in estates" :key="estate.id" class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center space-x-2">
                  <button
                    :disabled="index === 0"
                    class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed"
                    @click="moveUp(index)"
                  >
                    <svg
                      class="w-4 h-4 text-gray-600 dark:text-gray-400"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                  </button>
                  <span class="text-sm text-gray-900 dark:text-white font-medium">{{ index + 1 }}</span>
                  <button
                    :disabled="index === estates.length - 1"
                    class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed"
                    @click="moveDown(index)"
                  >
                    <svg
                      class="w-4 h-4 text-gray-600 dark:text-gray-400"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center">
                  <img
                    v-if="estate.photos && estate.photos[0]"
                    :src="estate.photos[0].thumbnail || estate.photos[0].url || estate.photos[0]"
                    class="h-10 w-10 rounded object-cover"
                    alt=""
                  />
                  <div v-else class="h-10 w-10 rounded bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                      />
                    </svg>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ estate.name }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ estate.location?.name }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-gray-900 dark:text-white">{{ estate.category?.name }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-gray-900 dark:text-white">{{
                  formatPriceShort(estate.price, estate.formatted_price)
                }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-gray-500 dark:text-gray-400">{{
                  formatDate(getHighlightPivot(estate)?.featured_from)
                }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-gray-500 dark:text-gray-400">{{
                  formatDate(getHighlightPivot(estate)?.featured_until) || 'Nincs'
                }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <UIButton variant="danger" size="sm" class="whitespace-nowrap" @click="removeHighlight(estate)">
                  Eltávolítás
                </UIButton>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-else class="p-12 text-center">
        <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
            />
          </svg>
        </div>
        <p class="text-gray-600 dark:text-gray-400">Nincs ingatlan ezzel a kiemelési típussal.</p>
      </div>
    </UICard>

    <!-- Add Estate Dialog -->
    <UIModal v-model="showAddDialog" :title="`Ingatlan hozzáadása - ${selectedType?.name}`" size="lg">
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ingatlan keresése</label>
          <UIInput v-model="searchQuery" placeholder="Keresés név vagy azonosító alapján..." @input="searchEstates" />
        </div>

        <div v-if="searchResults.length > 0" class="max-h-64 overflow-y-auto space-y-2">
          <div
            v-for="estate in searchResults"
            :key="estate.id"
            class="p-3 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors"
            :class="selectedEstate?.id === estate.id ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/30' : ''"
            @click="selectEstate(estate)"
          >
            <div class="flex items-center">
              <img
                v-if="estate.photos && estate.photos[0]"
                :src="estate.photos[0].thumbnail || estate.photos[0].url || estate.photos[0]"
                class="h-12 w-12 rounded object-cover"
                alt=""
              />
              <div v-else class="h-12 w-12 rounded bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  />
                </svg>
              </div>
              <div class="ml-4">
                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ estate.name }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">
                  {{ estate.category?.name }} - {{ estate.formatted_price }}
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-if="selectedEstate" class="space-y-4 pt-4 border-t border-gray-200 dark:border-gray-700">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kezdés dátuma</label>
            <div class="flex items-center gap-2">
              <input
                v-model="hlFromDate"
                type="date"
                class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
              <div
                class="flex items-center gap-1 rounded-lg border border-gray-300 px-2 py-1.5 dark:border-gray-600 dark:bg-gray-800"
              >
                <select
                  v-model="hlFromHour"
                  class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                  style="width: 2.5rem"
                >
                  <option v-for="h in hlHours" :key="h" :value="h">{{ h }}</option>
                </select>
                <span class="text-sm font-bold text-gray-500 dark:text-gray-400">:</span>
                <select
                  v-model="hlFromMinute"
                  class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                  style="width: 2.5rem"
                >
                  <option v-for="m in hlMinutes" :key="m" :value="m">{{ m }}</option>
                </select>
              </div>
              <button
                v-if="hlFromDate"
                class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                title="Törlés"
                @click="
                  hlFromDate = '';
                  hlFromHour = '00';
                  hlFromMinute = '00';
                "
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
              >Lejárat dátuma (opcionális)</label
            >
            <div class="flex items-center gap-2">
              <input
                v-model="hlUntilDate"
                type="date"
                class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
              <div
                class="flex items-center gap-1 rounded-lg border border-gray-300 px-2 py-1.5 dark:border-gray-600 dark:bg-gray-800"
              >
                <select
                  v-model="hlUntilHour"
                  class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                  style="width: 2.5rem"
                >
                  <option v-for="h in hlHours" :key="h" :value="h">{{ h }}</option>
                </select>
                <span class="text-sm font-bold text-gray-500 dark:text-gray-400">:</span>
                <select
                  v-model="hlUntilMinute"
                  class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                  style="width: 2.5rem"
                >
                  <option v-for="m in hlMinutes" :key="m" :value="m">{{ m }}</option>
                </select>
              </div>
              <button
                v-if="hlUntilDate"
                class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                title="Törlés"
                @click="
                  hlUntilDate = '';
                  hlUntilHour = '23';
                  hlUntilMinute = '59';
                "
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sorrend</label>
            <input
              v-model.number="highlightForm.featured_order"
              type="number"
              min="0"
              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>
        </div>
      </div>

      <template #footer>
        <div class="flex gap-3 justify-end">
          <UIButton variant="outline" @click="showAddDialog = false">Mégse</UIButton>
          <UIButton variant="primary" :disabled="!selectedEstate" @click="addHighlight"> Hozzáadás </UIButton>
        </div>
      </template>
    </UIModal>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const statistics = ref([]);
const selectedType = ref(null);
const estates = ref([]);
const loading = ref(false);
const showAddDialog = ref(false);
const searchQuery = ref('');
const searchResults = ref([]);
const selectedEstate = ref(null);
const highlightForm = ref({
  featured_from: null as string | null,
  featured_until: null as string | null,
  featured_order: 0,
});

// Date/time picker state
const hlFromDate = ref('');
const hlFromHour = ref('00');
const hlFromMinute = ref('00');
const hlUntilDate = ref('');
const hlUntilHour = ref('23');
const hlUntilMinute = ref('59');
const hlHours = Array.from({ length: 24 }, (_, i) => String(i).padStart(2, '0'));
const hlMinutes = Array.from({ length: 12 }, (_, i) => String(i * 5).padStart(2, '0'));

const fetchStatistics = async () => {
  try {
    const response = await fetch('/api/highlights/statistics', {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });
    const data = await response.json();
    statistics.value = data.data;
    if (selectedType.value && data.data?.length) {
      // Update selectedType to the refreshed object so counters update
      const updated = data.data.find((s) => s.id === selectedType.value.id);
      if (updated) selectedType.value = updated;
    } else if (!selectedType.value && data.data?.length) {
      selectedType.value = data.data[0];
    }
  } catch (error) {
    console.error('Hiba a statisztikák betöltésekor:', error);
  }
};

const fetchEstates = async () => {
  if (!selectedType.value) return;

  loading.value = true;
  try {
    const response = await fetch(`/api/highlights/${selectedType.value.slug}/estates`, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });
    const data = await response.json();
    estates.value = data.data;
  } catch (error) {
    console.error('Hiba az ingatlanok betöltésekor:', error);
  } finally {
    loading.value = false;
  }
};

const searchEstates = async () => {
  if (searchQuery.value.length < 2) {
    searchResults.value = [];
    return;
  }

  try {
    const response = await fetch(`/api/estates/admin?search=${searchQuery.value}&per_page=10`, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });
    const data = await response.json();
    searchResults.value = data.data;
  } catch (error) {
    console.error('Hiba a keresés során:', error);
  }
};

const selectEstate = (estate) => {
  selectedEstate.value = estate;
  searchResults.value = [];
  searchQuery.value = estate.name;
};

const openAddDialog = () => {
  showAddDialog.value = true;
  selectedEstate.value = null;
  searchQuery.value = '';
  searchResults.value = [];
  const now = new Date();
  hlFromDate.value = now.toISOString().slice(0, 10);
  hlFromHour.value = String(now.getHours()).padStart(2, '0');
  hlFromMinute.value = String(Math.round(now.getMinutes() / 5) * 5).padStart(2, '0');
  hlUntilDate.value = '';
  hlUntilHour.value = '23';
  hlUntilMinute.value = '59';
  highlightForm.value = {
    featured_from: null,
    featured_until: null,
    featured_order: 0,
  };
};

const addHighlight = async () => {
  if (!selectedEstate.value || !selectedType.value) return;

  // Check if estate is already in the current highlight type list
  const alreadyExists = estates.value.some((e) => e.id === selectedEstate.value.id);
  if (alreadyExists) {
    alert('Ez az ingatlan mar hozza van adva ehhez a kiemelesi tipushoz.');
    return;
  }

  // Compose datetime values from split fields
  const fromValue = hlFromDate.value ? `${hlFromDate.value}T${hlFromHour.value}:${hlFromMinute.value}` : null;
  const untilValue = hlUntilDate.value ? `${hlUntilDate.value}T${hlUntilHour.value}:${hlUntilMinute.value}` : null;

  try {
    const response = await fetch(`/api/estates/${selectedEstate.value.id}/highlights`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        highlight_type_id: selectedType.value.id,
        featured_from: fromValue,
        featured_until: untilValue,
        featured_order: highlightForm.value.featured_order,
      }),
    });

    if (response.ok) {
      showAddDialog.value = false;
      await fetchEstates();
      await fetchStatistics();
    } else {
      const error = await response.json();
      alert(error.message || 'Hiba történt');
    }
  } catch (error) {
    console.error('Hiba a kiemelés hozzáadásakor:', error);
    alert('Hiba történt a kiemelés hozzáadásakor');
  }
};

const removeHighlight = async (estate) => {
  if (!confirm('Biztosan eltávolítod ezt a kiemelést?')) return;

  try {
    const response = await fetch(`/api/estates/${estate.id}/highlights/${selectedType.value.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });

    if (response.ok) {
      await fetchEstates();
      await fetchStatistics();
    }
  } catch (error) {
    console.error('Hiba a kiemelés eltávolításakor:', error);
  }
};

const moveUp = async (index) => {
  if (index === 0) return;
  const temp = estates.value[index];
  estates.value[index] = estates.value[index - 1];
  estates.value[index - 1] = temp;
  await updateOrder();
};

const moveDown = async (index) => {
  if (index === estates.value.length - 1) return;
  const temp = estates.value[index];
  estates.value[index] = estates.value[index + 1];
  estates.value[index + 1] = temp;
  await updateOrder();
};

const updateOrder = async () => {
  try {
    const orders = estates.value.map((estate, index) => ({
      estate_id: estate.id,
      order: index,
    }));

    await fetch(`/api/highlights/${selectedType.value.id}/order`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ orders }),
    });
  } catch (error) {
    console.error('Hiba a sorrend frissítésekor:', error);
  }
};

const getHighlightPivot = (estate) => {
  return estate.highlight_types?.find((ht) => ht.id === selectedType.value?.id)?.pivot;
};

const formatPriceShort = (price: number | undefined, formattedPrice: string | undefined) => {
  if (!price && !formattedPrice) return 'N/A';
  const numPrice = typeof price === 'number' ? price : parseFloat(String(formattedPrice).replace(/[^\d.-]/g, ''));
  if (isNaN(numPrice)) return formattedPrice || 'N/A';
  if (numPrice >= 1000000) return (numPrice / 1000000).toFixed(1).replace('.0', '') + ' M Ft';
  if (numPrice >= 1000) return Math.round(numPrice / 1000) + ' e Ft';
  return numPrice + ' Ft';
};

const formatDate = (date) => {
  if (!date) return 'Nincs';
  return new Date(date).toLocaleString('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};

watch(selectedType, () => {
  if (selectedType.value) {
    fetchEstates();
  }
});

onMounted(() => {
  fetchStatistics();
});
</script>
