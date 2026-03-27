<template>
  <div class="w-full">
    <NuxtLink
      to="/dashboard/properties"
      class="text-sm text-gray-600 hover:text-gray-900 mb-2 inline-flex items-center w-full justify-center lg:justify-start mb-8"
    >
      <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Vissza a hirdetéseimhez
    </NuxtLink>
    <div class="flex mb-8">
      <div class="grow">
        <p class="text-3xl urbanist font-black text-gray-900 mb-2">{{ estate?.name || 'Betöltés...' }}</p>
      </div>
      <div class="flex justify-center lg:justify-start">
        <InkiBadge
          v-if="estate?.status"
          :variant="getStatusVariant(estate.status)"
          :label="getStatusLabel(estate.status)"
          class="w-24 text-center"
        />
      </div>
    </div>
    <!-- Page Header -->
    <!--
    <div class="flex flex-col lg:flex-row justify-between mb-8 lg:mb-0 ">
      <div class="flex flex-wrap items-center gap-2 md:gap-3 justify-center grow mb-8">
        <InkiButton variant="secondary" @click="previewListing" class="text-xs md:text-sm px-3 md:px-4 py-2 md:py-3 text-center">
          Előnézet
        </InkiButton>
        <InkiButton
          variant="save"
          @click="saveChanges"
          :disabled="saving"
          class="text-xs md:text-sm px-3 md:px-4 py-2 md:py-3 text-center flex-1 md:w-56"
        >
          <span v-if="saving">Mentés...</span>
          <span v-else class="text-center">Módosítások mentése</span>
        </InkiButton>
        <InkiButton
          variant="ghost"
          @click="saveAndPublish"
          :disabled="saving"
          class="text-xs md:text-sm px-3 md:px-4 py-2 md:py-3 text-center flex-1 md:w-56"
        >
          <span v-if="saving">Mentés...</span>
          <span v-else class="text-center">Közzététel</span>
        </InkiButton>
      </div>
    </div>
    -->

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

    <!-- Edit Form -->
    <div v-else-if="estate" class="space-y-6">
      <!-- Success/Error Messages -->
      <InkiNotch v-if="successMessage" variant="success" :label="successMessage" :icon="CheckCircleIcon" block />

      <InkiNotch v-if="saveError" variant="error" :label="saveError" :icon="ExclamationTriangleIcon" block />

      <!-- Tab Navigation -->
      <!-- Desktop: Horizontal Tabs (hidden - using accordion instead) -->
      <div class="hidden bg-white border-2 border-gray-100 rounded-3xl p-2 sticky top-4 z-40">
        <div class="flex gap-2">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            :class="[
              'flex-1 px-6 py-3 rounded-2xl font-medium transition-all',
              activeTab === tab.id ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-50',
            ]"
            @click="activeTab = tab.id"
          >
            <div class="flex items-center justify-center gap-2">
              <!-- Status Indicator -->
              <svg
                v-if="getTabStatus(tab.id)"
                :class="['w-5 h-5', activeTab === tab.id ? 'text-green-400' : 'text-green-500']"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd"
                />
              </svg>
              <span>{{ tab.label }}</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Tab Content -->
      <!-- Desktop: Traditional tabs (hidden - using accordion instead) -->
      <div class="hidden min-h-[300px]">
        <!-- Basic Info Tab -->
        <div v-show="activeTab === 'basic'" class="space-y-6">
          <section class="bg-white border-2 border-gray-100 rounded-3xl p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Alapadatok</h2>

            <div class="space-y-6">
              <!-- New Building Toggle -->
              <div>
                <label
                  class="flex items-center justify-between cursor-pointer group p-4 border-2 rounded-2xl transition-colors"
                  :class="
                    estate.is_new_building ? 'border-amber-400 bg-amber-50' : 'border-gray-200 hover:border-gray-300'
                  "
                >
                  <div class="flex items-center gap-3">
                    <div
                      class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform"
                    >
                      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                        />
                      </svg>
                    </div>
                    <div>
                      <span class="text-sm font-semibold text-gray-900">Újépítésű ingatlan</span>
                      <p class="text-xs text-gray-500">Jelöld be, ha az ingatlan új építésű</p>
                    </div>
                  </div>
                  <div class="relative">
                    <input v-model="estate.is_new_building" type="checkbox" class="sr-only peer" />
                    <div
                      class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-amber-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-amber-400 peer-checked:to-orange-500"
                    />
                  </div>
                </label>
              </div>

              <!-- Category Selection (Disabled - cannot change) -->
              <InkiSelect
                v-model="estate.category_id"
                label="Kategória"
                :options="categoryOptions"
                placeholder="Válassz kategóriát..."
                required
                disabled
              />
              <p class="text-xs text-gray-500 -mt-4">A kategória nem módosítható a hirdetés létrehozása után.</p>

              <!-- Subcategory Selection -->
              <div v-if="estate.category_id">
                <div v-if="loadingSubcategories" class="flex items-center gap-2 text-sm text-gray-500">
                  <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                  </svg>
                  Alkategóriák betöltése...
                </div>
                <InkiSelect
                  v-else-if="subcategoryOptions.length > 0"
                  v-model="estate.subcategory_id"
                  label="Alkategória"
                  :options="subcategoryOptions"
                  placeholder="Válassz alkategóriát..."
                  required
                />
                <p v-else class="text-sm text-gray-500">Ehhez a kategóriához nincsenek alkategóriák.</p>
              </div>

              <!-- Title -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Hirdetés címe
                  <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-gray-500 mb-2">
                  <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path
                      fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                      clip-rule="evenodd"
                    />
                  </svg>
                  A cím automatikusan generálódik az eladás módja, ingatlan típus és helyszín alapján
                </p>
                <div class="relative">
                  <input
                    type="text"
                    :value="autoGeneratedTitle"
                    readonly
                    placeholder="Válaszd ki az eladás módját, ingatlan típust és helyszínt..."
                    class="block w-full rounded-lg border px-4 py-3 text-sm transition-all duration-200 focus:outline-none !bg-gray-50 !text-gray-900 !cursor-not-allowed border-gray-300 font-medium"
                  />
                  <div v-if="autoGeneratedTitle" class="absolute right-3 top-1/2 -translate-y-1/2">
                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                      <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path
                          fill-rule="evenodd"
                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                          clip-rule="evenodd"
                        />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Price Row -->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Ár
                    <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <InkiInput v-model="estate.price" type="number" placeholder="45000000" min="0" step="1" />
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm">
                      {{ estate.currency === 'HUF' ? 'Ft' : '€' }}
                    </span>
                  </div>

                  <!-- Price Preview -->
                  <div v-if="estate.price" class="mt-3 p-3 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-600 mb-1">Teljes ár:</p>
                    <p class="text-xl font-bold text-gray-900">
                      {{ formatPrice(parseFloat(estate.price), estate.currency) }}
                    </p>
                  </div>
                </div>

                <InkiSelect v-model="estate.currency" label="Pénznem" :options="currencyOptions" />
                <!--
                <InkiSelect
                  v-model="estate.price_type"
                  label="Ár típusa"
                  :options="priceTypeOptions"
                />-->
              </div>
            </div>
          </section>

          <!-- Address Section -->
          <section v-if="estate.address_data" class="bg-white border-2 border-gray-100 rounded-3xl p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Cím</h2>

            <!-- Geolocation Button -->
            <div class="mb-6">
              <button
                :disabled="geolocating"
                class="w-full px-4 py-3 text-white rounded-xl hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed transition-all font-medium text-sm flex items-center justify-center gap-2"
                style="background: linear-gradient(to right, #7199ba, #b02929)"
                @click="fillAddressFromGeolocation"
              >
                <svg v-if="!geolocating" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <svg
                  v-else
                  class="animate-spin h-5 w-5"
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
                <span v-if="geolocating">Helyzet lekérése...</span>
                <span v-else>📍 Automatikus kitöltés helyzet alapján</span>
              </button>

              <!-- Geolocation Error Message -->
              <div v-if="geoLocationError" class="mt-2 p-3 bg-red-50 border border-red-200 rounded-xl">
                <p class="text-sm text-red-800">{{ geoLocationError }}</p>
              </div>
            </div>

            <div class="space-y-6">
              <!-- ZIP and Street -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <InkiInput v-model="estate.address_data.zip" label="Irányítószám" placeholder="pl. 7635" />
                <InkiInput v-model="estate.address_data.street" label="Utca" placeholder="pl. Csoronika dűlő" />
              </div>

              <!-- House Number -->
              <InkiInput
                v-model="estate.address_data.house_number"
                label="Házszám (nem jelenik meg publikusan)"
                placeholder="pl. 42"
              />

              <!-- Map Display Mode -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-3"> Térkép megjelenítés </label>

                <div class="space-y-3 md:space-x-3 md:grid md:grid-cols-3">
                  <label
                    class="flex items-start space-x-3 cursor-pointer group p-3 border-2 rounded-2xl hover:bg-gray-50 transition-colors"
                    :class="
                      estate.address_data.display_mode === 'hidden' ? 'border-red-500 bg-red-50' : 'border-gray-200'
                    "
                  >
                    <input
                      v-model="estate.address_data.display_mode"
                      type="radio"
                      value="hidden"
                      class="mt-1 h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300"
                    />
                    <div class="flex-1">
                      <span class="text-sm font-medium text-gray-900"> Ne jelenjen meg a térképen </span>
                      <p class="text-xs text-gray-500 mt-0.5">
                        Térkép egyáltalán nem jelenik meg a hirdetésben (maximális adatvédelem)
                      </p>
                    </div>
                  </label>

                  <label
                    class="flex items-start space-x-3 cursor-pointer group p-3 border-2 rounded-2xl hover:bg-gray-50 transition-colors"
                    :class="
                      estate.address_data.display_mode === 'street' ? 'border-red-500 bg-red-50' : 'border-gray-200'
                    "
                  >
                    <input
                      v-model="estate.address_data.display_mode"
                      type="radio"
                      value="street"
                      class="mt-1 h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300"
                    />
                    <div class="flex-1">
                      <span class="text-sm font-medium text-gray-900"> Csak az utca jelölése a térképen </span>
                      <p class="text-xs text-gray-500 mt-0.5">
                        Csak az utcát emeljük ki, a pontos házszám nélkül (jobb adatvédelem)
                      </p>
                    </div>
                  </label>

                  <label
                    class="flex items-start space-x-3 cursor-pointer group p-3 border-2 rounded-2xl hover:bg-gray-50 transition-colors"
                    :class="
                      estate.address_data.display_mode === 'exact' ? 'border-red-500 bg-red-50' : 'border-gray-200'
                    "
                  >
                    <input
                      v-model="estate.address_data.display_mode"
                      type="radio"
                      value="exact"
                      class="mt-1 h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300"
                    />
                    <div class="flex-1">
                      <span class="text-sm font-medium text-gray-900"> Pontos cím mutatása a térképen </span>
                      <p class="text-xs text-gray-500 mt-0.5">A pontos címet egy mozgatható jelölővel mutatjuk</p>
                    </div>
                  </label>
                </div>
              </div>
            </div>
          </section>

          <!-- Map Preview Section (only show if not hidden) -->
          <section
            v-if="
              estate.address_data &&
              estate.address_data.display_mode !== 'hidden' &&
              (estate.address_data.street || estate.location)
            "
            class="bg-white border-2 border-gray-100 rounded-3xl p-8"
          >
            <h2 class="text-xl font-bold text-gray-900 mb-6">Térkép előnézet</h2>
            <ClientOnly>
              <AddressMapPreview
                :location-name="estate.location?.name"
                :address="estate.address_data.street"
                :zip="estate.address_data.zip"
                :house-number="estate.address_data.house_number"
                :display-mode="estate.address_data.display_mode || 'street'"
                :initial-coordinates="estate.address_data.coordinates"
                :marker-image-url="estate.photos && estate.photos.length > 0 ? estate.photos[0].url : undefined"
                @update:coordinates="(coords) => (estate.address_data.coordinates = coords)"
              />
            </ClientOnly>
          </section>

          <!-- Navigation Buttons -->
          <div class="flex justify-end mt-6">
            <InkiButton variant="primary" class="text-xs md:text-sm px-4 md:px-6 py-2 md:py-3" @click="goToNextTab">
              <span class="text-center">Tovább</span>
              <svg class="w-3 h-3 md:w-4 md:h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </InkiButton>
          </div>
        </div>

        <!-- Attributes Tab -->
        <div v-show="activeTab === 'attributes'" class="space-y-6">
          <!-- Loading State -->
          <section v-if="loadingAttributes" class="bg-white border-2 border-gray-100 rounded-3xl p-8">
            <div class="text-center py-12">
              <svg
                class="animate-spin h-8 w-8 text-gray-400 mx-auto"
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
              <p class="text-gray-600 mt-4">Jellemzők betöltése...</p>
            </div>
          </section>

          <!-- Empty State -->
          <section
            v-else-if="!categoryAttributes || categoryAttributes.length === 0"
            class="bg-white border-2 border-gray-100 rounded-3xl p-8"
          >
            <div class="text-center py-12">
              <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                  />
                </svg>
              </div>
              <p class="text-gray-600">Ehhez a kategóriához nincs egyedi jellemző.</p>
            </div>
          </section>

          <!-- Grouped Attributes -->
          <template v-else>
            <!-- Render groups in order -->
            <section
              v-for="groupName in groupOrder"
              :key="groupName"
              class="bg-white border-2 border-gray-100 rounded-3xl p-8"
            >
              <h2 class="text-xl font-bold text-gray-900 mb-6">{{ groupName }}</h2>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                  v-for="attribute in getAttributesForGroup(groupName)"
                  :key="attribute.id"
                  :class="['w-full', hasConditionalFields(attribute.id) ? 'md:col-span-2 md:col-start-1' : '']"
                >
                  <!-- Wrapper for parent + conditional fields -->
                  <div :class="hasConditionalFields(attribute.id) ? 'grid grid-cols-1 md:grid-cols-2 gap-6' : ''">
                    <!-- Parent field -->
                    <div>
                      <!-- Text/Number Input -->
                      <div v-if="attribute.type === 'text' || attribute.type === 'number'" class="w-full">
                        <InkiInput
                          :model-value="attributes[attribute.slug]"
                          :type="attribute.type"
                          :label="attribute.name"
                          :placeholder="attribute.placeholder || ''"
                          :required="attribute.is_required || attribute.pivot?.required"
                          :input-classes="isAttributeInvalid(attribute) ? '!border-red-500 !border-2' : ''"
                          @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                        >
                          <template v-if="attribute.unit" #suffix>
                            <span class="text-sm text-gray-500 select-none">{{ attribute.unit }}</span>
                          </template>
                        </InkiInput>
                      </div>

                      <!-- Select Input -->
                      <div v-else-if="attribute.type === 'select'" class="w-full">
                        <InkiSelect
                          :model-value="attributes[attribute.slug]"
                          :label="attribute.name"
                          :options="getAttributeOptions(attribute)"
                          :required="attribute.is_required || attribute.pivot?.required"
                          placeholder="Válassz..."
                          :clearable="!(attribute.is_required || attribute.pivot?.required)"
                          :input-classes="isAttributeInvalid(attribute) ? '!border-red-500 !border-2' : ''"
                          @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                        />
                      </div>

                      <!-- Boolean -->
                      <div v-else-if="attribute.type === 'boolean'" class="w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          {{ attribute.name }}
                          <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
                        </label>
                        <label
                          :class="[
                            'flex items-center p-4 border-2 rounded-2xl cursor-pointer hover:bg-gray-50 transition-colors',
                            isAttributeInvalid(attribute) ? 'border-red-500' : 'border-gray-200',
                          ]"
                        >
                          <input
                            :checked="attributes[attribute.slug]"
                            type="checkbox"
                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            @change="handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
                          />
                          <span class="ml-3 text-sm text-gray-700">Igen</span>
                        </label>
                      </div>

                      <!-- Checkbox (different from boolean) -->
                      <div v-else-if="attribute.type === 'checkbox'" class="w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          {{ attribute.name }}
                          <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
                        </label>
                        <label
                          :class="[
                            'flex items-center p-4 border-2 rounded-2xl cursor-pointer hover:bg-gray-50 transition-colors',
                            isAttributeInvalid(attribute) ? 'border-red-500' : 'border-gray-200',
                          ]"
                        >
                          <input
                            :checked="attributes[attribute.slug]"
                            type="checkbox"
                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            @change="handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
                          />
                          <span class="ml-3 text-sm text-gray-700">Igen</span>
                        </label>
                      </div>

                      <!-- Multiple Select -->
                      <div v-else-if="attribute.type === 'multiple'" class="w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          {{ attribute.name }}
                          <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
                        </label>
                        <div
                          :class="[
                            'space-y-2 p-3 rounded-xl',
                            isAttributeInvalid(attribute) ? 'border-2 border-red-500' : '',
                          ]"
                        >
                          <label
                            v-for="option in attribute.options"
                            :key="option"
                            class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
                          >
                            <input
                              type="checkbox"
                              :value="option"
                              :checked="
                                Array.isArray(attributes[attribute.slug]) && attributes[attribute.slug].includes(option)
                              "
                              class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                              @change="
                                handleMultipleChange(attribute, option, ($event.target as HTMLInputElement).checked)
                              "
                            />
                            <span class="ml-3 text-sm text-gray-700">{{ option }}</span>
                          </label>
                        </div>
                      </div>

                      <!-- Textarea -->
                      <div v-else-if="attribute.type === 'textarea'" class="w-full md:col-span-2">
                        <InkiTextarea
                          :model-value="attributes[attribute.slug]"
                          :label="attribute.name"
                          :placeholder="attribute.placeholder || ''"
                          :required="attribute.is_required || attribute.pivot?.required"
                          :rows="4"
                          :input-classes="isAttributeInvalid(attribute) ? '!border-red-500 !border-2' : ''"
                          @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                        />
                      </div>
                    </div>
                    <!-- End parent field -->

                    <!-- Conditional fields (rendered next to parent, recursive) -->
                    <AttributeConditionalField
                      v-for="conditionalAttr in getConditionalFieldsFor(attribute.id)"
                      :key="conditionalAttr.id"
                      :attribute="conditionalAttr"
                    />
                    <!-- End conditional fields -->
                  </div>
                  <!-- End wrapper -->
                </div>
              </div>
            </section>

            <!-- Ungrouped Attributes -->
            <section
              v-if="getUngroupedAttributes().length > 0"
              class="bg-white border-2 border-gray-100 rounded-3xl p-8"
            >
              <h2 class="text-xl font-bold text-gray-900 mb-6">Egyéb</h2>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                  v-for="attribute in getUngroupedAttributes()"
                  :key="attribute.id"
                  :class="['w-full', hasConditionalFields(attribute.id) ? 'md:col-span-2 md:col-start-1' : '']"
                >
                  <!-- Wrapper for parent + conditional fields -->
                  <div :class="hasConditionalFields(attribute.id) ? 'grid grid-cols-1 md:grid-cols-2 gap-6' : ''">
                    <!-- Parent field -->
                    <div class="w-full">
                      <!-- Text/Number Input -->
                      <div v-if="attribute.type === 'text' || attribute.type === 'number'" class="w-full">
                        <InkiInput
                          :model-value="attributes[attribute.slug]"
                          :type="attribute.type"
                          :label="attribute.name"
                          :placeholder="attribute.placeholder || ''"
                          :required="attribute.is_required || attribute.pivot?.required"
                          :input-classes="isAttributeInvalid(attribute) ? '!border-red-500 !border-2' : ''"
                          @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                        >
                          <template v-if="attribute.unit" #suffix>
                            <span class="text-sm text-gray-500 select-none">{{ attribute.unit }}</span>
                          </template>
                        </InkiInput>
                      </div>

                      <!-- Select Input -->
                      <div v-else-if="attribute.type === 'select'" class="w-full">
                        <InkiSelect
                          :model-value="attributes[attribute.slug]"
                          :label="attribute.name"
                          :options="getAttributeOptions(attribute)"
                          :required="attribute.is_required || attribute.pivot?.required"
                          placeholder="Válassz..."
                          :clearable="!(attribute.is_required || attribute.pivot?.required)"
                          :input-classes="isAttributeInvalid(attribute) ? '!border-red-500 !border-2' : ''"
                          @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                        />
                      </div>

                      <!-- Boolean -->
                      <div v-else-if="attribute.type === 'boolean'" class="w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          {{ attribute.name }}
                          <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
                        </label>
                        <label
                          :class="[
                            'flex items-center p-4 border-2 rounded-2xl cursor-pointer hover:bg-gray-50 transition-colors',
                            isAttributeInvalid(attribute) ? 'border-red-500' : 'border-gray-200',
                          ]"
                        >
                          <input
                            :checked="attributes[attribute.slug]"
                            type="checkbox"
                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            @change="handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
                          />
                          <span class="ml-3 text-sm text-gray-700">Igen</span>
                        </label>
                      </div>

                      <!-- Checkbox (different from boolean) -->
                      <div v-else-if="attribute.type === 'checkbox'" class="w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          {{ attribute.name }}
                          <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
                        </label>
                        <label
                          :class="[
                            'flex items-center p-4 border-2 rounded-2xl cursor-pointer hover:bg-gray-50 transition-colors',
                            isAttributeInvalid(attribute) ? 'border-red-500' : 'border-gray-200',
                          ]"
                        >
                          <input
                            :checked="attributes[attribute.slug]"
                            type="checkbox"
                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            @change="handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
                          />
                          <span class="ml-3 text-sm text-gray-700">Igen</span>
                        </label>
                      </div>

                      <!-- Multiple Select -->
                      <div v-else-if="attribute.type === 'multiple'" class="w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          {{ attribute.name }}
                          <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
                        </label>
                        <div
                          :class="[
                            'space-y-2 p-3 rounded-xl',
                            isAttributeInvalid(attribute) ? 'border-2 border-red-500' : '',
                          ]"
                        >
                          <label
                            v-for="option in attribute.options"
                            :key="option"
                            class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
                          >
                            <input
                              type="checkbox"
                              :value="option"
                              :checked="
                                Array.isArray(attributes[attribute.slug]) && attributes[attribute.slug].includes(option)
                              "
                              class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                              @change="
                                handleMultipleChange(attribute, option, ($event.target as HTMLInputElement).checked)
                              "
                            />
                            <span class="ml-3 text-sm text-gray-700">{{ option }}</span>
                          </label>
                        </div>
                      </div>

                      <!-- Textarea -->
                      <div v-else-if="attribute.type === 'textarea'" class="w-full md:col-span-2">
                        <InkiTextarea
                          :model-value="attributes[attribute.slug]"
                          :label="attribute.name"
                          :placeholder="attribute.placeholder || ''"
                          :required="attribute.is_required || attribute.pivot?.required"
                          :rows="4"
                          :input-classes="isAttributeInvalid(attribute) ? '!border-red-500 !border-2' : ''"
                          @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                        />
                      </div>
                    </div>
                    <!-- End parent field -->

                    <!-- Conditional fields (rendered next to parent, recursive) -->
                    <AttributeConditionalField
                      v-for="conditionalAttr in getConditionalFieldsFor(attribute.id)"
                      :key="conditionalAttr.id"
                      :attribute="conditionalAttr"
                    />
                    <!-- End conditional fields -->
                  </div>
                  <!-- End wrapper -->
                </div>
              </div>
            </section>
          </template>

          <!-- Navigation Buttons -->
          <div class="flex justify-between mt-6 gap-2">
            <InkiButton variant="ghost" class="text-xs md:text-sm px-4 md:px-6 py-2 md:py-3" @click="goToPreviousTab">
              <svg class="w-3 h-3 md:w-4 md:h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
              <span class="text-center">Vissza</span>
            </InkiButton>
            <InkiButton variant="primary" class="text-xs md:text-sm px-4 md:px-6 py-2 md:py-3" @click="goToNextTab">
              <span class="text-center">Tovább</span>
              <svg class="w-3 h-3 md:w-4 md:h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </InkiButton>
          </div>
        </div>

        <!-- Description Tab -->
        <div v-show="activeTab === 'description'" class="space-y-6">
          <section class="bg-white border-2 border-gray-100 rounded-3xl p-8">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-xl font-bold text-gray-900">Részletes leírás</h2>
              <!-- AI Suggestion button removed - only voice-based AI is tracked -->
            </div>

            <div class="space-y-4">
              <InkiTextarea
                v-model="estate.description"
                placeholder="Írja le az ingatlan legfontosabb jellemzőit, előnyeit, a környék sajátosságait, közlekedési lehetőségeket..."
                :rows="12"
                required
                show-char-count
                @focus="handleDescriptionFocus"
                @blur="handleDescriptionBlur"
                @input="handleDescriptionInput"
              />

              <!-- AI Helper - Shows when dismissed -->
              <div
                v-if="isEnabled('ai_description_generator') && aiSuggestionDismissed"
                class="flex items-center justify-between gap-2 text-sm"
              >
                <div class="flex items-center gap-2 text-gray-500">
                  <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                  </svg>
                  <span>Használd az AI segítséget a leírás elkészítéséhez</span>
                </div>
                <button
                  class="px-3 py-1.5 text-white rounded-lg text-xs font-semibold hover:opacity-90 transition-all flex items-center gap-1.5"
                  style="background: linear-gradient(to right, #7199ba, #b02929)"
                  @click="reopenAISuggestion"
                >
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                    />
                  </svg>
                  AI Segítség
                </button>
              </div>

              <!-- AI Suggestion Overlay - Full Screen Attention Grabber -->
              <Teleport v-if="isEnabled('ai_description_generator')" to="body">
                <Transition name="fade-scale">
                  <div
                    v-if="showAISuggestionBar"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4"
                    @click.self="dismissAISuggestion"
                  >
                    <div
                      class="rounded-3xl shadow-2xl max-w-md w-full p-6 md:p-8 relative animate-bounce-in max-h-[90vh] overflow-y-auto"
                      style="background: linear-gradient(to bottom right, #7199ba, #b02929)"
                    >
                      <!-- Close button -->
                      <button
                        class="absolute top-4 right-4 p-2 hover:bg-white/10 rounded-full transition-colors"
                        @click="dismissAISuggestion"
                      >
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                          />
                        </svg>
                      </button>

                      <!-- Initial State - Not Recording -->
                      <div v-if="!isRecording && !isProcessingAudio">
                        <!-- Icon with animation -->
                        <div class="flex justify-center mb-6">
                          <div class="relative">
                            <div class="absolute inset-0 bg-white/30 rounded-full animate-ping" />
                            <div
                              class="relative w-20 h-20 md:w-24 md:h-24 bg-white/20 backdrop-blur rounded-full flex items-center justify-center"
                            >
                              <svg
                                class="w-10 h-10 md:w-12 md:h-12 text-white animate-pulse"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                              >
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                                />
                              </svg>
                            </div>
                          </div>
                        </div>

                        <!-- Content -->
                        <div class="text-center text-white mb-6 md:mb-8">
                          <h3 class="text-xl md:text-3xl font-black mb-2 md:mb-3">✨ AI Segítség!</h3>
                          <p class="text-sm md:text-lg text-white/90 mb-1 md:mb-2">Mondd el hangosan az ingatlanról</p>
                          <p class="text-xs md:text-sm text-white/70">Én pedig megírom helyetted a profi leírást!</p>
                        </div>

                        <!-- Features -->
                        <div class="space-y-2 md:space-y-3 mb-6 md:mb-8">
                          <div class="flex items-center gap-2 md:gap-3 text-white/90">
                            <div
                              class="w-6 h-6 md:w-8 md:h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0"
                            >
                              <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7"
                                />
                              </svg>
                            </div>
                            <span class="text-xs md:text-sm">Gyors és egyszerű - 1 perc alatt kész</span>
                          </div>
                          <div class="flex items-center gap-2 md:gap-3 text-white/90">
                            <div
                              class="w-6 h-6 md:w-8 md:h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0"
                            >
                              <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7"
                                />
                              </svg>
                            </div>
                            <span class="text-xs md:text-sm">Professzionális hirdetési szöveg</span>
                          </div>
                          <div class="flex items-center gap-2 md:gap-3 text-white/90">
                            <div
                              class="w-6 h-6 md:w-8 md:h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0"
                            >
                              <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7"
                                />
                              </svg>
                            </div>
                            <span class="text-xs md:text-sm">Csak beszélj, a többit intézem!</span>
                          </div>
                        </div>

                        <!-- CTA Button -->
                        <button
                          class="w-full py-3 md:py-4 bg-white text-purple-600 rounded-2xl font-black text-base md:text-lg hover:bg-gray-100 transition-all shadow-xl hover:shadow-2xl hover:scale-105 flex items-center justify-center gap-2 md:gap-3"
                          @click="startRecording"
                        >
                          <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                            />
                          </svg>
                          Kezdjük el!
                        </button>

                        <!-- Skip option -->
                        <button
                          class="w-full mt-3 md:mt-4 py-2 text-white/70 hover:text-white text-xs md:text-sm font-medium transition-colors"
                          @click="dismissAISuggestion"
                        >
                          Kihagyom, később kitöltöm
                        </button>
                      </div>

                      <!-- Recording/Processing State -->
                      <div v-else class="text-white">
                        <!-- Recording Status -->
                        <div class="text-center mb-6">
                          <div v-if="isRecording" class="space-y-4">
                            <div
                              class="inline-flex items-center justify-center w-20 h-20 md:w-24 md:h-24 bg-red-100/20 rounded-full mb-4 relative"
                            >
                              <span
                                class="absolute inline-flex h-full w-full rounded-full bg-red-400/40 opacity-75 animate-ping"
                              />
                              <svg
                                class="w-10 h-10 md:w-12 md:h-12 text-white relative z-10"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                              >
                                <circle cx="12" cy="12" r="8" />
                              </svg>
                            </div>
                            <p class="text-xl md:text-2xl font-bold">Felvétel folyamatban...</p>
                            <p class="text-4xl md:text-5xl font-mono font-bold">{{ recordingDuration }}s</p>
                          </div>

                          <div v-else-if="isProcessingAudio" class="space-y-4">
                            <div
                              class="inline-flex items-center justify-center w-20 h-20 md:w-24 md:h-24 bg-white/20 rounded-full mb-4"
                            >
                              <svg
                                class="w-10 h-10 md:w-12 md:h-12 text-white animate-spin"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                              >
                                <circle
                                  class="opacity-25"
                                  cx="12"
                                  cy="12"
                                  r="10"
                                  stroke="currentColor"
                                  stroke-width="4"
                                />
                                <path
                                  class="opacity-75"
                                  fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                              </svg>
                            </div>
                            <p class="text-lg md:text-2xl font-bold">{{ processingStatus }}</p>
                          </div>
                        </div>

                        <!-- Topics to Talk About (only while recording) -->
                        <div v-if="isRecording" class="bg-white/10 backdrop-blur rounded-2xl p-4 md:p-6 mb-4">
                          <h4 class="text-sm md:text-base font-bold mb-3 md:mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                              />
                            </svg>
                            Miről beszélj?
                          </h4>
                          <div class="grid grid-cols-1 gap-2 text-xs md:text-sm text-white/90">
                            <div>• Hol található, mi van a közelben?</div>
                            <div>• Milyen állapotban van az ingatlan?</div>
                            <div>• Mi újult fel (nyílászárók, fürdő, konyha)?</div>
                            <div>• Kinek ajánlanád?</div>
                            <div>• Mi a különlegessége, egyedi előnye?</div>
                          </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2 md:gap-3">
                          <button
                            v-if="isRecording"
                            class="flex-1 py-3 md:py-4 bg-red-600 text-white rounded-2xl font-bold text-sm md:text-lg hover:bg-red-700 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2"
                            @click="stopRecording"
                          >
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="currentColor" viewBox="0 0 24 24">
                              <rect x="6" y="6" width="12" height="12" rx="2" />
                            </svg>
                            Leállítás
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </Transition>
              </Teleport>

              <!-- AI Recording Modal - Bottom Sheet on Mobile, Center Modal on Desktop -->
              <Teleport to="body">
                <div
                  v-if="showRecordingModal"
                  class="fixed inset-0 z-50 flex items-end md:items-center justify-center"
                  style="background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(8px)"
                  @click.self="closeRecordingModal"
                >
                  <!-- Mobile: Bottom Sheet | Desktop: Center Modal -->
                  <div
                    class="w-full md:max-w-3xl bg-white rounded-t-3xl md:rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] md:max-h-[85vh] overflow-y-auto animate-slide-up md:animate-none"
                  >
                    <!-- Header -->
                    <div
                      class="p-4 md:p-8 text-white sticky top-0 z-10"
                      style="background: linear-gradient(to right, #7199ba, #b02929)"
                    >
                      <div class="flex items-center justify-between mb-2 md:mb-4">
                        <!-- Drag Handle (Mobile only) -->
                        <div class="md:hidden flex-1 flex justify-center">
                          <div class="w-12 h-1.5 bg-white/40 rounded-full" />
                        </div>

                        <button class="text-white/80 hover:text-white transition-colors" @click="closeRecordingModal">
                          <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"
                            />
                          </svg>
                        </button>
                      </div>
                      <p class="text-white/90 text-sm md:text-lg">
                        Mondj el pár gondolatot az ingatlanról, én pedig professzionális hirdetési szöveget készítek
                        belőle!
                      </p>
                    </div>

                    <!-- Content -->
                    <div class="p-4 md:p-8">
                      <!-- Recording Status -->
                      <div class="mb-8 text-center">
                        <div v-if="isRecording" class="space-y-4">
                          <div
                            class="inline-flex items-center justify-center w-24 h-24 bg-red-100 rounded-full mb-4 relative"
                          >
                            <span
                              class="absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75 animate-ping"
                            />
                            <svg class="w-12 h-12 text-red-600 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                              <circle cx="12" cy="12" r="8" />
                            </svg>
                          </div>
                          <p class="text-2xl font-bold text-red-600">Felvétel folyamatban...</p>
                          <p class="text-5xl font-mono font-bold text-gray-800">{{ recordingDuration }}s</p>
                        </div>

                        <div v-else-if="isProcessingAudio" class="space-y-4">
                          <div class="inline-flex items-center justify-center w-24 h-24 bg-blue-100 rounded-full mb-4">
                            <svg
                              class="w-12 h-12 text-blue-600 animate-spin"
                              fill="none"
                              stroke="currentColor"
                              viewBox="0 0 24 24"
                            >
                              <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                              />
                              <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                              />
                            </svg>
                          </div>
                          <p class="text-2xl font-bold text-blue-600">{{ processingStatus }}</p>
                        </div>
                      </div>

                      <!-- Topics to Talk About -->
                      <div class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl p-4 md:p-6 mb-4 md:mb-6">
                        <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-3 md:mb-4 flex items-center">
                          <svg
                            class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
                            />
                          </svg>
                          Miről beszélj?
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-3">
                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-blue-600 font-bold text-sm">1</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Hol található?</p>
                              <p class="text-sm text-gray-600">Városrész, környék jellemzői</p>
                            </div>
                          </div>

                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-purple-600 font-bold text-sm">2</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Mi van a közelben?</p>
                              <p class="text-sm text-gray-600">Boltok, iskolák, tömegközlekedés</p>
                            </div>
                          </div>

                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-green-600 font-bold text-sm">3</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Milyen állapotban van?</p>
                              <p class="text-sm text-gray-600">Felújítva, eredeti állapot</p>
                            </div>
                          </div>

                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-orange-600 font-bold text-sm">4</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Mit újítottak fel?</p>
                              <p class="text-sm text-gray-600">Nyílászárók, fürdő, konyha</p>
                            </div>
                          </div>

                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-pink-600 font-bold text-sm">5</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Kinek ajánlanád?</p>
                              <p class="text-sm text-gray-600">Fiataloknak, családoknak, befektetőknek</p>
                            </div>
                          </div>

                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-indigo-600 font-bold text-sm">6</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Mi a különlegessége?</p>
                              <p class="text-sm text-gray-600">Kilátás, csendes, napfényes</p>
                            </div>
                          </div>

                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-yellow-600 font-bold text-sm">7</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Parkolási lehetőségek?</p>
                              <p class="text-sm text-gray-600">Garázs, utcai parkolás</p>
                            </div>
                          </div>

                          <div
                            class="flex items-start space-x-2 md:space-x-3 bg-white rounded-xl p-3 md:p-4 shadow-sm hover:shadow-md transition-shadow"
                          >
                            <div
                              class="flex-shrink-0 w-8 h-8 bg-teal-100 rounded-full flex items-center justify-center"
                            >
                              <span class="text-teal-600 font-bold text-sm">8</span>
                            </div>
                            <div class="flex-1">
                              <p class="font-semibold text-gray-800">Miért érdemes megnézni?</p>
                              <p class="text-sm text-gray-600">Egyedi előnyök, lehetőségek</p>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Action Buttons -->
                      <div class="flex gap-3 md:gap-4 justify-center px-4 md:px-0 pb-safe">
                        <button
                          v-if="!isRecording && !isProcessingAudio"
                          class="flex-1 md:flex-none px-6 md:px-8 py-3 md:py-4 text-white rounded-xl font-bold text-base md:text-lg hover:opacity-90 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2 md:gap-3"
                          style="background: linear-gradient(to right, #7199ba, #b02929)"
                          @click="startRecording"
                        >
                          <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                            />
                          </svg>
                          Felvétel indítása
                        </button>

                        <button
                          v-if="isRecording"
                          class="flex-1 md:flex-none px-6 md:px-8 py-3 md:py-4 bg-red-600 text-white rounded-xl font-bold text-base md:text-lg hover:bg-red-700 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2 md:gap-3"
                          @click="stopRecording"
                        >
                          <svg class="w-5 h-5 md:w-6 md:h-6" fill="currentColor" viewBox="0 0 24 24">
                            <rect x="6" y="6" width="12" height="12" rx="2" />
                          </svg>
                          Felvétel leállítása
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </Teleport>
              <!--
              <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-4">
                <div class="flex items-start gap-3">
                  <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <div class="flex-1">
                    <h4 class="font-semibold text-blue-900 mb-1">Tippek a leíráshoz</h4>
                    <ul class="text-sm text-blue-800 space-y-1">
                      <li>• Használja az AI javaslatot a jobbra fent található gombbal</li>
                      <li>• Az AI figyelembe veszi az összes megadott adatot és jellemzőt</li>
                      <li>• Írja le a környéket, közlekedést, közeli szolgáltatásokat</li>
                      <li>• Emelje ki az ingatlan egyedi előnyeit</li>
                      <li>• Legyen őszinte és konkrét</li>
                    </ul>
                  </div>
                </div>
              </div>-->
            </div>
          </section>

          <!-- Navigation Buttons -->
          <div class="flex justify-between mt-6 gap-2">
            <InkiButton variant="ghost" class="text-xs md:text-sm px-4 md:px-6 py-2 md:py-3" @click="goToPreviousTab">
              <svg class="w-3 h-3 md:w-4 md:h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
              <span class="text-center">Vissza</span>
            </InkiButton>
            <InkiButton variant="primary" class="text-xs md:text-sm px-4 md:px-6 py-2 md:py-3" @click="goToNextTab">
              <span class="text-center">Tovább</span>
              <svg class="w-3 h-3 md:w-4 md:h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </InkiButton>
          </div>
        </div>

        <!-- Photos Tab -->
        <div v-show="activeTab === 'photos'" class="space-y-6">
          <section v-if="isEnabled('photo_upload')" class="bg-white border-2 border-gray-100 rounded-3xl p-8 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Fotók</h2>

            <PhotoUploader
              :estate-id="estateId"
              :photos="estate.photos || []"
              :max-photos="20"
              @uploaded="handlePhotosUploaded"
              @deleted="handlePhotoDeleted"
              @reordered="handlePhotosReordered"
            />
          </section>

          <!-- YouTube Video Section -->
          <section class="bg-white border-2 border-gray-100 rounded-3xl p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">📹 YouTube videó (opcionális)</h2>

            <div class="space-y-4">
              <InkiInput
                v-model="estate.youtube_url"
                label="YouTube videó URL"
                placeholder="https://www.youtube.com/watch?v=... vagy https://www.youtube.com/shorts/..."
                helper-text="Add meg a YouTube videó vagy Shorts linkjét (pl. https://www.youtube.com/watch?v=dQw4w9WgXcQ vagy https://www.youtube.com/shorts/abc123)"
              />

              <!-- Video Preview -->
              <div v-if="youtubeVideoId" class="mt-4">
                <p class="text-sm font-medium text-gray-700 mb-2">Előnézet:</p>
                <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden">
                  <iframe
                    :src="`https://www.youtube.com/embed/${youtubeVideoId}`"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    class="w-full h-full"
                  />
                </div>
              </div>

              <!-- Invalid URL Warning -->
              <div
                v-else-if="estate.youtube_url && estate.youtube_url.trim()"
                class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-xl"
              >
                <p class="text-sm text-yellow-800">⚠️ Érvénytelen YouTube URL. Ellenőrizd a linket!</p>
              </div>
            </div>
          </section>

          <!-- Navigation Buttons -->
          <div class="flex justify-between mt-6 gap-2">
            <InkiButton variant="ghost" class="text-xs md:text-sm px-4 md:px-6 py-2 md:py-3" @click="goToPreviousTab">
              <svg class="w-3 h-3 md:w-4 md:h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
              <span class="text-center">Vissza</span>
            </InkiButton>
            <InkiButton variant="primary" class="text-xs md:text-sm px-4 md:px-6 py-2 md:py-3" @click="goToNextTab">
              <span class="text-center">Tovább</span>
              <svg class="w-3 h-3 md:w-4 md:h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </InkiButton>
          </div>
        </div>

        <!-- Floor Plan Tab -->
        <div v-show="activeTab === 'floorplan'" class="space-y-6">
          <section v-if="isEnabled('floor_plan_drawing')" class="bg-white border-2 border-gray-100 rounded-3xl p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Alaprajz</h2>

            <!-- Mobile: Image Upload -->
            <div class="lg:hidden space-y-4">
              <p class="text-sm text-gray-600 mb-4">
                Mobilon az alaprajz rajzolása nem lehetséges. Kérlek tölts fel egy képet az alaprajzodról.
              </p>

              <!-- Current Floor Plan Image Preview -->
              <div v-if="floorPlanImageUrl" class="mb-4">
                <p class="text-sm font-medium text-gray-700 mb-2">Jelenlegi alaprajz:</p>
                <div class="relative bg-gray-100 rounded-xl overflow-hidden">
                  <img :src="floorPlanImageUrl" alt="Alaprajz" class="w-full h-auto" />
                  <button
                    class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-2 transition-colors"
                    @click="removeFloorPlanImage"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Upload Button -->
              <div>
                <input
                  ref="floorPlanInput"
                  type="file"
                  accept="image/*"
                  class="hidden"
                  @change="handleFloorPlanImageUpload"
                />
                <InkiButton
                  variant="primary"
                  :disabled="uploadingFloorPlan"
                  class="w-full"
                  @click="triggerFloorPlanUpload"
                >
                  <svg
                    v-if="!uploadingFloorPlan"
                    class="w-5 h-5 mr-2"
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
                  <svg
                    v-else
                    class="animate-spin h-5 w-5 mr-2"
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
                  {{
                    uploadingFloorPlan
                      ? 'Feltöltés...'
                      : floorPlanImageUrl
                        ? 'Másik kép feltöltése'
                        : 'Alaprajz kép feltöltése'
                  }}
                </InkiButton>
              </div>

              <!-- Error Message -->
              <div v-if="floorPlanError" class="mt-2 p-3 bg-red-50 border border-red-200 rounded-xl">
                <p class="text-sm text-red-800">{{ floorPlanError }}</p>
              </div>
            </div>

            <!-- Desktop: Floor Plan Editor -->
            <FloorPlanEditor
              v-model="estate.floor_plan_data"
              class="hidden lg:block"
              @update:model-value="handleFloorPlanUpdate"
            />
          </section>

          <!-- Navigation Buttons -->
          <div class="flex justify-start mt-6">
            <InkiButton variant="ghost" @click="goToPreviousTab">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
              Vissza
            </InkiButton>
          </div>
        </div>
      </div>

      <!-- Accordion View (all screen sizes) -->
      <div class="space-y-3 mb-6">
        <!-- Accordion Item for each tab -->
        <div
          v-for="(tab, index) in tabs"
          :id="`accordion-${tab.id}`"
          :key="tab.id"
          class="bg-white border-2 rounded-3xl overflow-hidden transition-all"
          :class="[
            canOpenTab(tab.id) ? 'border-gray-100' : 'border-gray-200 opacity-60',
            getTabStatus(tab.id) ? 'border-green-200' : '',
            activeTab === tab.id ? 'ring-2 ring-black/10 border-black' : '',
          ]"
        >
          <!-- Accordion Header -->
          <button
            :disabled="!canOpenTab(tab.id)"
            class="w-full p-4 flex items-center justify-between text-left transition-all"
            :class="[
              canOpenTab(tab.id) ? 'hover:bg-gray-50' : 'cursor-not-allowed',
              activeTab === tab.id ? 'bg-gray-50' : '',
            ]"
            @click="handleAccordionClick(tab.id)"
          >
            <div class="flex items-center gap-3 flex-1">
              <!-- Status Indicator -->
              <div class="flex-shrink-0">
                <svg v-if="getTabStatus(tab.id)" class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd"
                  />
                </svg>
                <div
                  v-else
                  class="w-6 h-6 rounded-full border-2 flex items-center justify-center text-xs font-bold"
                  :class="[canOpenTab(tab.id) ? 'border-gray-400 text-gray-600' : 'border-gray-300 text-gray-400']"
                >
                  {{ index + 1 }}
                </div>
              </div>

              <!-- Tab Label -->
              <span class="font-medium" :class="[activeTab === tab.id ? 'text-black' : 'text-gray-700']">
                {{ tab.label }}
              </span>

              <!-- Lock Icon if not accessible -->
              <svg
                v-if="!canOpenTab(tab.id)"
                class="w-4 h-4 text-gray-400 ml-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                />
              </svg>
            </div>

            <!-- Chevron Icon -->
            <svg
              class="w-5 h-5 text-gray-400 transition-transform flex-shrink-0"
              :class="{ 'rotate-180': activeTab === tab.id }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <!-- Accordion Content - Show the corresponding tab content -->
          <div v-show="activeTab === tab.id" class="border-t border-gray-100">
            <!-- Basic Tab Mobile Content -->
            <div v-if="tab.id === 'basic'" class="p-6 space-y-6">
              <!-- New Building Toggle -->
              <div>
                <label
                  class="flex items-center justify-between cursor-pointer group p-4 border-2 rounded-2xl transition-colors"
                  :class="
                    estate.is_new_building ? 'border-amber-400 bg-amber-50' : 'border-gray-200 hover:border-gray-300'
                  "
                >
                  <div class="flex items-center gap-3">
                    <div
                      class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform"
                    >
                      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                        />
                      </svg>
                    </div>
                    <div>
                      <span class="text-sm font-semibold text-gray-900">Újépítésű ingatlan</span>
                      <p class="text-xs text-gray-500">Jelöld be, ha az ingatlan új építésű</p>
                    </div>
                  </div>
                  <div class="relative">
                    <input v-model="estate.is_new_building" type="checkbox" class="sr-only peer" />
                    <div
                      class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-amber-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-amber-400 peer-checked:to-orange-500"
                    />
                  </div>
                </label>
              </div>

              <!-- Category Selection (Disabled - cannot change) -->
              <InkiSelect
                v-model="estate.category_id"
                label="Kategória"
                :options="categoryOptions"
                placeholder="Válassz kategóriát..."
                required
                disabled
              />
              <p class="text-xs text-gray-500 -mt-4">A kategória nem módosítható a hirdetés létrehozása után.</p>

              <!-- Subcategory Selection -->
              <div v-if="estate.category_id">
                <div v-if="loadingSubcategories" class="flex items-center gap-2 text-sm text-gray-500">
                  <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                  </svg>
                  Alkategóriák betöltése...
                </div>
                <InkiSelect
                  v-else-if="subcategoryOptions.length > 0"
                  v-model="estate.subcategory_id"
                  label="Alkategória"
                  :options="subcategoryOptions"
                  placeholder="Válassz alkategóriát..."
                  required
                />
                <p v-else class="text-sm text-gray-500">Ehhez a kategóriához nincsenek alkategóriák.</p>
              </div>

              <!-- Title -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Hirdetés címe
                  <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-gray-500 mb-2">
                  <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path
                      fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                      clip-rule="evenodd"
                    />
                  </svg>
                  A cím automatikusan generálódik az eladás módja, ingatlan típus és helyszín alapján
                </p>
                <div class="relative">
                  <input
                    type="text"
                    :value="autoGeneratedTitle"
                    readonly
                    placeholder="Válaszd ki az eladás módját, ingatlan típust és helyszínt..."
                    class="block w-full rounded-lg border px-4 py-3 text-sm transition-all duration-200 focus:outline-none !bg-gray-50 !text-gray-900 !cursor-not-allowed border-gray-300 font-medium"
                  />
                  <div v-if="autoGeneratedTitle" class="absolute right-3 top-1/2 -translate-y-1/2">
                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                      <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path
                          fill-rule="evenodd"
                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                          clip-rule="evenodd"
                        />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Price Row -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Ár
                    <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <InkiInput v-model="estate.price" type="number" placeholder="45000000" min="0" step="1" />
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm">
                      {{ estate.currency === 'HUF' ? 'Ft' : '€' }}
                    </span>
                  </div>

                  <!-- Price Preview -->
                  <div v-if="estate.price" class="mt-3 p-3 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-600 mb-1">Teljes ár:</p>
                    <p class="text-xl font-bold text-gray-900">
                      {{ formatPrice(parseFloat(estate.price), estate.currency) }}
                    </p>
                  </div>
                </div>

                <InkiSelect v-model="estate.currency" label="Pénznem" :options="currencyOptions" required />
              </div>

              <!-- Listing Type -->
              <InkiSelect
                v-model="estate.listing_type"
                label="Hirdetés típusa"
                :options="[
                  { label: 'Eladó', value: 'sale' },
                  { label: 'Kiadó', value: 'rent' },
                ]"
                required
              />

              <!-- Location -->
              <InkiCombobox
                v-model="estate.location_id"
                :options="locationOptions"
                label="Település"
                placeholder="Kezdj el gépelni..."
                required
                @search="searchLocationsDebounced"
              />

              <!-- Address Fields -->
              <InkiInput v-model="estate.zip" label="Irányítószám" placeholder="1234" />

              <InkiInput v-model="estate.address" label="Utca, házszám" placeholder="pl. Fő utca 12" />
            </div>

            <!-- Attributes Tab Mobile Content -->
            <div v-else-if="tab.id === 'attributes'" class="p-6 space-y-6">
              <!-- Loading State -->
              <div v-if="loadingAttributes" class="text-center py-12">
                <svg
                  class="animate-spin h-8 w-8 text-gray-400 mx-auto"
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
                <p class="text-gray-600 mt-4">Jellemzők betöltése...</p>
              </div>

              <!-- Empty State -->
              <div v-else-if="!categoryAttributes || categoryAttributes.length === 0" class="text-center py-12">
                <p class="text-gray-600">Nincs elérhető jellemző ehhez a kategóriához</p>
              </div>

              <!-- Attributes -->
              <template v-else>
                <div v-for="attribute in getAllVisibleAttributes()" :key="attribute.id" class="w-full">
                  <!-- Text/Number Input -->
                  <InkiInput
                    v-if="attribute.type === 'text' || attribute.type === 'number'"
                    :model-value="attributes[attribute.slug]"
                    :type="attribute.type"
                    :label="attribute.name"
                    :placeholder="attribute.placeholder || ''"
                    :required="attribute.is_required || attribute.pivot?.required"
                    @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                  >
                    <template v-if="attribute.unit" #suffix>
                      <span class="text-sm text-gray-500 select-none">{{ attribute.unit }}</span>
                    </template>
                  </InkiInput>

                  <!-- Select Input -->
                  <InkiSelect
                    v-else-if="attribute.type === 'select'"
                    :model-value="attributes[attribute.slug]"
                    :label="attribute.name"
                    :options="getAttributeOptions(attribute)"
                    :required="attribute.is_required || attribute.pivot?.required"
                    :clearable="!(attribute.is_required || attribute.pivot?.required)"
                    placeholder="Válassz..."
                    @update:model-value="(val) => handleFieldChange(attribute.id, val)"
                  />

                  <!-- Boolean -->
                  <div v-else-if="attribute.type === 'boolean'" class="w-full">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      {{ attribute.name }}
                      <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
                    </label>
                    <label
                      :class="[
                        'flex items-center p-4 border-2 rounded-2xl cursor-pointer hover:bg-gray-50 transition-colors',
                        isAttributeInvalid(attribute) ? 'border-red-500' : 'border-gray-200',
                      ]"
                    >
                      <input
                        :checked="attributes[attribute.slug]"
                        type="checkbox"
                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                        @change="handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
                      />
                      <span class="ml-3 text-sm text-gray-700">Igen</span>
                    </label>
                  </div>
                </div>
              </template>
            </div>

            <!-- Description Tab Mobile Content -->
            <div v-else-if="tab.id === 'description'" class="p-6 space-y-6">
              <InkiTextarea
                v-model="estate.description"
                label="Leírás"
                placeholder="Írj részletes leírást az ingatlanról..."
                :rows="8"
                required
                :minlength="50"
                @focus="handleDescriptionFocus"
                @blur="handleDescriptionBlur"
                @input="handleDescriptionInput"
              />
              <p class="text-sm text-gray-500">Karakter szám: {{ estate.description?.length || 0 }} / 50 minimum</p>

              <!-- AI Helper Button -->
              <div v-if="isEnabled('ai_description_generator')" class="flex justify-center">
                <button
                  class="flex items-center gap-2 px-6 py-3 text-white rounded-2xl font-bold text-sm transition-all shadow-lg hover:shadow-xl hover:scale-105"
                  style="background: linear-gradient(to right, #7199ba, #b02929)"
                  @click="showAISuggestionBar = true"
                >
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                    />
                  </svg>
                  AI Segítség
                </button>
              </div>

              <!-- YouTube URL -->
              <InkiInput
                v-model="estate.youtube_url"
                label="YouTube videó URL (opcionális)"
                placeholder="https://www.youtube.com/watch?v=..."
              />
            </div>

            <!-- Photos Tab Mobile Content -->
            <div v-else-if="tab.id === 'photos'" class="p-6 space-y-6">
              <template v-if="isEnabled('photo_upload')">
                <p class="text-sm text-gray-600 mb-4">
                  Tölts fel fotókat az ingatlanról. Legalább 1 fotó feltöltése kötelező.
                </p>

                <PhotoUploader
                  :estate-id="estateId"
                  :photos="estate.photos || []"
                  :max-photos="20"
                  @uploaded="handlePhotosUploaded"
                  @deleted="handlePhotoDeleted"
                  @reordered="handlePhotosReordered"
                />
              </template>

              <!-- YouTube Video Section -->
              <div class="mt-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📹 YouTube videó (opcionális)</h3>

                <InkiInput
                  v-model="estate.youtube_url"
                  label="YouTube videó URL"
                  placeholder="https://www.youtube.com/watch?v=..."
                  helper-text="Add meg a YouTube videó vagy Shorts linkjét"
                />

                <!-- Video Preview -->
                <div v-if="youtubeVideoId" class="mt-4">
                  <p class="text-sm font-medium text-gray-700 mb-2">Előnézet:</p>
                  <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden">
                    <iframe
                      :src="`https://www.youtube.com/embed/${youtubeVideoId}`"
                      frameborder="0"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      allowfullscreen
                      class="w-full h-full"
                    />
                  </div>
                </div>

                <!-- Invalid URL Warning -->
                <div
                  v-else-if="estate.youtube_url && estate.youtube_url.trim()"
                  class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-xl"
                >
                  <p class="text-sm text-yellow-800">⚠️ Érvénytelen YouTube URL. Ellenőrizd a linket!</p>
                </div>
              </div>
            </div>

            <!-- Floorplan Tab Mobile Content -->
            <div v-else-if="tab.id === 'floorplan'" class="p-6 space-y-4">
              <template v-if="isEnabled('floor_plan_drawing')">
                <p class="text-sm text-gray-600 mb-4">
                  Mobilon az alaprajz rajzolása nem lehetséges. Kérlek tölts fel egy képet az alaprajzodról.
                </p>

                <!-- Current Floor Plan Image Preview -->
                <div v-if="floorPlanImageUrl" class="mb-4">
                  <p class="text-sm font-medium text-gray-700 mb-2">Jelenlegi alaprajz:</p>
                  <div class="relative bg-gray-100 rounded-xl overflow-hidden">
                    <img :src="floorPlanImageUrl" alt="Alaprajz" class="w-full h-auto" />
                    <button
                      class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-2 transition-colors"
                      @click="removeFloorPlanImage"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"
                        />
                      </svg>
                    </button>
                  </div>
                </div>

                <!-- Upload Button -->
                <div>
                  <input
                    ref="floorPlanInput"
                    type="file"
                    accept="image/*"
                    class="hidden"
                    @change="handleFloorPlanImageUpload"
                  />
                  <InkiButton
                    variant="primary"
                    :disabled="uploadingFloorPlan"
                    class="w-full"
                    @click="triggerFloorPlanUpload"
                  >
                    <svg
                      v-if="!uploadingFloorPlan"
                      class="w-5 h-5 mr-2"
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
                    <svg
                      v-else
                      class="animate-spin h-5 w-5 mr-2"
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
                    {{
                      uploadingFloorPlan
                        ? 'Feltöltés...'
                        : floorPlanImageUrl
                          ? 'Másik kép feltöltése'
                          : 'Alaprajz kép feltöltése'
                    }}
                  </InkiButton>
                </div>

                <!-- Error Message -->
                <div v-if="floorPlanError" class="mt-2 p-3 bg-red-50 border border-red-200 rounded-xl">
                  <p class="text-sm text-red-800">{{ floorPlanError }}</p>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- Publish Section -->
      <section
        v-if="estate"
        class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 border-2 border-green-200 rounded-3xl p-8"
      >
        <div class="absolute top-0 right-0 w-64 h-64 bg-green-200/30 rounded-full blur-3xl -z-10" />
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-emerald-200/30 rounded-full blur-3xl -z-10" />

        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
          <div class="flex-1">
            <div class="flex items-center gap-3 mb-2">
              <div
                class="w-12 h-12 bg-gradient-to-br from-green-600 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg"
              >
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
              </div>
              <h3 class="text-2xl font-black text-gray-900">Készen áll a közzétételre?</h3>
            </div>
            <p class="text-sm text-gray-600 ml-15">
              Mentsd el a változtatásokat és tedd közzé a hirdetésedet. Azonnal látható lesz az INKI.hu oldalon.
            </p>

            <!-- Validation warnings -->
            <div v-if="!canPublish" class="mt-4 ml-15 space-y-2">
              <p class="text-sm font-semibold text-amber-800 mb-2">Hiányzó elemek:</p>
              <InkiBadge
                v-if="!estate.name || !estate.price"
                variant="warning"
                label="Alapadatok hiányosak"
                class="mr-2"
              />
              <InkiBadge
                v-if="!estate.description || estate.description.trim().length < 50"
                variant="warning"
                label="Részletes leírás szükséges (min. 50 karakter)"
                class="mr-2"
              />
              <InkiBadge
                v-if="!estate.photos || estate.photos.length === 0"
                variant="warning"
                label="Legalább 1 fotó szükséges"
                class="mr-2"
              />
            </div>

            <!-- Success state -->
            <div v-else class="mt-4 ml-15">
              <InkiBadge variant="success" label="Minden mező kitöltve ✓" />
            </div>
          </div>

          <div class="flex flex-col gap-3">
            <button
              :disabled="saving"
              class="px-8 py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl hover:from-green-700 hover:to-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all hover:scale-105 shadow-lg font-bold text-base flex items-center gap-3 justify-center min-w-[250px] relative overflow-hidden group"
              @click="saveAndPublish"
            >
              <div
                class="absolute inset-0 bg-white/20 transform translate-y-full group-hover:translate-y-0 transition-transform duration-300"
              />
              <svg
                v-if="saving"
                class="animate-spin h-5 w-5 relative z-10"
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
              <span v-if="saving" class="relative z-10">Mentés...</span>
              <span v-else class="relative z-10">Közzététel</span>
              <svg v-if="!saving" class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </button>
          </div>
        </div>
      </section>
    </div>

    <!-- Property Preview Modal -->
    <Teleport to="body">
      <div
        v-if="showPreview"
        class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
        @click.self="showPreview = false"
      >
        <div class="bg-white rounded-3xl w-full max-w-7xl max-h-[90vh] overflow-hidden shadow-2xl">
          <!-- Modal Header -->
          <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-purple-50">
            <div class="flex items-center justify-between mb-2">
              <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <h3 class="text-xl font-bold text-gray-900">Hirdetés előnézet</h3>
              </div>
              <button
                class="w-10 h-10 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center transition-colors shadow-sm"
                @click="showPreview = false"
              >
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            <div class="bg-blue-100 border border-blue-200 rounded-lg p-3">
              <p class="text-sm text-blue-900">
                Ez az előnézet mutatja, hogyan fog kinézni a hirdetésed a weboldalon. A módosítások csak mentés után
                jelennek meg a tényleges hirdetésben.
              </p>
            </div>
          </div>

          <!-- Modal Body -->
          <div v-if="estate" class="overflow-y-auto max-h-[calc(90vh-140px)] p-6">
            <!-- Two-column layout like detail page -->
            <div class="grid grid-cols-12 gap-6">
              <!-- Left Column - Property Info -->
              <div class="col-span-12 lg:col-span-5 space-y-6">
                <!-- Property Header -->
                <div>
                  <div class="flex items-start flex-col justify-between mb-4">
                    <div class="flex items-start justify-between w-full mb-2">
                      <h1 class="text-3xl font-bold text-gray-900 flex-1">
                        {{ estate.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}
                        {{ estate.name || 'Nincs megadva cím' }}
                      </h1>
                    </div>

                    <div class="text-left">
                      <p class="text-3xl font-bold text-primary">{{ formatPrice(estate.price) }}</p>
                      <p v-if="estate.custom_attributes?.alapterulet" class="text-gray-600">
                        {{ formatPricePerSqm(estate.price, estate.custom_attributes.alapterulet) }} / m²
                      </p>
                    </div>
                  </div>

                  <p class="text-gray-600 flex items-center mb-8 pt-3">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    {{ formatAddress(estate) }}
                  </p>

                  <!-- Property Stats -->
                  <div
                    class="grid gap-3 p-6 bg-gray-50 rounded-3xl border border-gray-200"
                    :class="previewStatsGridCols"
                  >
                    <div v-if="estate.custom_attributes?.alapterulet" class="text-center">
                      <svg
                        class="w-6 h-6 mx-auto mb-2 text-blue-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"
                        />
                      </svg>
                      <p class="text-2xl font-bold">{{ estate.custom_attributes.alapterulet }}</p>
                      <p class="text-sm text-gray-600">m²</p>
                    </div>
                    <div v-if="estate.custom_attributes['egesz-szobak-szama']" class="text-center">
                      <svg
                        class="w-6 h-6 mx-auto mb-2 text-blue-600"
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
                      <p class="text-2xl font-bold">
                        {{ estate.custom_attributes['egesz-szobak-szama']
                        }}{{
                          estate.custom_attributes['fel-szobak-szama']
                            ? '+' + estate.custom_attributes['fel-szobak-szama']
                            : ''
                        }}
                      </p>
                      <p class="text-sm text-gray-600">Szoba</p>
                    </div>
                    <div v-if="estate.custom_attributes['furdoszobak-szama']" class="text-center">
                      <svg
                        class="w-6 h-6 mx-auto mb-2 text-blue-600"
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
                      <p class="text-2xl font-bold">{{ estate.custom_attributes['furdoszobak-szama'] }}</p>
                      <p class="text-sm text-gray-600">Fürdőszoba</p>
                    </div>
                    <div v-if="estate.category_name" class="text-center">
                      <svg
                        class="w-6 h-6 mx-auto mb-2 text-blue-600"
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
                      <p class="text-lg font-bold capitalize">{{ estate.category_name }}</p>
                      <p class="text-sm text-gray-600">Kategória</p>
                    </div>
                  </div>
                </div>

                <!-- Description -->
                <div v-if="estate.description">
                  <h2 class="text-2xl font-bold mb-4">Leírás</h2>
                  <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ estate.description }}</p>
                  </div>
                </div>

                <!-- Custom Attributes -->
                <div v-if="estate.custom_attributes && Object.keys(estate.custom_attributes).length > 0">
                  <h2 class="text-2xl font-bold mb-4">Ingatlan részletei</h2>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div
                      v-for="(value, key) in estate.custom_attributes"
                      :key="key"
                      class="flex justify-between p-4 bg-gray-50 rounded-lg border border-gray-200"
                    >
                      <span class="font-medium text-gray-700">{{ formatAttributeName(key) }}</span>
                      <span class="text-gray-900">{{ value }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Right Column - Gallery & Media -->
              <div class="col-span-12 lg:col-span-7 space-y-6">
                <!-- Property Photos Gallery -->
                <div v-if="estate.photos && estate.photos.length > 0">
                  <div class="grid grid-cols-2 gap-2 rounded-3xl overflow-hidden">
                    <img
                      v-for="(photo, index) in estate.photos.slice(0, 4)"
                      :key="photo.id"
                      :src="photo.url"
                      :alt="`Fotó ${index + 1}`"
                      class="w-full h-48 object-cover"
                      :class="{ 'col-span-2': index === 0 && estate.photos.length > 1 }"
                    />
                    <div
                      v-if="estate.photos.length > 4"
                      class="w-full h-48 bg-gray-900/75 flex items-center justify-center relative"
                    >
                      <img
                        :src="estate.photos[4].url"
                        :alt="`Fotó 5`"
                        class="w-full h-full object-cover absolute inset-0 opacity-30"
                      />
                      <span class="text-white font-bold text-2xl relative z-10"
                        >+{{ estate.photos.length - 4 }} fotó</span
                      >
                    </div>
                  </div>
                </div>

                <!-- Floor Plan Preview -->
                <div
                  v-if="estate.floor_plan_data"
                  class="bg-white rounded-3xl overflow-hidden shadow-lg border-2 border-gray-100"
                >
                  <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                      <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z"
                        />
                      </svg>
                      Alaprajz
                    </h3>
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                      <svg
                        class="w-16 h-16 mx-auto mb-2 text-gray-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z"
                        />
                      </svg>
                      <p class="text-sm text-gray-600">Alaprajz elérhető</p>
                    </div>
                  </div>
                </div>

                <!-- YouTube Video -->
                <div
                  v-if="youtubeVideoId"
                  class="bg-white rounded-3xl overflow-hidden shadow-lg border-2 border-gray-100"
                >
                  <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                      <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                        <path
                          d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"
                        />
                      </svg>
                      Videó bemutató
                    </h3>
                    <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden">
                      <iframe
                        :src="`https://www.youtube.com/embed/${youtubeVideoId}`"
                        frameborder="0"
                        allow="
                          accelerometer;
                          autoplay;
                          clipboard-write;
                          encrypted-media;
                          gyroscope;
                          picture-in-picture;
                          web-share;
                        "
                        allowfullscreen
                        class="w-full h-full"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Description Completed Modal -->
    <Teleport to="body">
      <div
        v-if="showDescriptionCompletedModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
        @click.self="showDescriptionCompletedModal = false"
      >
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 relative">
          <!-- Close button -->
          <button
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors"
            @click="showDescriptionCompletedModal = false"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>

          <!-- Icon -->
          <div class="flex justify-center mb-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
          </div>

          <!-- Title -->
          <h3 class="text-2xl font-bold text-gray-900 text-center mb-4">Kész is van!</h3>

          <!-- Message -->
          <p class="text-gray-600 text-center mb-8 leading-relaxed">
            Kérlek egyszer figyelmesen olvasd át az elkészült leírást és ha valamivel nem értesz egyet, nyugodtan
            módosítsd.
          </p>

          <!-- Button -->
          <button
            class="w-full text-white font-semibold py-4 px-6 rounded-xl hover:opacity-90 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-[1.02]"
            style="background: linear-gradient(to right, #7199ba, #b02929)"
            @click="showDescriptionCompletedModal = false"
          >
            Megértettem
          </button>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, reactive, watch, nextTick, provide } from 'vue'
import { CheckCircleIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline'
import { useLocations } from '#imports'
import type { Attribute } from '~/types'

definePageMeta({
  layout: 'dashboard',
  middleware: 'auth',
})

const route = useRoute()
const config = useRuntimeConfig()
const { token } = useAuth()
const { fetchCategoryAttributes: _fetchCategoryAttributes } = useApi()
const { getSubcategoryAttributes, getSubcategoriesByCategory } = useSubcategories()
const { locationOptions, searchLocationsDebounced } = useLocations()
const { categories, loadCategories } = useCategories()
const { isEnabled } = useFeatureFlags()

type AttributeValue = string | number | boolean | string[] | null

interface EstatePhoto {
  id?: number
  url: string
  order: number
}

interface EstateData {
  id: number
  name: string
  description: string
  price: number | string
  price_type: string
  currency: string
  status: string
  listing_type: 'sale' | 'rent'
  is_new_building: boolean
  category_id: number | null
  subcategory_id: number | null
  location_id: number | null
  location?: { name: string }
  category?: { id: number; name: string; slug: string }
  address_data: {
    zip: string
    street: string
    house_number: string
    plot_number: string
    display_mode: string
    coordinates: { lat: number; lng: number } | null
  } | null
  custom_attributes?: Record<string, AttributeValue>
  photos?: EstatePhoto[]
  floor_plan_data?: { id: number; url: string; name: string; type: string } | null
  floor_plan_url?: string | null
  floor_plan_image_url?: string | null
  youtube_url?: string | null
  admin_review_status?: string
  rejection_reason?: string
  zip?: string
  address?: string
}

interface FloorPlanData {
  id?: number
  url?: string
  name?: string
  type?: string
}

const estateId = computed(() => route.params.id)

// State
const loading = ref(true)
const error = ref('')
const estate = ref<EstateData | null>(null)
const saving = ref(false)
const successMessage = ref('')
const saveError = ref('')
const submitting = ref(false)
const attemptedPublish = ref(false) // Track if user tried to publish
// Contact info detection patterns (regex-based, instant)
const contactPatterns = {
  phone: [
    /\+36[\s./-]?\d{1,2}[\s./-]?\d{3}[\s./-]?\d{3,4}/g,
    /06[\s./-]?\d{1,2}[\s./-]?\d{3}[\s./-]?\d{3,4}/g,
    /\b(20|30|31|50|70)[\s/-]?\d{3}[\s-]?\d{4}\b/g,
  ],
  email: [/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/g],
  url: [/(https?:\/\/|www\.)[^\s<>[\]]+/gi],
}

// Attributes
const categoryAttributes = ref([])
const loadingAttributes = ref(false)
const attributes = reactive({})
const groupOrder = ref([])
const visibleFields = ref(new Set<number>())

// An attribute is conditional if the backend flags it OR if any other attribute references it
// in conditional_fields_map/true/false — handles cases where attrs are both directly attached
// and referenced as conditional children
const allConditionalFieldIds = computed(() => {
  const set = new Set<number>()
  categoryAttributes.value.forEach((attr: Attribute) => {
    if (attr.is_conditional) set.add(Number(attr.id))
    attr.conditional_fields_true?.forEach((id) => set.add(Number(id)))
    attr.conditional_fields_false?.forEach((id) => set.add(Number(id)))
    if (attr.conditional_fields_map) {
      Object.values(attr.conditional_fields_map).forEach((ids) => {
        ids.forEach((id) => set.add(Number(id)))
      })
    }
  })
  return set
})

// Subcategories
const subcategories = ref([])
const loadingSubcategories = ref(false)

// Active tab
const activeTab = ref('basic')

// Geolocation state
const geolocating = ref(false)
const geoLocationError = ref('')

// Floor plan image upload (mobile)
const floorPlanImageUrl = ref('')

// Voice recording state
const showRecordingModal = ref(false)
const showAISuggestionBar = ref(false)
const aiSuggestionDismissed = ref(false) // Track if user dismissed the AI suggestion
const isRecording = ref(false)
const isProcessingAudio = ref(false)
const processingStatus = ref('')
const recordingDuration = ref(0)
const showDescriptionCompletedModal = ref(false)
let mediaRecorder: MediaRecorder | null = null
let audioChunks: Blob[] = []
let recordingTimer: ReturnType<typeof setInterval> | null = null
const uploadingFloorPlan = ref(false)
const floorPlanError = ref('')
const floorPlanInput = ref(null)

// YouTube video ID extractor
const youtubeVideoId = computed(() => {
  if (!estate.value?.youtube_url) return null

  const url = estate.value.youtube_url.trim()

  // https://www.youtube.com/watch?v=VIDEO_ID
  const watchMatch = url.match(/[?&]v=([^&]+)/)
  if (watchMatch) return watchMatch[1]

  // https://youtu.be/VIDEO_ID
  const shortMatch = url.match(/youtu\.be\/([^?]+)/)
  if (shortMatch) return shortMatch[1]

  // https://www.youtube.com/shorts/VIDEO_ID
  const shortsMatch = url.match(/youtube\.com\/shorts\/([^?]+)/)
  if (shortsMatch) return shortsMatch[1]

  // https://www.youtube.com/embed/VIDEO_ID
  const embedMatch = url.match(/youtube\.com\/embed\/([^?]+)/)
  if (embedMatch) return embedMatch[1]

  return null
})

// Compute grid columns for preview stats
const previewStatsGridCols = computed(() => {
  let count = 0
  if (estate.value?.custom_attributes?.alapterulet) count++
  if (estate.value?.custom_attributes?.['egesz-szobak-szama']) count++
  if (estate.value?.custom_attributes?.['furdoszobak-szama']) count++
  if (estate.value?.category_name) count++

  if (count === 1) return 'grid-cols-1'
  if (count === 2) return 'grid-cols-2'
  if (count === 3) return 'grid-cols-3'
  return 'grid-cols-2 md:grid-cols-4'
})

// Tab definitions with icons
const tabs = [
  {
    id: 'basic',
    label: 'Alapadatok',
    icon: 'svg',
  },
  {
    id: 'attributes',
    label: 'Jellemzők',
    icon: 'svg',
  },
  {
    id: 'description',
    label: 'Leírás',
    icon: 'svg',
  },
  {
    id: 'photos',
    label: 'Fotók',
    icon: 'svg',
  },
  {
    id: 'floorplan',
    label: 'Alaprajz',
    icon: 'svg',
  },
]

// Navigate to next tab (with auto-save)
const goToNextTab = async () => {
  // Save current changes first
  await saveChanges(true) // Pass true to skip validation

  const currentIndex = tabs.findIndex((tab) => tab.id === activeTab.value)
  if (currentIndex < tabs.length - 1) {
    activeTab.value = tabs[currentIndex + 1].id
    // Scroll to top of content
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

// Navigate to previous tab (with auto-save)
const goToPreviousTab = async () => {
  // Save current changes first
  await saveChanges(true) // Pass true to skip validation

  const currentIndex = tabs.findIndex((tab) => tab.id === activeTab.value)
  if (currentIndex > 0) {
    activeTab.value = tabs[currentIndex - 1].id
    // Scroll to top of content
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

// Validate and navigate to first error
const validateAndNavigateToError = () => {
  if (!estate.value) return null

  const toast = useToast()

  // Check basic info
  if (!estate.value.name || !estate.value.price) {
    activeTab.value = 'basic'
    window.scrollTo({ top: 0, behavior: 'smooth' })
    toast.error('Hiányzó mezők', 'Kérlek, töltsd ki a címet és az árat!')
    return 'basic'
  }

  // Check required custom attributes
  if (!getTabStatus('attributes')) {
    activeTab.value = 'attributes'
    window.scrollTo({ top: 0, behavior: 'smooth' })
    toast.error('Hiányzó kötelező mezők', 'Kérlek, töltsd ki az összes kötelező tulajdonságot!')
    return 'attributes'
  }

  // Check description - TRIM hogy csak a tényleges szöveget nézzük
  if (!estate.value.description || estate.value.description.trim().length < 50) {
    activeTab.value = 'description'
    window.scrollTo({ top: 0, behavior: 'smooth' })
    toast.error('Hiányzó leírás', 'A leírásnak legalább 50 karakter hosszúnak kell lennie!')
    return 'description'
  }

  // Check photos
  if (!estate.value.photos || estate.value.photos.length === 0) {
    activeTab.value = 'photos'
    window.scrollTo({ top: 0, behavior: 'smooth' })
    toast.error('Hiányzó fotók', 'Legalább 1 fotó szükséges!')
    return 'photos'
  }

  return null
}

// Select options
const currencyOptions = [
  { label: 'HUF', value: 'HUF' },
  { label: 'EUR', value: 'EUR' },
]

const _priceTypeOptions = [
  { label: 'Fix ár', value: 'fixed' },
  { label: 'Aukció', value: 'auction' },
]

const categoryOptions = computed(() => categories.value.map((cat) => ({ label: cat.name, value: cat.id })))

const subcategoryOptions = computed(() => subcategories.value.map((sub) => ({ label: sub.name, value: sub.id })))

// Helper functions for auto-generated title
const getSubcategoryNameFromId = (subcategoryId: string | number) => {
  if (!subcategories.value || !Array.isArray(subcategories.value)) {
    return ''
  }
  const subcategory = subcategories.value.find((sub) => sub.id === subcategoryId)
  return subcategory?.name || ''
}

const getCategoryNameFromId = (categoryId: string | number) => {
  if (!categories.value || !Array.isArray(categories.value)) {
    return ''
  }
  const category = categories.value.find((cat) => cat.id === categoryId)
  return category?.name || ''
}

const addHungarianLocationSuffix = (cityName: string): string => {
  if (!cityName) return ''

  const originalName = cityName.trim()
  const lowerCity = originalName.toLowerCase()

  // Handle Budapest districts (e.g., "Budapest, 11. kerület" -> "Budapest 11. kerületében")
  const districtMatch = originalName.match(/budapest,?\s*(\d+)\.\s*kerület/i)
  if (districtMatch) {
    return `Budapest ${districtMatch[1]}. kerületében`
  }

  // Handle generic districts for other cities (e.g., "Pécs, 1. kerület")
  const genericDistrictMatch = originalName.match(/^([^,]+),?\s*(\d+)\.\s*kerület/i)
  if (genericDistrictMatch) {
    const city = genericDistrictMatch[1]
    const district = genericDistrictMatch[2]
    return `${city} ${district}. kerületében`
  }

  // Special cases for common Hungarian cities
  const specialCases: Record<string, string> = {
    budapest: 'Budapesten',
    pécs: 'Pécsen',
    pécsett: 'Pécsen',
    győr: 'Győrött',
    debrecen: 'Debrecenben',
    szeged: 'Szegeden',
    miskolc: 'Miskolcon',
    székesfehérvár: 'Székesfehérváron',
    kecskemét: 'Kecskeméten',
    nyíregyháza: 'Nyíregyházán',
    szombathely: 'Szombathelyen',
    sopron: 'Sopronban',
    veszprém: 'Veszprémben',
    eger: 'Egerben',
    zalaegerszeg: 'Zalaegerszegen',
    kaposvár: 'Kaposvárott',
    tatabánya: 'Tatabányán',
    szolnok: 'Szolnokon',
    érd: 'Érden',
    békéscsaba: 'Békéscsabán',
    hódmezővásárhely: 'Hódmezővásárhelyen',
    dunaújváros: 'Dunaújvárosban',
    salgótarján: 'Salgótarjánban',
    szekszárd: 'Szekszárdon',
    nagykanizsa: 'Nagykanizsán',
    esztergom: 'Esztergomban',
  }

  if (specialCases[lowerCity]) {
    return specialCases[lowerCity]
  }

  // Default rules for Hungarian locative case
  const lastChar = originalName[originalName.length - 1].toLowerCase()
  const vowels = 'aáeéiíoóöőuúüű'

  // Words ending in vowels
  if (vowels.includes(lastChar)) {
    return `${originalName}n`
  }

  // Words ending in consonants - use vowel harmony
  const backVowels = 'aáoóuú'
  const frontVowels = 'eéiíöőüű'

  // Get all vowels in the word
  const cityVowels = originalName
    .toLowerCase()
    .split('')
    .filter((char) => vowels.includes(char))
  const hasBackVowels = cityVowels.some((v) => backVowels.includes(v))
  const hasFrontVowels = cityVowels.some((v) => frontVowels.includes(v))

  // Determine suffix based on vowel harmony
  if (hasBackVowels && !hasFrontVowels) {
    // Pure back vowel harmony
    return `${originalName}on`
  } else if (hasFrontVowels && !hasBackVowels) {
    // Pure front vowel harmony
    return `${originalName}en`
  } else {
    // Mixed vowels - use the last vowel to determine
    const lastVowel = cityVowels[cityVowels.length - 1]
    if (backVowels.includes(lastVowel)) {
      return `${originalName}on`
    } else {
      return `${originalName}en`
    }
  }
}

// Auto-generated title based on listing type, subcategory, and location
const autoGeneratedTitle = computed(() => {
  if (!estate.value?.listing_type || !estate.value?.subcategory_id || !estate.value?.location) {
    return ''
  }

  const listingTypeText = estate.value.listing_type === 'sale' ? 'Eladó' : 'Kiadó'
  const subcategoryName = getSubcategoryNameFromId(estate.value.subcategory_id)
  const categoryName = getCategoryNameFromId(estate.value.category_id)
  const locationName = estate.value.location?.name || ''

  if (!subcategoryName || !locationName) {
    return ''
  }

  // Check if subcategory name already contains the category name
  // (e.g., "családi ház" contains "ház", "társasházi lakás" contains "lakás")
  const lowerSubcategory = subcategoryName.toLowerCase()
  const lowerCategory = categoryName.toLowerCase()
  const needsCategoryAppend = !lowerSubcategory.includes(lowerCategory)

  // Build property type string
  let propertyType = subcategoryName
  if (needsCategoryAppend && categoryName) {
    propertyType = `${subcategoryName} ${categoryName}`
  }

  const locationWithSuffix = addHungarianLocationSuffix(locationName)
  return `${listingTypeText} ${propertyType} ${locationWithSuffix}`
})

// Watch for auto-generated title changes and update estate.name
watch(autoGeneratedTitle, (newTitle) => {
  if (newTitle && estate.value) {
    estate.value.name = newTitle
  }
})

// Status helper functions
const getStatusVariant = (status: string) => {
  switch (status) {
    case 'draft':
      return 'default'
    case 'pending_review':
      return 'warning'
    case 'approved':
      return 'success'
    case 'rejected':
      return 'error'
    case 'archived':
      return 'default'
    default:
      return 'default'
  }
}

const getStatusLabel = (status: string) => {
  switch (status) {
    case 'draft':
      return 'Piszkozat'
    case 'pending_review':
      return 'Felülvizsgálat alatt'
    case 'approved':
      return 'Közzétéve'
    case 'rejected':
      return 'Elutasítva'
    case 'archived':
      return 'Archivált'
    default:
      return status
  }
}

// Tab status checker - returns true if tab has required data
const getTabStatus = (tabId: string): boolean => {
  if (!estate.value) return false

  switch (tabId) {
    case 'basic':
      // Check if basic info is filled (title, price)
      return !!(estate.value.name && estate.value.price)

    case 'attributes':
      // Check if ALL required attributes are filled
      if (!categoryAttributes.value || categoryAttributes.value.length === 0) {
        // If no attributes defined for this category, consider it complete
        return true
      }

      {
        // Find all required attributes
        const requiredAttributes = categoryAttributes.value.filter((attr) => attr.is_required || attr.pivot?.required)

        // If there are no required attributes, check if at least one is filled
        if (requiredAttributes.length === 0) {
          return Object.values(attributes).some((val) => val !== null && val !== undefined && val !== '')
        }

        // Check that ALL required attributes are filled
        return requiredAttributes.every((attr) => {
          const value = attributes[attr.slug]

          // For arrays (multiple select), check if it has at least one item
          if (Array.isArray(value)) {
            return value.length > 0
          }

          // For booleans, any value (true/false) is valid
          if (attr.type === 'boolean' || attr.type === 'checkbox') {
            return value !== null && value !== undefined
          }

          // For other types, check if not empty
          return value !== null && value !== undefined && value !== ''
        })
      }

    case 'description':
      // Check if description has at least 50 characters - TRIM hogy csak a tényleges szöveget nézzük
      return !!(estate.value.description && estate.value.description.trim().length >= 50)

    case 'photos':
      // Check if at least one photo is uploaded
      return !!(estate.value.photos && estate.value.photos.length > 0)

    case 'floorplan':
      // Floor plan is optional, always allow
      return true

    default:
      return false
  }
}

// Check if a tab can be opened (all previous required tabs are complete)
const canOpenTab = (tabId: string): boolean => {
  const tabIndex = tabs.findIndex((t) => t.id === tabId)
  if (tabIndex === 0) return true // First tab is always accessible

  // Check all previous tabs
  for (let i = 0; i < tabIndex; i++) {
    const previousTab = tabs[i]
    // Skip floorplan as it's optional
    if (previousTab.id === 'floorplan') continue

    if (!getTabStatus(previousTab.id)) {
      return false
    }
  }
  return true
}

// Check if an attribute field should show error state (red border)
const isAttributeInvalid = (attribute: Attribute) => {
  if (!attemptedPublish.value) return false // Don't show errors until user tries to publish
  if (!attribute.is_required && !attribute.pivot?.required) return false // Not required

  const value = attributes[attribute.slug]

  // For arrays (multiple select), check if it has at least one item
  if (Array.isArray(value)) {
    return value.length === 0
  }

  // For booleans, any value (true/false) is valid
  if (attribute.type === 'boolean' || attribute.type === 'checkbox') {
    return value === null || value === undefined
  }

  // For other types, check if empty
  return !value || value === ''
}

// Handle accordion click with scroll behavior
const handleAccordionClick = (tabId: string) => {
  if (canOpenTab(tabId)) {
    const wasOpen = activeTab.value === tabId
    if (wasOpen) return

    activeTab.value = tabId

    // Wait for DOM to update, then scroll
    nextTick(() => {
      setTimeout(() => {
        const accordionElement = document.getElementById(`accordion-${tabId}`)
        if (accordionElement) {
          accordionElement.scrollIntoView({ behavior: 'smooth', block: 'start' })
        }
      }, 100)
    })
  } else {
    const toast = useToast()
    toast.error('Hiányzó mezők', 'Kérlek, először töltsd ki az előző lapok kötelező mezőit!')
  }
}

// Trigger floor plan file input click
const triggerFloorPlanUpload = () => {
  // Handle both single ref and array of refs (when same ref is used multiple times)
  if (floorPlanInput.value) {
    if (Array.isArray(floorPlanInput.value)) {
      // Click the first available input
      const input = floorPlanInput.value.find((el) => el !== null)
      if (input) input.click()
    } else if (typeof floorPlanInput.value.click === 'function') {
      floorPlanInput.value.click()
    }
  }
}

// Convert attribute options to select format
const getAttributeOptions = (attribute: Attribute) => {
  if (!attribute.options || !Array.isArray(attribute.options)) {
    return []
  }
  return attribute.options.map((option: string) => ({
    label: option,
    value: option,
  }))
}

// Fetch estate data
const fetchEstate = async () => {
  loading.value = true
  error.value = ''

  try {
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })

    // Check if estate is under review - redirect if so
    if (response.status === 'pending_review') {
      const toast = useToast()
      toast.error('Nem szerkeszthető', 'Ez a hirdetés jelenleg felülvizsgálat alatt áll, ezért nem szerkeszthető.')
      await navigateTo('/dashboard/properties')
      return
    }

    estate.value = response

    // Initialize address_data if it doesn't exist
    if (!estate.value.address_data) {
      estate.value.address_data = {
        zip: '',
        street: '',
        house_number: '',
        plot_number: '',
        display_mode: 'street',
        coordinates: null,
      }
    }

    // Load attributes if available - assign properties directly to reactive object
    if (estate.value.custom_attributes) {
      Object.assign(attributes, estate.value.custom_attributes)
    }

    // Initialize floor plan image URL if exists
    // The floor plan is stored in floor_plan_data as {id, url, name, type}
    if (estate.value.floor_plan_data?.url) {
      floorPlanImageUrl.value = estate.value.floor_plan_data.url
    } else if (estate.value.floor_plan_image_url || estate.value.floor_plan_url) {
      // Fallback for old data structure (backward compatibility)
      floorPlanImageUrl.value = estate.value.floor_plan_image_url || estate.value.floor_plan_url
    }

    // Fetch category attributes
    if (estate.value.category_id) {
      await fetchAttributes()
    }
  } catch (_err: unknown) {
    error.value = 'Hiba történt a hirdetés betöltése során.'
  } finally {
    loading.value = false
  }
}

// Fetch category attributes (now from subcategory)
const fetchAttributes = async () => {
  loadingAttributes.value = true

  try {
    let response
    // If subcategory_id exists, use subcategory attributes
    if (estate.value.subcategory_id) {
      response = await getSubcategoryAttributes(estate.value.subcategory_id)
      categoryAttributes.value = response || []
    } else {
      // Fallback to category attributes for backwards compatibility
      response = await $fetch(`${config.public.apiUrl}/public/v1/category/${estate.value.category_id}/attributes`)
      categoryAttributes.value = response.data || []
    }

    // If no group_order is provided, build it from the unique groups in the data
    if (response.group_order && response.group_order.length > 0) {
      groupOrder.value = response.group_order
    } else {
      // Collect unique group names (excluding null)
      const uniqueGroups = new Set()
      categoryAttributes.value.forEach((attr) => {
        if (attr.pivot?.group) {
          uniqueGroups.add(attr.pivot.group)
        }
      })
      groupOrder.value = Array.from(uniqueGroups)
    }

    // Initialize visible fields - only non-conditional fields visible initially
    visibleFields.value.clear()
    categoryAttributes.value.forEach((attr) => {
      if (!allConditionalFieldIds.value.has(Number(attr.id))) {
        visibleFields.value.add(Number(attr.id))
      }
    })

    // Initialize all attribute properties that don't exist yet
    // This ensures Vue tracks each property individually
    categoryAttributes.value.forEach((attr) => {
      if (!(attr.slug in attributes)) {
        attributes[attr.slug] = null
      }
    })

    // Check existing attribute values and show their conditional fields.
    // Only process main (non-conditional) attributes here — conditional children
    // are handled recursively via showFields() when their parent triggers them.
    categoryAttributes.value.forEach((attr) => {
      if (allConditionalFieldIds.value.has(Number(attr.id))) return
      const existingValue = attributes[attr.slug]
      if (existingValue !== null && existingValue !== undefined && existingValue !== '') {
        handleFieldChange(attr.id, existingValue, false)
      }
    })
  } catch {
    categoryAttributes.value = []
    groupOrder.value = []
  } finally {
    loadingAttributes.value = false
  }
}

// Handle field change with conditional logic
const handleFieldChange = (fieldId: number, value: AttributeValue, updateAttributes = true) => {
  const attribute = categoryAttributes.value.find((a) => a.id === fieldId)
  if (!attribute) {
    return
  }

  // Update the attributes object if needed
  if (updateAttributes) {
    attributes[attribute.slug] = value
  }

  // Handle boolean conditional fields
  if (attribute.type === 'boolean') {
    // First hide all conditional fields for this attribute
    hideConditionalFields(attribute)

    // Then show the appropriate fields based on the value
    if (value === true && attribute.conditional_fields_true) {
      showFields(attribute.conditional_fields_true)
    } else if (value === false && attribute.conditional_fields_false) {
      showFields(attribute.conditional_fields_false)
    }
  }

  // Handle select conditional fields
  if (attribute.type === 'select' && attribute.conditional_fields_map) {
    // First hide all conditional fields for this attribute
    hideConditionalFields(attribute)

    // Then show fields for the selected option
    const fieldsForOption = attribute.conditional_fields_map[value]
    if (fieldsForOption && Array.isArray(fieldsForOption)) {
      showFields(fieldsForOption)
    }
  }
}

// Handle multiple select change
const handleMultipleChange = (attribute: Attribute, option: string, checked: boolean) => {
  // Initialize as array if not exists
  if (!Array.isArray(attributes[attribute.slug])) {
    attributes[attribute.slug] = []
  }

  if (checked) {
    // Add option if not already in array
    if (!attributes[attribute.slug].includes(option)) {
      attributes[attribute.slug].push(option)
    }
  } else {
    // Remove option from array
    const index = attributes[attribute.slug].indexOf(option)
    if (index > -1) {
      attributes[attribute.slug].splice(index, 1)
    }
  }

  // Trigger conditional fields logic if applicable
  handleFieldChange(attribute.id, attributes[attribute.slug], false)
}

// Show fields by IDs
const showFields = (fieldIds: number[]) => {
  fieldIds.forEach((rawId) => {
    const id = Number(rawId)
    visibleFields.value.add(id)

    // Check if this field exists in categoryAttributes
    const attr = categoryAttributes.value.find((a) => a.id === id)
    if (!attr) {
      return
    }

    // Also check if this field has a current value and show its conditional fields
    if (attributes[attr.slug]) {
      handleFieldChange(id, attributes[attr.slug], false)
    }
  })
}

// Hide all conditional fields for an attribute
const hideConditionalFields = (attribute: Attribute) => {
  // Boolean conditional fields
  if (attribute.conditional_fields_true) {
    attribute.conditional_fields_true.forEach((rawId) => {
      const id = Number(rawId)
      visibleFields.value.delete(id)
      // Recursively hide nested conditional fields
      const nestedAttr = categoryAttributes.value.find((a) => a.id === id)
      if (nestedAttr) {
        hideConditionalFields(nestedAttr)
      }
    })
  }
  if (attribute.conditional_fields_false) {
    attribute.conditional_fields_false.forEach((rawId) => {
      const id = Number(rawId)
      visibleFields.value.delete(id)
      // Recursively hide nested conditional fields
      const nestedAttr = categoryAttributes.value.find((a) => a.id === id)
      if (nestedAttr) {
        hideConditionalFields(nestedAttr)
      }
    })
  }

  // Select conditional fields
  if (attribute.conditional_fields_map) {
    Object.values(attribute.conditional_fields_map).forEach((fieldIds: number[]) => {
      fieldIds.forEach((rawId) => {
        const id = Number(rawId)
        visibleFields.value.delete(id)
        // Recursively hide nested conditional fields
        const nestedAttr = categoryAttributes.value.find((a) => a.id === id)
        if (nestedAttr) {
          hideConditionalFields(nestedAttr)
        }
      })
    })
  }
}

// Get attributes for a specific group (only base attributes, not conditional children)
const getAttributesForGroup = (groupName: string) => {
  return categoryAttributes.value
    .filter((attr) => {
      if (attr.pivot?.group !== groupName || !visibleFields.value.has(attr.id)) return false
      if (!isAttributeVisibleForListingType(attr)) return false
      return !isConditionalField(attr.id)
    })
    .sort((a, b) => (a.pivot?.order || 0) - (b.pivot?.order || 0))
}

// Get all visible attributes for mobile flat list (base + conditional children if triggered)
const getAllVisibleAttributes = () => {
  return categoryAttributes.value
    .filter((attr) => visibleFields.value.has(attr.id) && isAttributeVisibleForListingType(attr))
    .sort((a, b) => (a.pivot?.order || 0) - (b.pivot?.order || 0))
}

// Get ungrouped attributes (only base attributes, not conditional children)
const getUngroupedAttributes = () => {
  return categoryAttributes.value
    .filter((attr) => {
      if (attr.pivot?.group || !visibleFields.value.has(attr.id)) return false
      if (!isAttributeVisibleForListingType(attr)) return false
      return !isConditionalField(attr.id)
    })
    .sort((a, b) => (a.pivot?.order || 0) - (b.pivot?.order || 0))
}

// Check if attribute is visible for the current property's listing type
const isAttributeVisibleForListingType = (attr: Attribute) => {
  const lt = attr.pivot?.listing_type
  if (!lt) return true
  return lt === estate.value?.listing_type
}

// Check if an attribute is a conditional field (child of another field)
const isConditionalField = (attrId: number) => {
  return allConditionalFieldIds.value.has(Number(attrId))
}

// Get visible conditional fields for a given parent attribute ID
// Check if an attribute HAS conditional fields (regardless of visibility)
const hasConditionalFields = (parentId: number) => {
  const parent = categoryAttributes.value.find((a) => a.id === parentId)
  if (!parent) return false

  return !!(
    (parent.conditional_fields_true && parent.conditional_fields_true.length > 0) ||
    (parent.conditional_fields_false && parent.conditional_fields_false.length > 0) ||
    (parent.conditional_fields_map && Object.keys(parent.conditional_fields_map).length > 0)
  )
}

const getConditionalFieldsFor = (parentId: number) => {
  const parent = categoryAttributes.value.find((a) => a.id === parentId)
  if (!parent) return []

  const conditionalIds = new Set()

  // Collect all conditional field IDs for this parent (coerce to number for safety)
  if (parent.conditional_fields_true) {
    parent.conditional_fields_true.forEach((id) => conditionalIds.add(Number(id)))
  }
  if (parent.conditional_fields_false) {
    parent.conditional_fields_false.forEach((id) => conditionalIds.add(Number(id)))
  }
  if (parent.conditional_fields_map) {
    Object.values(parent.conditional_fields_map).forEach((ids: number[]) => {
      ids.forEach((id) => conditionalIds.add(Number(id)))
    })
  }

  // Return conditional fields that are visible
  return categoryAttributes.value.filter((attr) => conditionalIds.has(attr.id) && visibleFields.value.has(attr.id))
}

// Provide form context for recursive AttributeConditionalField component
provide('attrFormCtx', {
  attributes,
  handleFieldChange,
  handleMultipleChange,
  getConditionalFieldsFor,
  getAttributeOptions,
})

// Floor plan handler
const handleFloorPlanUpdate = (floorPlanData: FloorPlanData) => {
  if (estate.value) {
    estate.value.floor_plan_data = floorPlanData
  }
}

// Save changes
const saveChanges = async (skipValidation = false) => {
  // Validate required fields first (unless skipping validation for auto-save)
  if (!skipValidation) {
    const hasErrors = validateAndNavigateToError()
    if (hasErrors) {
      return
    }
  }

  saving.value = true

  try {
    const updateData = {
      name: estate.value.name,
      title: estate.value.name,
      description: estate.value.description,
      price: parseFloat(estate.value.price),
      price_type: estate.value.price_type,
      currency: estate.value.currency,
      status: estate.value.status,
      listing_type: estate.value.listing_type,
      is_new_building: estate.value.is_new_building || false,
      category_id: estate.value.category_id,
      subcategory_id: estate.value.subcategory_id,
      location_id: estate.value.location_id,
      address: estate.value.address_data,
      attributes: attributes,
      photos: estate.value.photos || [],
      floor_plan_data: estate.value.floor_plan_data || null,
      youtube_url: estate.value.youtube_url || null,
      ai_meta: estate.value.ai_meta || null,
    }

    await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: updateData,
    })

    // Only show toast notification if not auto-saving
    if (!skipValidation) {
      const toast = useToast()
      toast.success('Mentve!', 'Módosítások sikeresen mentve.')
    }

    // Refresh estate data
    await fetchEstate()
  } catch (err: unknown) {
    const toast = useToast()
    const fetchError = err as { data?: { message?: string } }
    toast.error('Hiba történt', fetchError.data?.message || 'Nem sikerült menteni a módosításokat.')
  } finally {
    saving.value = false
  }
}

// Save and publish
const saveAndPublish = async () => {
  // Mark that user attempted to publish (for showing validation errors)
  attemptedPublish.value = true

  // Validate required fields first
  const hasErrors = validateAndNavigateToError()
  if (hasErrors) {
    return
  }

  saving.value = true
  const toast = useToast()

  try {
    const currentStatus = estate.value.status

    // 1. ELŐSZÖR MENTÉS (a státusz változtatás nélkül)
    await saveChanges(true)

    // 2. Ha a hirdetés még NEM approved, akkor submitoljuk
    if (currentStatus === 'draft') {
      // KÖZZÉTÉTEL a /submit endpoint-tal (ez állítja approved-ra a backenden)
      const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}/submit`, {
        method: 'POST',
        headers: {
          Authorization: `Bearer ${token.value}`,
          Accept: 'application/json',
        },
      })

      if (response.success) {
        // First submission, redirect to success page
        await navigateTo(`/sikeres-hirdetes?id=${estateId.value}`, { replace: false })
      }
    } else {
      // Ha már approved/published, csak mentettük a változásokat
      toast.success('Módosítások mentve!', 'A hirdetés módosításai sikeresen elmentve.')

      // Reload the estate data to get the updated version
      await fetchEstate()
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string; errors?: Record<string, string[]> } }

    // Show validation errors if present
    if (fetchError.data?.errors) {
      const errors = Object.values(fetchError.data.errors).flat()
      toast.error('Validációs hiba', errors.join(', '))
    } else {
      toast.error('Hiba történt', fetchError.data?.message || 'Nem sikerült menteni a hirdetést.')
    }
  } finally {
    saving.value = false
  }
}

// Preview listing
const showPreview = ref(false)

const _previewListing = () => {
  showPreview.value = true
}

// Preview helper functions
const formatPrice = (price: number, currency: string = 'HUF') => {
  if (!price) return 'Ár nincs megadva'
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(price)
}

const formatPricePerSqm = (price: number, area: number) => {
  if (!price || !area) return ''
  const pricePerSqm = price / area
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(pricePerSqm)
}

const formatAddress = (property: EstateData) => {
  const parts = []
  if (property.zip) parts.push(property.zip)
  if (property.location?.name) parts.push(property.location.name)
  if (property.address) parts.push(property.address)
  return parts.length > 0 ? parts.join(', ') : 'Cím nincs megadva'
}

const formatAttributeName = (name: string) => {
  return name.replace(/-/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase())
}

// Photo upload handlers
const handlePhotosUploaded = (photos: EstatePhoto[]) => {
  if (estate.value) {
    estate.value.photos = photos
  }
  const toast = useToast()
  toast.success('Feltöltve!', 'Fotók sikeresen feltöltve.')
}

const handlePhotoDeleted = (photos: EstatePhoto[]) => {
  if (estate.value) {
    estate.value.photos = photos
  }
  const toast = useToast()
  toast.success('Törölve!', 'Fotó sikeresen törölve.')
}

const handlePhotosReordered = (photos: EstatePhoto[]) => {
  if (estate.value) {
    estate.value.photos = photos
  }
}

// Floor plan image upload (mobile)
const handleFloorPlanImageUpload = async (event: Event) => {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]

  if (!file) return

  // Validate file type
  if (!file.type.startsWith('image/')) {
    floorPlanError.value = 'Csak képfájlokat lehet feltölteni.'
    return
  }

  // Validate file size (max 10MB)
  if (file.size > 10 * 1024 * 1024) {
    floorPlanError.value = 'A kép maximum 10MB lehet.'
    return
  }

  uploadingFloorPlan.value = true
  floorPlanError.value = ''

  try {
    const formData = new FormData()
    formData.append('floor_plan', file)

    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}/floor-plan`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
      body: formData,
    })

    if (response.success) {
      // Backend returns: { success: true, floor_plan: { id, url, name, type }, property: {...} }
      // So the URL is at response.floor_plan.url
      const imageUrl = response.floor_plan?.url

      floorPlanImageUrl.value = imageUrl

      // Also update the estate object with the full floor_plan_data from backend
      if (estate.value && response.floor_plan) {
        estate.value.floor_plan_data = response.floor_plan
        // Also set individual URL fields for backward compatibility
        estate.value.floor_plan_url = imageUrl
        estate.value.floor_plan_image_url = imageUrl
      }

      const toast = useToast()
      toast.success('Feltöltve!', 'Alaprajz sikeresen feltöltve.')
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    floorPlanError.value = fetchError.data?.message || 'Hiba történt a feltöltés során.'
  } finally {
    uploadingFloorPlan.value = false
    // Reset file input
    if (target) target.value = ''
  }
}

