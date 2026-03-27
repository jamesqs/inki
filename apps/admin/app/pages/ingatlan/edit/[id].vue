<template>
  <div class="min-w-0 overflow-hidden">
    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center min-h-[400px]">
      <div class="text-center">
        <svg class="w-10 h-10 animate-spin text-blue-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        <p class="text-gray-500 dark:text-gray-400">Ingatlan betöltése...</p>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="flex justify-center items-center min-h-[400px]">
      <div class="text-center">
        <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Hiba történt</h3>
        <p class="text-gray-500 dark:text-gray-400 mb-4">{{ error }}</p>
        <button
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
          @click="$router.push('/ingatlan')"
        >
          Vissza az ingatlanokhoz
        </button>
      </div>
    </div>

    <!-- Edit Form -->
    <form v-else @submit.prevent="submitForm">
      <!-- Header -->
      <div class="mb-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
          <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-1">
              <NuxtLink to="/ingatlan" class="hover:text-blue-600 dark:hover:text-blue-400">Ingatlanok</NuxtLink>
              <span>/</span>
              <span>Szerkesztés</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ form.name || 'Ingatlan szerkesztése' }}</h1>
          </div>
          <div class="flex items-center gap-3">
            <button
              type="button"
              class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
              @click="showCategoryModal = true"
            >
              <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                />
              </svg>
              {{ selectedCategory?.name || 'Kategória választása' }}
            </button>
            <NuxtLink
              to="/ingatlan"
              class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </NuxtLink>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">
        <!-- Main Content -->
        <div class="xl:col-span-2 space-y-4 sm:space-y-6 min-w-0">
          <!-- Basic Information Card -->
          <div
            class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden"
          >
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Alapadatok</h2>
            </div>
            <div class="p-4 sm:p-6 space-y-4 sm:space-y-5">
              <!-- Name -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Ingatlan neve <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  placeholder="pl. Családi ház a belvárosban"
                  class="w-full px-4 py-2.5 rounded-lg border bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                  :class="errors.name ? 'border-red-500' : 'border-gray-300 dark:border-gray-600'"
                />
                <p v-if="errors.name" class="mt-1.5 text-sm text-red-500">{{ errors.name }}</p>
              </div>

              <!-- Price, Listing Type & Location Row -->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Ár (millió Ft) <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="form.price"
                    type="number"
                    placeholder="50000000"
                    class="w-full px-4 py-2.5 rounded-lg border bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                    :class="errors.price ? 'border-red-500' : 'border-gray-300 dark:border-gray-600'"
                  />
                  <p v-if="errors.price" class="mt-1.5 text-sm text-red-500">{{ errors.price }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Értékesítés típusa <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <select
                      v-model="form.listing_type"
                      class="w-full appearance-none px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                    >
                      <option value="sale">Eladó</option>
                      <option value="rent">Kiadó</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <svg
                        class="h-4 w-4 text-gray-500 dark:text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                      >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </div>
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Helyszín <span class="text-red-500">*</span>
                  </label>
                  <LocationSelector
                    :model-value="form.location_id"
                    :initial-location="estateLocation"
                    placeholder="Település keresése..."
                    :error="errors.location_id"
                    @update:model-value="form.location_id = $event"
                    @location-selected="handleLocationSelected"
                  />
                  <p v-if="errors.location_id" class="mt-1.5 text-sm text-red-500">{{ errors.location_id }}</p>
                </div>
              </div>

              <!-- Description -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Leírás </label>
                <textarea
                  v-model="form.description"
                  rows="5"
                  placeholder="Az ingatlan részletes leírása..."
                  class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors resize-none"
                ></textarea>
              </div>
            </div>
          </div>

          <!-- Address Card -->
          <div
            class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden"
          >
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Cím adatok</h2>
            </div>
            <div class="p-4 sm:p-6 space-y-4 sm:space-y-5">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Irányítószám</label>
                  <input
                    v-model="form.zip_code"
                    type="text"
                    placeholder="1234"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                  />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Utca</label>
                  <input
                    v-model="form.address"
                    type="text"
                    placeholder="Fő utca"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                  />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Házszám</label>
                  <input
                    v-model="form.house_number"
                    type="text"
                    placeholder="12/A"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                  />
                </div>
              </div>

              <!-- Map visibility options -->
              <div class="flex flex-wrap gap-6 pt-2">
                <label class="flex items-center gap-3 cursor-pointer group">
                  <input
                    v-model="form.show_address_on_map"
                    type="checkbox"
                    class="w-5 h-5 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:bg-gray-900"
                  />
                  <span
                    class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors"
                  >
                    Cím megjelenítése térképen
                  </span>
                </label>
                <label
                  class="flex items-center gap-3 cursor-pointer group"
                  :class="{ 'opacity-50': !form.show_address_on_map }"
                >
                  <input
                    v-model="form.show_exact_address"
                    type="checkbox"
                    :disabled="!form.show_address_on_map"
                    class="w-5 h-5 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:bg-gray-900 disabled:opacity-50"
                  />
                  <span
                    class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors"
                  >
                    Pontos cím (házszámmal)
                  </span>
                </label>
              </div>

              <!-- Coordinates -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                    >Szélesség (Latitude)</label
                  >
                  <input
                    v-model.number="form.latitude"
                    type="number"
                    step="any"
                    placeholder="47.4979"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                  />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                    >Hosszúság (Longitude)</label
                  >
                  <input
                    v-model.number="form.longitude"
                    type="number"
                    step="any"
                    placeholder="19.0402"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- Category Attributes Card -->
          <div
            v-if="categoryAttributes.length > 0"
            class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden"
          >
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Kategória tulajdonságok</h2>
            </div>
            <div class="p-4 sm:p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-5">
                <template v-for="group in visibleCategoryAttributeGroups" :key="group.parent.id">
                  <!-- Parent field -->
                  <PropertyAttributeField
                    :attribute="group.parent"
                    :value="form.attributes[group.parent.id]"
                    @update="(val) => (form.attributes[group.parent.id] = val)"
                  />

                  <!-- Conditional children -->
                  <Transition
                    enter-active-class="transition-all duration-200 ease-out"
                    leave-active-class="transition-all duration-150 ease-in"
                    enter-from-class="opacity-0 -translate-y-1"
                    leave-to-class="opacity-0 -translate-y-1"
                  >
                    <div v-if="group.children.length > 0" class="col-span-full">
                      <div class="relative ml-6 mt-1">
                        <div class="absolute -left-5 -top-2 bottom-4 w-px bg-blue-300 dark:bg-blue-700"></div>
                        <div class="absolute -left-5 top-5 w-4 h-px bg-blue-300 dark:bg-blue-700"></div>
                        <div
                          class="rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50/50 dark:bg-blue-950/20 px-4 pb-4 pt-3"
                        >
                          <div class="mb-3">
                            <span
                              class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 dark:bg-blue-900/60 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:text-blue-300 ring-1 ring-inset ring-blue-200 dark:ring-blue-700"
                            >
                              <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                              </svg>
                              {{ getConditionLabel(group) }}
                            </span>
                          </div>
                          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <PropertyAttributeField
                              v-for="child in group.children"
                              :key="child.id"
                              :attribute="child"
                              :value="form.attributes[child.id]"
                              @update="(val) => (form.attributes[child.id] = val)"
                            />
                          </div>
                        </div>
                      </div>
                    </div>
                  </Transition>
                </template>
              </div>
            </div>
          </div>

          <!-- Images Card -->
          <div
            class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden"
          >
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Képek</h2>
              <p class="text-sm text-gray-500 dark:text-gray-400">
                Ingatlan fotók feltöltése ({{ existingPhotos.length }} meglévő)
              </p>
            </div>
            <div class="p-4 sm:p-6 overflow-hidden">
              <PropertyPhotoUploader
                :model-value="form.photos"
                :existing-photos="existingPhotos"
                @update:model-value="form.photos = $event"
                @upload="handlePhotoUpload"
                @reorder="handlePhotoReorder"
                @reorder-existing="handleExistingPhotoReorder"
                @edit="handlePhotoEdit"
                @delete="handlePhotoDelete"
                @delete-existing="handleExistingPhotoDelete"
              />
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-4 sm:space-y-6">
          <!-- Status Card -->
          <div
            class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm xl:sticky xl:top-6"
          >
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Publikálás</h2>
            </div>
            <div class="p-4 sm:p-6 space-y-4">
              <!-- Category Badge -->
              <div
                v-if="selectedCategory"
                class="flex items-center gap-2 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg"
              >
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
                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                  />
                </svg>
                <span class="text-sm font-medium text-blue-700 dark:text-blue-300">{{ selectedCategory.name }}</span>
              </div>

              <!-- Slug -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">URL slug</label>
                <input
                  :value="form.slug"
                  disabled
                  class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed text-sm"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Automatikusan generált a névből</p>
              </div>

              <!-- Validation Status -->
              <div class="space-y-2 pt-2">
                <div class="flex items-center gap-2">
                  <div
                    :class="form.name ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600'"
                    class="w-2 h-2 rounded-full"
                  ></div>
                  <span class="text-sm text-gray-600 dark:text-gray-400">Név megadva</span>
                </div>
                <div class="flex items-center gap-2">
                  <div
                    :class="form.price ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600'"
                    class="w-2 h-2 rounded-full"
                  ></div>
                  <span class="text-sm text-gray-600 dark:text-gray-400">Ár megadva</span>
                </div>
                <div class="flex items-center gap-2">
                  <div
                    :class="form.location_id ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600'"
                    class="w-2 h-2 rounded-full"
                  ></div>
                  <span class="text-sm text-gray-600 dark:text-gray-400">Helyszín kiválasztva</span>
                </div>
                <div class="flex items-center gap-2">
                  <div
                    :class="selectedCategory ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600'"
                    class="w-2 h-2 rounded-full"
                  ></div>
                  <span class="text-sm text-gray-600 dark:text-gray-400">Kategória kiválasztva</span>
                </div>
              </div>

              <!-- Actions -->
              <div class="pt-4 space-y-3">
                <button
                  type="submit"
                  :disabled="!isFormValid || isSubmitting"
                  class="w-full px-4 py-3 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center gap-2"
                >
                  <svg v-if="isSubmitting" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    ></path>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  {{ isSubmitting ? 'Mentés...' : 'Mentés és ellenőrzés' }}
                </button>
                <NuxtLink
                  to="/ingatlan"
                  class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors flex items-center justify-center gap-2"
                >
                  Mégse
                </NuxtLink>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>

    <!-- Category Modal -->
    <Teleport to="body">
      <div v-if="showCategoryModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" @click="showCategoryModal = false"></div>
        <div
          class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full max-h-[80vh] overflow-hidden"
        >
          <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Kategória választása</h3>
            <button
              class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
              @click="showCategoryModal = false"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="p-4 max-h-96 overflow-y-auto">
            <div v-if="categoriesLoading" class="flex justify-center py-8">
              <svg class="w-8 h-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                ></path>
              </svg>
            </div>
            <div v-else class="space-y-2">
              <button
                v-for="category in categories"
                :key="category.id"
                type="button"
                class="w-full p-4 text-left rounded-lg border transition-all"
                :class="
                  selectedCategory?.id === category.id
                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/30'
                    : 'border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-600 hover:bg-gray-50 dark:hover:bg-gray-700'
                "
                @click="changeCategory(category)"
              >
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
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
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                      />
                    </svg>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ category.name }}</h4>
                    <p v-if="category.description" class="text-sm text-gray-500 dark:text-gray-400">
                      {{ category.description }}
                    </p>
                  </div>
                </div>
              </button>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '~/stores/auth';
