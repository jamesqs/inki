<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Kiemelt ingatlanok"
      subtitle="A lista tetején lévő ingatlanok jelennek meg először. Használd a nyilakat a sorrend módosításához."
      :breadcrumbs="[{ label: 'Ingatlanok', to: '/ingatlan' }, { label: 'Kiemelt' }]"
    >
      <template #actions>
        <UIButton @click="showAddDialog = true">
          <template #icon-left>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
              />
            </svg>
          </template>
          Új kiemelt hozzáadása
        </UIButton>
      </template>
    </UIPageHeader>

    <!-- Statistics -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
      <UIStatsCard
        label="Összes kiemelt"
        :value="featuredEstates.length"
        color="yellow"
        clickable
        :active="activeTab === 'all'"
        @click="activeTab = 'all'"
      >
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
            />
          </svg>
        </template>
      </UIStatsCard>

      <UIStatsCard
        label="Aktív kiemelt"
        :value="activeCount"
        color="green"
        clickable
        :active="activeTab === 'active'"
        @click="activeTab = 'active'"
      >
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
      </UIStatsCard>

      <UIStatsCard
        label="Lejárt kiemelt"
        :value="expiredCount"
        color="red"
        clickable
        :active="activeTab === 'expired'"
        @click="activeTab = 'expired'"
      >
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
      </UIStatsCard>
    </div>

    <!-- Featured Properties List -->
    <UICard no-padding>
      <!-- Tabs -->
      <div class="border-b border-gray-200 dark:border-gray-700">
        <nav class="flex">
          <button
            v-for="tab in tabs"
            :key="tab.value"
            class="flex items-center gap-2 whitespace-nowrap border-b-2 px-6 py-4 text-sm font-medium transition-colors"
            :class="[
              activeTab === tab.value
                ? 'border-amber-600 text-amber-600 dark:border-amber-400 dark:text-amber-400'
                : 'border-transparent text-gray-600 hover:border-gray-300 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white',
            ]"
            @click="activeTab = tab.value"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                v-if="tab.value === 'all'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
              />
              <path
                v-else-if="tab.value === 'active'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <span>{{ tab.label }}</span>
          </button>
        </nav>
      </div>

      <!-- Loading State -->
      <div v-if="pending" class="p-6">
        <div class="space-y-4">
          <div
            v-for="n in 3"
            :key="n"
            class="flex animate-pulse items-center gap-4 rounded-xl border border-gray-200 p-4 dark:border-gray-700"
          >
            <div class="h-24 w-32 rounded-lg bg-gray-200 dark:bg-gray-700"></div>
            <div class="flex-1 space-y-2">
              <div class="h-5 w-3/4 rounded bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-4 w-1/2 rounded bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-4 w-2/3 rounded bg-gray-200 dark:bg-gray-700"></div>
            </div>
            <div class="flex gap-2">
              <div class="h-9 w-9 rounded-full bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-9 w-9 rounded-full bg-gray-200 dark:bg-gray-700"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Featured List -->
      <div v-else-if="displayedEstates.length > 0" class="p-6">
        <div class="space-y-4">
          <div
            v-for="(estate, index) in displayedEstates"
            :key="estate.id"
            class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition-colors hover:border-amber-300 dark:border-gray-700 dark:hover:border-amber-600"
            :class="{ 'bg-gray-50 dark:bg-gray-800/50': isExpired(estate) }"
          >
            <!-- Order Controls -->
            <div class="flex flex-col items-center gap-1">
              <button
                :disabled="index === 0"
                class="rounded p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 disabled:cursor-not-allowed disabled:opacity-30 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                title="Feljebb"
                @click="moveUp(index)"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                </svg>
              </button>
              <span
                class="flex h-6 w-6 items-center justify-center rounded-full bg-amber-100 text-xs font-semibold text-amber-700 dark:bg-amber-900/50 dark:text-amber-300"
                >{{ index + 1 }}</span
              >
              <button
                :disabled="index === displayedEstates.length - 1"
                class="rounded p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 disabled:cursor-not-allowed disabled:opacity-30 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                title="Lejjebb"
                @click="moveDown(index)"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </div>

            <!-- Image -->
            <div class="h-24 w-32 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
              <img
                v-if="estate.photos && estate.photos.length > 0"
                :src="estate.photos[0].thumbnail || estate.photos[0].url"
                :alt="estate.name"
                class="h-full w-full object-cover"
              />
              <div v-else class="flex h-full w-full items-center justify-center">
                <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  />
                </svg>
              </div>
            </div>

            <!-- Details -->
            <div class="min-w-0 flex-1">
              <div class="mb-1 flex items-start gap-2">
                <h3 class="truncate font-semibold text-gray-900 dark:text-white">{{ estate.name }}</h3>
                <UIBadge v-if="isExpired(estate)" color="red" size="sm">Lejárt</UIBadge>
                <UIBadge v-else-if="!isActive(estate)" color="yellow" size="sm">Később aktív</UIBadge>
              </div>
              <p class="text-sm text-gray-600 dark:text-gray-400">
                <svg class="mr-1 inline h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                </svg>
                {{ estate.location?.name || 'N/A' }}
                <span class="mx-2">•</span>
                <svg class="mr-1 inline h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                  />
                </svg>
                {{ formatPrice(estate.price) }}
              </p>
              <div class="mt-2 flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                <span v-if="estate.featured_from">
                  <svg class="mr-1 inline h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                  Kezdés: {{ formatDate(estate.featured_from) }}
                </span>
                <span v-if="estate.featured_until">
                  <svg class="mr-1 inline h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                  Lejárat: {{ formatDate(estate.featured_until) }}
                </span>
                <span v-else class="font-medium text-amber-600 dark:text-amber-400">
                  <svg class="mr-1 inline h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                    />
                  </svg>
                  Határozatlan ideig
                </span>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
              <UIButton variant="outline" size="sm" @click="editFeatured(estate)">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
              </UIButton>
              <UIButton variant="danger" size="sm" @click="confirmRemove(estate)">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </UIButton>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="p-12 text-center">
        <div class="flex flex-col items-center space-y-4">
          <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-700">
            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
              />
            </svg>
          </div>
          <div>
            <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
              Nincs {{ activeTab === 'all' ? '' : activeTab === 'active' ? 'aktív' : 'lejárt' }} kiemelt ingatlan
            </h3>
            <p class="text-gray-600 dark:text-gray-400">Adj hozzá ingatlanokat a kiemelt listához.</p>
          </div>
          <UIButton @click="showAddDialog = true">
            <template #icon-left>
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
            </template>
            Első kiemelt hozzáadása
          </UIButton>
        </div>
      </div>
    </UICard>

    <!-- Add/Edit Featured Dialog -->
    <UIModal
      v-model="showAddDialog"
      :title="editingEstate ? 'Kiemelt szerkesztése' : 'Új kiemelt hozzáadása'"
      size="lg"
      show-close
      close-on-backdrop
      @close="closeDialog"
    >
      <div class="space-y-4">
        <!-- Property Selection (only for new) -->
        <div v-if="!editingEstate">
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Ingatlan kiválasztása </label>

          <!-- Selected Property -->
          <div
            v-if="selectedProperty"
            class="rounded-lg border border-amber-200 bg-amber-50 p-3 dark:border-amber-800 dark:bg-amber-900/20"
          >
            <div class="flex items-center gap-3">
              <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
                <img
                  v-if="selectedProperty.photos && selectedProperty.photos.length > 0"
                  :src="selectedProperty.photos[0].thumbnail || selectedProperty.photos[0].url"
                  :alt="selectedProperty.name"
                  class="h-full w-full object-cover"
                />
                <div v-else class="flex h-full w-full items-center justify-center">
                  <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                </div>
              </div>
              <div class="min-w-0 flex-1">
                <div class="truncate text-sm font-medium text-gray-900 dark:text-white">
                  {{ selectedProperty.name }}
                </div>
                <div class="text-xs text-gray-600 dark:text-gray-400">
                  {{ selectedProperty.location?.name }} &bull; {{ formatPrice(selectedProperty.price) }}
                </div>
              </div>
              <button
                class="rounded-lg p-1.5 text-red-600 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/20"
                title="Kiválasztás törlése"
                @click="selectedProperty = null"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Property Selector Dropdown -->
          <div v-else class="relative">
            <UIInput
              v-model="propertySearchQuery"
              placeholder="Keress név, helyszín vagy azonosító alapján..."
              @focus="showPropertyDropdown = true"
            >
              <template #prefix>
                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                  />
                </svg>
              </template>
            </UIInput>

            <!-- Dropdown Results -->
            <div
              v-if="showPropertyDropdown && availableProperties.length > 0"
              class="absolute z-10 mt-1 max-h-64 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800"
            >
              <div
                class="sticky top-0 border-b border-gray-100 bg-gray-50 px-3 py-2 text-xs font-medium text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400"
              >
                {{ availableProperties.length }} ingatlan{{ propertySearchQuery ? ' találat' : '' }}
              </div>
              <button
                v-for="property in availableProperties.slice(0, 20)"
                :key="property.id"
                class="flex w-full items-center gap-3 border-b border-gray-100 p-3 text-left last:border-0 hover:bg-amber-50 dark:border-gray-700 dark:hover:bg-amber-900/20"
                @click="selectProperty(property)"
              >
                <div class="h-10 w-10 flex-shrink-0 overflow-hidden rounded bg-gray-100 dark:bg-gray-700">
                  <img
                    v-if="property.photos && property.photos.length > 0"
                    :src="property.photos[0].thumbnail || property.photos[0].url"
                    :alt="property.name"
                    class="h-full w-full object-cover"
                  />
                  <div v-else class="flex h-full w-full items-center justify-center">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"
                      />
                    </svg>
                  </div>
                </div>
                <div class="min-w-0 flex-1">
                  <div class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ property.name }}</div>
                  <div class="text-xs text-gray-600 dark:text-gray-400">
                    {{ property.location?.name }} &bull; {{ formatPrice(property.price) }}
                  </div>
                </div>
              </button>
            </div>
          </div>
        </div>

        <!-- Editing existing property -->
        <div v-else class="rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-800">
          <div class="text-sm font-medium text-gray-900 dark:text-white">{{ editingEstate.name }}</div>
          <div class="text-xs text-gray-600 dark:text-gray-400">{{ editingEstate.location?.name }}</div>
        </div>

        <!-- Featured From -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Kezdés dátuma (opcionális)
          </label>
          <div class="flex items-center gap-2">
            <input
              v-model="featuredFromDate"
              type="date"
              class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-transparent focus:ring-2 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
            />
            <div
              class="flex items-center gap-1 rounded-lg border border-gray-300 px-2 py-1.5 dark:border-gray-600 dark:bg-gray-800"
            >
              <select
                v-model="featuredFromHour"
                class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                style="width: 2.5rem"
              >
                <option v-for="h in hours" :key="h" :value="h">{{ h }}</option>
              </select>
              <span class="text-sm font-bold text-gray-500 dark:text-gray-400">:</span>
              <select
                v-model="featuredFromMinute"
                class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                style="width: 2.5rem"
              >
                <option v-for="m in minutes" :key="m" :value="m">{{ m }}</option>
              </select>
            </div>
            <button
              v-if="featuredFromDate"
              class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
              title="Törlés"
              @click="
                featuredFromDate = '';
                featuredFromHour = '00';
                featuredFromMinute = '00';
              "
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Ha üresen hagyod, azonnal aktív lesz</p>
        </div>

        <!-- Featured Until -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Lejárat dátuma (opcionális)
          </label>
          <div class="flex items-center gap-2">
            <input
              v-model="featuredUntilDate"
              type="date"
              class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-transparent focus:ring-2 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
            />
            <div
              class="flex items-center gap-1 rounded-lg border border-gray-300 px-2 py-1.5 dark:border-gray-600 dark:bg-gray-800"
            >
              <select
                v-model="featuredUntilHour"
                class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                style="width: 2.5rem"
              >
                <option v-for="h in hours" :key="h" :value="h">{{ h }}</option>
              </select>
              <span class="text-sm font-bold text-gray-500 dark:text-gray-400">:</span>
              <select
                v-model="featuredUntilMinute"
                class="appearance-none border-0 bg-transparent p-0 text-center text-sm font-medium text-gray-900 focus:ring-0 dark:text-white"
                style="width: 2.5rem"
              >
                <option v-for="m in minutes" :key="m" :value="m">{{ m }}</option>
              </select>
            </div>
            <button
              v-if="featuredUntilDate"
              class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
              title="Törlés"
              @click="
                featuredUntilDate = '';
                featuredUntilHour = '23';
                featuredUntilMinute = '59';
              "
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            Ha üresen hagyod, határozatlan ideig kiemelt marad
          </p>
        </div>

        <!-- Info about ordering -->
        <div
          v-if="!editingEstate"
          class="rounded-lg border border-amber-200 bg-amber-50 p-3 dark:border-amber-800 dark:bg-amber-900/20"
        >
          <p class="text-sm text-amber-700 dark:text-amber-300">
            <svg class="mr-1.5 inline h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            Az új kiemelt a lista végére kerül. A sorrendet utána a nyilakkal állíthatod.
          </p>
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" @click="closeDialog"> Mégse </UIButton>
          <UIButton :disabled="!editingEstate && !selectedProperty" @click="saveFeatured">
            <template #icon-left>
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </template>
            {{ editingEstate ? 'Mentés' : 'Hozzáadás' }}
          </UIButton>
        </div>
      </template>
    </UIModal>
  </div>