const removeFloorPlanImage = async () => {
  if (!confirm('Biztosan törölni szeretnéd az alaprajzot?')) return

  uploadingFloorPlan.value = true
  floorPlanError.value = ''

  try {
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}/floor-plan`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
    })

    if (response.success) {
      floorPlanImageUrl.value = ''

      // Also clear from estate object
      if (estate.value) {
        estate.value.floor_plan_url = null
        estate.value.floor_plan_data = null
      }

      const toast = useToast()
      toast.success('Törölve!', 'Alaprajz sikeresen törölve.')

      // Auto-save the changes
      await saveChanges(true)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    floorPlanError.value = fetchError.data?.message || 'Hiba történt a törlés során.'
  } finally {
    uploadingFloorPlan.value = false
  }
}

// Geolocation-based address autofill
const fillAddressFromGeolocation = async () => {
  geolocating.value = true
  geoLocationError.value = ''

  try {
    // Check if geolocation is supported
    if (!navigator.geolocation) {
      geoLocationError.value = 'A böngésző nem támogatja a helymeghatározást.'
      return
    }

    // Get current position
    const position = await new Promise<GeolocationPosition>((resolve, reject) => {
      navigator.geolocation.getCurrentPosition(resolve, reject, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0,
      })
    })

    const { latitude, longitude } = position.coords

    // Use Nominatim reverse geocoding to get address
    const nominatimUrl = `https://nominatim.openstreetmap.org/reverse?lat=${latitude}&lon=${longitude}&format=json&addressdetails=1&accept-language=hu`

    const response = await fetch(nominatimUrl, {
      headers: {
        'User-Agent': 'Inki Property Listing App',
      },
    })

    if (!response.ok) {
      throw new Error('Nem sikerült lekérni a címet a koordináták alapján.')
    }

    const data = await response.json()

    // Extract address components
    const address = data.address

    // Fill in the form fields
    if (address && estate.value) {
      // Postal code
      if (address.postcode) {
        estate.value.address_data.zip = address.postcode
      }

      // Street
      const street = address.road || address.street || address.pedestrian
      if (street) {
        estate.value.address_data.street = street
      }

      // House number
      if (address.house_number) {
        estate.value.address_data.house_number = address.house_number
      }

      // Set coordinates if the field exists
      if (estate.value.address_data.coordinates !== undefined) {
        estate.value.address_data.coordinates = [latitude, longitude]
      }

      // Try to find and set location_id
      const city = address.city || address.town || address.village || address.municipality
      if (city) {
        try {
          await searchLocationsDebounced(city)
          await new Promise((resolve) => setTimeout(resolve, 500))

          if (locationOptions.value.length > 0) {
            estate.value.location_id = locationOptions.value[0].id
          }
        } catch {
          // Location search failed silently
        }
      }

      // Auto-save changes after geolocation fill
      await saveChanges(true)
    } else {
      geoLocationError.value = 'Nem sikerült értelmezni a címet a helyzet alapján.'
    }
  } catch (error: unknown) {
    const geoError = error as { code?: number; message?: string }

    if (geoError.code === 1) {
      geoLocationError.value = 'A helymeghatározás engedélyezése szükséges. Kérlek, engedélyezd a böngésződben.'
    } else if (geoError.code === 2) {
      geoLocationError.value = 'Nem sikerült meghatározni a helyzeted. Kérlek, próbáld újra.'
    } else if (geoError.code === 3) {
      geoLocationError.value = 'A helymeghatározás túl sokáig tartott. Kérlek, próbáld újra.'
    } else {
      geoLocationError.value = geoError.message || 'Hiba történt a cím lekérésekor. Kérlek, próbáld újra.'
    }
  } finally {
    geolocating.value = false
  }
}

