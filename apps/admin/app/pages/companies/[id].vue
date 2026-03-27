<template>
  <div class="space-y-6 min-w-0 overflow-hidden">
    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center p-12">
      <svg class="w-8 h-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
        ></path>
      </svg>
    </div>

    <!-- Error State -->
    <UICard v-else-if="error">
      <div class="flex items-center gap-3 p-6">
        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <div>
          <h3 class="text-lg font-semibold text-red-900 dark:text-red-300">Error Loading Company Data</h3>
          <p class="text-red-700 dark:text-red-400 mt-1">{{ error }}</p>
        </div>
      </div>
    </UICard>

    <!-- Company Details -->
    <div v-else-if="company" class="space-y-6">
      <!-- Header Section -->
      <UIPageHeader
        :title="company.name"
        :description="company.email || 'No email provided'"
        :breadcrumbs="[{ label: 'Companies', to: '/companies' }, { label: company.name }]"
      >
        <template #actions>
          <div class="flex items-center gap-3">
            <UIButton variant="outline" @click="editCompany">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
              Edit
            </UIButton>
            <UIButton v-if="company.phone" variant="primary" :href="`tel:${company.phone}`">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                />
              </svg>
              Call
            </UIButton>
          </div>
        </template>
      </UIPageHeader>

      <!-- Company Header Card -->
      <UICard>
        <div class="p-6">
          <div class="flex items-center gap-6">
            <!-- Company Avatar -->
            <div
              class="w-20 h-20 bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 rounded-2xl flex items-center justify-center text-white text-2xl font-bold"
            >
              {{ getInitials(company.name) }}
            </div>

            <div class="flex-1">
              <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ company.name }}</h1>
              <p class="text-gray-600 dark:text-gray-400 mt-1">{{ company.email || 'No email provided' }}</p>
              <div class="flex gap-2 mt-3">
                <UIBadge color="primary">Company</UIBadge>
                <UIBadge v-if="company.vat_number" color="success">VAT Registered</UIBadge>
              </div>
            </div>
          </div>
        </div>
      </UICard>

      <!-- Details Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Company Information -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-2 mb-6">
              <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-blue-600 dark:text-blue-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Company Information</h3>
            </div>

            <div class="space-y-4">
              <div
                v-for="(field, key) in basicInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</div>
              </div>
            </div>
          </div>
        </UICard>

        <!-- Contact Details -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-2 mb-6">
              <div class="w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-green-600 dark:text-green-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Contact Details</h3>
            </div>

            <div class="space-y-4">
              <div
                v-for="(field, key) in contactInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3">
                  <a
                    v-if="field.isEmail && field.value !== 'Not provided'"
                    :href="`mailto:${field.value}`"
                    class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 font-medium hover:underline"
                  >
                    {{ field.value }}
                  </a>
                  <a
                    v-else-if="field.isPhone && field.value !== 'Not provided'"
                    :href="`tel:${field.value}`"
                    class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 font-medium hover:underline"
                  >
                    {{ field.value }}
                  </a>
                  <a
                    v-else-if="field.isWebsite && field.value !== 'Not provided'"
                    :href="field.value"
                    target="_blank"
                    class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 font-medium hover:underline"
                  >
                    {{ field.value }}
                  </a>
                  <span v-else class="text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</span>
                </div>
              </div>
            </div>
          </div>
        </UICard>

        <!-- Business Details -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-2 mb-6">
              <div class="w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-purple-600 dark:text-purple-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Business Details</h3>
            </div>

            <div class="space-y-4">
              <div
                v-for="(field, key) in businessInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</div>
              </div>
            </div>
          </div>
        </UICard>

        <!-- Address Information -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-2 mb-6">
              <div class="w-10 h-10 bg-orange-50 dark:bg-orange-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-orange-600 dark:text-orange-400"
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
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Address</h3>
            </div>

            <div class="space-y-4">
              <div
                v-for="(field, key) in addressInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</div>
              </div>
            </div>
          </div>
        </UICard>
      </div>

      <!-- Timeline Section -->
      <UICard>
        <div class="p-6">
          <div class="flex items-center gap-2 mb-6">
            <div class="w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
              <svg
                class="w-5 h-5 text-indigo-600 dark:text-indigo-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Company Timeline</h3>
          </div>

          <div class="space-y-6">
            <div class="flex items-start gap-4">
              <div
                class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-full flex items-center justify-center flex-shrink-0"
              >
                <svg
                  class="w-5 h-5 text-green-600 dark:text-green-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                  />
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900 dark:text-white">Company Created</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ formatDate(company.created_at) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Company was registered in the system</p>
              </div>
            </div>

            <div v-if="company.updated_at !== company.created_at" class="flex items-start gap-4">
              <div
                class="w-10 h-10 bg-amber-100 dark:bg-amber-900/50 rounded-full flex items-center justify-center flex-shrink-0"
              >
                <svg
                  class="w-5 h-5 text-amber-600 dark:text-amber-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                  />
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900 dark:text-white">Company Updated</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ formatDate(company.updated_at) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Company information was updated</p>
              </div>
            </div>
          </div>
        </div>
      </UICard>

      <!-- Description Section -->
      <UICard v-if="company.description">
        <div class="p-6">
          <div class="flex items-center gap-2 mb-6">
            <div class="w-10 h-10 bg-teal-50 dark:bg-teal-900/30 rounded-xl flex items-center justify-center">
              <svg
                class="w-5 h-5 text-teal-600 dark:text-teal-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Description</h3>
          </div>

          <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ company.description }}</p>
        </div>
      </UICard>

      <!-- Company Users Section -->
      <UICard>
        <div class="p-6">
          <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
              <div class="w-10 h-10 bg-cyan-50 dark:bg-cyan-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-cyan-600 dark:text-cyan-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Felhasználók</h3>
              <span
                class="ml-2 rounded-full bg-cyan-100 dark:bg-cyan-900/50 px-2.5 py-0.5 text-xs font-medium text-cyan-700 dark:text-cyan-300"
              >
                {{ companyUsers.length }}
              </span>
            </div>
            <button
              class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
              @click="showAddUserModal = true"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Felhasználó hozzáadása
            </button>
          </div>

          <!-- Loading state -->
          <div v-if="loadingUsers" class="flex justify-center py-8">
            <svg class="w-6 h-6 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
              ></path>
            </svg>
          </div>

          <!-- Users list -->
          <div v-else-if="companyUsers.length > 0" class="space-y-3">
            <div
              v-for="user in companyUsers"
              :key="user.id"
              class="flex items-center justify-between rounded-lg border border-gray-200 dark:border-gray-700 p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
            >
              <div class="flex items-center gap-3">
                <div
                  class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-sm font-bold"
                >
                  {{ getUserInitials(user) }}
                </div>
                <div>
                  <p class="font-medium text-gray-900 dark:text-white">
                    {{
                      user.first_name && user.last_name
                        ? `${user.first_name} ${user.last_name}`
                        : user.name || user.email
                    }}
                  </p>
                  <p class="text-sm text-gray-500 dark:text-gray-400">{{ user.email }}</p>
                </div>
              </div>
              <button
                :disabled="removingUserId === user.id"
                class="rounded-lg p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors disabled:opacity-50"
                title="Eltávolítás"
                @click="removeUserFromCompany(user)"
              >
                <svg v-if="removingUserId === user.id" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                  ></path>
                </svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

          <!-- Empty state -->
          <div v-else class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.5"
                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
              />
            </svg>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
              Nincsenek felhasználók hozzárendelve ehhez a céghez
            </p>
            <button
              class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400"
              @click="showAddUserModal = true"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Felhasználó hozzáadása
            </button>
          </div>
        </div>
      </UICard>
    </div>

    <!-- Add User Modal -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition-opacity duration-200"
        leave-active-class="transition-opacity duration-200"
        enter-from-class="opacity-0"
        leave-to-class="opacity-0"
      >
        <div v-if="showAddUserModal" class="fixed inset-0 z-[9999] overflow-y-auto">
          <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showAddUserModal = false"></div>

          <div class="flex min-h-full items-center justify-center p-4">
            <Transition
              enter-active-class="transition-all duration-200"
              leave-active-class="transition-all duration-200"
              enter-from-class="opacity-0 scale-95"
              leave-to-class="opacity-0 scale-95"
            >
              <div
                v-if="showAddUserModal"
                class="relative w-full max-w-md rounded-xl bg-white shadow-2xl dark:bg-gray-800"
                @click.stop
              >
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Felhasználó hozzáadása</h3>
                  <button
                    class="rounded-lg p-1 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                    @click="showAddUserModal = false"
                  >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>

                <!-- Body -->
                <div class="px-6 py-4">
                  <!-- Search input -->
                  <div class="mb-4">
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Felhasználó keresése
                    </label>
                    <input
                      v-model="userSearchQuery"
                      type="text"
                      placeholder="Email vagy név..."
                      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      @input="searchUsers"
                    />
                  </div>

                  <!-- Search results -->
                  <div class="max-h-64 overflow-y-auto">
                    <div v-if="searchingUsers" class="flex justify-center py-4">
                      <svg class="w-5 h-5 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle
                          class="opacity-25"
                          cx="12"
                          cy="12"
                          r="10"
                          stroke="currentColor"
                          stroke-width="4"
                        ></circle>
                        <path
                          class="opacity-75"
                          fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        ></path>
                      </svg>
                    </div>

                    <div v-else-if="searchResults.length > 0" class="space-y-2">
                      <button
                        v-for="user in searchResults"
                        :key="user.id"
                        :disabled="addingUserId === user.id || isUserInCompany(user.id)"
                        class="flex w-full items-center gap-3 rounded-lg border border-gray-200 dark:border-gray-700 p-3 text-left transition-colors hover:bg-gray-50 dark:hover:bg-gray-700 disabled:cursor-not-allowed disabled:opacity-50"
                        @click="addUserToCompany(user)"
                      >
                        <div
                          class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                        >
                          {{ getUserInitials(user) }}
                        </div>
                        <div class="flex-1 min-w-0">
                          <p class="font-medium text-gray-900 dark:text-white truncate">
                            {{
                              user.first_name && user.last_name
                                ? `${user.first_name} ${user.last_name}`
                                : user.name || user.email
                            }}
                          </p>
                          <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ user.email }}</p>
                        </div>
                        <div
                          v-if="isUserInCompany(user.id)"
                          class="text-xs text-green-600 dark:text-green-400 font-medium"
                        >
                          Már tag
                        </div>
                        <svg
                          v-else-if="addingUserId === user.id"
                          class="w-5 h-5 animate-spin text-blue-600"
                          fill="none"
                          viewBox="0 0 24 24"
                        >
                          <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4"
                          ></circle>
                          <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                          ></path>
                        </svg>
                        <svg v-else class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                          />
                        </svg>
                      </button>
                    </div>

                    <div
                      v-else-if="userSearchQuery.length >= 2"
                      class="text-center py-4 text-sm text-gray-500 dark:text-gray-400"
                    >
                      Nincs találat
                    </div>

                    <div v-else class="text-center py-4 text-sm text-gray-500 dark:text-gray-400">
                      Írj be legalább 2 karaktert a kereséshez
                    </div>
                  </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                  <button
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                    @click="showAddUserModal = false"
                  >
                    Bezárás
                  </button>
                </div>
              </div>
            </Transition>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { format, parseISO, isValid } from 'date-fns';