import type { Estate } from '~/types/estate';
import { useAdminProperties } from '~/composables/useAdminProperties';
import { slugify } from '~/utils/string';

interface EstateApiExtended extends Estate {
  listing_type?: string;
  address_data?: {
    zip?: string;
    street?: string;
    house_number?: string;
    display_mode?: string;
    coordinates?: { lat?: number; lng?: number };
  };
  zip?: string;
  location?: {
    id: number;
    name: string;
    county_name?: string;
    county?: { name: string } | string;
  };
  photos?: Array<{
    id: number;
    url: string;
    thumbnail?: string;
    filename?: string;
    original_name?: string;
    order?: number;
  }>;
}

interface EstateAttributeEntry {
  id?: number;
  attribute_id?: number;
  value?: string | number | boolean;
  pivot?: { attribute_id?: number; value?: string | number | boolean };
}

definePageMeta({
  layout: 'default',
});

const router = useRouter();
const route = useRoute();
const toast = useToast();
const authStore = useAuthStore();
const { fetchAdminProperty } = useAdminProperties();

interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
}

interface CategoryAttribute {
  id: number;
  name: string;
  type: 'string' | 'number' | 'boolean' | 'select' | 'multiple' | 'checkbox';
  is_required: boolean;
  options?: string[];
  pivot?: {
    required: boolean;
    order: number;
    group: string | null;
  };
  conditional_fields_true?: number[] | null;
  conditional_fields_false?: number[] | null;
  conditional_fields_map?: Record<string, number[]> | null;
}

