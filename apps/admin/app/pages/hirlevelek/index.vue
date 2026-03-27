<template>
  <div class="space-y-6">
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
            <li class="text-blue-600 dark:text-blue-400">Hírlevelek</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hírlevelek</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Hírlevél kampányok kezelése és küldése</p>
      </div>
      <NuxtLink
        to="/hirlevelek/create"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új hírlevél
      </NuxtLink>
    </div>

    <!-- Navigation Tabs -->
    <UINavTabs :tabs="newsletterTabs" />

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
      <!-- Total -->
      <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:p-6">
        <div class="flex items-center gap-3">
          <div
            class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 sm:h-12 sm:w-12"
          >
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
              />
            </svg>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Összes hírlevél</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white sm:text-2xl">{{ totalCount }}</p>
          </div>
        </div>
      </div>

      <!-- Draft -->
      <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:p-6">
        <div class="flex items-center gap-3">
          <div
            class="flex h-10 w-10 items-center justify-center rounded-lg bg-yellow-100 text-yellow-600 dark:bg-yellow-900/30 dark:text-yellow-400 sm:h-12 sm:w-12"
          >
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
              />
            </svg>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Tervezet</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white sm:text-2xl">{{ draftCount }}</p>
          </div>
        </div>
      </div>

      <!-- Scheduled -->
      <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:p-6">
        <div class="flex items-center gap-3">
          <div
            class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400 sm:h-12 sm:w-12"
          >
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Ütemezett</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white sm:text-2xl">{{ scheduledCount }}</p>
          </div>
        </div>
      </div>

      <!-- Sent -->
      <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:p-6">
        <div class="flex items-center gap-3">
          <div
            class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 sm:h-12 sm:w-12"
          >
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 sm:text-sm">Elküldött</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white sm:text-2xl">{{ sentCount }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:p-6">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Status Filter -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Státusz</label>
          <div class="relative">
            <select
              v-model="filters.status"
              class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
              @change="loadNewsletters()"
            >
              <option v-for="option in statusOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
              <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
          </div>
        </div>

        <!-- Type Filter -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Típus</label>
          <div class="relative">
            <select
              v-model="filters.type"
              class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
              @change="loadNewsletters()"
            >
              <option v-for="option in typeOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
              <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
          </div>
        </div>
      </div>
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
        <span>Betöltés...</span>
      </div>
    </div>

    <!-- Empty State -->
    <div
      v-else-if="newsletters.length === 0"
      class="rounded-xl border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800"
    >
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
        />
      </svg>
      <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Még nincs hírlevél</h3>
      <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Kezdd el az első hírlevél kampány létrehozásával</p>
      <NuxtLink
        to="/hirlevelek/create"
        class="mt-6 inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új hírlevél
      </NuxtLink>
    </div>

    <!-- Data Table -->
    <div v-else class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <!-- Desktop Table -->
      <div class="hidden overflow-x-auto lg:block">
        <table class="w-full">
          <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900">
            <tr>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Cím
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Típus
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Státusz
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Címzettek
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Megnyitva
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Létrehozva
              </th>
              <th
                class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Műveletek
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            <tr
              v-for="newsletter in newsletters"
              :key="newsletter.id"
              class="hover:bg-gray-50 dark:hover:bg-gray-700/50"
            >
              <td class="px-6 py-4">
                <div class="font-medium text-gray-900 dark:text-white">{{ newsletter.title }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ newsletter.subject }}</div>
              </td>
              <td class="px-6 py-4">
                <span
                  class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
                >
                  {{ getTypeLabel(newsletter.type) }}
                </span>
              </td>
              <td class="px-6 py-4">
                <span
                  class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                  :class="getStatusClasses(newsletter.status)"
                >
                  {{ getStatusLabel(newsletter.status) }}
                </span>
              </td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                {{ newsletter.sent_count || 0 }} / {{ newsletter.recipients_count || 0 }}
              </td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                {{ newsletter.opened_count || 0 }} ({{ getOpenRate(newsletter) }}%)
              </td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                {{ formatDate(newsletter.created_at) }}
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-end gap-1">
                  <!-- Statistics -->
                  <NuxtLink
                    :to="`/hirlevelek/${newsletter.id}/statistics`"
                    class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    title="Statisztika"
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                      />
                    </svg>
                  </NuxtLink>

                  <!-- Edit -->
                  <NuxtLink
                    v-if="newsletter.status === 'draft' || newsletter.status === 'scheduled'"
                    :to="`/hirlevelek/${newsletter.id}/edit`"
                    class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    title="Szerkesztés"
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                      />
                    </svg>
                  </NuxtLink>

                  <!-- Send -->
                  <button
                    v-if="newsletter.status === 'draft' || newsletter.status === 'scheduled'"
                    class="rounded-lg p-2 text-green-600 transition-colors hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900/20"
                    title="Küldés"
                    @click="sendNewsletter(newsletter)"
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                      />
                    </svg>
                  </button>

                  <!-- Delete -->
                  <button
                    v-if="newsletter.status === 'draft' || newsletter.status === 'scheduled'"
                    class="rounded-lg p-2 text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                    title="Törlés"
                    @click="deleteNewsletter(newsletter)"
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="divide-y divide-gray-200 dark:divide-gray-700 lg:hidden">
        <div v-for="newsletter in newsletters" :key="newsletter.id" class="p-4">
          <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h3 class="truncate font-medium text-gray-900 dark:text-white">{{ newsletter.title }}</h3>
              <p class="mt-1 truncate text-sm text-gray-500 dark:text-gray-400">{{ newsletter.subject }}</p>
            </div>
            <span
              class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
              :class="getStatusClasses(newsletter.status)"
            >
              {{ getStatusLabel(newsletter.status) }}
            </span>
          </div>

          <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
            <span
              class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
            >
              {{ getTypeLabel(newsletter.type) }}
            </span>
            <span>{{ newsletter.sent_count || 0 }} / {{ newsletter.recipients_count || 0 }} címzett</span>
            <span>{{ getOpenRate(newsletter) }}% megnyitás</span>
          </div>

          <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-700">
            <span class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(newsletter.created_at) }}</span>
            <div class="flex items-center gap-1">
              <NuxtLink
                :to="`/hirlevelek/${newsletter.id}/statistics`"
                class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                  />
                </svg>
              </NuxtLink>
              <NuxtLink
                v-if="newsletter.status === 'draft' || newsletter.status === 'scheduled'"
                :to="`/hirlevelek/${newsletter.id}/edit`"
                class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
              </NuxtLink>
              <button
                v-if="newsletter.status === 'draft' || newsletter.status === 'scheduled'"
                class="rounded-lg p-1.5 text-green-600 hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900/20"
                @click="sendNewsletter(newsletter)"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                  />
                </svg>
              </button>
              <button
                v-if="newsletter.status === 'draft' || newsletter.status === 'scheduled'"
                class="rounded-lg p-1.5 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                @click="deleteNewsletter(newsletter)"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div
        v-if="pagination && pagination.last_page > 1"
        class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700 sm:px-6"
      >
        <div class="hidden sm:block">
          <p class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">{{ pagination.from }}</span>
            -
            <span class="font-medium">{{ pagination.to }}</span>
            /
            <span class="font-medium">{{ pagination.total }}</span>
            találat
          </p>
        </div>
        <div class="flex flex-1 justify-between gap-2 sm:justify-end">
          <button
            :disabled="pagination.current_page <= 1"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="loadPage(pagination.current_page - 1)"
          >
            Előző
          </button>
          <button
            :disabled="pagination.current_page >= pagination.last_page"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="loadPage(pagination.current_page + 1)"
          >
            Következő
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const _route = useRoute();
const authStore = useAuthStore();
const _config = useRuntimeConfig();