</template>

<script setup lang="ts">
import type { Estate } from '~/types/estate';
import { useAdminProperties } from '~/composables/useAdminProperties';

// Meta
definePageMeta({
  layout: 'default',
  title: 'Kiemelt ingatlanok',
});

// Composables
const { fetchFeaturedProperties, setFeatured, removeFeatured, updateFeaturedOrder, fetchAdminProperties } =
  useAdminProperties();
const toast = useToast();

// State
const pending = ref(false);
const featuredEstates = ref<Estate[]>([]);
const approvedProperties = ref<Estate[]>([]);
const activeTab = ref<'all' | 'active' | 'expired'>('all');
const showAddDialog = ref(false);
const editingEstate = ref<Estate | null>(null);
const selectedProperty = ref<Estate | null>(null);
const propertySearchQuery = ref('');
const showPropertyDropdown = ref(false);

// Date/time picker state
const featuredFromDate = ref('');
const featuredFromHour = ref('00');
const featuredFromMinute = ref('00');
const featuredUntilDate = ref('');
const featuredUntilHour = ref('23');
const featuredUntilMinute = ref('59');

// Hour/minute options
const hours = Array.from({ length: 24 }, (_, i) => String(i).padStart(2, '0'));
const minutes = Array.from({ length: 12 }, (_, i) => String(i * 5).padStart(2, '0'));