import { z } from 'zod';

// Define company schema using zod
const companyResponseSchema = z.object({
  data: z.object({
    id: z.number(),
    name: z.string(),
    email: z.string().email().nullable(),
    phone: z.string().nullable(),
    address: z.string().nullable(),
    city: z.string().nullable(),
    county: z.string().nullable(),
    zip: z.string().nullable(),
    website: z.string().nullable(),
    description: z.string().nullable().optional(),
    vat_number: z.string().nullable(),
    registration_number: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
    deleted_at: z.string().nullable().optional(),
  }),
});

type CompanyResponse = z.infer<typeof companyResponseSchema>;
type Company = CompanyResponse['data'];

interface CompanyUser {
  id: number;
  email: string;
  name?: string;
  first_name?: string;
  last_name?: string;
}

// Get company ID from route
const route = useRoute();
const router = useRouter();
const companyId = route.params.id;

// Import the auth store
const authStore = useAuthStore();

// API state
const company = ref<Company | null>(null);
const isLoading = ref(true);
const error = ref<string | null>(null);
const toast = useToast();

// Company users state
const companyUsers = ref<CompanyUser[]>([]);
const loadingUsers = ref(false);
const showAddUserModal = ref(false);
const userSearchQuery = ref('');
const searchResults = ref<CompanyUser[]>([]);
const searchingUsers = ref(false);
const addingUserId = ref<number | null>(null);
const removingUserId = ref<number | null>(null);
let searchTimeout: ReturnType<typeof setTimeout> | null = null;

