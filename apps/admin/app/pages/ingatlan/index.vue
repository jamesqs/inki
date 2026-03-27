<template>
  <div class="space-y-6 overflow-hidden">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <nav class="mb-2">
          <ol class="flex items-center gap-2 text-sm">
            <li>
              <NuxtLink to="/" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                Kezdőlap
              </NuxtLink>
            </li>
            <li class="text-gray-400 dark:text-gray-500">/</li>
            <li class="text-blue-600 dark:text-blue-400">Ingatlanok</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Ingatlanok</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ingatlan hirdetések kezelése és moderálása</p>
      </div>
      <NuxtLink
        to="/ingatlan/create"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új ingatlan
      </NuxtLink>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-5">
      <!-- Total -->
      <button
        class="min-w-0 rounded-xl border bg-white p-3 text-left transition-all hover:shadow-md dark:bg-gray-800 sm:p-4 lg:p-6"
        :class="
          activeTab === 'all'
            ? 'border-blue-500 ring-2 ring-blue-500/20'
            : 'border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-600'
        "
        @click="activeTab = 'all'"
      >
        <div class="flex items-center gap-2 sm:gap-3">
          <div
            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 sm:h-10 sm:w-10 lg:h-12 lg:w-12"
          >
            <svg class="h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
              />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="truncate text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Összes</p>
            <p class="text-base font-bold text-gray-900 dark:text-white sm:text-lg lg:text-2xl">{{ counts.all }}</p>
          </div>
        </div>
      </button>

      <!-- Pending Review -->
      <button
        class="min-w-0 rounded-xl border bg-white p-3 text-left transition-all hover:shadow-md dark:bg-gray-800 sm:p-4 lg:p-6"
        :class="
          activeTab === 'pending_admin_review'
            ? 'border-amber-500 ring-2 ring-amber-500/20'
            : 'border-gray-200 dark:border-gray-700 hover:border-amber-300 dark:hover:border-amber-600'
        "
        @click="activeTab = 'pending_admin_review'"
      >
        <div class="flex items-center gap-2 sm:gap-3">
          <div
            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400 sm:h-10 sm:w-10 lg:h-12 lg:w-12"
          >
            <svg class="h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="truncate text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Ellenőrzésre vár</p>
            <p class="text-base font-bold text-gray-900 dark:text-white sm:text-lg lg:text-2xl">
              {{ counts.pending_admin_review || 0 }}
            </p>
          </div>
        </div>
      </button>

      <!-- Approved -->
      <button
        class="min-w-0 rounded-xl border bg-white p-3 text-left transition-all hover:shadow-md dark:bg-gray-800 sm:p-4 lg:p-6"
        :class="
          activeTab === 'approved'
            ? 'border-green-500 ring-2 ring-green-500/20'
            : 'border-gray-200 dark:border-gray-700 hover:border-green-300 dark:hover:border-green-600'
        "
        @click="activeTab = 'approved'"
      >
        <div class="flex items-center gap-2 sm:gap-3">
          <div
            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 sm:h-10 sm:w-10 lg:h-12 lg:w-12"
          >
            <svg class="h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="truncate text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Ellenőrizve</p>
            <p class="text-base font-bold text-gray-900 dark:text-white sm:text-lg lg:text-2xl">
              {{ counts.approved }}
            </p>
          </div>
        </div>
      </button>

      <!-- Returned to Draft -->
      <button
        class="min-w-0 rounded-xl border bg-white p-3 text-left transition-all hover:shadow-md dark:bg-gray-800 sm:p-4 lg:p-6"
        :class="
          activeTab === 'returned_to_draft'
            ? 'border-red-500 ring-2 ring-red-500/20'
            : 'border-gray-200 dark:border-gray-700 hover:border-red-300 dark:hover:border-red-600'
        "
        @click="activeTab = 'returned_to_draft'"
      >
        <div class="flex items-center gap-2 sm:gap-3">
          <div
            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400 sm:h-10 sm:w-10 lg:h-12 lg:w-12"
          >
            <svg class="h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="truncate text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Visszaküldve</p>
            <p class="text-base font-bold text-gray-900 dark:text-white sm:text-lg lg:text-2xl">
              {{ counts.returned_to_draft || 0 }}
            </p>
          </div>
        </div>
      </button>

      <!-- Archived -->
      <button
        class="min-w-0 rounded-xl border bg-white p-3 text-left transition-all hover:shadow-md dark:bg-gray-800 sm:p-4 lg:p-6"
        :class="
          activeTab === 'archived'
            ? 'border-gray-500 ring-2 ring-gray-500/20'
            : 'border-gray-200 dark:border-gray-700 hover:border-gray-400 dark:hover:border-gray-500'
        "
        @click="activeTab = 'archived'"
      >
        <div class="flex items-center gap-2 sm:gap-3">
          <div
            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400 sm:h-10 sm:w-10 lg:h-12 lg:w-12"
          >
            <svg class="h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
              />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="truncate text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Törölt</p>
            <p class="text-base font-bold text-gray-900 dark:text-white sm:text-lg lg:text-2xl">
              {{ counts.archived || 0 }}
            </p>
          </div>
        </div>
      </button>
    </div>

    <!-- Filter Tabs -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <div class="border-b border-gray-200 dark:border-gray-700">
        <nav class="-mb-px flex overflow-x-auto">
          <button
            v-for="tab in tabs"
            :key="tab.value"
            class="flex items-center gap-2 whitespace-nowrap border-b-2 px-6 py-4 text-sm font-medium transition-colors"
            :class="[
              activeTab === tab.value
                ? 'border-blue-600 text-blue-600 dark:border-blue-400 dark:text-blue-400'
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
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
              />
              <path
                v-else-if="tab.value === 'pending_admin_review'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else-if="tab.value === 'approved'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else-if="tab.value === 'returned_to_draft'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
              />
            </svg>
            <span>{{ tab.label }}</span>
          </button>
        </nav>
      </div>

      <!-- Search & View Toggle -->
      <div class="border-b border-gray-200 p-4 dark:border-gray-700">
        <div class="flex items-center gap-4">
          <!-- Advanced Search Toggle -->
          <button
            class="relative flex items-center gap-2 rounded-lg border px-3 py-2 text-sm font-medium transition-colors"
            :class="
              showAdvancedSearch
                ? 'border-blue-500 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-900/30 dark:text-blue-400'
                : 'border-gray-300 bg-white text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700'
            "
            @click="showAdvancedSearch = !showAdvancedSearch"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
              />
            </svg>
            <span class="hidden sm:inline">Szűrők</span>
            <span
              v-if="advancedFilterCount > 0"
              class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-xs font-medium text-white"
            >
              {{ advancedFilterCount }}
            </span>
          </button>

          <!-- View Toggle -->
          <div class="flex rounded-lg border border-gray-300 dark:border-gray-600">
            <button
              class="flex items-center justify-center rounded-l-lg px-3 py-2 transition-colors"
              :class="
                viewMode === 'cards'
                  ? 'bg-blue-600 text-white'
                  : 'bg-white text-gray-600 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700'
              "
              title="Kártya nézet"
              @click="viewMode = 'cards'"
            >
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                />
              </svg>
            </button>
            <button
              class="flex items-center justify-center rounded-r-lg px-3 py-2 transition-colors"
              :class="
                viewMode === 'table'
                  ? 'bg-blue-600 text-white'
                  : 'bg-white text-gray-600 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700'
              "
              title="Táblázat nézet"
              @click="viewMode = 'table'"
            >
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 6h16M4 10h16M4 14h16M4 18h16"
                />
              </svg>
            </button>
          </div>
        </div>

        <!-- Advanced Search Panel -->
        <PropertyAdvancedSearch
          :categories="categories"
          :locations="locations"
          :expanded="showAdvancedSearch"
          @update:filters="handleAdvancedSearch"
          @update:filter-count="advancedFilterCount = $event"
        />
      </div>

      <!-- Filter Results Info -->
      <div
        v-if="Object.keys(advancedFilters).length > 0 || searchQuery"
        class="border-b border-blue-200 bg-blue-50 px-4 py-3 dark:border-blue-800 dark:bg-blue-900/20 sm:px-6"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
              />
            </svg>
            <span class="text-sm font-medium text-blue-900 dark:text-blue-300">
              <template v-if="apiResponse?.meta?.total !== undefined"> {{ apiResponse.meta.total }} találat </template>
              <template v-else> {{ filteredEstates.length }} találat </template>
            </span>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="pending" class="p-4 sm:p-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
          <div v-for="n in 6" :key="n" class="animate-pulse">
            <div class="h-40 rounded-t-xl bg-gray-200 dark:bg-gray-700 sm:h-48"></div>
            <div
              class="space-y-3 rounded-b-xl border border-t-0 border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
            >
              <div class="h-5 w-3/4 rounded bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-4 w-1/2 rounded bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-4 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Properties Grid (Cards View) -->
      <div v-else-if="filteredEstates.length > 0 && viewMode === 'cards'" class="p-4 sm:p-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
          <PropertyReviewCard
            v-for="estate in filteredEstates"
            :key="estate.id"
            :estate="estate"
            @view-details="viewPropertyDetails"
            @edit="editProperty"
            @approve="handleApprove"
            @reject="openRejectDialog"
            @manage-highlights="openManageHighlightsDialog"
            @admin-approve="handleAdminApprove"
            @admin-suggestions="openAdminSuggestionsDialog"
            @admin-return="openAdminReturnDialog"
          />
        </div>
      </div>

      <!-- Properties Table View -->
      <div v-else-if="filteredEstates.length > 0 && viewMode === 'table'">
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
          <div
            v-for="estate in filteredEstates"
            :key="estate.id"
            class="relative flex cursor-pointer items-center gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800/50"
            @click="viewPropertyDetails(estate)"
          >
            <!-- Image -->
            <img
              :src="getEstateImage(estate)"
              :alt="estate.name"
              class="h-12 w-16 flex-shrink-0 rounded-lg object-cover"
            />

            <!-- Main Info -->
            <div class="min-w-0 flex-1 overflow-hidden">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0 overflow-hidden" style="max-width: calc(100% - 120px)">
                  <p class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ estate.name?.length > 150 ? estate.name.slice(0, 150) + '... lehetőségek' : estate.name }}
                  </p>
                  <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                    {{ estate.location?.name || '-' }}
                    <span v-if="estate.category?.name"> · {{ estate.category.name }}</span>
                  </p>
                </div>
                <div class="flex flex-shrink-0 items-center gap-2">
                  <UIBadge :color="getTableStatusVariant(estate)" size="sm">
                    {{ getTableStatusLabel(estate) }}
                  </UIBadge>
                  <span
                    v-if="hasHomepageHighlight(estate)"
                    class="hidden items-center gap-1 rounded-md bg-gradient-to-r from-blue-600 to-indigo-600 px-2 py-0.5 text-xs font-bold text-white shadow-sm sm:inline-flex"
                  >
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                      />
                    </svg>
                    Főoldali
                  </span>
                  <span class="hidden text-sm font-semibold text-gray-900 dark:text-white sm:inline">
                    {{ formatTablePrice(estate.price) }}
                  </span>
                </div>
              </div>
              <div class="mt-1 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                <span v-if="estate.user" class="truncate">{{ estate.user.name }}</span>
                <span v-if="estate.submitted_at" class="hidden sm:inline"
                  >· {{ formatTableDate(estate.submitted_at) }}</span
                >
                <span class="font-semibold text-gray-900 dark:text-white sm:hidden">{{
                  formatTablePrice(estate.price)
                }}</span>
              </div>
            </div>

            <!-- Actions Dropdown -->
            <div class="relative flex-shrink-0" @click.stop>
              <button
                class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                @click="toggleDropdown(estate.id, $event)"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
                  />
                </svg>
              </button>

              <!-- Dropdown Menu -->
              <Transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
              >
                <div
                  v-if="openDropdownId === estate.id"
                  class="absolute right-0 top-full z-50 mt-1 w-48 rounded-lg border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800"
                  @click.stop
                >
                  <button
                    class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                    @click="
                      viewPropertyDetails(estate);
                      closeDropdown();
                    "
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                    Részletek
                  </button>
                  <button
                    class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                    @click="
                      editProperty(estate);
                      closeDropdown();
                    "
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                      />
                    </svg>
                    Szerkesztés
                  </button>

                  <!-- Divider -->
                  <div class="my-1 border-t border-gray-200 dark:border-gray-700"></div>

                  <!-- Pending Review Actions -->
                  <template v-if="estate.status === 'pending_review'">
                    <button
                      class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-green-600 hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900/20"
                      @click="
                        handleApprove(estate);
                        closeDropdown();
                      "
                    >
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                      </svg>
                      Ellenőrzés
                    </button>
                    <button
                      class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                      @click="
                        openRejectDialog(estate);
                        closeDropdown();
                      "
                    >
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"
                        />
                      </svg>
                      Elutasítás
                    </button>
                  </template>

                  <!-- Admin Review Actions -->
                  <template v-if="estate.status === 'approved' && estate.admin_review_status === 'pending'">
                    <button
                      class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-green-600 hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900/20"
                      @click="
                        handleAdminApprove(estate);
                        closeDropdown();
                      "
                    >
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                      </svg>
                      Ellenőrizve
                    </button>
                    <button
                      class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/20"
                      @click="
                        openAdminSuggestionsDialog(estate);
                        closeDropdown();
                      "
                    >
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                        />
                      </svg>
                      Javaslatok küldése
                    </button>
                    <button
                      class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                      @click="
                        openAdminReturnDialog(estate);
                        closeDropdown();
                      "
                    >
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"
                        />
                      </svg>
                      Visszavonás piszkozatba
                    </button>
                  </template>

                  <!-- Highlights for approved estates -->
                  <template v-if="estate.status === 'approved' && estate.admin_review_status !== 'pending'">
                    <button
                      class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-amber-600 hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-900/20"
                      @click="
                        openManageHighlightsDialog(estate);
                        closeDropdown();
                      "
                    >
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                        />
                      </svg>
                      Kiemelések kezelése
                    </button>
                  </template>
                </div>
              </Transition>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="p-8 text-center sm:p-12">
        <div class="flex flex-col items-center space-y-4">
          <div
            class="flex h-14 w-14 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-700 sm:h-16 sm:w-16"
          >
            <svg class="h-7 w-7 text-gray-400 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
              />
            </svg>
          </div>
          <div>
            <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
              {{ getEmptyTitle() }}
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 sm:text-base">
              {{ getEmptyDescription() }}
            </p>
          </div>
          <NuxtLink
            v-if="activeTab === 'all' && !searchQuery"
            to="/ingatlan/create"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Új ingatlan hozzáadása
          </NuxtLink>
        </div>
      </div>

      <!-- Pagination -->
      <div
        v-if="apiResponse && apiResponse.meta.last_page > 1"
        class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700 sm:px-6"
      >
        <div class="hidden sm:block">
          <p class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">{{ apiResponse.meta.from }}</span>
            -
            <span class="font-medium">{{ apiResponse.meta.to }}</span>
            /
            <span class="font-medium">{{ apiResponse.meta.total }}</span>
            ingatlan
          </p>
        </div>
        <div class="flex flex-1 items-center justify-between gap-2 sm:justify-end">
          <button
            :disabled="apiResponse.meta.current_page <= 1"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="changePage(apiResponse.meta.current_page - 1)"
          >
            Előző
          </button>

          <!-- Page Numbers -->
          <div class="hidden items-center gap-1 sm:flex">
            <template v-for="page in paginationPages" :key="page">
              <span v-if="page === '...'" class="px-2 py-2 text-sm text-gray-400 dark:text-gray-500"> ... </span>
              <button
                v-else
                class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg text-sm font-medium transition-colors"
                :class="
                  page === apiResponse.meta.current_page
                    ? 'bg-blue-600 text-white'
                    : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700'
                "
                @click="changePage(page as number)"
              >
                {{ page }}
              </button>
            </template>
          </div>

          <!-- Mobile: Current page indicator -->
          <span class="text-sm text-gray-600 dark:text-gray-400 sm:hidden">
            {{ apiResponse.meta.current_page }} / {{ apiResponse.meta.last_page }}
          </span>

          <button
            :disabled="apiResponse.meta.current_page >= apiResponse.meta.last_page"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="changePage(apiResponse.meta.current_page + 1)"
          >
            Következő
          </button>
        </div>
      </div>
    </div>

    <!-- Reject Reason Dialog -->
    <RejectReasonDialog
      ref="rejectDialogRef"
      v-model="showRejectDialog"
      :estate="selectedProperty"
      @reject="handleReject"
    />

    <!-- Manage Highlights Dialog -->
    <UIModal v-model="showManageHighlightsDialog" title="Kiemelések kezelése" size="lg" show-close close-on-backdrop>
      <div class="space-y-4">
        <!-- Current Property Info -->
        <div
          v-if="selectedProperty"
          class="rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-800"
        >
          <div class="text-sm font-medium text-gray-900 dark:text-white">{{ selectedProperty.name }}</div>
          <div class="text-xs text-gray-600 dark:text-gray-400">{{ selectedProperty.location?.name }}</div>
        </div>

        <!-- Current Highlights -->
        <div v-if="selectedPropertyHighlights.length > 0" class="mb-4">
          <p class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Aktív kiemelések:</p>
          <div class="flex flex-wrap gap-2">
            <UIBadge v-for="highlight in selectedPropertyHighlights" :key="highlight.id" color="blue">
              <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                />
              </svg>
              {{ highlight.name }}
            </UIBadge>
          </div>
        </div>

        <!-- Highlight Types List -->
        <div class="space-y-2">
          <p class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Válassz kiemelési típust:</p>
          <div
            v-for="highlightType in availableHighlightTypes"
            :key="highlightType.id"
            class="flex items-center justify-between rounded-lg border border-gray-200 p-3 transition-colors hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600"
          >
            <div class="flex items-center gap-2">
              <svg
                :class="['h-4 w-4', hasHighlight(highlightType.id) ? 'text-amber-600' : 'text-gray-400']"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                />
              </svg>
              <div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ highlightType.name }}</p>
                <p class="text-xs text-gray-600 dark:text-gray-400">{{ highlightType.description }}</p>
              </div>
            </div>

            <UIButton
              v-if="!hasHighlight(highlightType.id)"
              variant="outline"
              size="sm"
              @click="handleAddHighlightQuick(highlightType)"
            >
              <template #icon-left>
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
              </template>
              Hozzáadás
            </UIButton>
            <UIButton
              v-else
              variant="danger"
              size="sm"
              :loading="isManagingHighlight"
              @click="handleRemoveHighlightQuick(highlightType)"
            >
              <template #icon-left>
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </template>
              Eltávolítás
            </UIButton>
          </div>
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end">
          <UIButton variant="outline" @click="closeManageHighlightsDialog"> Bezárás </UIButton>
        </div>
      </template>
    </UIModal>

    <!-- Admin Suggestions Dialog -->
    <UIModal v-model="showAdminSuggestionsDialog" title="Javaslatok küldése" size="lg" show-close close-on-backdrop>
      <div class="space-y-4">
        <p class="text-sm text-gray-500 dark:text-gray-400">
          Adj meg javaslatokat a hirdetőnek. A hirdetés élő marad, de emailt kap a változtatási javaslatokról.
        </p>

        <div class="flex flex-wrap gap-2">
          <UIButton
            v-for="tpl in suggestionTemplates"
            :key="tpl.label"
            size="sm"
            variant="outline"
            @click="adminSuggestions = tpl.text"
          >
            {{ tpl.label }}
          </UIButton>
        </div>

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">Javaslatok</label>
          <textarea
            v-model="adminSuggestions"
            rows="6"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
            placeholder="Írd le a javaslataidat..."
          ></textarea>
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" @click="closeAdminSuggestionsDialog"> Mégse </UIButton>
          <UIButton
            :disabled="!adminSuggestions || adminSuggestions.length < 10 || processingAdminAction"
            :loading="processingAdminAction"
            @click="sendAdminSuggestions"
          >
            Küldés
          </UIButton>
        </div>
      </template>
    </UIModal>

    <!-- Admin Return to Draft Dialog -->
    <UIModal v-model="showAdminReturnDialog" title="Visszavonás piszkozatba" size="lg" show-close close-on-backdrop>
      <div class="space-y-4">
        <p class="text-sm text-red-600 dark:text-red-400">
          <strong>Figyelem!</strong> A hirdetés visszakerül piszkozatba és nem lesz látható.
        </p>

        <div class="flex flex-wrap gap-2">
          <UIButton
            v-for="tpl in returnTemplates"
            :key="tpl.label"
            size="sm"
            variant="outline"
            @click="adminReturnReason = tpl.text"
          >
            {{ tpl.label }}
          </UIButton>
        </div>

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">Indoklás</label>
          <textarea
            v-model="adminReturnReason"
            rows="6"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
            placeholder="Írd le az indoklást..."
          ></textarea>
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" @click="closeAdminReturnDialog"> Mégse </UIButton>
          <UIButton
            variant="danger"
            :disabled="!adminReturnReason || adminReturnReason.length < 10 || processingAdminAction"
            :loading="processingAdminAction"
            @click="returnAdminToDraft"
          >
            Visszavonás
          </UIButton>
        </div>
      </template>
    </UIModal>

    <!-- Estate Detail Modal -->
    <EstateDetailModal
      v-model="showDetailModal"
      :estate="selectedEstateForDetail"
      @approve="handleDetailModalApprove"
      @suggestions="handleDetailModalSuggestions"
      @return="handleDetailModalReturn"
      @edit="handleDetailModalEdit"
    />
  </div>