// Tabs
const tabs = [
  { value: 'all', label: 'Összes' },
  { value: 'active', label: 'Aktív' },
  { value: 'expired', label: 'Lejárt' },
];

// Highlight type for this page
const HIGHLIGHT_TYPE = 'homepage';

// Normalize orders to be sequential (0, 1, 2, 3...)
const normalizeOrders = async (estates: Estate[]) => {
  // Check if orders need normalization (duplicates or gaps)
  const orders = estates.map((e) => e.featured_order ?? 0);
  const uniqueOrders = new Set(orders);
  const needsNormalization = uniqueOrders.size !== orders.length || orders.some((o, i) => o !== i);

  if (needsNormalization && estates.length > 0) {
    const normalizedOrders = estates.map((estate, index) => ({
      id: estate.id,
      order: index,
    }));

    try {
      await updateFeaturedOrder(normalizedOrders, HIGHLIGHT_TYPE);
      // Update local state
      estates.forEach((estate, index) => {
        estate.featured_order = index;
      });
    } catch (error) {
      console.error('Failed to normalize orders:', error);
    }
  }
};

// Load featured properties
const loadFeatured = async (skipNormalize = false) => {
  pending.value = true;
  try {
    const response = await fetchFeaturedProperties(false, 1, 100, HIGHLIGHT_TYPE);
    featuredEstates.value = response.data;

    // Normalize orders on first load
    if (!skipNormalize) {
      await normalizeOrders(featuredEstates.value);
    }
  } catch (error) {
    console.error('Error loading featured properties:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült betölteni a kiemelt ingatlanokat',
    });
  } finally {
    pending.value = false;
  }
};