// Prepare form data for AI suggestions
const _getFormDataForAI = () => {
  if (!estate.value) return {}

  // Build a comprehensive data object for AI
  return {
    type: estate.value.category?.slug || estate.value.category_id,
    title: estate.value.name,
    description: estate.value.description,
    price: estate.value.price,
    currency: estate.value.currency,
    listing_type: estate.value.listing_type,
    location: estate.value.location?.name || '',
    address: estate.value.address_data?.street || '',
    zip: estate.value.address_data?.zip || '',
    category_name: estate.value.category?.name || '',
    attributes: Object.assign({}, attributes),
  }
}

// Check if can submit for review - CSAK vizuális segítség, a backend validálja!
const canPublish = computed(() => {
  if (!estate.value) return false

  return !!(
    estate.value.name &&
    estate.value.price &&
    estate.value.description &&
    estate.value.description.trim().length >= 50 &&
    estate.value.photos &&
    estate.value.photos.length > 0 &&
    getTabStatus('attributes') // Check required custom attributes
  )
})

// Submit for review
const _submitForReview = async () => {
  submitting.value = true
  const toast = useToast()

  try {
    // Check if this is the first submission (status is 'draft')
    const isFirstSubmission = estate.value.status === 'draft'

    // 1. ELŐSZÖR MENTÉS - skipValidation = true, mert a backend úgyis validál
    saving.value = true

    const updateData = {
      name: estate.value.name,
      title: estate.value.name,
      description: estate.value.description,
      price: parseFloat(estate.value.price),
      price_type: estate.value.price_type,
      currency: estate.value.currency,
      status: estate.value.status,
      listing_type: estate.value.listing_type,
      is_new_building: estate.value.is_new_building || false,
      category_id: estate.value.category_id,
      subcategory_id: estate.value.subcategory_id,
      location_id: estate.value.location_id,
      address: estate.value.address_data,
      attributes: attributes,
      photos: estate.value.photos || [],
      floor_plan_data: estate.value.floor_plan_data || null,
      youtube_url: estate.value.youtube_url || null,
    }

    await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: updateData,
    })

    saving.value = false

    // 2. MAJD BEKÜLDÉS FELÜLVIZSGÁLATRA - a backend validálja az elmentett adatokat
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}/submit`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })

    if (response.success) {
      // If this is the first submission, redirect to success page
      if (isFirstSubmission) {
        await navigateTo('/sikeres-hirdetes', { replace: false })
      } else {
        // For re-submissions after rejection, show toast and go to properties
        toast.success(
          'Beküldve felülvizsgálatra!',
          'A hirdetésed adminisztrátori ellenőrzésre vár. Amint jóváhagyásra kerül, értesítünk.',
          6000
        )
        navigateTo('/dashboard/properties')
      }
    }
  } catch (err: unknown) {
    saving.value = false
    const fetchError = err as { data?: { message?: string; errors?: Record<string, string[]> } }

    // Show validation errors if present
    if (fetchError.data?.errors) {
      const errors = Object.values(fetchError.data.errors).flat()
      toast.error('Validációs hiba', errors.join(', '))
    } else {
      toast.error('Hiba történt', fetchError.data?.message || 'Nem sikerült beküldeni a hirdetést felülvizsgálatra.')
    }
  } finally {
    submitting.value = false
  }
}

// Cancel review
const _cancelReview = async () => {
  if (!confirm('Biztosan visszavonod a felülvizsgálati kérelmet? Ezután újra szerkesztheted a hirdetést.')) {
    return
  }

  submitting.value = true

  try {
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${estateId.value}/cancel-review`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })

    if (response.success) {
      const toast = useToast()
      toast.success('Visszavonva', 'Most már szerkesztheted a hirdetést.')

      // Refresh estate data
      await fetchEstate()
    }
  } catch (err: unknown) {
    const toast = useToast()
    const fetchError = err as { data?: { message?: string } }
    toast.error('Hiba történt', fetchError.data?.message || 'Nem sikerült visszavonni a felülvizsgálati kérelmet.')
  } finally {
    submitting.value = false
  }
}