</template>

<script setup lang="ts">
import type { VNode } from 'vue';
import type { Estate, EstateApiResponse, EstateStatus } from '~/types/estate';
import type { EstateWithHighlights, HighlightType } from '~/composables/useHighlightTypes';
import { useAdminProperties } from '~/composables/useAdminProperties';
import { useHighlightTypes } from '~/composables/useHighlightTypes';

// Meta
definePageMeta({
  layout: 'default',
  title: 'Estates',
});

// Composables
const { api } = useApi();
const { fetchAdminProperties, approveProperty, rejectProperty, getPropertyCounts } = useAdminProperties();
const { fetchHighlightTypes, addHighlight, removeHighlight, getEstateHighlights } = useHighlightTypes();
const toast = useToast();

// State
const activeTab = ref<EstateStatus | 'all'>('all');
const currentPage = ref(1);
const searchQuery = ref('');
const apiResponse = ref<EstateApiResponse | null>(null);
const pending = ref(false);
const viewMode = ref<'cards' | 'table'>('cards');
const counts = ref({
  all: 0,
  pending_admin_review: 0,
  approved: 0,
  returned_to_draft: 0,
  archived: 0,
});
const showRejectDialog = ref(false);
const selectedProperty = ref<EstateWithHighlights | null>(null);
const rejectDialogRef = ref<InstanceType<typeof HTMLElement> | null>(null);