// Get user initials
const getUserInitials = (user: CompanyUser) => {
  if (user.first_name && user.last_name) {
    return `${user.first_name.charAt(0)}${user.last_name.charAt(0)}`.toUpperCase();
  }
  if (user.name) {
    return user.name
      .split(' ')
      .map((part: string) => part.charAt(0))
      .join('')
      .toUpperCase()
      .slice(0, 2);
  }
  return user.email?.charAt(0).toUpperCase() || '?';
};

// Check if user is already in company
const isUserInCompany = (userId: number) => {
  return companyUsers.value.some((u) => u.id === userId);
};

// Fetch company users
const fetchCompanyUsers = async () => {
  const token = authStore.token;
  if (!token) return;

  loadingUsers.value = true;
  try {
    const apiUrl = `/api/companies/${companyId}/users`;

    const response = await fetch(apiUrl, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      console.error('Failed to fetch company users');
      return;
    }

    const data = await response.json();
    if (data.success) {
      companyUsers.value = data.data || [];
    }
  } catch (err) {
    console.error('Error fetching company users:', err);
  } finally {
    loadingUsers.value = false;
  }
};

// Search users
const searchUsers = () => {
  if (searchTimeout) {
    clearTimeout(searchTimeout);
  }

  if (userSearchQuery.value.length < 2) {
    searchResults.value = [];
    return;
  }

  searchTimeout = setTimeout(async () => {
    const token = authStore.token;
    if (!token) return;

    searchingUsers.value = true;
    try {
      const apiUrl = `/api/users?search=${encodeURIComponent(userSearchQuery.value)}`;

      const response = await fetch(apiUrl, {
        method: 'GET',
        headers: {
          Authorization: `Bearer ${token}`,
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
      });

      if (!response.ok) {
        console.error('Failed to search users');
        return;
      }

      const data = await response.json();
      searchResults.value = data.data || [];
    } catch (err) {
      console.error('Error searching users:', err);
    } finally {
      searchingUsers.value = false;
    }
  }, 300);
};

// Add user to company
const addUserToCompany = async (user: CompanyUser) => {
  const token = authStore.token;
  if (!token) return;

  addingUserId.value = user.id;
  try {
    const apiUrl = `/api/companies/${companyId}/users`;

    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({ user_id: user.id }),
    });

    const data = await response.json();

    if (!response.ok) {
      toast.add({
        title: 'Hiba',
        description: data.message || 'Nem sikerült hozzáadni a felhasználót',
        color: 'danger',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Felhasználó hozzáadva a céghez',
      color: 'success',
    });

    // Add user to the local list
    companyUsers.value.push(user);
  } catch (err) {
    console.error('Error adding user to company:', err);
    toast.add({
      title: 'Hiba',
      description: 'Hálózati hiba történt',
      color: 'danger',
    });
  } finally {
    addingUserId.value = null;
  }
};