// Watch for category changes to load subcategories
watch(
  () => estate.value?.category_id,
  async (newCategoryId, oldCategoryId) => {
    // Only reset subcategory if the category actually changed (not on initial load)
    if (oldCategoryId !== undefined && newCategoryId !== oldCategoryId) {
      subcategories.value = []
      if (estate.value) {
        estate.value.subcategory_id = null
      }
    }

    if (newCategoryId) {
      loadingSubcategories.value = true
      try {
        subcategories.value = await getSubcategoriesByCategory(newCategoryId)
      } catch {
        // Failed to load subcategories
      } finally {
        loadingSubcategories.value = false
      }
    }
  }
)

// Watch for subcategory changes to reload attributes
// Only fires when the user explicitly changes the subcategory (not on initial load)
watch(
  () => estate.value?.subcategory_id,
  async (newSubcategoryId, oldSubcategoryId) => {
    if (newSubcategoryId && oldSubcategoryId != null && newSubcategoryId !== oldSubcategoryId) {
      await fetchAttributes()
    }
  }
)

// Voice recording functions
const _toggleRecording = async () => {
  showRecordingModal.value = true
}

const closeRecordingModal = () => {
  if (isRecording.value) {
    stopRecording()
  }
  showRecordingModal.value = false
  showAISuggestionBar.value = false
  isProcessingAudio.value = false
  processingStatus.value = ''
}