// Advanced search state
const categories = ref<{ id: number; name: string; slug: string }[]>([]);
const locations = ref<{ id: string; name: string }[]>([]);
const advancedFilters = ref<Record<string, string | number | boolean | string[]>>({});
const showAdvancedSearch = ref(false);
const advancedFilterCount = ref(0);

// Highlight management state
const showManageHighlightsDialog = ref(false);

// Detail modal state
const showDetailModal = ref(false);
const selectedEstateForDetail = ref<Estate | null>(null);
const availableHighlightTypes = ref<HighlightType[]>([]);
const isManagingHighlight = ref(false);

// Admin review state
const showAdminSuggestionsDialog = ref(false);
const showAdminReturnDialog = ref(false);
const adminSuggestions = ref('');
const adminReturnReason = ref('');
const processingAdminAction = ref(false);

// Dropdown state
const openDropdownId = ref<number | null>(null);

// Tabs configuration
const tabs = [
  { value: 'all', label: 'Összes' },
  { value: 'pending_admin_review', label: 'Ellenőrzésre vár' },
  { value: 'approved', label: 'Ellenőrizve' },
  { value: 'returned_to_draft', label: 'Visszaküldve' },
  { value: 'archived', label: 'Törölt' },
];

// Templates from settings
const { suggestionTemplates, rejectionTemplates: returnTemplates, loadTemplates } = useReviewTemplates();