interface PropertyForm {
  name: string;
  slug: string;
  description: string;
  price: string;
  listing_type: string;
  location_id: number | null;
  category_id: number | null;
  zip_code: string;
  address: string;
  house_number: string;
  latitude: number | null;
  longitude: number | null;
  show_address_on_map: boolean;
  show_exact_address: boolean;
  attributes: Record<string, string | number | boolean | string[]>;
  photos: File[];
}

// State
const categories = ref<Category[]>([]);
const categoriesLoading = ref(true);
const selectedCategory = ref<Category | null>(null);
const categoryAttributes = ref<CategoryAttribute[]>([]);
const isLoading = ref(true);
const isSubmitting = ref(false);
const showCategoryModal = ref(false);
const errors = ref<Record<string, string>>({});
const error = ref<string | null>(null);
interface ExistingPhoto {
  id: number;
  url: string;
  filename: string;
  order: number;
}

const existingPhotos = ref<ExistingPhoto[]>([]);
const deletedPhotoIds = ref<number[]>([]);
const estateLocation = ref<{ id: number; name: string; county?: string } | null>(null);

const form = ref<PropertyForm>({
  name: '',
  slug: '',
  description: '',
  price: '',
  listing_type: 'sale',
  location_id: null,
  category_id: null,
  zip_code: '',
  address: '',
  house_number: '',
  latitude: null,
  longitude: null,
  show_address_on_map: false,
  show_exact_address: false,
  attributes: {},
  photos: [],
});