interface Newsletter {
  id: number;
  title: string;
  subject: string;
  type: string;
  status: string;
  recipients_count: number;
  sent_count: number;
  opened_count: number;
  created_at: string;
}

interface PaginationData {
  total: number;
  current_page: number;
  last_page: number;
  from: number;
  to: number;
}

const loading = ref(true);
const newsletters = ref<Newsletter[]>([]);
const pagination = ref<PaginationData | null>(null);

const filters = ref({
  status: '',
  type: '',
});

const newsletterTabs = [
  { to: '/hirlevelek', label: 'Kampányok', exact: true },
  { to: '/hirlevelek/feliratkozok', label: 'Feliratkozók' },
  { to: '/hirlevelek/automatizaciok', label: 'Automatizációk' },
];

const statusOptions = [
  { value: '', label: 'Összes státusz' },
  { value: 'draft', label: 'Tervezet' },
  { value: 'scheduled', label: 'Ütemezett' },
  { value: 'sending', label: 'Küldés alatt' },
  { value: 'sent', label: 'Elküldve' },
  { value: 'failed', label: 'Sikertelen' },
];

const typeOptions = [
  { value: '', label: 'Összes típus' },
  { value: 'weekly', label: 'Heti összefoglaló' },
  { value: 'monthly', label: 'Havi összefoglaló' },
  { value: 'featured', label: 'Kiemelt ingatlanok' },
  { value: 'new_listings', label: 'Új hirdetések' },
  { value: 'manual', label: 'Egyedi' },
];