// Remove user from company
const removeUserFromCompany = async (user: CompanyUser) => {
  const token = authStore.token;
  if (!token) return;

  removingUserId.value = user.id;
  try {
    const apiUrl = `/api/companies/${companyId}/users/${user.id}`;

    const response = await fetch(apiUrl, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    const data = await response.json();

    if (!response.ok) {
      toast.add({
        title: 'Hiba',
        description: data.message || 'Nem sikerült eltávolítani a felhasználót',
        color: 'danger',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Felhasználó eltávolítva a cégtől',
      color: 'success',
    });

    // Remove user from the local list
    companyUsers.value = companyUsers.value.filter((u) => u.id !== user.id);
  } catch (err) {
    console.error('Error removing user from company:', err);
    toast.add({
      title: 'Hiba',
      description: 'Hálózati hiba történt',
      color: 'danger',
    });
  } finally {
    removingUserId.value = null;
  }
};

// Navigate to edit page
const editCompany = async () => {
  await router.push(`/companies/${companyId}/edit`);
};

// Format date helper with better error handling
const formatDate = (dateString: string | null) => {
  if (!dateString) return 'Not available';

  try {
    const date = parseISO(dateString);
    if (!isValid(date)) {
      return 'Invalid date';
    }
    return format(date, 'PPP');
  } catch (err) {
    console.error('Error formatting date:', dateString, err);
    return 'Invalid date format';
  }
};

// Get initials from name
const getInitials = (name: string) => {
  return name
    .split(' ')
    .map((part) => part.charAt(0))
    .join('')
    .toUpperCase()
    .slice(0, 2);
};

// Computed properties for UI organization
const basicInfo = computed(() => {
  if (!company.value) return {};

  return {
    name: {
      label: 'Company Name',
      value: company.value.name,
    },
    id: {
      label: 'Company ID',
      value: company.value.id,
    },
    created: {
      label: 'Created At',
      value: formatDate(company.value.created_at),
    },
    updated: {
      label: 'Last Updated',
      value: formatDate(company.value.updated_at),
    },
  };
});

const contactInfo = computed(() => {
  if (!company.value) return {};

  return {
    email: {
      label: 'Email',
      value: company.value.email || 'Not provided',
      isEmail: !!company.value.email,
    },
    phone: {
      label: 'Phone',
      value: company.value.phone || 'Not provided',
      isPhone: !!company.value.phone,
    },
    website: {
      label: 'Website',
      value: company.value.website || 'Not provided',
      isWebsite: !!company.value.website,
    },
  };
});

const businessInfo = computed(() => {
  if (!company.value) return {};

  return {
    vatNumber: {
      label: 'VAT Number',
      value: company.value.vat_number || 'Not provided',
    },
    registrationNumber: {
      label: 'Registration Number',
      value: company.value.registration_number || 'Not provided',
    },
  };
});

const addressInfo = computed(() => {
  if (!company.value) return {};

  return {
    address: {
      label: 'Address',
      value: company.value.address || 'Not provided',
    },
    city: {
      label: 'City',
      value: company.value.city || 'Not provided',
    },
    county: {
      label: 'County',
      value: company.value.county || 'Not provided',
    },
    zip: {
      label: 'ZIP Code',
      value: company.value.zip || 'Not provided',
    },
  };
});

// Fetch company data
const fetchCompany = async () => {
  const token = authStore.token;
  if (!token) {
    error.value = 'Authentication token not found';
    isLoading.value = false;
    return;
  }

  isLoading.value = true;
  error.value = null;

  try {
    const apiUrl = `/api/companies/${companyId}`;

    const response = await fetch(apiUrl, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      error.value = `API request failed with status ${response.status}`;
      return;
    }

    const data = await response.json();
    const validatedResponse = companyResponseSchema.parse(data);
    company.value = validatedResponse.data;
  } catch (err) {
    console.error('Error fetching company:', err);
    error.value = err instanceof Error ? err.message : 'Failed to load company data. Please try again.';
  } finally {
    isLoading.value = false;
  }
};

// Fetch data when component mounts
onMounted(async () => {
  await fetchCompany();
  await fetchCompanyUsers();
});
</script>
