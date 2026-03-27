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
    <div
      v-else-if="error"
      class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl p-6"
    >
      <div class="flex items-center gap-3">
        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <div>
          <h3 class="text-lg font-semibold text-red-900 dark:text-red-300">Hiba az ingatlan betöltésekor</h3>
          <p class="text-red-700 dark:text-red-400 mt-1">{{ error }}</p>
        </div>
      </div>
    </div>

    <!-- Estate Content -->
    <div v-else-if="estate" class="space-y-6">
      <!-- Page Header with Back Button -->
      <UIPageHeader
        title="Ingatlan részletek"
        description="Ingatlan adatainak megtekintése és kezelése"
        :breadcrumbs="[{ label: 'Ingatlanok', to: '/ingatlan' }, { label: estate.name }]"
      >
        <template #actions>
          <div class="flex flex-col items-end gap-3">
            <!-- Admin Action Buttons Row -->
            <div class="flex items-center gap-2 flex-wrap justify-end">
              <!-- Edit Button -->
              <UIButton variant="primary" @click="$router.push(`/ingatlan/edit/${estate.id}`)">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
                Szerkesztés
              </UIButton>

              <!-- Hirdetés szerkesztése Button -->
              <UIButton variant="outline" @click="$router.push(`/ingatlan/edit/${estate.id}`)">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                  />
                </svg>
                Hirdetés szerkesztése
              </UIButton>

              <!-- Ellenőrzés Button - csak élő, még nem ellenőrzött hirdetéseknél -->
              <UIButton
                v-if="estate.status === 'approved' && estate.admin_review_status !== 'approved'"
                variant="success"
                :loading="isApproving"
                @click="handleApprove"
              >
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
                Ellenőrzés
              </UIButton>

              <!-- Pending Review / Pending Admin Review Actions -->
              <template v-if="estate.status === 'pending_review' || estate.status === 'pending_admin_review'">
                <UIButton variant="success" :loading="isApproving" @click="handleApprove">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  Ellenőrizve
                </UIButton>
                <UIButton variant="outline" @click="openSuggestionsDialog">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                    />
                  </svg>
                  Javaslatok
                </UIButton>
                <UIButton variant="danger" @click="openReturnDialog">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                  Visszavonás
                </UIButton>
              </template>

              <!-- Approved Estate Actions -->
              <template v-if="estate.status === 'approved'">
                <UIButton variant="outline" :loading="isReturningToDraft" @click="openReturnToDraftDialog">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"
                    />
                  </svg>
                  Visszavonás
                </UIButton>
                <UIButton variant="outline" :loading="isFlaggingPhotos" @click="openFlagPhotosDialog">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"
                    />
                  </svg>
                  Képek
                </UIButton>
                <UIButton variant="danger" :loading="isDeletingPermanently" @click="confirmForceDelete">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                  Törlés
                </UIButton>
              </template>
            </div>

            <!-- Status Badges -->
            <div class="flex items-center gap-2 flex-wrap justify-end">
              <UIBadge :color="statusVariant">{{ statusLabel }}</UIBadge>
              <UIBadge v-if="estate.is_featured" color="warning" class="flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                  />
                </svg>
                Kiemelt
              </UIBadge>
              <!-- Highlight Type Badges -->
              <UIBadge
                v-for="highlight in estateHighlights"
                :key="highlight.id"
                :color="getHighlightBadgeVariant(highlight.slug)"
                class="flex items-center gap-1"
              >
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        </template>
      </UIPageHeader>

      <!-- Approval Status Banner -->
      <div
        v-if="estate.status === 'approved' && estate.admin_review_status !== 'pending'"
        class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 dark:border-green-800 dark:bg-green-900/20"
      >
        <svg
          class="h-5 w-5 flex-shrink-0 text-green-600 dark:text-green-400"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <div class="text-sm">
          <span class="font-semibold text-green-800 dark:text-green-300">Ellenőrizve</span>
          <template v-if="estate.admin_reviewed_at">
            <span class="text-green-700 dark:text-green-400"> — {{ formatDate(estate.admin_reviewed_at) }} </span>
          </template>
          <template v-if="estate.admin_reviewer_name">
            <span class="text-green-700 dark:text-green-400"> · {{ estate.admin_reviewer_name }} </span>
          </template>
        </div>
      </div>
      <div
        v-else
        class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 dark:border-amber-800 dark:bg-amber-900/20"
      >
        <svg
          class="h-5 w-5 flex-shrink-0 text-amber-600 dark:text-amber-400"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <span class="text-sm font-semibold text-amber-800 dark:text-amber-300">Nincs ellenőrizve</span>
      </div>

      <!-- Estate Header Card -->
      <UICard class="overflow-hidden">
        <!-- Image Gallery -->
        <div v-if="estate.photos && estate.photos.length > 0" class="min-w-0">
          <!-- Main Image Display - Responsive height -->
          <div class="relative bg-gray-900 w-full" @touchstart="handleTouchStart" @touchend="handleTouchEnd">
            <!-- Aspect ratio container -->
            <div class="relative w-full" style="padding-bottom: min(75%, 600px)">
              <img
                :src="currentImage"
                :alt="estate.name"
                class="absolute inset-0 w-full h-full object-contain"
                loading="lazy"
              />
            </div>

            <!-- Image Counter Badge -->
            <div
              class="absolute top-2 right-2 sm:top-4 sm:right-4 bg-black/70 text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm"
            >
              {{ currentImageIndex + 1 }} / {{ estate.photos.length }}
            </div>

            <!-- Navigation Arrows - Hidden on mobile, visible on hover on desktop -->
            <div
              v-if="estate.photos.length > 1"
              class="absolute inset-y-0 left-0 right-0 hidden sm:flex items-center justify-between px-2 sm:px-4 opacity-0 hover:opacity-100 transition-opacity"
              style="pointer-events: none"
            >
              <button
                class="w-10 h-10 sm:w-12 sm:h-12 bg-black/50 hover:bg-black/70 rounded-full flex items-center justify-center text-white transition-colors"
                style="pointer-events: auto"
                @click="previousImage"
              >
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
              </button>
              <button
                class="w-10 h-10 sm:w-12 sm:h-12 bg-black/50 hover:bg-black/70 rounded-full flex items-center justify-center text-white transition-colors"
                style="pointer-events: auto"
                @click="nextImage"
              >
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>

            <!-- Mobile Navigation Arrows - Always visible -->
            <div
              v-if="estate.photos.length > 1"
              class="absolute inset-y-0 left-0 right-0 flex sm:hidden items-center justify-between px-2"
            >
              <button
                class="w-8 h-8 bg-black/50 active:bg-black/70 rounded-full flex items-center justify-center text-white"
                @click="previousImage"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
              </button>
              <button
                class="w-8 h-8 bg-black/50 active:bg-black/70 rounded-full flex items-center justify-center text-white"
                @click="nextImage"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>

            <!-- Dot indicators for mobile -->
            <div
              v-if="estate.photos.length > 1 && estate.photos.length <= 10"
              class="absolute bottom-2 left-0 right-0 flex sm:hidden justify-center gap-1.5"
            >
              <button
                v-for="(photo, index) in estate.photos"
                :key="photo.id"
                :class="[
                  'w-2 h-2 rounded-full transition-all',
                  currentImageIndex === index ? 'bg-white w-4' : 'bg-white/50',
                ]"
                @click="currentImageIndex = index"
              />
            </div>
          </div>

          <!-- Thumbnail Strip - Hidden on mobile, scrollable on desktop -->
          <div v-if="estate.photos.length > 1" class="hidden sm:block p-3 sm:p-4 bg-gray-50 dark:bg-gray-800/50">
            <div
              class="flex gap-2 overflow-x-auto pb-1 scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600"
            >
              <button
                v-for="(photo, index) in estate.photos"
                :key="photo.id"
                :class="[
                  'flex-shrink-0 w-14 h-14 sm:w-16 sm:h-16 rounded-lg overflow-hidden border-2 transition-all',
                  currentImageIndex === index
                    ? 'border-blue-500 ring-2 ring-blue-200 dark:ring-blue-800'
                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500',
                ]"
                @click="currentImageIndex = index"
              >
                <img
                  :src="photo.thumbnail || photo.url"
                  :alt="`Thumbnail ${index + 1}`"
                  class="w-full h-full object-cover"
                  loading="lazy"
                />
              </button>
            </div>
          </div>
        </div>

        <!-- Placeholder if no images -->
        <div
          v-else
          class="relative aspect-video sm:aspect-[16/9] max-h-[400px] bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center"
        >
          <svg
            class="w-16 h-16 sm:w-24 sm:h-24 text-gray-400 dark:text-gray-500"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
            />
          </svg>
        </div>

        <!-- Basic Info -->
        <div class="p-6">
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ estate.name }}</h2>
          <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-4">{{ formatPrice(estate.price) }}</div>

          <div class="flex flex-wrap gap-4 text-sm text-gray-600 dark:text-gray-400">
            <div class="flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <span>Beküldve: {{ formatDate(estate.submitted_at) }}</span>
            </div>
          </div>
        </div>
      </UICard>

      <!-- Details Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Description -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-3 mb-6">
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
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leírás</h3>
            </div>

            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap leading-relaxed">
              {{ estate.description || 'Nincs leírás megadva.' }}
            </p>
          </div>
        </UICard>

        <!-- Property Information -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-3 mb-6">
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
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Ingatlan adatai</h3>
            </div>

            <div class="space-y-1">
              <div
                v-for="(field, key) in propertyInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</div>
              </div>
            </div>
          </div>
        </UICard>

        <!-- Category Specific Attributes - Loading -->
        <UICard v-if="loadingAttributes" class="lg:col-span-2">
          <div class="flex justify-center py-12">
            <svg class="w-8 h-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
              ></path>
            </svg>
          </div>
        </UICard>

        <!-- Category Specific Attributes - Grouped Display -->
        <template
          v-else-if="
            !loadingAttributes &&
            estate.subcategory_id &&
            (attributeGroups.groupOrder.length > 0 || attributeGroups.ungrouped.length > 0)
          "
        >
          <!-- Grouped Attributes -->
          <UICard v-for="groupName in attributeGroups.groupOrder" :key="groupName" class="lg:col-span-2">
            <div class="p-6">
              <div class="flex items-center gap-3 mb-6">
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
                      d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                    />
                  </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ groupName }}</h3>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <div
                  v-for="attr in attributeGroups.grouped[groupName]"
                  :key="attr.id"
                  class="flex justify-between items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
                >
                  <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ attr.name }}</span>
                  <span class="text-sm text-gray-900 dark:text-white font-semibold text-right">{{
                    getAttributeValue(attr)
                  }}</span>
                </div>
              </div>
            </div>
          </UICard>

          <!-- Ungrouped Attributes (Egyéb) -->
          <UICard v-if="attributeGroups.ungrouped.length > 0" class="lg:col-span-2">
            <div class="p-6">
              <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                  <svg
                    class="w-5 h-5 text-gray-600 dark:text-gray-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 6h16M4 10h16M4 14h16M4 18h16"
                    />
                  </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Egyéb tulajdonságok</h3>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <div
                  v-for="attr in attributeGroups.ungrouped"
                  :key="attr.id"
                  class="flex justify-between items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
                >
                  <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ attr.name }}</span>
                  <span class="text-sm text-gray-900 dark:text-white font-semibold text-right">{{
                    getAttributeValue(attr)
                  }}</span>
                </div>
              </div>
            </div>
          </UICard>
        </template>

        <!-- Location Details -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-3 mb-6">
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
                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Helyszín adatai</h3>
            </div>

            <div class="space-y-1">
              <div
                v-for="(field, key) in locationInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</div>
              </div>
            </div>
          </div>
        </UICard>

        <!-- Submitted By -->
        <UICard v-if="estate.user">
          <div class="p-6">
            <div class="flex items-center gap-3 mb-6">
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
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Feltöltő adatai</h3>
            </div>

            <div class="flex items-center gap-4">
              <div
                class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-lg font-bold"
              >
                {{ getInitials(estate.user.name) }}
              </div>
              <div>
                <p class="font-semibold text-gray-900 dark:text-white">{{ estate.user.name }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-0.5">{{ estate.user.email }}</p>
              </div>
            </div>
          </div>
        </UICard>
      </div>

      <!-- Rejection Reason -->
      <div
        v-if="estate.status === 'rejected' && estate.rejection_reason"
        class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl p-6"
      >
        <div class="flex items-start gap-3">
          <svg
            class="w-6 h-6 text-red-600 dark:text-red-400 mt-0.5 flex-shrink-0"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-red-900 dark:text-red-300 mb-2">Elutasítás oka</h3>
            <p class="text-red-700 dark:text-red-400">{{ estate.rejection_reason }}</p>
          </div>
        </div>
      </div>

      <!-- Highlight Types Management -->
      <UICard v-if="estate.status === 'approved'">
        <div class="p-6">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-amber-50 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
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
                  d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Kiemelések kezelése</h3>
          </div>

          <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4 mb-6">
            <div class="flex items-start gap-3">
              <svg
                class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <div class="flex-1">
                <p class="text-sm text-blue-900 dark:text-blue-300 font-medium mb-1">Kiemelési típusok</p>
                <p class="text-sm text-blue-700 dark:text-blue-400">
                  Az ingatlanokat különböző helyeken lehet kiemelni: Főoldali kiemelés, Központi ingatlan, stb.
                </p>
              </div>
            </div>
          </div>

          <!-- Current Highlights Display -->
          <div v-if="estateHighlights.length > 0" class="mb-6">
            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Aktív kiemelések:</p>
            <div class="flex flex-wrap gap-2">
              <UIBadge
                v-for="highlight in estateHighlights"
                :key="highlight.id"
                :color="getHighlightBadgeVariant(highlight.slug)"
                class="flex items-center gap-1"
              >
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
          <div class="space-y-3">
            <div
              v-for="highlightType in availableHighlightTypes"
              :key="highlightType.id"
              class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-gray-300 dark:hover:border-gray-600 transition-colors"
            >
              <div class="flex items-center gap-3">
                <svg
                  :class="[
                    'w-5 h-5',
                    hasHighlight(highlightType.id)
                      ? 'text-amber-600 dark:text-amber-400'
                      : 'text-gray-400 dark:text-gray-500',
                  ]"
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
                <div>
                  <p class="font-medium text-gray-900 dark:text-white">{{ highlightType.name }}</p>
                  <p class="text-sm text-gray-600 dark:text-gray-400">{{ highlightType.description }}</p>
                </div>
              </div>

              <UIButton
                v-if="!hasHighlight(highlightType.id)"
                variant="outline"
                size="sm"
                @click="openAddHighlightDialog(highlightType)"
              >
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Hozzáadás
              </UIButton>
              <UIButton
                v-else
                variant="danger"
                size="sm"
                :loading="isRemovingHighlight"
                @click="confirmRemoveHighlight(highlightType)"
              >
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Eltávolítás
              </UIButton>
            </div>
          </div>

          <!-- Legacy Featured Info (if using old featured system) -->
          <div v-if="estate.is_featured" class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-4">
              <div class="flex items-start gap-3">
                <svg
                  class="w-5 h-5 text-amber-600 dark:text-amber-400 mt-0.5 flex-shrink-0"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                  />
                </svg>
                <div class="flex-1">
                  <p class="font-semibold text-amber-900 dark:text-amber-300 mb-1">
                    Általános kiemelt státusz is aktív
                  </p>
                  <div class="text-sm text-amber-700 dark:text-amber-400 space-y-1">
                    <p>Ez a régi featured rendszer. Javasolt használni a fenti kiemelési típusokat helyette.</p>
                    <p v-if="estate.featured_from">Kezdés: {{ formatDate(estate.featured_from) }}</p>
                    <p v-if="estate.featured_until">Lejárat: {{ formatDate(estate.featured_until) }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </UICard>

      <!-- Add Highlight Dialog -->
      <UIModal v-model="showAddHighlightDialog" title="Kiemelés hozzáadása">
        <div class="space-y-4 p-6">
          <!-- Current Property Info -->
          <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg">
            <div class="font-medium text-sm">{{ estate.name }}</div>
            <div class="text-xs text-gray-600">{{ estate.location?.name }}</div>
          </div>

          <!-- Highlight Type Info -->
          <div v-if="selectedHighlightType" class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center gap-2">
              <Icon name="i-lucide-sparkles" class="w-4 h-4 text-blue-600" />
              <div>
                <div class="font-medium text-sm text-blue-900">{{ selectedHighlightType.name }}</div>
                <div class="text-xs text-blue-700">{{ selectedHighlightType.description }}</div>
              </div>
            </div>
          </div>

          <!-- Featured From -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2"> Kezdés dátuma (opcionális) </label>
            <input
              v-model="highlightForm.featured_from"
              type="datetime-local"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
            <p class="text-xs text-gray-500 mt-1">Ha üresen hagyod, azonnal aktív lesz</p>
          </div>

          <!-- Featured Until -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2"> Lejárat dátuma (opcionális) </label>
            <input
              v-model="highlightForm.featured_until"
              type="datetime-local"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
            <p class="text-xs text-gray-500 mt-1">Ha üresen hagyod, határozatlan ideig kiemelt marad</p>
          </div>

          <!-- Featured Order -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2"> Sorrend </label>
            <input
              v-model.number="highlightForm.featured_order"
              type="number"
              min="0"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
            <p class="text-xs text-gray-500 mt-1">Alacsonyabb szám = előrébb jelenik meg (0 = legelső)</p>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-2 pt-4">
            <UIButton variant="outline" rounded="full" @click="closeAddHighlightDialog"> Mégse </UIButton>
            <UIButton variant="primary" rounded="full" :loading="isAddingHighlight" @click="handleAddHighlight">
              <Icon name="i-lucide-check" class="w-4 h-4 mr-2" />
              Hozzáadás
            </UIButton>
          </div>
        </div>
      </UIModal>

      <!-- Revision History -->
      <EstateRevisionHistory :estate-id="estateId" />

      <!-- Activity Timeline -->
      <UICard>
        <div class="p-6">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
              <svg
                class="w-5 h-5 text-gray-600 dark:text-gray-400"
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
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Időrend</h3>
          </div>

          <div class="space-y-6">
            <!-- Created -->
            <div class="flex gap-4">
              <div class="flex flex-col items-center">
                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-full flex items-center justify-center">
                  <svg
                    class="w-5 h-5 text-green-600 dark:text-green-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                </div>
                <div
                  v-if="estate.submitted_at || estate.updated_at !== estate.created_at"
                  class="w-0.5 h-full bg-gray-200 dark:bg-gray-700 mt-2"
                ></div>
              </div>
              <div class="flex-1 pb-6">
                <h4 class="font-semibold text-gray-900 dark:text-white">Ingatlan létrehozva</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Az ingatlan hozzáadva a rendszerhez</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">{{ formatDate(estate.created_at) }}</p>
              </div>
            </div>

            <!-- Submitted -->
            <div v-if="estate.submitted_at" class="flex gap-4">
              <div class="flex flex-col items-center">
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/50 rounded-full flex items-center justify-center">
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
                      d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                    />
                  </svg>
                </div>
                <div
                  v-if="estate.updated_at !== estate.created_at"
                  class="w-0.5 h-full bg-gray-200 dark:bg-gray-700 mt-2"
                ></div>
              </div>
              <div class="flex-1 pb-6">
                <h4 class="font-semibold text-gray-900 dark:text-white">Felülvizsgálatra beküldve</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Az ingatlan beküldve ellenőrzésre</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">{{ formatDate(estate.submitted_at) }}</p>
              </div>
            </div>

            <!-- Updated -->
            <div v-if="estate.updated_at !== estate.created_at" class="flex gap-4">
              <div class="flex flex-col items-center">
                <div
                  class="w-10 h-10 bg-orange-100 dark:bg-orange-900/50 rounded-full flex items-center justify-center"
                >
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
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                    />
                  </svg>
                </div>
              </div>
              <div class="flex-1">
                <h4 class="font-semibold text-gray-900 dark:text-white">Utoljára frissítve</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Az ingatlan adatai módosultak</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">{{ formatDate(estate.updated_at) }}</p>
              </div>
            </div>
          </div>
        </div>
      </UICard>
    </div>

    <!-- Reject Reason Dialog -->
    <RejectReasonDialog ref="rejectDialogRef" v-model="showRejectDialog" :estate="estate" @reject="handleReject" />

    <!-- Suggestions Modal -->
    <UIModal v-model="showSuggestionsDialog" title="Javaslatok küldése" size="lg">
      <div class="space-y-4 p-6">
        <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
          <p class="text-sm text-blue-900">
            <strong>{{ estate?.name }}</strong>
          </p>
          <p class="text-sm text-blue-700 mt-1">
            Adj meg javaslatokat a hirdetőnek. A hirdetés élő marad, de emailt kap a változtatási javaslatokról.
          </p>
        </div>

        <!-- Template Options -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Gyors sablonok:</label>
          <div class="flex flex-wrap gap-2">
            <UIButton
              variant="outline"
              size="xs"
              @click="
                suggestions =
                  'A fotók minősége javítható lenne. Javasoljuk professzionális fotós igénybevételét a hirdetés vonzerejének növelése érdekében.'
              "
            >
              <Icon name="i-lucide-camera" class="w-3 h-3 mr-1" />
              Fotók minősége
            </UIButton>
            <UIButton
              variant="outline"
              size="xs"
              @click="
                suggestions =
                  'A leírás túl rövid és hiányos. Kérjük, egészítse ki részletesebb információkkal az ingatlanról (pl. tájolás, közlekedés, közeli szolgáltatások).'
              "
            >
              <Icon name="i-lucide-file-text" class="w-3 h-3 mr-1" />
              Leírás hiányos
            </UIButton>
            <UIButton
              variant="outline"
              size="xs"
              @click="
                suggestions =
                  'Az ár piaci értékhez képest magasnak tűnik. Javasoljuk felülvizsgálni az árképzést a hasonló ingatlanok figyelembevételével.'
              "
            >
              <Icon name="i-lucide-tag" class="w-3 h-3 mr-1" />
              Ár felülvizsgálat
            </UIButton>
            <UIButton
              variant="outline"
              size="xs"
              @click="
                suggestions =
                  'Az alaprajz feltöltése segítené az érdeklődőket. Kérjük, töltse fel az ingatlan alaprajzát, ha rendelkezésre áll.'
              "
            >
              <Icon name="i-lucide-layout" class="w-3 h-3 mr-1" />
              Alaprajz hiányzik
            </UIButton>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"> Javaslatok * </label>
          <textarea
            v-model="suggestions"
            rows="6"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
            placeholder="Pl.: A fotók minősége javítható lenne. Javasoljuk egy professzionális fotós igénybevételét..."
            required
            minlength="10"
            maxlength="1000"
          ></textarea>
          <p class="text-xs text-gray-500 mt-1">Minimum 10 karakter</p>
        </div>

        <div class="flex justify-end gap-2 pt-4">
          <UIButton variant="outline" rounded="full" @click="closeSuggestionsDialog"> Mégse </UIButton>
          <UIButton
            variant="primary"
            rounded="full"
            :loading="isSendingSuggestions"
            :disabled="!suggestions || suggestions.length < 10"
            @click="handleSendSuggestions"
          >
            <Icon name="i-lucide-send" class="w-4 h-4 mr-2" />
            Javaslatok küldése
          </UIButton>
        </div>
      </div>
    </UIModal>

    <!-- Return Dialog (Visszavonás) -->
    <UIModal v-model="showReturnDialog" title="Visszavonás piszkozatba" size="lg">
      <div class="space-y-4 p-6">
        <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
          <p class="text-sm text-red-900">
            <strong>{{ estate?.name }}</strong>
          </p>
          <p class="text-sm text-red-700 mt-1">
            <strong>Figyelem!</strong> A hirdetés vissza fog kerülni piszkozatba és nem lesz látható a platformon.
          </p>
        </div>

        <!-- Template Options -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Gyakori okok:</label>
          <div class="flex flex-wrap gap-2">
            <UIButton
              variant="outline"
              size="xs"
              @click="
                returnReason =
                  'A feltöltött fotók nem felelnek meg a minőségi követelményeinknek. Kérjük, töltsön fel jobb minőségű, professzionális képeket, és küldje be újra a hirdetést.'
              "
            >
              <Icon name="i-lucide-image-off" class="w-3 h-3 mr-1" />
              Rossz fotók
            </UIButton>
            <UIButton
              variant="outline"
              size="xs"
              @click="
                returnReason =
                  'A hirdetés nem valós ingatlanról szól, vagy megtévesztő információkat tartalmaz. Kérjük, csak valós és pontos adatokat adjon meg.'
              "
            >
              <Icon name="i-lucide-alert-triangle" class="w-3 h-3 mr-1" />
              Megtévesztő tartalom
            </UIButton>
            <UIButton
              variant="outline"
              size="xs"
              @click="
                returnReason =
                  'A hirdetés duplikált. Azonos ingatlan már létezik a rendszerben. Kérjük, ellenőrizze a meglévő hirdetéseket, vagy vegye fel velünk a kapcsolatot.'
              "
            >
              <Icon name="i-lucide-copy" class="w-3 h-3 mr-1" />
              Duplikált hirdetés
            </UIButton>
            <UIButton
              variant="outline"
              size="xs"
              @click="
                returnReason =
                  'A leírás nem megfelelő, spam vagy reklám jellegű tartalmat tartalmaz. Kérjük, írja át a leírást az ingatlan bemutatására összpontosítva.'
              "
            >
              <Icon name="i-lucide-ban" class="w-3 h-3 mr-1" />
              Spam tartalom
            </UIButton>
            <UIButton
              variant="outline"
              size="xs"
              @click="
                returnReason =
                  'Hiányoznak kötelező adatok vagy jelentős részletek. Kérjük, töltse ki az összes szükséges mezőt és adjon meg részletes információkat.'
              "
            >
              <Icon name="i-lucide-info" class="w-3 h-3 mr-1" />
              Hiányos adatok
            </UIButton>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"> Indoklás * </label>
          <textarea
            v-model="returnReason"
            rows="6"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
            placeholder="Pl.: A hirdetés nem felel meg a platformunk szabályzatának, mert..."
            required
            minlength="10"
            maxlength="1000"
          ></textarea>
          <p class="text-xs text-gray-500 mt-1">Minimum 10 karakter</p>
        </div>

        <div class="flex justify-end gap-2 pt-4">
          <UIButton variant="outline" rounded="full" @click="closeReturnDialog"> Mégse </UIButton>
          <UIButton
            variant="solid"
            color="danger"
            rounded="full"
            :loading="isReturning"
            :disabled="!returnReason || returnReason.length < 10"
            @click="handleReturn"
          >
            <Icon name="i-lucide-x-circle" class="w-4 h-4 mr-2" />
            Visszavonás
          </UIButton>
        </div>
      </div>
    </UIModal>

    <!-- Return to Draft Dialog (for approved estates) -->
    <UIModal v-model="showReturnToDraftDialog" title="Visszavonás piszkozatba">
      <div class="space-y-4 p-6">
        <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg">
          <p class="text-sm text-amber-900">
            Az ingatlan vissza lesz vonva a nyilvános oldalról és piszkozat állapotba kerül. A felhasználó email
            értesítést kap az okáról.
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"> Visszavonás oka * </label>
          <textarea
            v-model="returnToDraftReason"
            rows="4"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
            placeholder="Add meg, miért vonod vissza az ingatlant..."
            required
            minlength="10"
            maxlength="1000"
          ></textarea>
          <p class="text-xs text-gray-500 mt-1">Minimum 10 karakter</p>
        </div>

        <div class="flex justify-end gap-2 pt-4">
          <UIButton variant="outline" rounded="full" @click="closeReturnToDraftDialog"> Mégse </UIButton>
          <UIButton
            variant="primary"
            rounded="full"
            :loading="isReturningToDraft"
            :disabled="!returnToDraftReason || returnToDraftReason.length < 10"
            @click="handleReturnToDraft"
          >
            <Icon name="i-lucide-arrow-left-circle" class="w-4 h-4 mr-2" />
            Visszavonás
          </UIButton>
        </div>
      </div>
    </UIModal>

    <!-- Flag Photos Dialog -->
    <UIModal v-model="showFlagPhotosDialog" title="Képek jelölése">
      <div class="space-y-4 p-6">
        <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
          <p class="text-sm text-red-900">
            A kiválasztott képek nem jelennek meg a hirdetésben, de az ingatlan élő marad. A felhasználó email
            értesítést kap a jelölt képekről.
          </p>
        </div>

        <!-- Photo Selection -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-3"> Válaszd ki a jelölendő képeket * </label>
          <div class="grid grid-cols-3 gap-2 max-h-96 overflow-y-auto">
            <button
              v-for="(photo, index) in estate?.photos"
              :key="photo.id || index"
              :class="[
                'relative aspect-square rounded-lg overflow-hidden border-2 transition-all',
                selectedPhotoIndexes.includes(index)
                  ? 'border-red-500 ring-2 ring-red-200'
                  : 'border-gray-200 hover:border-gray-300',
              ]"
              @click="togglePhotoSelection(index)"
            >
              <img :src="photo.thumbnail || photo.url" :alt="`Photo ${index + 1}`" class="w-full h-full object-cover" />
              <div
                v-if="selectedPhotoIndexes.includes(index)"
                class="absolute inset-0 bg-red-500/20 flex items-center justify-center"
              >
                <Icon name="i-lucide-check-circle" class="w-8 h-8 text-white" />
              </div>
              <div class="absolute bottom-1 left-1 bg-black/70 text-white text-xs px-2 py-0.5 rounded">
                #{{ index + 1 }}
              </div>
            </button>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"> Jelölés oka * </label>
          <textarea
            v-model="flagPhotosReason"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
            placeholder="Add meg, miért jelölöd ezeket a képeket..."
            required
            minlength="10"
            maxlength="500"
          ></textarea>
          <p class="text-xs text-gray-500 mt-1">Minimum 10 karakter</p>
        </div>

        <div class="flex justify-end gap-2 pt-4">
          <UIButton variant="outline" rounded="full" @click="closeFlagPhotosDialog"> Mégse </UIButton>
          <UIButton
            variant="primary"
            rounded="full"
            :loading="isFlaggingPhotos"
            :disabled="selectedPhotoIndexes.length === 0 || !flagPhotosReason || flagPhotosReason.length < 10"
            @click="handleFlagPhotos"
          >
            <Icon name="i-lucide-flag" class="w-4 h-4 mr-2" />
            Jelölés ({{ selectedPhotoIndexes.length }})
          </UIButton>
        </div>
      </div>
    </UIModal>
  </div>