// Computed
const isFormValid = computed(() => {
  return form.value.name && form.value.price && form.value.location_id && selectedCategory.value;
});

// Watch for name changes to auto-generate slug
watch(
  () => form.value.name,
  (newName) => {
    if (newName) {
      form.value.slug = slugify(newName);
    }
  },
);

// Methods
const fetchCategories = async () => {
  try {
    categoriesLoading.value = true;
    const response = await fetch(`/api/categories?raw`);
    if (!response.ok) throw new Error('Failed to fetch categories');
    const data = await response.json();
    categories.value = data.data || [];
  } catch (err) {
    console.error('Error fetching categories:', err);
  } finally {
    categoriesLoading.value = false;
  }
};

const handleLocationSelected = (location: { id: number; name: string } | null) => {
  if (location) {
    form.value.location_id = location.id;
    if (errors.value.location_id) {
      delete errors.value.location_id;
    }
  }
};

const fetchCategoryAttributes = async (categoryId: number) => {
  try {
    const response = await fetch(`/api/categories/${categoryId}/attributes`);
    if (!response.ok) throw new Error('Failed to fetch category attributes');
    const data = await response.json();
    categoryAttributes.value = (data.data || []).sort(
      (a: CategoryAttribute, b: CategoryAttribute) => (a.pivot?.order || 0) - (b.pivot?.order || 0),
    );
  } catch (err) {
    console.error('Error fetching category attributes:', err);
    categoryAttributes.value = [];
  }
};