// Load approved properties for selection
const loadApprovedProperties = async () => {
  try {
    const response = await fetchAdminProperties('approved', 1, 1000);
    approvedProperties.value = response.data;
  } catch (error) {
    console.error('Error loading approved properties:', error);
  }
};

// Computed
const activeCount = computed(() => {
  return featuredEstates.value.filter((e) => isActive(e) && !isExpired(e)).length;
});

const expiredCount = computed(() => {
  return featuredEstates.value.filter((e) => isExpired(e)).length;
});

const displayedEstates = computed(() => {
  let filtered: Estate[] = [];
  if (activeTab.value === 'active') {
    filtered = featuredEstates.value.filter((e) => isActive(e) && !isExpired(e));
  } else if (activeTab.value === 'expired') {
    filtered = featuredEstates.value.filter((e) => isExpired(e));
  } else {
    filtered = [...featuredEstates.value];
  }
  // Sort by featured_order
  return filtered.sort((a, b) => (a.featured_order || 0) - (b.featured_order || 0));
});

const availableProperties = computed(() => {
  const featuredIds = featuredEstates.value.map((e) => e.id);
  const nonFeatured = approvedProperties.value.filter((p) => !featuredIds.includes(p.id));

  if (!propertySearchQuery.value) return nonFeatured;

  const query = propertySearchQuery.value.toLowerCase();
  return nonFeatured.filter(
    (p) =>
      p.name.toLowerCase().includes(query) ||
      p.id.toString().includes(query) ||
      (p.location?.name && p.location.name.toLowerCase().includes(query)),
  );
});