</template>

<script setup lang="ts">
import type { Estate } from '~/types/estate';
import type { EstateWithHighlights, HighlightType } from '~/composables/useHighlightTypes';
import { useAdminProperties } from '~/composables/useAdminProperties';
import { useHighlightTypes } from '~/composables/useHighlightTypes';
import { useSubcategoryHelpers } from '~/composables/useSubcategoryHelpers';
import { getStatusLabel, getStatusVariant } from '~/utils/propertyStatus';

// Meta
definePageMeta({
  layout: 'default',
  title: 'Ingatlan részletek',
  ssr: false,
});

// Route and composables
const route = useRoute();
const estateId = route.params.id;
const { fetchAdminProperty, approveProperty, rejectProperty, setFeatured, removeFeatured } = useAdminProperties();
const {
  fetchHighlightTypes,
  addHighlight,
  removeHighlight,
  getEstateHighlights,
  getHighlightBadgeLabel: _getHighlightBadgeLabel,
} = useHighlightTypes();
const { getSubcategoryAttributes, groupAttributes } = useSubcategoryHelpers();
const toast = useToast();

// State
const estate = ref<EstateWithHighlights | null>(null);
const isLoading = ref(true);
const error = ref<string | null>(null);
const isApproving = ref(false);
const isRejecting = ref(false);
const isTogglingFeatured = ref(false);
const showRejectDialog = ref(false);
const showFeaturedDialog = ref(false);
const rejectDialogRef = ref<InstanceType<typeof HTMLElement> | null>(null);
const currentImageIndex = ref(0);
const featuredDialogData = ref({
  from: '',
  until: '',
  order: 0,
});
interface DisplayAttribute {
  id: number;
  name: string;
  slug: string;
  type: string;
  unit?: string;
  pivot?: {
    order?: number;
    group?: string;
    value?: string | number | boolean | null;
    attribute_id?: number;
    estate_id?: number;
  };
  [key: string]: unknown;
}