let descriptionFocusTimeout: ReturnType<typeof setTimeout> | null = null

const handleDescriptionFocus = () => {
  // Clear any existing timeout
  if (descriptionFocusTimeout) {
    clearTimeout(descriptionFocusTimeout)
  }

  // Only show AI suggestion if user hasn't dismissed it and description is empty
  if (!aiSuggestionDismissed.value && (!estate.value.description || estate.value.description.trim().length === 0)) {
    // Wait 3 seconds of inactivity before showing the AI suggestion
    descriptionFocusTimeout = setTimeout(() => {
      showAISuggestionBar.value = true
    }, 3000)
  }
}

const handleDescriptionBlur = () => {
  // Clear timeout if user leaves the field
  if (descriptionFocusTimeout) {
    clearTimeout(descriptionFocusTimeout)
    descriptionFocusTimeout = null
  }

  // Sanitize description - remove contact info
  if (!estate.value?.description || estate.value.description.trim().length < 10) {
    return
  }

  const text = estate.value.description
  const removedItems: string[] = []
  let cleanedText = text

  // Find and remove all contact info
  for (const patterns of Object.values(contactPatterns)) {
    for (const pattern of patterns) {
      const matches = cleanedText.match(pattern)
      if (matches) {
        removedItems.push(...matches)
      }
      cleanedText = cleanedText.replace(pattern, '')
    }
  }

  // Clean up extra whitespace
  cleanedText = cleanedText
    .replace(/[ \t]+/g, ' ')
    .replace(/\n\s*\n\s*\n/g, '\n\n')
    .trim()

  if (removedItems.length > 0) {
    // Update description
    estate.value.description = cleanedText

    // Show warning toast
    const toast = useToast()
    const uniqueItems = [...new Set(removedItems)]
    const itemsList = uniqueItems.slice(0, 3).join(', ')
    const moreText = uniqueItems.length > 3 ? ` és még ${uniqueItems.length - 3} másik` : ''
    toast.warning(
      'Elérhetőségek eltávolítva',
      `Eltávolítottuk: ${itemsList}${moreText}. A hirdetésben nem szerepelhet közvetlen elérhetőség.`,
      8000
    )
  }
}