// Load properties
const loadProperties = async () => {
  pending.value = true;
  try {
    const status = activeTab.value === 'all' ? undefined : (activeTab.value as EstateStatus);

    // Build filters including search query
    const filters = { ...advancedFilters.value };
    if (searchQuery.value && searchQuery.value.trim()) {
      filters.search = searchQuery.value.trim();
    }

    const response = await fetchAdminProperties(status, currentPage.value, filters);
    apiResponse.value = response;
  } catch (error) {
    console.error('Error loading properties:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült betölteni az ingatlanokat',
      color: 'error',
    });
  } finally {
    pending.value = false;
  }
};

// Load counts
const loadCounts = async () => {
  try {
    const result = await getPropertyCounts();
    counts.value = result;
  } catch (error) {
    console.error('Error loading counts:', error);
  }
};

// Load categories for advanced search
const loadCategories = async () => {
  try {
    const categoriesStore = useCategoriesStore();
    await categoriesStore.fetchCategories(true);
    categories.value = categoriesStore.categories;
  } catch (error) {
    console.error('Error loading categories:', error);
  }
};

// Load locations for advanced search
const loadLocations = async () => {
  try {
    const locationsStore = useLocationsStore();
    await locationsStore.fetchLocations(true);
    locations.value = locationsStore.locations;
  } catch (error) {
    console.error('Error loading locations:', error);
  }
};