const attributeGroups = ref<{
  grouped: Record<string, DisplayAttribute[]>;
  ungrouped: DisplayAttribute[];
  groupOrder: string[];
}>({
  grouped: {},
  ungrouped: [],
  groupOrder: [],
});
const loadingAttributes = ref(false);

// Highlight management state
const availableHighlightTypes = ref<HighlightType[]>([]);
const showAddHighlightDialog = ref(false);
const selectedHighlightType = ref<HighlightType | null>(null);
const isAddingHighlight = ref(false);
const isRemovingHighlight = ref(false);
const highlightForm = ref({
  featured_from: '',
  featured_until: '',
  featured_order: 0,
});

// New admin actions state
const showSuggestionsDialog = ref(false);
const suggestions = ref('');
const isSendingSuggestions = ref(false);

const showReturnDialog = ref(false);
const returnReason = ref('');
const isReturning = ref(false);

const showReturnToDraftDialog = ref(false);
const returnToDraftReason = ref('');
const isReturningToDraft = ref(false);

const showFlagPhotosDialog = ref(false);
const selectedPhotoIndexes = ref<number[]>([]);
const flagPhotosReason = ref('');
const isFlaggingPhotos = ref(false);

const isDeletingPermanently = ref(false);

// Computed
const statusLabel = computed(() => {
  return estate.value?.status ? getStatusLabel(estate.value.status) : 'Ismeretlen';
});