const handleDescriptionInput = () => {
  // Clear timeout if user starts typing
  if (descriptionFocusTimeout) {
    clearTimeout(descriptionFocusTimeout)
    descriptionFocusTimeout = null
  }
}

const dismissAISuggestion = () => {
  showAISuggestionBar.value = false
  aiSuggestionDismissed.value = true
}

// AI Usage Tracking
const _handleAIGenerated = (fieldType: 'title' | 'description') => {
  // Initialize ai_meta if it doesn't exist
  if (!estate.value.ai_meta) {
    estate.value.ai_meta = {
      is_description_ai_generated: false,
      is_title_ai_generated: false,
      ai_description_generated_at: null,
      ai_title_generated_at: null,
    }
  }

  // Set the appropriate flag based on field type
  if (fieldType === 'description') {
    estate.value.ai_meta.is_description_ai_generated = true
    estate.value.ai_meta.ai_description_generated_at = new Date().toISOString()
  } else if (fieldType === 'title') {
    estate.value.ai_meta.is_title_ai_generated = true
    estate.value.ai_meta.ai_title_generated_at = new Date().toISOString()
  }
}

const reopenAISuggestion = () => {
  aiSuggestionDismissed.value = false
  showAISuggestionBar.value = true
}

const startRecording = async () => {
  try {
    // First, play intro voice message
    isProcessingAudio.value = true
    processingStatus.value = 'AI üdvözlő üzenet...'

    const introText =
      'Szia! Segítek neked egy figyelemfelkeltő hirdetési szöveget létrehozni! Ehhez annyit kell tenned, hogy megosztas szóban pár gondolatot velem az ingatlanodról! Hol van, mi van a közelben, milyen állapotú, mit újítottak fel, és kinek ajánlanád?'

    try {
      // Generate TTS audio
      const ttsResponse = await $fetch('/api/tts/generate', {
        method: 'POST',
        body: { text: introText },
      })

      if (ttsResponse.success && ttsResponse.audio) {
        // Play the audio
        const audio = new Audio(`data:${ttsResponse.mimeType};base64,${ttsResponse.audio}`)

        // Wait for audio to finish
        await new Promise((resolve, reject) => {
          audio.onended = resolve
          audio.onerror = reject
          audio.play()
        })
      }
    } catch {
      // TTS playback failed silently
    }

    isProcessingAudio.value = false
    processingStatus.value = ''

    // Now start recording
    const stream = await navigator.mediaDevices.getUserMedia({ audio: true })

    mediaRecorder = new MediaRecorder(stream, {
      mimeType: 'audio/webm;codecs=opus',
    })

    audioChunks = []

    mediaRecorder.ondataavailable = (event) => {
      if (event.data.size > 0) {
        audioChunks.push(event.data)
      }
    }

    mediaRecorder.onstop = async () => {
      const audioBlob = new Blob(audioChunks, { type: 'audio/webm' })
      await processAudio(audioBlob)

      // Stop all tracks
      stream.getTracks().forEach((track) => track.stop())
    }

    mediaRecorder.start()
    isRecording.value = true
    recordingDuration.value = 0

    // Start timer
    recordingTimer = setInterval(() => {
      recordingDuration.value++
    }, 1000)

    successMessage.value = 'Felvétel elindult - mondja el az ingatlan tulajdonságait...'
    setTimeout(() => (successMessage.value = ''), 3000)
  } catch {
    isProcessingAudio.value = false
    processingStatus.value = ''
    saveError.value = 'Nem sikerült elindítani a felvételt. Ellenőrizze a mikrofon engedélyeket.'
    setTimeout(() => (saveError.value = ''), 5000)
  }
}

