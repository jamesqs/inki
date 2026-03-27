<template>
  <div>
    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-20">
      <svg
        class="animate-spin h-12 w-12 text-gray-400"
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
      >
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
        />
      </svg>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-50 border-2 border-red-200 rounded-2xl p-6">
      <p class="text-red-700">{{ error }}</p>
    </div>

    <!-- Empty State -->
    <div
      v-else-if="!estates || estates.length === 0"
      class="bg-white border-2 border-gray-100 rounded-3xl p-12 text-center"
    >
      <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
          />
        </svg>
      </div>
      <h2 class="text-xl font-bold text-gray-900 mb-2">Még nincs hirdetésed</h2>
      <p class="text-gray-600 mb-6">Hozd létre az első ingatlanhirdetésedet most!</p>
      <NuxtLink to="/property/sell">
        <InkiButton variant="primary"> Hirdetés létrehozása </InkiButton>
      </NuxtLink>
    </div>

    <!-- Properties List -->
    <div v-else class="space-y-6">
      <!-- Filter Tabs -->
      <!-- Mobile Dropdown -->
      <div class="lg:hidden bg-white border-2 border-gray-100 rounded-2xl p-3">
        <div class="flex items-center justify-between gap-3 mb-2">
          <label for="status-filter" class="block text-sm font-medium text-gray-700">Szűrés</label>
          <!-- Mobile View Toggle + New Button -->
          <div class="flex items-center gap-2">
            <div class="flex items-center gap-0.5 bg-gray-100 rounded-lg p-0.5">
              <button
                :class="[
                  'p-1.5 rounded-md transition-all',
                  viewMode === 'card' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700',
                ]"
                title="Kártya nézet"
                @click="viewMode = 'card'"
              >
                <Squares2X2Icon class="w-4 h-4" />
              </button>
              <button
                :class="[
                  'p-1.5 rounded-md transition-all',
                  viewMode === 'table' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700',
                ]"
                title="Táblázat nézet"
                @click="viewMode = 'table'"
              >
                <TableCellsIcon class="w-4 h-4" />
              </button>
            </div>
            <NuxtLink to="/property/sell">
              <InkiButton variant="primary" size="sm">
                <PlusIcon class="w-4 h-4" />
              </InkiButton>
            </NuxtLink>
          </div>
        </div>
        <select
          id="status-filter"
          v-model="activeFilter"
          class="w-full px-3 py-2 rounded-lg border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all bg-white text-gray-900 font-medium text-sm"
        >
          <option v-for="filter in statusFilters" :key="filter.value" :value="filter.value">
            {{ filter.label }} ({{ filter.count }})
          </option>
        </select>
      </div>

      <!-- Desktop Tabs -->
      <div class="hidden lg:block bg-white border-2 border-gray-100 rounded-2xl p-1.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex flex-wrap gap-1">
            <button
              v-for="filter in statusFilters"
              :key="filter.value"
              :class="[
                'px-4 py-2 rounded-xl font-medium transition-all flex items-center gap-2 text-sm',
                activeFilter === filter.value
                  ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md'
                  : 'text-gray-600 hover:bg-gray-50',
              ]"
              @click="activeFilter = filter.value"
            >
              <component :is="filter.icon" class="w-4 h-4" />
              <span>{{ filter.label }}</span>
              <span
                v-if="filter.count > 0"
                :class="[
                  'px-1.5 py-0.5 rounded-full text-xs font-bold',
                  activeFilter === filter.value ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700',
                ]"
              >
                {{ filter.count }}
              </span>
            </button>
          </div>

          <!-- View Toggle + New Property Button -->
          <div class="flex items-center gap-2">
            <div class="flex items-center gap-1 bg-gray-100 rounded-lg p-0.5">
              <button
                :class="[
                  'p-1.5 rounded-md transition-all',
                  viewMode === 'card' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700',
                ]"
                title="Kártya nézet"
                @click="viewMode = 'card'"
              >
                <Squares2X2Icon class="w-4 h-4" />
              </button>
              <button
                :class="[
                  'p-1.5 rounded-md transition-all',
                  viewMode === 'table' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700',
                ]"
                title="Táblázat nézet"
                @click="viewMode = 'table'"
              >
                <TableCellsIcon class="w-4 h-4" />
              </button>
            </div>
            <NuxtLink to="/property/sell">
              <InkiButton variant="primary" size="sm">
                <PlusIcon class="w-4 h-4 mr-1" />
                Új hirdetés
              </InkiButton>
            </NuxtLink>
          </div>
        </div>
      </div>

      <!-- Rejected Properties Alert -->
      <div v-if="rejectedProperties.length > 0" class="mb-6">
        <div class="bg-red-50 border-2 border-red-200 rounded-3xl p-4 md:p-6">
          <div class="flex items-start gap-3 md:gap-4">
            <div
              class="w-10 h-10 md:w-12 md:h-12 bg-red-100 rounded-2xl flex items-center justify-center flex-shrink-0"
            >
              <svg class="w-5 h-5 md:w-6 md:h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="text-lg md:text-xl font-bold text-red-900 mb-2 break-words">
                Elutasított hirdetések ({{ rejectedProperties.length }})
              </h3>
              <p class="text-xs md:text-sm text-red-700 mb-4">
                Az alábbi hirdetéseid elutasításra kerültek. Kérjük, javítsd a hibákat és küldd be újra ellenőrzésre.
              </p>

              <div class="space-y-3">
                <div
                  v-for="property in rejectedProperties"
                  :key="property.id"
                  class="bg-white border-2 border-red-200 rounded-2xl p-3 md:p-4"
                >
                  <div class="flex items-start justify-between gap-2 md:gap-4 mb-2">
                    <div class="flex-1 min-w-0">
                      <h4 class="font-bold text-gray-900 mb-1 text-sm md:text-base break-words">{{ property.name }}</h4>
                      <div class="flex items-center gap-2 text-xs md:text-sm text-gray-600">
                        <svg
                          class="w-3 h-3 md:w-4 md:h-4 flex-shrink-0"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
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
                        <span class="truncate">{{ property.location?.name || 'Helyszín nincs megadva' }}</span>
                      </div>
                    </div>
                    <InkiBadge variant="error" label="Elutasítva" class="flex-shrink-0" />
                  </div>

                  <div v-if="property.rejection_reason" class="mt-3 p-3 bg-red-50 rounded-xl">
                    <p class="text-xs md:text-sm font-medium text-red-900 mb-1">Elutasítás oka:</p>
                    <p class="text-xs md:text-sm text-red-700 break-words">{{ property.rejection_reason }}</p>
                  </div>

                  <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 mt-3">
                    <InkiButton
                      variant="primary"
                      size="sm"
                      class="text-xs md:text-sm w-full sm:w-auto"
                      @click="editProperty(property)"
                    >
                      <PencilIcon class="w-3 h-3 md:w-4 md:h-4 mr-1" />
                      <span class="truncate">Szerkesztés és újraküldés</span>
                    </InkiButton>
                    <InkiButton
                      variant="ghost"
                      size="sm"
                      class="text-xs md:text-sm w-full sm:w-auto"
                      @click="viewProperty(property)"
                    >
                      <EyeIcon class="w-3 h-3 md:w-4 md:h-4 mr-1" />
                      Megtekintés
                    </InkiButton>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Stats Summary -->
      <!--
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border-2 border-gray-100 rounded-2xl p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 mb-1">Összes hirdetés</p>
              <p class="text-2xl font-bold text-gray-900">{{ total }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white border-2 border-gray-100 rounded-2xl p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 mb-1">Piszkozat</p>
              <p class="text-2xl font-bold text-gray-600">{{ draftCount }}</p>
            </div>
            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white border-2 border-gray-100 rounded-2xl p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 mb-1">Felülvizsgálat alatt</p>
              <p class="text-2xl font-bold text-amber-600">{{ pendingReviewCount }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white border-2 border-gray-100 rounded-2xl p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 mb-1">Közzétéve</p>
              <p class="text-2xl font-bold text-green-600">{{ approvedCount }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white border-2 border-gray-100 rounded-2xl p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 mb-1">Elutasítva</p>
              <p class="text-2xl font-bold text-red-600">{{ rejectedCount }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>
      </div>
      -->

      <!-- Properties Table View -->
      <div v-if="viewMode === 'table'">
        <!-- Desktop Table -->
        <div class="hidden lg:block bg-white border-2 border-gray-100 rounded-2xl overflow-hidden">
          <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                  Ingatlan
                </th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Ár</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                  Státusz
                </th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                  Statisztikák
                </th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                  Műveletek
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="estate in filteredEstates" :key="estate.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    <div
                      class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden"
                    >
                      <img
                        v-if="getEstateMainImage(estate)"
                        :src="getEstateMainImage(estate)"
                        :alt="estate.name"
                        class="w-full h-full object-cover"
                      />
                      <svg v-else class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                        />
                      </svg>
                    </div>
                    <div class="min-w-0">
                      <p class="font-semibold text-gray-900 truncate max-w-[200px]">{{ estate.name }}</p>
                      <p class="text-xs text-gray-500">{{ estate.location?.name || 'Helyszín nincs megadva' }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <span class="font-semibold text-gray-900 whitespace-nowrap">{{
                    formatPrice(estate.price, estate.currency)
                  }}</span>
                  <p class="text-xs text-gray-500">{{ estate.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}</p>
                </td>
                <td class="px-4 py-3">
                  <div v-if="isLiveStatus(estate.status) && isAdminVerified(estate)" class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                      <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <span class="text-xs text-green-600 font-medium">Élő</span>
                  </div>
                  <div
                    v-else-if="isLiveStatus(estate.status) && !isAdminVerified(estate)"
                    class="flex items-center gap-2"
                  >
                    <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center">
                      <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <span class="text-xs text-gray-500">Élő</span>
                  </div>
                  <InkiBadge
                    v-else
                    :variant="getStatusVariant(estate.status, estate.admin_review_status)"
                    :label="getStatusLabel(estate.status, estate.admin_review_status)"
                  />
                </td>
                <td class="px-4 py-3">
                  <div v-if="analyticsData[estate.id]" class="grid grid-cols-2 gap-x-4 gap-y-1 text-xs">
                    <span class="text-gray-600">
                      <span class="font-semibold text-blue-600">{{ analyticsData[estate.id].total_views || 0 }}</span>
                      megt.
                    </span>
                    <span class="text-gray-600">
                      <span class="font-semibold text-green-600">{{
                        analyticsData[estate.id].total_phone_reveals || 0
                      }}</span>
                      tel.
                    </span>
                    <span class="text-gray-600">
                      <span class="font-semibold text-pink-600">{{
                        analyticsData[estate.id].total_favorites || 0
                      }}</span>
                      kedv.
                    </span>
                    <span class="text-gray-600">
                      <span class="font-semibold text-purple-600">{{
                        analyticsData[estate.id].total_messages || 0
                      }}</span>
                      üzen.
                    </span>
                  </div>
                  <span v-else class="text-gray-400 text-xs">-</span>
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center justify-end gap-1">
                    <InkiButton variant="ghost" size="sm" title="Megtekintés" @click="viewProperty(estate)">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                        />
                      </svg>
                    </InkiButton>
                    <InkiButton variant="ghost" size="sm" title="Szerkesztés" @click="editProperty(estate)">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                        />
                      </svg>
                    </InkiButton>
                    <InkiButton variant="ghost" size="sm" title="Törlés" @click="openRemovalModal(estate)">
                      <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                        />
                      </svg>
                    </InkiButton>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Mobile List View (Transposed Cards) -->
        <div class="lg:hidden space-y-3">
          <div
            v-for="estate in filteredEstates"
            :key="estate.id"
            class="bg-white border-2 border-gray-100 rounded-2xl p-4"
          >
            <!-- Header: Image + Name + Status -->
            <div class="flex items-start gap-3 mb-3">
              <div
                class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden"
              >
                <img
                  v-if="getEstateMainImage(estate)"
                  :src="getEstateMainImage(estate)"
                  :alt="estate.name"
                  class="w-full h-full object-cover"
                />
                <svg v-else class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                  />
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-gray-900 text-sm line-clamp-2">{{ estate.name }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ estate.location?.name || 'Helyszín nincs megadva' }}</p>
                <div class="mt-2">
                  <div
                    v-if="isLiveStatus(estate.status) && isAdminVerified(estate)"
                    class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-medium"
                  >
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                    Élő
                  </div>
                  <div
                    v-else-if="isLiveStatus(estate.status)"
                    class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs font-medium"
                  >
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Élő
                  </div>
                  <InkiBadge
                    v-else
                    :variant="getStatusVariant(estate.status, estate.admin_review_status)"
                    :label="getStatusLabel(estate.status, estate.admin_review_status)"
                    class="text-xs"
                  />
                </div>
              </div>
            </div>

            <!-- Info Grid -->
            <div class="grid grid-cols-2 gap-2 py-3 border-t border-gray-100">
              <div>
                <p class="text-xs text-gray-500">Ár</p>
                <p class="font-semibold text-gray-900 text-sm">{{ formatPrice(estate.price, estate.currency) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Típus</p>
                <p class="font-medium text-gray-700 text-sm">
                  {{ estate.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}
                </p>
              </div>
            </div>

            <!-- Stats -->
            <div v-if="analyticsData[estate.id]" class="grid grid-cols-4 gap-2 py-3 border-t border-gray-100">
              <div class="text-center">
                <p class="font-semibold text-blue-600 text-sm">{{ analyticsData[estate.id].total_views || 0 }}</p>
                <p class="text-xs text-gray-500">megt.</p>
              </div>
              <div class="text-center">
                <p class="font-semibold text-green-600 text-sm">
                  {{ analyticsData[estate.id].total_phone_reveals || 0 }}
                </p>
                <p class="text-xs text-gray-500">tel.</p>
              </div>
              <div class="text-center">
                <p class="font-semibold text-pink-600 text-sm">{{ analyticsData[estate.id].total_favorites || 0 }}</p>
                <p class="text-xs text-gray-500">kedv.</p>
              </div>
              <div class="text-center">
                <p class="font-semibold text-purple-600 text-sm">{{ analyticsData[estate.id].total_messages || 0 }}</p>
                <p class="text-xs text-gray-500">üzen.</p>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
              <InkiButton variant="ghost" size="sm" @click="viewProperty(estate)">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                  />
                </svg>
                Megnéz
              </InkiButton>
              <InkiButton variant="ghost" size="sm" @click="editProperty(estate)">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
                Szerk.
              </InkiButton>
              <InkiButton variant="ghost" size="sm" @click="openRemovalModal(estate)">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </InkiButton>
            </div>
          </div>
        </div>
      </div>

      <!-- Properties Cards Grid -->
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div
          v-for="estate in filteredEstates"
          :key="estate.id"
          class="bg-gray-50 rounded-2xl overflow-hidden hover:shadow-lg transition-all cursor-pointer group"
          @click="viewProperty(estate)"
        >
          <!-- Card Image -->
          <div class="relative aspect-[4/3] bg-gray-100 overflow-hidden">
            <img
              v-if="getEstateMainImage(estate)"
              :src="getEstateMainImage(estate)"
              :alt="estate.name"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />
            <div v-else class="w-full h-full flex items-center justify-center">
              <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                />
              </svg>
            </div>
            <!-- Status Badge / Verified Icon -->
            <div class="absolute top-3 left-3">
              <!-- Live/Approved + Verified: Green checkmark -->
              <div
                v-if="isLiveStatus(estate.status) && isAdminVerified(estate)"
                v-tooltip="'Az admin jóváhagyta a hirdetést'"
                class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center shadow-lg"
              >
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <!-- Live/Approved + Not Verified: White/faint checkmark -->
              <div
                v-else-if="isLiveStatus(estate.status) && !isAdminVerified(estate)"
                v-tooltip="'A hirdetés aktív, admin ellenőrzésre vár'"
                class="w-8 h-8 bg-white/70 backdrop-blur-sm rounded-full flex items-center justify-center shadow"
              >
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <!-- Other statuses: Show badge -->
              <InkiBadge
                v-else
                :variant="getStatusVariant(estate.status, estate.admin_review_status)"
                :label="getStatusLabel(estate.status, estate.admin_review_status)"
              />
            </div>
            <!-- Listing Type Badge -->
            <div class="absolute top-3 right-3">
              <span
                class="px-2 py-1 text-xs font-semibold rounded-lg"
                :class="estate.listing_type === 'sale' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'"
              >
                {{ estate.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}
              </span>
            </div>
          </div>

          <!-- Card Content -->
          <div class="p-4">
            <!-- Title -->
            <h3 class="font-bold text-gray-900 line-clamp-2 mb-2 group-hover:text-blue-600 transition-colors">
              {{ estate.name }}
            </h3>

            <!-- Location -->
            <div class="flex items-center gap-1 text-sm text-gray-600 mb-3">
              <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
              <span class="truncate">{{ estate.location?.name || 'Helyszín nincs megadva' }}</span>
            </div>

            <!-- Price -->
            <p class="text-xl font-bold text-gray-900 mb-3">
              {{ formatPrice(estate.price, estate.currency) }}
            </p>

            <!-- Analytics Stats -->
            <div
              v-if="analyticsData[estate.id]"
              class="grid grid-cols-2 gap-2 text-xs mb-3 pb-3 border-b border-gray-100"
            >
              <span class="flex items-center gap-1.5 text-blue-600 font-medium" title="Megtekintések">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                  />
                </svg>
                {{ analyticsData[estate.id].total_views || 0 }}
              </span>
              <span class="flex items-center gap-1.5 text-green-600 font-medium" title="Telefonszám felfedés">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                  />
                </svg>
                {{ analyticsData[estate.id].total_phone_reveals || 0 }}
              </span>
              <span class="flex items-center gap-1.5 text-pink-600 font-medium" title="Kedvencek">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"
                  />
                </svg>
                {{ analyticsData[estate.id].total_favorites || 0 }}
              </span>
              <span class="flex items-center gap-1.5 text-purple-600 font-medium" title="Üzenetek">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                  />
                </svg>
                {{ analyticsData[estate.id].total_messages || 0 }}
              </span>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-1" @click.stop>
              <InkiButton variant="ghost" size="sm" title="Szerkesztés" @click="editProperty(estate)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
              </InkiButton>
              <InkiButton variant="ghost" size="sm" title="Törlés" @click="openRemovalModal(estate)">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </InkiButton>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Property Removal Modal -->
    <PropertyRemovalModal
      :is-open="isRemovalModalOpen"
      :property-id="selectedPropertyForRemoval?.id"
      :property-name="selectedPropertyForRemoval?.name"
      :original-price="selectedPropertyForRemoval?.price"
      :listing-type="selectedPropertyForRemoval?.listing_type || 'sale'"
      :currency="selectedPropertyForRemoval?.currency || 'Ft'"
      @close="closeRemovalModal"
      @confirm="handlePropertyRemoval"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import {
  DocumentTextIcon,
  CheckCircleIcon,
  Squares2X2Icon,
  TableCellsIcon,
  PencilIcon,
  EyeIcon,
  PlusIcon,
} from '@heroicons/vue/24/outline'
import type { PropertyStatus } from '~/types'

definePageMeta({
  layout: 'dashboard',
  middleware: 'auth',
})

const config = useRuntimeConfig()
const { token } = useAuth()

const loading = ref(true)
const error = ref('')
const estates = ref([])
const total = ref(0)
const activeFilter = ref<PropertyStatus | 'all'>('all')
const viewMode = ref<'card' | 'table'>('card')
const isRemovalModalOpen = ref(false)
// Estate types
interface EstatePhoto {
  url: string
  order: number
}

interface EstateLocation {
  name: string
}

interface Estate {
  id: number
  name: string
  price: number
  currency: string
  listing_type: 'sale' | 'rent'
  status: string
  admin_review_status?: string
  rejection_reason?: string
  location?: EstateLocation
  photos?: EstatePhoto[]
}

interface EstateAnalytics {
  total_views: number
  total_phone_reveals: number
  total_favorites: number
  total_messages: number
}

interface RemovalData {
  propertyId: number
  reason: string
  finalPrice?: number
  notes?: string
}

const selectedPropertyForRemoval = ref<Estate | null>(null)
const analyticsData = ref<Record<number, EstateAnalytics>>({})

// Load viewMode from localStorage
if (import.meta.client) {
  const savedViewMode = localStorage.getItem('properties-view-mode')
  if (savedViewMode === 'card' || savedViewMode === 'table') {
    viewMode.value = savedViewMode
  }
}

// Watch and save viewMode to localStorage
watch(viewMode, (newMode) => {
  if (import.meta.client) {
    localStorage.setItem('properties-view-mode', newMode)
  }
})

// Status helper functions
const isLiveStatus = (status: string) => status === 'live' || status === 'approved'

// Check if admin has reviewed the estate (approved or sent suggestions)
const isAdminVerified = (estate: Estate) => {
  return estate.admin_review_status === 'approved' || estate.admin_review_status === 'suggestions_sent'
}

const getStatusVariant = (status: string, adminReviewStatus?: string) => {
  if (isLiveStatus(status) && (adminReviewStatus === 'approved' || adminReviewStatus === 'suggestions_sent'))
    return 'success'
  switch (status) {
    case 'draft':
      return 'default'
    case 'live':
      return 'info'
    case 'approved':
      return 'info'
    case 'deleted':
      return 'error'
    default:
      return 'default'
  }
}

const getStatusLabel = (status: string, adminReviewStatus?: string) => {
  if (
    (status === 'live' || status === 'approved') &&
    (adminReviewStatus === 'approved' || adminReviewStatus === 'suggestions_sent')
  )
    return 'Ellenőrzött'
  switch (status) {
    case 'draft':
      return 'Piszkozat'
    case 'live':
      return 'Élő'
    case 'approved':
      return 'Élő'
    case 'deleted':
      return 'Törölt'
    default:
      return status
  }
}

// Computed stats by status
const draftCount = computed(() => {
  return estates.value.filter((e: Estate) => e.status === 'draft').length
})

const liveCount = computed(() => {
  return estates.value.filter((e: Estate) => isLiveStatus(e.status)).length
})

const rejectedProperties = computed(() => {
  return estates.value.filter((e: Estate) => e.status === 'rejected')
})

// Filter configuration
const statusFilters = computed(() => [
  {
    value: 'all',
    label: 'Összes',
    icon: Squares2X2Icon,
    count: estates.value.length,
  },
  {
    value: 'draft',
    label: 'Piszkozat',
    icon: DocumentTextIcon,
    count: draftCount.value,
  },
  {
    value: 'live',
    label: 'Élő',
    icon: CheckCircleIcon,
    count: liveCount.value,
  },
])

// Filtered estates based on active filter
const filteredEstates = computed(() => {
  if (activeFilter.value === 'all') {
    return estates.value
  }
  if (activeFilter.value === 'live') {
    return estates.value.filter((e: Estate) => isLiveStatus(e.status))
  }
  return estates.value.filter((e: Estate) => e.status === activeFilter.value)
})

// Fetch analytics for an estate
const fetchEstateAnalytics = async (estateId: number) => {
  try {
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/analytics/estate/${estateId}`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })

    if (response.success) {
      analyticsData.value[estateId] = response.data
    }
  } catch {
    // Don't block the UI if analytics fails
  }
}

// Fetch user's estates
const fetchEstates = async () => {
  loading.value = true
  error.value = ''

  try {
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/my`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })

    if (response.success) {
      estates.value = response.estates
      total.value = response.total

      // Fetch analytics for all estates
      estates.value.forEach((estate: Estate) => {
        fetchEstateAnalytics(estate.id)
      })
    }
  } catch (_err: unknown) {
    error.value = 'Hiba történt a hirdetések betöltése során.'
  } finally {
    loading.value = false
  }
}

// Format price
const formatPrice = (price: number, currency: string) => {
  const formatted = new Intl.NumberFormat('hu-HU').format(price)
  return `${formatted} ${currency}`
}

// Format date
const _formatDate = (dateString: string) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('hu-HU', { year: 'numeric', month: 'long', day: 'numeric' })
}

// Get main estate image
const getEstateMainImage = (estate: Estate) => {
  if (estate.photos && estate.photos.length > 0) {
    const sortedPhotos = [...estate.photos].sort((a, b) => a.order - b.order)
    return sortedPhotos[0]?.url
  }
  return null
}

// View property
const viewProperty = (estate: Estate) => {
  // Always navigate to the property detail page (including pending_review and drafts)
  navigateTo(`/ingatlan/${estate.id}`)
}

// Edit property
const editProperty = (estate: Estate) => {
  navigateTo(`/dashboard/properties/${estate.id}/edit`)
}

// Open removal modal
const openRemovalModal = (estate: Estate) => {
  selectedPropertyForRemoval.value = estate
  isRemovalModalOpen.value = true
}

// Close removal modal
const closeRemovalModal = () => {
  isRemovalModalOpen.value = false
  selectedPropertyForRemoval.value = null
}

// Handle property removal
const handlePropertyRemoval = async (removalData: RemovalData) => {
  const toast = useToast()

  try {
    await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${removalData.propertyId}/remove`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
        'Content-Type': 'application/json',
      },
      body: {
        reason: removalData.reason,
        final_price: removalData.finalPrice,
        currency: selectedPropertyForRemoval.value?.currency || 'Ft',
        notes: removalData.notes,
      },
    })

    // Remove from list
    estates.value = estates.value.filter((e: Estate) => e.id !== removalData.propertyId)
    total.value = estates.value.length

    toast.success('Eltávolítva!', 'A hirdetés sikeresen el lett távolítva.')
    closeRemovalModal()
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    toast.error('Hiba történt', fetchError.data?.message || 'Nem sikerült eltávolítani a hirdetést.')
  }
}

// Load estates on mount
onMounted(() => {
  fetchEstates()
})
</script>