// Stats computed
const totalCount = computed(() => pagination.value?.total || newsletters.value.length);
const draftCount = computed(() => newsletters.value.filter((n) => n.status === 'draft').length);
const scheduledCount = computed(() => newsletters.value.filter((n) => n.status === 'scheduled').length);
const sentCount = computed(() => newsletters.value.filter((n) => n.status === 'sent').length);

async function loadNewsletters(page = 1) {
  loading.value = true;
  try {
    const queryParams = new URLSearchParams({ page: String(page) });
    if (filters.value.status) queryParams.append('status', filters.value.status);
    if (filters.value.type) queryParams.append('type', filters.value.type);

    const response = await fetch(`/api/newsletters?${queryParams}`, {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
    });
    const data = await response.json();

    if (data.data?.data) {
      newsletters.value = data.data.data;
      pagination.value = data.data.meta || null;
    } else {
      newsletters.value = data.data || [];
      pagination.value = null;
    }
  } catch (error: unknown) {
    console.error('Error loading newsletters:', error);
  } finally {
    loading.value = false;
  }
}

function loadPage(page: number) {
  loadNewsletters(page);
}

async function sendNewsletter(newsletter: Newsletter) {
  if (!confirm(`Biztosan el akarod küldeni a "${newsletter.title}" hírlevet?`)) {
    return;
  }

  try {
    const response = await fetch(`/api/newsletters/${newsletter.id}/send`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
    });

    if (!response.ok) {
      const data = await response.json();
      throw new Error(data.message || 'Hiba történt');
    }

    await loadNewsletters();
  } catch (error: unknown) {
    alert('Hiba: ' + (error instanceof Error ? error.message : 'Ismeretlen hiba'));
  }
}

async function deleteNewsletter(newsletter: Newsletter) {
  if (!confirm(`Biztosan törölni akarod a "${newsletter.title}" hírlevet?`)) {
    return;
  }

  try {
    const response = await fetch(`/api/newsletters/${newsletter.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
    });

    if (!response.ok) {
      const data = await response.json();
      throw new Error(data.message || 'Hiba történt');
    }

    await loadNewsletters();
  } catch (error: unknown) {
    alert('Hiba: ' + (error instanceof Error ? error.message : 'Ismeretlen hiba'));
  }
}

// Helpers
function getTypeLabel(type: string) {
  const labels: Record<string, string> = {
    weekly: 'Heti',
    monthly: 'Havi',
    featured: 'Kiemelt',
    new_listings: 'Új hirdetések',
    price_alert: 'Ár riasztás',
    manual: 'Egyedi',
  };
  return labels[type] || type;
}

function getStatusLabel(status: string) {
  const labels: Record<string, string> = {
    draft: 'Tervezet',
    scheduled: 'Ütemezett',
    sending: 'Küldés alatt',
    sent: 'Elküldve',
    failed: 'Sikertelen',
  };
  return labels[status] || status;
}

function getStatusClasses(status: string): string {
  const classes: Record<string, string> = {
    draft: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
    scheduled: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
    sending: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
    sent: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
    failed: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
  };
  return classes[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
}

function getOpenRate(newsletter: Newsletter) {
  if (!newsletter.sent_count) return 0;
  return Math.round((newsletter.opened_count / newsletter.sent_count) * 100);
}

function formatDate(date: string) {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
}

onMounted(() => {
  loadNewsletters();
});
</script>