const loadProperty = async () => {
  try {
    isLoading.value = true;
    error.value = null;

    const id = route.params.id as string;
    const estate = await fetchAdminProperty(id);

    if (!estate) {
      error.value = 'Az ingatlan nem található';
      return;
    }

    // Handle address data from API - it's in address_data object
    const e = estate as EstateApiExtended;
    const addressData = e.address_data || {};

    // Get location_id from either direct field or from location object
    const locationId = estate.location_id || e.location?.id || null;

    // Store the location object for LocationSelector initialLocation prop
    if (e.location && e.location.id) {
      const county = e.location.county;
      const countyName =
        typeof county === 'object' && county !== null
          ? county.name
          : e.location.county_name || (typeof county === 'string' ? county : undefined);
      estateLocation.value = {
        id: e.location.id,
        name: e.location.name,
        county: countyName,
      };
    }

    form.value = {
      name: estate.name,
      slug: estate.slug,
      description: estate.description || '',
      price: estate.price || '',
      listing_type: e.listing_type || 'sale',
      location_id: locationId,
      category_id: estate.category_id,
      zip_code: addressData.zip || e.zip || estate.zip_code || '',
      address: addressData.street || estate.address || '',
      house_number: addressData.house_number || estate.house_number || '',
      latitude: addressData.coordinates?.lat || estate.latitude || null,
      longitude: addressData.coordinates?.lng || estate.longitude || null,
      show_address_on_map:
        addressData.display_mode === 'street' ||
        addressData.display_mode === 'exact' ||
        estate.show_address_on_map ||
        false,
      show_exact_address: addressData.display_mode === 'exact' || estate.show_exact_address || false,
      attributes: {},
      photos: [],
    };

    if (estate.category_id) {
      await fetchCategories();
      selectedCategory.value = categories.value.find((cat) => cat.id === estate.category_id) || null;

      if (selectedCategory.value) {
        await fetchCategoryAttributes(selectedCategory.value.id);
        await loadPropertyAttributes(id, estate);
      }
    }

    // Map photos to expected format
    const extendedPhotos = (e as EstateApiExtended).photos;
    if (extendedPhotos && extendedPhotos.length > 0) {
      existingPhotos.value = extendedPhotos
        .map((photo, index: number) => ({
          id: photo.id,
          url: photo.url || photo.thumbnail || '',
          filename: photo.filename || photo.original_name || `Kép ${index + 1}`,
          order: photo.order || index,
        }))
        .sort((a: ExistingPhoto, b: ExistingPhoto) => a.order - b.order);
    }
  } catch (err) {
    error.value = err instanceof Error ? err.message : 'Nem sikerült betölteni az ingatlant';
  } finally {
    isLoading.value = false;
  }
};