const stopRecording = () => {
  if (mediaRecorder && mediaRecorder.state !== 'inactive') {
    mediaRecorder.stop()
    isRecording.value = false

    if (recordingTimer) {
      clearInterval(recordingTimer)
      recordingTimer = null
    }

    successMessage.value = 'Felvétel leállítva - feldolgozás...'
  }
}

const processAudio = async (audioBlob: Blob) => {
  try {
    isProcessingAudio.value = true
    processingStatus.value = 'Beszéd felismerése...'

    // Step 1: Transcribe audio using Whisper
    const formData = new FormData()
    formData.append('audio', audioBlob, 'recording.webm')

    const transcribeResponse = await $fetch('/api/ai/transcribe-audio', {
      method: 'POST',
      body: formData,
    })

    if (!transcribeResponse.success || !transcribeResponse.text) {
      throw new Error('Nem sikerült felismerni a beszédet')
    }

    const transcription = transcribeResponse.text
    successMessage.value = 'Beszéd felismerve - leírás generálása...'

    // Step 2: Generate property description using ChatGPT
    processingStatus.value = 'Leírás generálása...'

    const categoryName = categories.value.find((c) => c.id === estate.value?.category_id)?.name || null

    // Collect all filled attributes for better context
    const filledAttributes: Record<string, AttributeValue> = {}
    if (categoryAttributes.value && categoryAttributes.value.length > 0) {
      categoryAttributes.value.forEach((attr: Attribute) => {
        const value = attributes[attr.id]
        if (value !== null && value !== undefined && value !== '') {
          filledAttributes[attr.name] = value
        }
      })
    }

    const descriptionResponse = await $fetch('/api/ai/generate-property-description', {
      method: 'POST',
      body: {
        transcription: transcription,
        propertyType: categoryName,
        propertyName: estate.value?.name || null,
        location: estate.value?.location?.name || null,
        price: estate.value?.price || null,
        attributes: filledAttributes,
      },
    })

    if (!descriptionResponse.success || !descriptionResponse.description) {
      throw new Error('Nem sikerült generálni a leírást')
    }

    // Step 3: Insert generated description into form
    estate.value.description = descriptionResponse.description

    // Track AI usage for description generation
    if (!estate.value.ai_meta) {
      estate.value.ai_meta = {
        is_description_ai_generated: false,
        is_title_ai_generated: false,
        ai_description_generated_at: null,
        ai_title_generated_at: null,
      }
    }
    estate.value.ai_meta.is_description_ai_generated = true
    estate.value.ai_meta.ai_description_generated_at = new Date().toISOString()

    // Reset processing state
    isProcessingAudio.value = false
    processingStatus.value = ''
    recordingDuration.value = 0

    // Close recording modal immediately
    showRecordingModal.value = false
    showAISuggestionBar.value = false

    // Show description completed modal
    setTimeout(() => {
      showDescriptionCompletedModal.value = true
    }, 400)
  } catch (error) {
    saveError.value = error instanceof Error ? error.message : 'Hiba történt a feldolgozás során'
    setTimeout(() => (saveError.value = ''), 5000)
    isProcessingAudio.value = false
    processingStatus.value = ''
    recordingDuration.value = 0
  }
}

// Load estate on mount
onMounted(async () => {
  await loadCategories()
  await fetchEstate()

  // Wait for next tick to ensure estate is populated
  await nextTick()

  // Load subcategories if category exists
  if (estate.value?.category_id) {
    loadingSubcategories.value = true
    try {
      subcategories.value = await getSubcategoriesByCategory(estate.value.category_id)
    } catch {
      // Failed to load subcategories
    } finally {
      loadingSubcategories.value = false
    }
  }
})
</script>

<style scoped>
@keyframes slide-up {
  from {
    transform: translateY(100%);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.animate-slide-up {
  animation: slide-up 0.3s ease-out;
}

/* Bounce in animation for modal */
@keyframes bounce-in {
  0% {
    transform: scale(0.8) translateY(20px);
    opacity: 0;
  }
  60% {
    transform: scale(1.05) translateY(-5px);
    opacity: 1;
  }
  100% {
    transform: scale(1) translateY(0);
    opacity: 1;
  }
}

.animate-bounce-in {
  animation: bounce-in 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

/* Fade scale transition for overlay */
.fade-scale-enter-active {
  transition: all 0.3s ease;
}

.fade-scale-leave-active {
  transition: all 0.25s ease;
}

.fade-scale-enter-from {
  opacity: 0;
}

.fade-scale-leave-to {
  opacity: 0;
}

.fade-scale-enter-from .animate-bounce-in {
  transform: scale(0.8);
  opacity: 0;
}

.fade-scale-leave-to .animate-bounce-in {
  transform: scale(0.9);
  opacity: 0;
}

/* Safe area padding for mobile (notch support) */
@supports (padding-bottom: env(safe-area-inset-bottom)) {
  .pb-safe {
    padding-bottom: max(1rem, env(safe-area-inset-bottom));
  }

  .safe-bottom {
    padding-bottom: env(safe-area-inset-bottom);
  }
}
</style>