// Handle advanced search
const handleAdvancedSearch = async (filters: Record<string, string | number | boolean | string[]>) => {
  advancedFilters.value = filters;
  currentPage.value = 1;
  await loadProperties();
};

// Debounced search
let searchTimeout: ReturnType<typeof setTimeout> | null = null;
const debouncedSearch = () => {
  if (searchTimeout) {
    clearTimeout(searchTimeout);
  }
  searchTimeout = setTimeout(async () => {
    currentPage.value = 1;
    await loadProperties();
  }, 300);
};

// Clear all filters
const clearAllFilters = async () => {
  advancedFilters.value = {};
  searchQuery.value = '';
  currentPage.value = 1;
  await loadProperties();
};

// Computed
const estates = computed(() => apiResponse.value?.data || []);

// Filter out any empty/invalid estate records that may come from the API
const filteredEstates = computed(() => estates.value.filter((estate) => estate && estate.id));

// Pagination pages computed - generates page numbers with ellipsis
const paginationPages = computed(() => {
  if (!apiResponse.value) return [];
  const current = apiResponse.value.meta.current_page;
  const last = apiResponse.value.meta.last_page;
  const delta = 1; // Number of pages to show around current page
  const pages: (number | string)[] = [];

  // Always show first page
  pages.push(1);

  // Calculate range around current page
  const rangeStart = Math.max(2, current - delta);
  const rangeEnd = Math.min(last - 1, current + delta);

  // Add ellipsis after first page if needed
  if (rangeStart > 2) {
    pages.push('...');
  }

  // Add pages in range
  for (let i = rangeStart; i <= rangeEnd; i++) {
    pages.push(i);
  }

  // Add ellipsis before last page if needed
  if (rangeEnd < last - 1) {
    pages.push('...');
  }

  // Always show last page (if more than 1 page)
  if (last > 1) {
    pages.push(last);
  }

  return pages;
});