const statusVariant = computed(() => {
  return estate.value?.status ? getStatusVariant(estate.value.status) : 'default';
});

const currentImage = computed(() => {
  if (estate.value?.photos && estate.value.photos.length > 0) {
    return estate.value.photos[currentImageIndex.value].url;
  }
  return '';
});

const propertyInfo = computed(() => {
  if (!estate.value) return {};

  return {
    id: {
      label: 'Ingatlan ID',
      value: estate.value.id,
    },
    slug: {
      label: 'URL slug',
      value: estate.value.slug,
    },
    price: {
      label: 'Ár',
      value: formatPrice(estate.value.price),
    },
    category: {
      label: 'Kategória',
      value: estate.value.category?.name || `#${estate.value.category_id}`,
    },
    subcategory: {
      label: 'Alkategória',
      value:
        estate.value.subcategory?.name ||
        (estate.value.subcategory_id ? `#${estate.value.subcategory_id}` : 'Nincs megadva'),
    },
    status: {
      label: 'Státusz',
      value: statusLabel.value,
    },
  };
});

const locationInfo = computed(() => {
  if (!estate.value) return {};

  return {
    location: {
      label: 'Helyszín',
      value: estate.value.location?.name || `#${estate.value.location_id}`,
    },
    address: {
      label: 'Cím',
      value: estate.value.address || 'Nincs megadva',
    },
    houseNumber: {
      label: 'Házszám',
      value: estate.value.house_number || 'Nincs megadva',
    },
    zipCode: {
      label: 'Irányítószám',
      value: estate.value.zip_code || 'Nincs megadva',
    },
    coordinates: {
      label: 'Koordináták',
      value:
        estate.value.latitude && estate.value.longitude
          ? `${estate.value.latitude}, ${estate.value.longitude}`
          : 'Nincs megadva',
    },
    showOnMap: {
      label: 'Térkép megjelenítés',
      value: estate.value.show_address_on_map ? 'Igen' : 'Nem',
    },
    showExactAddress: {
      label: 'Pontos cím',
      value: estate.value.show_exact_address ? 'Igen' : 'Nem',
    },
  };
});