// Helper functions
const isExpired = (estate: Estate) => {
  if (!estate.featured_until) return false;
  return new Date(estate.featured_until) < new Date();
};

const isActive = (estate: Estate) => {
  if (!estate.featured_from) return true;
  return new Date(estate.featured_from) <= new Date();
};

const formatDate = (dateString: string) => {
  const date = new Date(dateString);
  return date.toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const formatPrice = (price: string) => {
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(parseFloat(price));
};

// Actions
const selectProperty = (property: Estate) => {
  selectedProperty.value = property;
  propertySearchQuery.value = '';
  showPropertyDropdown.value = false;
};

const editFeatured = (estate: Estate) => {
  editingEstate.value = estate;
  if (estate.featured_from) {
    const from = new Date(estate.featured_from);
    featuredFromDate.value = from.toISOString().slice(0, 10);
    featuredFromHour.value = String(from.getHours()).padStart(2, '0');
    featuredFromMinute.value = String(Math.round(from.getMinutes() / 5) * 5).padStart(2, '0');
  } else {
    featuredFromDate.value = '';
    featuredFromHour.value = '00';
    featuredFromMinute.value = '00';
  }
  if (estate.featured_until) {
    const until = new Date(estate.featured_until);
    featuredUntilDate.value = until.toISOString().slice(0, 10);
    featuredUntilHour.value = String(until.getHours()).padStart(2, '0');
    featuredUntilMinute.value = String(Math.round(until.getMinutes() / 5) * 5).padStart(2, '0');
  } else {
    featuredUntilDate.value = '';
    featuredUntilHour.value = '23';
    featuredUntilMinute.value = '59';
  }
  showAddDialog.value = true;
};

const saveFeatured = async () => {
  try {
    const propertyToSave = editingEstate.value || selectedProperty.value;
    if (!propertyToSave) return;

    // For new items, calculate order to put them at the end of the list
    let order = 0;
    if (!editingEstate.value) {
      // Find the maximum order and add 1
      const maxOrder = featuredEstates.value.reduce((max, e) => Math.max(max, e.featured_order || 0), 0);
      order = maxOrder + 1;
    } else {
      // Keep existing order when editing
      order = editingEstate.value.featured_order || 0;
    }

    const fromValue = featuredFromDate.value
      ? `${featuredFromDate.value}T${featuredFromHour.value}:${featuredFromMinute.value}`
      : undefined;
    const untilValue = featuredUntilDate.value
      ? `${featuredUntilDate.value}T${featuredUntilHour.value}:${featuredUntilMinute.value}`
      : undefined;

    await setFeatured(propertyToSave.id, fromValue, untilValue, order, HIGHLIGHT_TYPE);

    toast.add({
      title: 'Siker',
      description: editingEstate.value ? 'Kiemelt frissítve' : 'Ingatlan kiemeltté téve',
    });

    closeDialog();
    await loadFeatured();
  } catch (error) {
    console.error('Error saving featured:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült menteni',
    });
  }
};