// Actions
const viewPropertyDetails = (estate: Estate) => {
  selectedEstateForDetail.value = estate;
  showDetailModal.value = true;
};

// Detail modal handlers
const handleDetailModalApprove = async (estate: Estate) => {
  await handleAdminApprove(estate);
  showDetailModal.value = false;
};

const handleDetailModalSuggestions = (estate: Estate) => {
  showDetailModal.value = false;
  openAdminSuggestionsDialog(estate);
};

const handleDetailModalReturn = (estate: Estate) => {
  showDetailModal.value = false;
  openAdminReturnDialog(estate);
};

const handleDetailModalEdit = (estate: Estate) => {
  showDetailModal.value = false;
  editProperty(estate);
};

const editProperty = (estate: Estate) => {
  navigateTo(`/ingatlan/edit/${estate.id}`);
};

const handleApprove = async (estate: Estate) => {
  try {
    await approveProperty(estate.id);
    toast.add({
      title: 'Ellenőrizve!',
      description: 'A hirdetés most látható a weboldalon.',
      color: 'success',
    });

    await Promise.all([loadProperties(), loadCounts()]);
  } catch (error) {
    console.error('Error approving property:', error);
    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült ellenőrizni az ingatlant',
      color: 'error',
    });
  }
};

const openRejectDialog = (estate: Estate) => {
  selectedProperty.value = estate;
  showRejectDialog.value = true;
};

const handleReject = async (estate: Estate, reason: string) => {
  try {
    await rejectProperty(estate.id, reason);

    showRejectDialog.value = false;
    if (rejectDialogRef.value) {
      rejectDialogRef.value.reset();
    }

    await Promise.all([loadProperties(), loadCounts()]);

    toast.add({
      title: 'Elutasítva',
      description: 'A felhasználó értesítést kapott az elutasítás okáról.',
      color: 'success',
    });
  } catch (error) {
    console.error('Error rejecting property:', error);

    if (rejectDialogRef.value) {
      rejectDialogRef.value.reset();
    }

    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült elutasítani az ingatlant',
      color: 'error',
    });
  }
};

const changePage = async (page: number) => {
  currentPage.value = page;
  await loadProperties();
};

// Computed properties for highlights
const selectedPropertyHighlights = computed(() => {
  return selectedProperty.value ? getEstateHighlights(selectedProperty.value) : [];
});

const hasHighlight = (highlightTypeId: number): boolean => {
  if (!selectedProperty.value?.highlight_types) return false;
  return selectedProperty.value.highlight_types.some((ht) => ht.id === highlightTypeId);
};

// Highlight management functions
const openManageHighlightsDialog = (estate: Estate) => {
  selectedProperty.value = estate as EstateWithHighlights;
  showManageHighlightsDialog.value = true;
};

const closeManageHighlightsDialog = () => {
  showManageHighlightsDialog.value = false;
  selectedProperty.value = null;
};

const handleAddHighlightQuick = async (highlightType: HighlightType) => {
  if (!selectedProperty.value) return;

  try {
    isManagingHighlight.value = true;

    await addHighlight(selectedProperty.value.id, highlightType.id, null, null, 0);

    toast.add({
      title: 'Kiemelés hozzáadva',
      description: `${selectedProperty.value.name} hozzáadva: ${highlightType.name}`,
    });

    await loadProperties();

    const updatedEstate = estates.value.find((e) => e.id === selectedProperty.value?.id);
    if (updatedEstate) {
      selectedProperty.value = updatedEstate as EstateWithHighlights;
    }
  } catch (error) {
    console.error('Error adding highlight:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült hozzáadni a kiemelést',
    });
  } finally {
    isManagingHighlight.value = false;
  }
};

const handleRemoveHighlightQuick = async (highlightType: HighlightType) => {
  if (!selectedProperty.value) return;

  try {
    isManagingHighlight.value = true;

    await removeHighlight(selectedProperty.value.id, highlightType.id);

    toast.add({
      title: 'Kiemelés eltávolítva',
      description: `${selectedProperty.value.name} eltávolítva: ${highlightType.name}`,
    });

    await loadProperties();

    const updatedEstate = estates.value.find((e) => e.id === selectedProperty.value?.id);
    if (updatedEstate) {
      selectedProperty.value = updatedEstate as EstateWithHighlights;
    }
  } catch (error) {
    console.error('Error removing highlight:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült eltávolítani a kiemelést',
    });
  } finally {
    isManagingHighlight.value = false;
  }
};