const estateHighlights = computed(() => {
  return estate.value ? getEstateHighlights(estate.value) : [];
});

// Helper functions
const formatPrice = (price: string | number) => {
  const numPrice = typeof price === 'string' ? parseFloat(price) : price;
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(numPrice);
};

const formatDate = (dateString: string | null) => {
  if (!dateString) return 'Nincs megadva';

  const date = new Date(dateString);
  return new Intl.DateTimeFormat('hu-HU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(date);
};

const getInitials = (name: string) => {
  return name
    .split(' ')
    .map((part) => part.charAt(0))
    .join('')
    .toUpperCase();
};

const getAttributeValue = (attribute: DisplayAttribute) => {
  // NEW: Check custom_attributes object (from updated backend)
  if (estate.value?.custom_attributes) {
    const value = (estate.value.custom_attributes as Record<string, unknown>)[attribute.slug];
    if (value !== null && value !== undefined && value !== '') {
      return formatValue(value, attribute);
    }
  }

  // FALLBACK 1: Check attribute_data object (old structure)
  if (estate.value?.attribute_data) {
    const value = (estate.value.attribute_data as Record<string, unknown>)[attribute.slug];
    if (value !== null && value !== undefined && value !== '') {
      return formatValue(value, attribute);
    }
  }

  // FALLBACK 2: Check attributes array with pivot values (old structure)
  if (estate.value?.attributes && Array.isArray(estate.value.attributes)) {
    const estateAttr = estate.value.attributes.find((a) => a.id === attribute.id);
    if (estateAttr?.pivot?.value !== null && estateAttr?.pivot?.value !== undefined) {
      const value = estateAttr.pivot.value;
      return formatValue(value, attribute);
    }
  }

  return '-';
};

const formatValue = (value: unknown, attribute: DisplayAttribute): string => {
  // Boolean values
  if (attribute.type === 'boolean') {
    return value === true || value === 1 || value === '1' ? 'Igen' : 'Nem';
  }

  // Number values with units
  if (attribute.type === 'number' && attribute.unit) {
    const numValue = typeof value === 'string' ? parseFloat(value) : Number(value);
    return `${numValue.toLocaleString('hu-HU')} ${attribute.unit}`;
  }

  // Select/multiselect - array values
  if (Array.isArray(value)) {
    return (value as string[]).join(', ');
  }

  // Default: return as string
  return String(value);
};

// Image navigation
const nextImage = () => {
  if (estate.value?.photos && currentImageIndex.value < estate.value.photos.length - 1) {
    currentImageIndex.value++;
  } else {
    currentImageIndex.value = 0;
  }
};

const previousImage = () => {
  if (estate.value?.photos && currentImageIndex.value > 0) {
    currentImageIndex.value--;
  } else if (estate.value?.photos) {
    currentImageIndex.value = estate.value.photos.length - 1;
  }
};

// Touch swipe support for mobile
let touchStartX = 0;
let touchEndX = 0;

const handleTouchStart = (e: TouchEvent) => {
  touchStartX = e.changedTouches[0].screenX;
};

const handleTouchEnd = (e: TouchEvent) => {
  touchEndX = e.changedTouches[0].screenX;
  handleSwipe();
};

const handleSwipe = () => {
  const swipeThreshold = 50;
  const diff = touchStartX - touchEndX;

  if (Math.abs(diff) > swipeThreshold) {
    if (diff > 0) {
      // Swipe left - next image
      nextImage();
    } else {
      // Swipe right - previous image
      previousImage();
    }
  }
};

// Actions
const handleApprove = async () => {
  if (!estate.value) return;

  isApproving.value = true;
  try {
    await approveProperty(estate.value.id);
    toast.add({
      title: 'Ellenőrizve!',
      description: 'A hirdetés most látható a weboldalon.',
      color: 'success',
    });

    // Reload the estate data
    await fetchEstate();
  } catch (error) {
    console.error('Error approving property:', error);
    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült ellenőrizni az ingatlant',
      color: 'error',
    });
  } finally {
    isApproving.value = false;
  }
};

