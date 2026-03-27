<template>
  <Teleport to="body">
    <Transition name="modal">
      <div v-if="modelValue" class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto p-4">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 transition-opacity" @click="closeModal" />

        <!-- Modal Content -->
        <div
          class="relative z-10 w-full max-w-7xl transform rounded-xl bg-white shadow-xl transition-all dark:bg-gray-800"
        >
          <!-- Header -->
          <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
              {{ estate?.name || 'Ingatlan részletek' }}
            </h3>
            <button
              class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200"
              @click="closeModal"
            >
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Body -->
          <div v-if="estate" class="max-h-[75vh] space-y-6 overflow-y-auto p-6">
            <!-- Estate Header -->
            <div class="space-y-4">
              <!-- Image Gallery -->
              <div v-if="estate.photos && estate.photos.length > 0" class="space-y-4">
                <!-- Main Image Display -->
                <div class="relative h-[400px] overflow-hidden rounded-xl bg-gray-900 sm:h-[500px]">
                  <img
                    :src="currentImage"
                    :alt="estate.name"
                    class="h-full w-full cursor-pointer object-contain"
                    @click="currentImageIndex = estate.photos.length > 0 ? currentImageIndex : 0"
                  />

                  <!-- Image Counter Badge -->
                  <div class="absolute right-4 top-4 rounded-full bg-black/70 px-3 py-1 text-sm text-white">
                    {{ currentImageIndex + 1 }} / {{ estate.photos.length }}
                  </div>

                  <!-- Navigation Arrows -->
                  <div
                    v-if="estate.photos.length > 1"
                    class="absolute inset-y-0 left-0 right-0 flex items-center justify-between px-4"
                  >
                    <button
                      class="flex h-12 w-12 items-center justify-center rounded-full bg-black/50 text-white transition-colors hover:bg-black/70"
                      @click="previousImage"
                    >
                      <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                      </svg>
                    </button>
                    <button
                      class="flex h-12 w-12 items-center justify-center rounded-full bg-black/50 text-white transition-colors hover:bg-black/70"
                      @click="nextImage"
                    >
                      <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                    </button>
                  </div>
                </div>

                <!-- Thumbnail Strip -->
                <div v-if="estate.photos.length > 1" class="overflow-x-auto">
                  <div class="flex gap-2 pb-2">
                    <button
                      v-for="(photo, index) in estate.photos"
                      :key="photo.id || index"
                      :class="[
                        'h-20 w-20 flex-shrink-0 overflow-hidden rounded-lg border-2 transition-all',
                        currentImageIndex === index
                          ? 'border-blue-500 ring-2 ring-blue-200 dark:ring-blue-800'
                          : 'border-gray-200 hover:border-gray-300 dark:border-gray-600',
                      ]"
                      @click="currentImageIndex = index"
                    >
                      <img
                        :src="photo.thumbnail || photo.url"
                        :alt="`Thumbnail ${index + 1}`"
                        class="h-full w-full object-cover"
                      />
                    </button>
                  </div>
                </div>
              </div>

              <!-- Placeholder if no images -->
              <div
                v-else
                class="relative flex h-[400px] items-center justify-center rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 sm:h-[500px]"
              >
                <svg class="h-24 w-24 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  />
                </svg>
              </div>

              <!-- Basic Info -->
              <div>
                <h2 class="mb-2 text-2xl font-bold text-gray-900 dark:text-white sm:text-3xl">{{ estate.name }}</h2>
                <div class="mb-4 text-2xl font-bold text-blue-600 dark:text-blue-400 sm:text-3xl">
                  {{ formatPrice(estate.price) }}
                </div>

                <div class="flex flex-wrap gap-4 text-sm text-gray-600 dark:text-gray-400">
                  <div class="flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                    <span>{{ estate.location?.name || `Helyszín #${estate.location_id}` }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                      />
                    </svg>
                    <span>{{ estate.category?.name || `Kategória #${estate.category_id}` }}</span>
                  </div>
                  <div v-if="estate.submitted_at" class="flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                      />
                    </svg>
                    <span>Beküldve: {{ formatDate(estate.submitted_at) }}</span>
                  </div>
                  <div v-if="estate.published_at" class="flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                      />
                    </svg>
                    <span>Publikálva: {{ formatDate(estate.published_at) }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 gap-6 lg:gap-10 lg:grid-cols-2">
              <!-- Property Information -->
              <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-4 flex items-center gap-2">
                  <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-900/30">
                    <svg
                      class="h-5 w-5 text-purple-600 dark:text-purple-400"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                      />
                    </svg>
                  </div>
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Ingatlan adatai</h3>
                </div>

                <div class="space-y-3">
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Ingatlan ID</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">{{ estate.id }}</div>
                  </div>
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Kategória</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">
                      {{ estate.category?.name || '-' }}
                    </div>
                  </div>
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Alkategória</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">
                      {{ estate.subcategory?.name || '-' }}
                    </div>
                  </div>
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Ár</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">
                      {{ formatPrice(estate.price) }}
                    </div>
                  </div>
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Státusz</div>
                    <div class="w-2/3">
                      <span
                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                        :class="getStatusClasses(estate.status)"
                      >
                        {{ getStatusLabel(estate.status) }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Description -->
              <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-4 flex items-center gap-2">
                  <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-900/30">
                    <svg
                      class="h-5 w-5 text-blue-600 dark:text-blue-400"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                      />
                    </svg>
                  </div>
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leírás</h3>
                </div>

                <p class="whitespace-pre-wrap text-gray-700 dark:text-gray-300">
                  {{ estate.description || 'Nincs leírás megadva.' }}
                </p>
              </div>

              <!-- Location Details -->
              <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-4 flex items-center gap-2">
                  <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 dark:bg-green-900/30">
                    <svg
                      class="h-5 w-5 text-green-600 dark:text-green-400"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
                      />
                    </svg>
                  </div>
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Helyszín adatok</h3>
                </div>

                <div class="space-y-3">
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Helyszín</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">
                      {{ estate.location?.name || '-' }}
                    </div>
                  </div>
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Cím</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">
                      {{ estate.address || 'Nincs megadva' }}
                    </div>
                  </div>
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Házszám</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">
                      {{ estate.house_number || 'Nincs megadva' }}
                    </div>
                  </div>
                  <div class="flex items-start border-b border-gray-100 py-2 last:border-0 dark:border-gray-700">
                    <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">Irányítószám</div>
                    <div class="w-2/3 text-sm font-medium text-gray-900 dark:text-white">
                      {{ estate.zip_code || 'Nincs megadva' }}
                    </div>
                  </div>
                </div>
              </div>

              <!-- Submitted By -->
              <div
                v-if="estate.user"
                class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800"
              >
                <div class="mb-4 flex items-center gap-2">
                  <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 dark:bg-orange-900/30">
                    <svg
                      class="h-5 w-5 text-orange-600 dark:text-orange-400"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                      />
                    </svg>
                  </div>
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Feltöltő adatai</h3>
                </div>

                <div class="space-y-4">
                  <div class="flex items-center gap-4">
                    <!-- Profile Picture or Initials -->
                    <div
                      v-if="estate.user.profile_picture?.url"
                      class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-xl"
                    >
                      <img
                        :src="estate.user.profile_picture.url"
                        :alt="estate.user.name"
                        class="h-full w-full object-cover"
                      />
                    </div>
                    <div
                      v-else
                      class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 font-bold text-white"
                    >
                      {{ getInitials(estate.user.name) }}
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="font-semibold text-gray-900 dark:text-white">{{ estate.user.name }}</p>
                      <p class="truncate text-sm text-gray-600 dark:text-gray-400">{{ estate.user.email }}</p>
                    </div>
                  </div>

                  <!-- Phone Number -->
                  <div
                    v-if="estate.user.phone && estate.user.show_phone"
                    class="flex items-center gap-3 rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50"
                  >
                    <svg
                      class="h-5 w-5 text-gray-500 dark:text-gray-400"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                      />
                    </svg>
                    <a
                      :href="`tel:${estate.user.phone}`"
                      class="font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                    >
                      {{ estate.user.phone }}
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Custom Attributes -->
            <div
              v-if="estate.custom_attributes && Object.keys(estate.custom_attributes).length > 0"
              class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800"
            >
              <div class="mb-4 flex items-center gap-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-900/30">
                  <svg
                    class="h-5 w-5 text-indigo-600 dark:text-indigo-400"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                    />
                  </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Egyéb tulajdonságok</h3>
              </div>

              <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                <div
                  v-for="(value, key) in estate.custom_attributes"
                  :key="key"
                  class="flex items-start justify-between border-b border-gray-100 py-2 last:border-0 dark:border-gray-700"
                >
                  <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ key }}</span>
                  <span class="text-right text-sm font-semibold text-gray-900 dark:text-white">{{ value }}</span>
                </div>
              </div>
            </div>

            <!-- Rejection Reason -->
            <div
              v-if="estate.status === 'rejected' && estate.rejection_reason"
              class="rounded-xl border border-red-200 bg-red-50 p-6 dark:border-red-800 dark:bg-red-900/20"
            >
              <div class="flex items-start gap-3">
                <svg
                  class="mt-0.5 h-6 w-6 text-red-600 dark:text-red-400"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
                <div class="flex-1">
                  <h3 class="mb-2 text-lg font-semibold text-red-900 dark:text-red-300">Elutasítás oka</h3>
                  <p class="text-red-700 dark:text-red-400">{{ estate.rejection_reason }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div
            class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700"
          >
            <button
              class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
              @click="$emit('edit', estate)"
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
            <button
              :disabled="loading === 'approve'"
              class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50"
              @click="$emit('approve', estate)"
            >
              <svg v-if="loading === 'approve'" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
              <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Elfogadás
            </button>
            <button
              :disabled="loading === 'suggestions'"
              class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
              @click="$emit('suggestions', estate)"
            >
              <svg v-if="loading === 'suggestions'" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
              <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                />
              </svg>
              Elfogadás javaslattal
            </button>
            <button
              :disabled="loading === 'return'"
              class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50"
              @click="$emit('return', estate)"
            >
              <svg v-if="loading === 'return'" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
              <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Piszkozatba küldés
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
interface EstatePhoto {
  id?: number;
  url: string;
  thumbnail?: string;
}

interface EstateDetailUser {
  id: number;
  name: string;
  email: string;
  phone?: string;
  show_phone?: boolean;
  profile_picture?: { url: string } | null;
}

interface EstateDetail {
  id: number;
  name: string;
  description?: string;
  price: number | string;
  status: string;
  location_id: number;
  category_id: number;
  location?: { id: number; name: string };
  category?: { id: number; name: string };
  subcategory?: { id: number; name: string };
  user?: EstateDetailUser;
  photos?: EstatePhoto[];
  custom_attributes?: Record<string, unknown>;
  address?: string;
  house_number?: string;
  zip_code?: string;
  submitted_at?: string | null;
  published_at?: string | null;
  rejection_reason?: string | null;
}

// Props
const props = withDefaults(
  defineProps<{
    modelValue: boolean;
    estate: EstateDetail | null;
    loading?: string | null;
  }>(),
  {
    loading: undefined,
  },
);

// Emits
const emit = defineEmits<{
  'update:modelValue': [value: boolean];
  approve: [estate: EstateDetail];
  suggestions: [estate: EstateDetail];
  return: [estate: EstateDetail];
  edit: [estate: EstateDetail];
}>();

// State
const currentImageIndex = ref(0);

// Computed
const currentImage = computed(() => {
  if (props.estate?.photos && props.estate.photos.length > 0) {
    return props.estate.photos[currentImageIndex.value].url || props.estate.photos[currentImageIndex.value];
  }
  return '';
});

// Methods
const closeModal = () => {
  emit('update:modelValue', false);
};

const nextImage = () => {
  if (props.estate?.photos && currentImageIndex.value < props.estate.photos.length - 1) {
    currentImageIndex.value++;
  } else {
    currentImageIndex.value = 0;
  }
};

const previousImage = () => {
  if (props.estate?.photos && currentImageIndex.value > 0) {
    currentImageIndex.value--;
  } else if (props.estate?.photos) {
    currentImageIndex.value = props.estate.photos.length - 1;
  }
};

const formatPrice = (price: number | string) => {
  if (!price) return 'N/A';
  const numPrice = typeof price === 'string' ? parseFloat(price) : price;
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(numPrice);
};

const formatDate = (date: string) => {
  if (!date) return 'N/A';
  return new Date(date).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const getInitials = (name: string) => {
  if (!name) return '?';
  return name
    .split(' ')
    .map((part) => part.charAt(0))
    .join('')
    .toUpperCase()
    .slice(0, 2);
};

const getStatusLabel = (status: string) => {
  const labels: Record<string, string> = {
    draft: 'Piszkozat',
    pending_review: 'Felülvizsgálat',
    pending_admin_review: 'Admin ellenőrzés',
    approved: 'Élő',
    rejected: 'Elutasítva',
    returned_to_draft: 'Visszaküldve',
    archived: 'Archivált',
  };
  return labels[status] || status;
};

const getStatusClasses = (status: string): string => {
  const classes: Record<string, string> = {
    draft: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
    pending_review: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
    pending_admin_review: 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
    approved: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
    rejected: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
    returned_to_draft: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
    archived: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
  };
  return classes[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
};

// Close on Escape key
onMounted(() => {
  const handleEscape = (e: KeyboardEvent) => {
    if (e.key === 'Escape' && props.modelValue) {
      closeModal();
    }
  };
  document.addEventListener('keydown', handleEscape);
  onUnmounted(() => {
    document.removeEventListener('keydown', handleEscape);
  });
});

// Reset image index when estate changes
watch(
  () => props.estate,
  () => {
    currentImageIndex.value = 0;
  },
);
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: all 0.2s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-from > div:last-child,
.modal-leave-to > div:last-child {
  transform: scale(0.95);
}
</style>