// Load highlight types
const loadHighlightTypes = async () => {
  try {
    availableHighlightTypes.value = await fetchHighlightTypes();
  } catch (error) {
    console.error('Error loading highlight types:', error);
  }
};

// Admin review actions
const handleAdminApprove = async (estate: Estate) => {
  processingAdminAction.value = true;
  try {
    await api(`/estates/${estate.id}/admin-review/approve`, {
      method: 'POST',
    });

    toast.add({
      title: 'Siker',
      description: 'Hirdetés ellenőrizve!',
      color: 'success',
    });

    await Promise.all([loadProperties(), loadCounts()]);
  } catch (error) {
    console.error('Failed to approve estate:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült ellenőrizni a hirdetést',
      color: 'error',
    });
  } finally {
    processingAdminAction.value = false;
  }
};

const openAdminSuggestionsDialog = (estate: Estate) => {
  selectedProperty.value = estate as EstateWithHighlights;
  adminSuggestions.value = '';
  showAdminSuggestionsDialog.value = true;
};

const closeAdminSuggestionsDialog = () => {
  showAdminSuggestionsDialog.value = false;
  selectedProperty.value = null;
  adminSuggestions.value = '';
};

const sendAdminSuggestions = async () => {
  if (!selectedProperty.value || !adminSuggestions.value) return;

  processingAdminAction.value = true;
  try {
    await api(`/estates/${selectedProperty.value.id}/admin-review/suggestions`, {
      method: 'POST',
      body: { suggestions: adminSuggestions.value },
    });

    toast.add({
      title: 'Siker',
      description: 'Javaslatok elküldve a hirdetőnek!',
      color: 'success',
    });

    closeAdminSuggestionsDialog();
    await Promise.all([loadProperties(), loadCounts()]);
  } catch (error) {
    console.error('Failed to send suggestions:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült elküldeni a javaslatokat',
      color: 'error',
    });
  } finally {
    processingAdminAction.value = false;
  }
};

const openAdminReturnDialog = (estate: Estate) => {
  selectedProperty.value = estate as EstateWithHighlights;
  adminReturnReason.value = '';
  showAdminReturnDialog.value = true;
};

const closeAdminReturnDialog = () => {
  showAdminReturnDialog.value = false;
  selectedProperty.value = null;
  adminReturnReason.value = '';
};

const returnAdminToDraft = async () => {
  if (!selectedProperty.value || !adminReturnReason.value) return;

  processingAdminAction.value = true;
  try {
    await api(`/estates/${selectedProperty.value.id}/admin-review/return-to-draft`, {
      method: 'POST',
      body: { reason: adminReturnReason.value },
    });

    toast.add({
      title: 'Siker',
      description: 'Hirdetés visszavonva és piszkozatba helyezve!',
      color: 'success',
    });

    closeAdminReturnDialog();
    await Promise.all([loadProperties(), loadCounts()]);
  } catch (error) {
    console.error('Failed to return to draft:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült visszavonni a hirdetést',
      color: 'error',
    });
  } finally {
    processingAdminAction.value = false;
  }
};

// Dropdown functions
const toggleDropdown = (id: number, event: Event) => {
  event.stopPropagation();
  openDropdownId.value = openDropdownId.value === id ? null : id;
};

const closeDropdown = () => {
  openDropdownId.value = null;
};

// Close dropdown on outside click
const handleGlobalClick = () => {
  if (openDropdownId.value !== null) {
    closeDropdown();
  }
};

// Table view helper functions
const getEstateImage = (estate: Estate) => {
  if (estate.photos && estate.photos.length > 0) {
    return estate.photos[0]?.thumbnail || estate.photos[0]?.url;
  }
  if (estate.image) {
    return estate.image;
  }
  // SVG placeholder with house icon
  return `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect fill='%23e5e7eb' width='400' height='300'/%3E%3Cpath d='M200 80l-80 60v100h160V140l-80-60zm-40 140v-50h30v50h-30zm50 0v-50h30v50h-30z' fill='%239ca3af'/%3E%3C/svg%3E`;
};