const _openRejectDialog = () => {
  showRejectDialog.value = true;
};

const handleReject = async (estate: Estate, reason: string) => {
  isRejecting.value = true;
  try {
    await rejectProperty(estate.id, reason);
    toast.add({
      title: 'Elutasítva',
      description: 'A felhasználó értesítést kapott az elutasítás okáról.',
      color: 'success',
    });

    // Close dialog and reload
    showRejectDialog.value = false;
    if (rejectDialogRef.value) {
      rejectDialogRef.value.reset();
    }

    await fetchEstate();
  } catch (error) {
    console.error('Error rejecting property:', error);
    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült elutasítani az ingatlant',
      color: 'error',
    });
    if (rejectDialogRef.value) {
      rejectDialogRef.value.reset();
    }
  } finally {
    isRejecting.value = false;
  }
};

const _openFeaturedDialog = () => {
  if (!estate.value) return;

  // Pre-fill with current values if already featured
  if (estate.value.is_featured) {
    featuredDialogData.value.from = estate.value.featured_from
      ? new Date(estate.value.featured_from).toISOString().slice(0, 16)
      : '';
    featuredDialogData.value.until = estate.value.featured_until
      ? new Date(estate.value.featured_until).toISOString().slice(0, 16)
      : '';
    featuredDialogData.value.order = estate.value.featured_order || 0;
  } else {
    // Reset to defaults for new featured
    featuredDialogData.value.from = '';
    featuredDialogData.value.until = '';
    featuredDialogData.value.order = 0;
  }

  showFeaturedDialog.value = true;
};