const confirmRemove = async (estate: Estate) => {
  if (!confirm(`Biztosan eltávolítod "${estate.name}" ingatlant a kiemelt listából?`)) return;

  try {
    await removeFeatured(estate.id, HIGHLIGHT_TYPE);
    toast.add({
      title: 'Eltávolítva',
      description: 'A kiemelt státusz eltávolítva',
    });
    await loadFeatured();
  } catch (error) {
    console.error('Error removing featured:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült eltávolítani',
    });
  }
};

const moveUp = async (index: number) => {
  if (index === 0) return;

  const list = displayedEstates.value;
  const current = list[index];
  const above = list[index - 1];

  // Swap the actual featured_order values from the database
  const currentOrder = current.featured_order ?? index;
  const aboveOrder = above.featured_order ?? index - 1;

  const orders = [
    { id: current.id, order: aboveOrder },
    { id: above.id, order: currentOrder },
  ];

  try {
    await updateFeaturedOrder(orders, HIGHLIGHT_TYPE);
    await loadFeatured(true); // Skip normalization after move
  } catch (error) {
    console.error('Error updating order:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült frissíteni a sorrendet',
    });
  }
};

const moveDown = async (index: number) => {
  if (index === displayedEstates.value.length - 1) return;

  const list = displayedEstates.value;
  const current = list[index];
  const below = list[index + 1];

  // Swap the actual featured_order values from the database
  const currentOrder = current.featured_order ?? index;
  const belowOrder = below.featured_order ?? index + 1;

  const orders = [
    { id: current.id, order: belowOrder },
    { id: below.id, order: currentOrder },
  ];

  try {
    await updateFeaturedOrder(orders, HIGHLIGHT_TYPE);
    await loadFeatured(true); // Skip normalization after move
  } catch (error) {
    console.error('Error updating order:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült frissíteni a sorrendet',
    });
  }
};

const closeDialog = () => {
  showAddDialog.value = false;
  editingEstate.value = null;
  selectedProperty.value = null;
  propertySearchQuery.value = '';
  showPropertyDropdown.value = false;
  featuredFromDate.value = '';
  featuredFromHour.value = '00';
  featuredFromMinute.value = '00';
  featuredUntilDate.value = '';
  featuredUntilHour.value = '23';
  featuredUntilMinute.value = '59';
};

// Load on mount
onMounted(async () => {
  await Promise.all([loadFeatured(), loadApprovedProperties()]);
});
</script>