const formatTableDate = (dateString: string) => {
  const date = new Date(dateString);
  return new Intl.DateTimeFormat('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  }).format(date);
};

const formatTablePrice = (price: string | number) => {
  const numPrice = typeof price === 'string' ? parseFloat(price) : price;
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(numPrice);
};

const getTableStatusLabel = (estate: Estate) => {
  if (!estate.status) return 'Ismeretlen';

  if (estate.status === 'approved') {
    if (estate.admin_review_status === 'pending') {
      return 'Ellenőrzésre vár';
    }
    return 'Ellenőrizve';
  }

  if (estate.status === 'draft' || estate.status === 'returned_to_draft') {
    return 'Piszkozat';
  }

  if (estate.status === 'archived') {
    return 'Törölt';
  }

  if (estate.status === 'pending_review') {
    return 'Várakozik';
  }

  return estate.status;
};

const getTableStatusVariant = (
  estate: Estate,
): 'warning' | 'success' | 'danger' | 'neutral' | 'primary' | 'secondary' | 'info' => {
  if (!estate.status) return 'neutral';

  if (estate.status === 'approved') {
    if (estate.admin_review_status === 'pending') {
      return 'warning';
    }
    return 'success';
  }

  if (estate.status === 'pending_review') {
    return 'warning';
  }

  if (estate.status === 'rejected' || estate.status === 'returned_to_draft') {
    return 'danger';
  }

  if (estate.status === 'archived') {
    return 'neutral';
  }

  return 'neutral';
};

const _hasEstateHighlights = (estate: Estate) => {
  const highlights = getEstateHighlights(estate as EstateWithHighlights);
  return highlights.length > 0 || estate.is_featured;
};

const hasHomepageHighlight = (estate: Estate): boolean => {
  const highlights = getEstateHighlights(estate as EstateWithHighlights);
  return highlights.some((h) => h.slug === 'homepage');
};

// Empty states
const _getEmptyIconComponent = () => {
  const icons: Record<string, { render: () => VNode }> = {
    pending_review: {
      render: () =>
        h('svg', { fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
          h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
          }),
        ]),
    },
    approved: {
      render: () =>
        h('svg', { fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
          h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
          }),
        ]),
    },
    rejected: {
      render: () =>
        h('svg', { fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
          h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
          }),
        ]),
    },
    draft: {
      render: () =>
        h('svg', { fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
          h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
          }),
        ]),
    },
    archived: {
      render: () =>
        h('svg', { fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
          h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4',
          }),
        ]),
    },
    default: {
      render: () =>
        h('svg', { fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
          h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
          }),
        ]),
    },
  };
  return icons[activeTab.value] || icons.default;
};

const getEmptyTitle = () => {
  if (searchQuery.value) {
    return 'Nincs találat';
  }
  switch (activeTab.value) {
    case 'pending_review':
      return 'Nincs várakozó ingatlan';
    case 'approved':
      return 'Nincs ellenőrzött ingatlan';
    case 'rejected':
      return 'Nincs elutasított ingatlan';
    case 'draft':
      return 'Nincs piszkozat';
    case 'archived':
      return 'Nincs archivált ingatlan';
    default:
      return 'Nincs ingatlan';
  }
};

const getEmptyDescription = () => {
  if (searchQuery.value) {
    return 'Próbáljon meg más keresési feltételekkel.';
  }
  switch (activeTab.value) {
    case 'pending_review':
      return 'Jelenleg nincs felülvizsgálatra váró ingatlan.';
    case 'approved':
      return 'Még nincs ellenőrzött ingatlan a rendszerben.';
    case 'rejected':
      return 'Még nincs elutasított ingatlan.';
    case 'draft':
      return 'Nincs piszkozat állapotú ingatlan.';
    case 'archived':
      return 'Nincs archivált ingatlan.';
    default:
      return 'Még nincs ingatlan a rendszerben.';
  }
};

// Watchers
watch(activeTab, () => {
  currentPage.value = 1;
  searchQuery.value = '';
  loadProperties();
});

// Watch for search query changes - debounced API search
watch(searchQuery, () => {
  debouncedSearch();
});

// Watch for route query changes (from sidebar navigation)
const route = useRoute();
watch(
  () => route.query.status,
  (newStatus) => {
    if (newStatus) {
      const status = newStatus as EstateStatus | 'all';
      if (
        [
          'all',
          'pending_admin_review',
          'approved',
          'returned_to_draft',
          'archived',
          'pending_review',
          'rejected',
          'draft',
        ].includes(status)
      ) {
        if (activeTab.value !== status) {
          activeTab.value = status;
        }
      }
    } else {
      // No status query = show all
      if (activeTab.value !== 'all') {
        activeTab.value = 'all';
      }
    }
  },
);

// Watch for user_id query changes
watch(
  () => route.query.user_id,
  async (newUserId) => {
    if (newUserId) {
      advancedFilters.value = { ...advancedFilters.value, user_id: newUserId };
    } else {
      const { user_id: _user_id, ...rest } = advancedFilters.value;
      advancedFilters.value = rest;
    }
    currentPage.value = 1;
    await loadProperties();
  },
);

// Watch viewMode changes and save to localStorage
watch(viewMode, (newMode) => {
  if (import.meta.client) {
    localStorage.setItem('ingatlan-view-mode', newMode);
  }
});

// Load on mount
onMounted(async () => {
  // Load templates from settings
  loadTemplates();

  // Load viewMode from localStorage
  const savedViewMode = localStorage.getItem('ingatlan-view-mode');
  if (savedViewMode === 'cards' || savedViewMode === 'table') {
    viewMode.value = savedViewMode;
  }

  if (route.query.status) {
    const status = route.query.status as EstateStatus | 'all';
    if (
      [
        'all',
        'pending_admin_review',
        'approved',
        'returned_to_draft',
        'archived',
        'pending_review',
        'rejected',
        'draft',
      ].includes(status)
    ) {
      activeTab.value = status;
    }
  }

  // Apply user_id filter from query params
  if (route.query.user_id) {
    advancedFilters.value = { ...advancedFilters.value, user_id: route.query.user_id };
  }

  // Add global click listener for dropdown
  document.addEventListener('click', handleGlobalClick);

  await Promise.all([loadProperties(), loadCounts(), loadHighlightTypes(), loadCategories(), loadLocations()]);
});

onUnmounted(() => {
  document.removeEventListener('click', handleGlobalClick);
});
</script>