const closeFeaturedDialog = () => {
  showFeaturedDialog.value = false;
  featuredDialogData.value = {
    from: '',
    until: '',
    order: 0,
  };
};

const _saveFeaturedSettings = async () => {
  if (!estate.value) return;

  isTogglingFeatured.value = true;
  try {
    await setFeatured(
      estate.value.id,
      featuredDialogData.value.from || undefined,
      featuredDialogData.value.until || undefined,
      featuredDialogData.value.order,
    );

    toast.add({
      title: estate.value.is_featured ? 'Beállítások mentve' : 'Kiemeltté téve',
      description: 'Az ingatlan kiemelt beállításai frissítve.',
      color: 'success',
    });

    closeFeaturedDialog();
    await fetchEstate();
  } catch (error) {
    console.error('Error saving featured settings:', error);
    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült menteni a beállításokat',
      color: 'error',
    });
  } finally {
    isTogglingFeatured.value = false;
  }
};

const _handleRemoveFeatured = async () => {
  if (!estate.value) return;

  if (!confirm('Biztosan eltávolítod a kiemelt státuszt?')) return;

  isTogglingFeatured.value = true;
  try {
    await removeFeatured(estate.value.id);
    toast.add({
      title: 'Kiemelt eltávolítva',
      description: 'Az ingatlan már nem jelenik meg kiemelt pozícióban.',
      color: 'success',
    });

    // Reload the estate data
    await fetchEstate();
  } catch (error) {
    console.error('Error removing featured:', error);
    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült eltávolítani a kiemelt státuszt',
      color: 'error',
    });
  } finally {
    isTogglingFeatured.value = false;
  }
};

// Load subcategory attributes
const loadSubcategoryAttributes = () => {
  // Check if attributes are already loaded from subcategory relationship
  if (estate.value?.subcategory?.attributes) {
    attributeGroups.value = groupAttributes(estate.value.subcategory.attributes);
    return;
  }

  // Fallback: no subcategory or attributes
  if (!estate.value?.subcategory_id) {
    return;
  }

  // If we need to fetch separately (shouldn't happen with updated API)
  loadingAttributes.value = true;

  getSubcategoryAttributes(estate.value.subcategory_id)
    .then((attributes) => {
      attributeGroups.value = groupAttributes(attributes);
    })
    .catch((err) => {
      console.error('Failed to load subcategory attributes:', err);
    })
    .finally(() => {
      loadingAttributes.value = false;
    });
};

// Fetch estate data
const fetchEstate = async () => {
  isLoading.value = true;
  error.value = null;

  try {
    estate.value = await fetchAdminProperty(estateId as string);
    // Load attributes after estate is loaded
    // The updated API should include subcategory.attributes automatically
    if (estate.value?.subcategory_id) {
      loadSubcategoryAttributes();
    }
  } catch (err) {
    console.error('Error fetching estate:', err);
    error.value = err instanceof Error ? err.message : 'Nem sikerült betölteni az ingatlant. Próbálja újra később.';
  } finally {
    isLoading.value = false;
  }
};

// Highlight management methods
const loadHighlightTypes = async () => {
  try {
    availableHighlightTypes.value = await fetchHighlightTypes();
  } catch (error) {
    console.error('Error loading highlight types:', error);
  }
};

const hasHighlight = (highlightTypeId: number): boolean => {
  if (!estate.value?.highlight_types) return false;
  return estate.value.highlight_types.some((ht) => ht.id === highlightTypeId);
};

const getHighlightBadgeVariant = (
  slug: string,
): 'warning' | 'success' | 'primary' | 'secondary' | 'danger' | 'info' | 'neutral' => {
  const colorMap: Record<string, 'warning' | 'success' | 'primary' | 'secondary' | 'danger' | 'info' | 'neutral'> = {
    homepage: 'primary',
    central: 'secondary',
    featured: 'warning',
  };
  return colorMap[slug] || 'neutral';
};

const openAddHighlightDialog = (highlightType: HighlightType) => {
  selectedHighlightType.value = highlightType;
  highlightForm.value = {
    featured_from: '', // Empty by default - user can choose
    featured_until: '',
    featured_order: 0,
  };
  showAddHighlightDialog.value = true;
};

const closeAddHighlightDialog = () => {
  showAddHighlightDialog.value = false;
  selectedHighlightType.value = null;
  highlightForm.value = {
    featured_from: '',
    featured_until: '',
    featured_order: 0,
  };
};

const handleAddHighlight = async () => {
  if (!estate.value || !selectedHighlightType.value) return;

  try {
    isAddingHighlight.value = true;

    await addHighlight(
      estate.value.id,
      selectedHighlightType.value.id,
      highlightForm.value.featured_from || null,
      highlightForm.value.featured_until || null,
      highlightForm.value.featured_order,
    );

    toast.add({
      title: 'Kiemelés hozzáadva',
      description: `Az ingatlan hozzáadva: ${selectedHighlightType.value.name}`,
    });

    closeAddHighlightDialog();
    await fetchEstate(); // Reload to get updated highlights
  } catch (error) {
    console.error('Error adding highlight:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült hozzáadni a kiemelést',
    });
  } finally {
    isAddingHighlight.value = false;
  }
};