const loadPropertyAttributes = async (propertyId: string, estate: Estate) => {
  // First try to get attributes from estate object directly
  if (estate.attributes && Array.isArray(estate.attributes)) {
    estate.attributes.forEach((attr: EstateAttributeEntry) => {
      const attrId = attr.pivot?.attribute_id || attr.id;
      const value = attr.pivot?.value || attr.value;
      if (attrId && value !== undefined) {
        form.value.attributes[attrId] = value;
      }
    });
    return;
  }

  // Also check custom_attributes or attribute_data
  if (estate.custom_attributes) {
    Object.entries(estate.custom_attributes).forEach(([key, value]) => {
      if (typeof value === 'string' || typeof value === 'number' || typeof value === 'boolean') {
        form.value.attributes[key] = value;
      }
    });
    return;
  }

  if (estate.attribute_data) {
    Object.entries(estate.attribute_data).forEach(([key, value]) => {
      if (typeof value === 'string' || typeof value === 'number' || typeof value === 'boolean') {
        form.value.attributes[key] = value;
      }
    });
    return;
  }

  // Fallback: try API endpoint
  try {
    const token = authStore.token;
    if (!token) return;

    const response = await fetch(`/api/estates/${propertyId}/attributes`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    if (response.ok) {
      const data = await response.json();
      const attributes = data.data || data;
      if (Array.isArray(attributes)) {
        attributes.forEach((attr: EstateAttributeEntry) => {
          if (attr.attribute_id && attr.value !== undefined) {
            form.value.attributes[attr.attribute_id] = attr.value;
          }
        });
      }
    }
  } catch (err) {
    console.warn('Could not load property attributes from API:', err);
  }
};

interface AttributeGroup {
  parent: CategoryAttribute;
  children: CategoryAttribute[];
}

// Conditional fields: IDs that are children of another attribute
const childAttributeIds = computed((): Set<number> => {
  const ids = new Set<number>();
  for (const attr of categoryAttributes.value) {
    attr.conditional_fields_true?.forEach((id) => ids.add(id));
    attr.conditional_fields_false?.forEach((id) => ids.add(id));
    if (attr.conditional_fields_map) {
      Object.values(attr.conditional_fields_map).forEach((fields) => fields?.forEach((id) => ids.add(id)));
    }
  }
  return ids;
});

const attributeById = computed((): Record<number, CategoryAttribute> => {
  const map: Record<number, CategoryAttribute> = {};
  for (const attr of categoryAttributes.value) {
    map[attr.id] = attr;
  }
  return map;
});

// Groups: top-level attributes + their currently visible conditional children
const visibleCategoryAttributeGroups = computed((): AttributeGroup[] => {
  const childIds = childAttributeIds.value;
  const byId = attributeById.value;
  const groups: AttributeGroup[] = [];

  for (const attr of categoryAttributes.value) {
    if (childIds.has(attr.id)) continue;

    const currentValue = form.value.attributes[attr.id];
    let childrenIds: number[] = [];
    if (attr.type === 'boolean' || attr.type === 'checkbox') {
      childrenIds = currentValue ? attr.conditional_fields_true || [] : attr.conditional_fields_false || [];
    } else if (attr.type === 'select') {
      childrenIds = attr.conditional_fields_map?.[String(currentValue)] || [];
    }

    groups.push({
      parent: attr,
      children: childrenIds.map((id) => byId[id]).filter(Boolean) as CategoryAttribute[],
    });
  }

  return groups;
});

const getConditionLabel = (group: AttributeGroup): string => {
  const value = form.value.attributes[group.parent.id];
  if (group.parent.type === 'boolean' || group.parent.type === 'checkbox') {
    return value ? `Ha: ${group.parent.name} = Igen` : `Ha: ${group.parent.name} = Nem`;
  }
  if (group.parent.type === 'select') {
    return `Ha: ${group.parent.name} = "${value}"`;
  }
  return '';
};

const changeCategory = async (category: Category) => {
  selectedCategory.value = category;
  form.value.category_id = category.id;
  form.value.attributes = {};

  await fetchCategoryAttributes(category.id);

  categoryAttributes.value.forEach((attr) => {
    form.value.attributes[attr.id] =
      attr.type === 'boolean' || attr.type === 'checkbox' ? false : attr.type === 'multiple' ? [] : '';
  });

  showCategoryModal.value = false;
};

const handlePhotoUpload = (_files: File[]) => {
  // Photos are already added via update:modelValue binding.
  // This handler is kept for any additional side-effects (e.g. logging)
  // but must NOT re-append files to avoid duplicate uploads.
};

const handlePhotoReorder = (_photos: File[]) => {
  // Reorder is already handled via the v-model (update:modelValue) binding.
  // The draggable computed setter emits the correctly ordered File[] array.
  // This handler is kept for potential side-effects but must not overwrite
  // form.photos with the wrapped sortedPhotos objects.
};

const handlePhotoEdit = (index: number, editedPhoto: File) => {
  form.value.photos[index] = editedPhoto;
};

const handlePhotoDelete = (index: number) => {
  form.value.photos.splice(index, 1);
};

const handleExistingPhotoReorder = (photos: ExistingPhoto[]) => {
  existingPhotos.value = photos.map((photo, index) => ({
    ...photo,
    order: index,
  }));
};

const handleExistingPhotoDelete = (photoId: number) => {
  deletedPhotoIds.value.push(photoId);
  existingPhotos.value = existingPhotos.value.filter((p) => p.id !== photoId);
};

const validateForm = () => {
  errors.value = {};

  if (!form.value.name) errors.value.name = 'A név kötelező';
  if (!form.value.price) errors.value.price = 'Az ár kötelező';
  if (!form.value.location_id) errors.value.location_id = 'A helyszín kötelező';

  categoryAttributes.value.forEach((attr) => {
    const isRequired = attr.pivot?.required || attr.is_required;
    if (isRequired && !form.value.attributes[attr.id]) {
      errors.value[`attribute_${attr.id}`] = 'Kötelező mező';
    }
  });

  return Object.keys(errors.value).length === 0;
};

const submitForm = async () => {
  if (!validateForm()) {
    toast.add({ title: 'Kérlek javítsd a hibákat', color: 'error' });
    return;
  }

  try {
    isSubmitting.value = true;

    const token = authStore.token;
    if (!token) throw new Error('Authentication token not found');

    const formData = new FormData();
    formData.append('name', form.value.name);
    // Ne küldjük a slug-ot - a backend automatikusan generálja
    formData.append('description', form.value.description || '');
    formData.append('price', form.value.price?.toString() || '');
    formData.append('listing_type', form.value.listing_type || 'sale');
    formData.append('location_id', form.value.location_id?.toString() || '');
    formData.append('category_id', form.value.category_id?.toString() || '');

    if (form.value.zip_code) formData.append('zip_code', form.value.zip_code);
    if (form.value.address) formData.append('address', form.value.address);
    if (form.value.house_number) formData.append('house_number', form.value.house_number);
    if (form.value.latitude) formData.append('latitude', form.value.latitude.toString());
    if (form.value.longitude) formData.append('longitude', form.value.longitude.toString());
    formData.append('show_address_on_map', form.value.show_address_on_map ? '1' : '0');
    formData.append('show_exact_address', form.value.show_exact_address ? '1' : '0');

    Object.entries(form.value.attributes).forEach(([key, value]) => {
      formData.append(`attributes[${key}]`, value);
    });

    form.value.photos.forEach((photo, index) => {
      formData.append(`photos[${index}]`, photo);
    });

    deletedPhotoIds.value.forEach((id, index) => {
      formData.append(`deleted_photos[${index}]`, id.toString());
    });

    // Send existing photo order so backend can persist reordering
    existingPhotos.value.forEach((photo, index) => {
      formData.append(`existing_photo_order[${index}][id]`, photo.id.toString());
      formData.append(`existing_photo_order[${index}][order]`, index.toString());
    });

    // Admin: also approve the estate
    formData.append('approve', '1');

    const propertyId = route.params.id;
    const apiUrl = `/api/estates/${propertyId}/update`;
    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
      body: formData,
    });

    const responseData = await response.json().catch(() => ({}));

    if (!response.ok) {
      throw new Error(responseData.message || `HTTP ${response.status}: Nem sikerült frissíteni az ingatlant`);
    }

    toast.add({ title: responseData.message || 'Ingatlan sikeresen mentve és ellenőrizve!', color: 'success' });
    await router.push('/ingatlan');
  } catch (err) {
    console.error('❌ Error updating property:', err);
    toast.add({
      title: err instanceof Error ? err.message : 'Nem sikerült frissíteni az ingatlant',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

onMounted(() => {
  loadProperty();
});
</script>