const confirmRemoveHighlight = async (highlightType: HighlightType) => {
  if (!confirm(`Biztosan eltávolítod a(z) "${highlightType.name}" kiemelést?`)) return;

  if (!estate.value) return;

  try {
    isRemovingHighlight.value = true;

    await removeHighlight(estate.value.id, highlightType.id);

    toast.add({
      title: 'Kiemelés eltávolítva',
      description: `Az ingatlan eltávolítva: ${highlightType.name}`,
    });

    await fetchEstate(); // Reload to get updated highlights
  } catch (error) {
    console.error('Error removing highlight:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült eltávolítani a kiemelést',
    });
  } finally {
    isRemovingHighlight.value = false;
  }
};

// New admin actions methods
const openSuggestionsDialog = () => {
  suggestions.value = '';
  showSuggestionsDialog.value = true;
};

const closeSuggestionsDialog = () => {
  showSuggestionsDialog.value = false;
  suggestions.value = '';
};

const handleSendSuggestions = async () => {
  if (!estate.value || !suggestions.value || suggestions.value.length < 10) return;

  isSendingSuggestions.value = true;
  try {
    const { api } = useApi();
    await api(`/estates/${estate.value.id}/admin-review/suggestions`, {
      method: 'POST',
      body: {
        suggestions: suggestions.value,
      },
    });

    toast.add({
      title: 'Javaslatok elküldve',
      description: 'A felhasználó emailt kapott a javaslatokról.',
      color: 'success',
    });

    closeSuggestionsDialog();
    await fetchEstate();
  } catch (error: unknown) {
    console.error('Error sending suggestions:', error);
    const message = error instanceof Error ? error.message : 'Nem sikerült elküldeni a javaslatokat';
    toast.add({
      title: 'Hiba történt',
      description: message,
      color: 'error',
    });
  } finally {
    isSendingSuggestions.value = false;
  }
};

const openReturnDialog = () => {
  returnReason.value = '';
  showReturnDialog.value = true;
};

const closeReturnDialog = () => {
  showReturnDialog.value = false;
  returnReason.value = '';
};

const handleReturn = async () => {
  if (!estate.value || !returnReason.value || returnReason.value.length < 10) return;

  isReturning.value = true;
  try {
    const { api } = useApi();
    await api(`/estates/${estate.value.id}/admin-review/return-to-draft`, {
      method: 'POST',
      body: {
        rejection_reason: returnReason.value,
      },
    });

    toast.add({
      title: 'Visszavonva',
      description: 'Az ingatlan visszakerült piszkozatba. A felhasználó értesítést kapott.',
      color: 'success',
    });

    closeReturnDialog();
    await fetchEstate();
  } catch (error: unknown) {
    console.error('Error returning estate:', error);
    const message = error instanceof Error ? error.message : 'Nem sikerült visszavonni az ingatlant';
    toast.add({
      title: 'Hiba történt',
      description: message,
      color: 'error',
    });
  } finally {
    isReturning.value = false;
  }
};

const openReturnToDraftDialog = () => {
  returnToDraftReason.value = '';
  showReturnToDraftDialog.value = true;
};

const closeReturnToDraftDialog = () => {
  showReturnToDraftDialog.value = false;
  returnToDraftReason.value = '';
};

const handleReturnToDraft = async () => {
  if (!estate.value || !returnToDraftReason.value || returnToDraftReason.value.length < 10) return;

  isReturningToDraft.value = true;
  try {
    const { api } = useApi();
    await api(`/estates/${estate.value.id}/return-to-draft`, {
      method: 'POST',
      body: {
        reason: returnToDraftReason.value,
      },
    });

    toast.add({
      title: 'Visszavonva',
      description: 'Az ingatlan piszkozat állapotba került. A felhasználó értesítést kapott.',
      color: 'success',
    });

    closeReturnToDraftDialog();
    await fetchEstate();
  } catch (error: unknown) {
    console.error('Error returning to draft:', error);
    const message = error instanceof Error ? error.message : 'Nem sikerült visszavonni az ingatlant';
    toast.add({
      title: 'Hiba történt',
      description: message,
      color: 'error',
    });
  } finally {
    isReturningToDraft.value = false;
  }
};

const openFlagPhotosDialog = () => {
  selectedPhotoIndexes.value = [];
  flagPhotosReason.value = '';
  showFlagPhotosDialog.value = true;
};

const closeFlagPhotosDialog = () => {
  showFlagPhotosDialog.value = false;
  selectedPhotoIndexes.value = [];
  flagPhotosReason.value = '';
};

const togglePhotoSelection = (index: number) => {
  const idx = selectedPhotoIndexes.value.indexOf(index);
  if (idx > -1) {
    selectedPhotoIndexes.value.splice(idx, 1);
  } else {
    selectedPhotoIndexes.value.push(index);
  }
};

const handleFlagPhotos = async () => {
  if (
    !estate.value ||
    selectedPhotoIndexes.value.length === 0 ||
    !flagPhotosReason.value ||
    flagPhotosReason.value.length < 10
  )
    return;

  isFlaggingPhotos.value = true;
  try {
    const { api } = useApi();
    await api(`/estates/${estate.value.id}/flag-photos`, {
      method: 'POST',
      body: {
        photo_indexes: selectedPhotoIndexes.value,
        reason: flagPhotosReason.value,
      },
    });

    toast.add({
      title: 'Képek jelölve',
      description: `${selectedPhotoIndexes.value.length} kép jelölve. A felhasználó értesítést kapott.`,
      color: 'success',
    });

    closeFlagPhotosDialog();
    await fetchEstate();
  } catch (error: unknown) {
    console.error('Error flagging photos:', error);
    const message = error instanceof Error ? error.message : 'Nem sikerült jelölni a képeket';
    toast.add({
      title: 'Hiba történt',
      description: message,
      color: 'error',
    });
  } finally {
    isFlaggingPhotos.value = false;
  }
};

const confirmForceDelete = async () => {
  if (!estate.value) return;

  if (
    !confirm(
      `Biztosan VÉGLEGESEN törölni szeretnéd ezt az ingatlant?\n\n"${estate.value.name}"\n\nEz a művelet NEM VISSZAVONHATÓ!`,
    )
  )
    return;

  isDeletingPermanently.value = true;
  try {
    const { api } = useApi();
    await api(`/estates/${estate.value.id}/force`, {
      method: 'DELETE',
    });

    toast.add({
      title: 'Véglegesen törölve',
      description: 'Az ingatlan véglegesen törölve a rendszerből.',
      color: 'success',
    });

    // Redirect to properties list
    navigateTo('/ingatlan');
  } catch (error: unknown) {
    console.error('Error force deleting:', error);
    const message = error instanceof Error ? error.message : 'Nem sikerült törölni az ingatlant';
    toast.add({
      title: 'Hiba történt',
      description: message,
      color: 'error',
    });
  } finally {
    isDeletingPermanently.value = false;
  }
};

// Fetch data when component mounts
onMounted(() => {
  fetchEstate();
  loadHighlightTypes();
});
</script>
