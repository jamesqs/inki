<template>
  <div>
    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-16">
      <svg
        class="animate-spin h-12 w-12 text-blue-600"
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

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Profile Picture Section -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-3xl border-2 border-gray-100 p-6 sticky top-4">
          <h2 class="text-xl font-bold text-gray-900 mb-6">Profilkép</h2>

          <!-- Current Profile Picture -->
          <div class="flex flex-col items-center">
            <div class="relative mb-6">
              <div
                v-if="profileData.profile_picture"
                class="w-40 h-40 rounded-full overflow-hidden border-4 border-blue-500 shadow-lg"
              >
                <img
                  :src="profileData.profile_picture.url"
                  :alt="profileData.name"
                  class="w-full h-full object-cover"
                />
              </div>
              <div
                v-else
                class="w-40 h-40 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg border-4 border-blue-500"
              >
                <span class="text-6xl font-bold text-white">
                  {{ userInitials }}
                </span>
              </div>

              <!-- Camera Icon Button -->
              <label
                for="profile-picture-input"
                class="absolute bottom-2 right-2 w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-700 transition-all hover:scale-110 shadow-lg border-4 border-white"
              >
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                </svg>
              </label>
              <input
                id="profile-picture-input"
                type="file"
                accept="image/jpeg,image/png,image/jpg,image/webp"
                class="hidden"
                :disabled="uploadingPicture"
                @change="handleFileChange"
              />
            </div>

            <!-- Upload Progress -->
            <div v-if="uploadingPicture" class="w-full mb-4">
              <div class="bg-blue-100 rounded-full h-2 overflow-hidden">
                <div class="bg-blue-600 h-full animate-pulse" style="width: 70%" />
              </div>
              <p class="text-sm text-blue-600 text-center mt-2 font-medium">Feltöltés...</p>
            </div>

            <!-- Success/Error Messages -->
            <div v-if="pictureSuccessMessage" class="w-full bg-green-50 border-2 border-green-200 rounded-xl p-3 mb-4">
              <p class="text-sm text-green-700 text-center font-medium">{{ pictureSuccessMessage }}</p>
            </div>
            <div v-if="pictureError" class="w-full bg-red-50 border-2 border-red-200 rounded-xl p-3 mb-4">
              <p class="text-sm text-red-700 text-center">{{ pictureError }}</p>
            </div>

            <!-- Delete Button -->
            <button
              v-if="profileData.profile_picture && !uploadingPicture"
              class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-2"
              @click="deleteProfilePicture"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
              Profilkép törlése
            </button>

            <p class="text-xs text-gray-500 text-center mt-4">JPG, PNG vagy WebP. Max 10MB.</p>
          </div>
        </div>
      </div>

      <!-- Profile Information Section -->
      <div class="lg:col-span-2">
        <form class="space-y-6" @submit.prevent="updateProfile">
          <!-- Personal Information -->
          <div class="bg-white rounded-3xl border-2 border-gray-100 p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Személyes adatok</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <InkiInput v-model="formData.first_name" label="Keresztnév" placeholder="János" />

              <InkiInput v-model="formData.last_name" label="Vezetéknév" placeholder="Szabó" />

              <div class="md:col-span-2">
                <InkiInput
                  v-model="formData.email"
                  type="email"
                  label="Email cím"
                  placeholder="janos@example.com"
                  required
                  disabled
                />
                <p class="text-xs text-gray-500 mt-1">Az email cím nem módosítható</p>
              </div>

              <div class="md:col-span-2">
                <InkiInput v-model="formData.phone" type="tel" label="Telefonszám" placeholder="+36 30 123 4567" />
              </div>
            </div>

            <!-- Phone Visibility Toggle -->
            <div class="mt-6 pt-6 border-t-2 border-gray-100">
              <label class="flex items-start gap-4 cursor-pointer group">
                <div class="relative">
                  <input
                    v-model="formData.show_phone"
                    type="checkbox"
                    class="sr-only peer"
                    @change="handleShowPhoneChange"
                  />
                  <div class="w-14 h-7 bg-gray-200 rounded-full peer-checked:bg-blue-600 transition-colors" />
                  <div
                    class="absolute left-1 top-1 w-5 h-5 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-7"
                  />
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-gray-900 mb-1">Telefonszám megjelenítése az ingatlanhirdetésekben</div>
                  <p class="text-sm text-gray-600">
                    Ha bekapcsolod, a telefonszámod megjelenik az ingatlanjaid mellett. Ha kikapcsolod, csak üzenetben
                    tudnak kapcsolatba lépni veled.
                  </p>
                </div>
              </label>
              <!-- Warning if no phone number -->
              <div
                v-if="showPhoneWarning"
                class="mt-3 bg-amber-50 border-2 border-amber-200 rounded-xl p-3 flex items-start gap-2"
              >
                <svg
                  class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                  />
                </svg>
                <p class="text-sm text-amber-700">
                  Nincs megadva telefonszám. Add meg a telefonszámod, hogy megjelenhessen a hirdetéseidnél.
                </p>
              </div>
            </div>
          </div>

          <!-- Success/Error Messages -->
          <div
            v-if="updateSuccess"
            class="bg-green-50 border-2 border-green-200 rounded-xl p-4 flex items-center gap-3"
          >
            <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <p class="text-sm text-green-700 font-medium">Profil sikeresen frissítve!</p>
          </div>

          <div v-if="updateError" class="bg-red-50 border-2 border-red-200 rounded-xl p-4 flex items-center gap-3">
            <svg class="w-6 h-6 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <p class="text-sm text-red-700">{{ updateError }}</p>
          </div>

          <!-- Action Buttons -->
          <div class="flex justify-end gap-4">
            <button
              type="button"
              class="px-6 py-3 border-2 border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-medium"
              @click="resetForm"
            >
              Mégse
            </button>
            <button
              type="submit"
              :disabled="updating"
              class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all hover:scale-105 shadow-md font-bold flex items-center gap-2"
            >
              <svg
                v-if="updating"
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
              <span>{{ updating ? 'Mentés...' : 'Változások mentése' }}</span>
            </button>
          </div>
        </form>

        <!-- Newsletter Preferences Section -->
        <div class="bg-white rounded-3xl border-2 border-gray-100 p-8 mt-6">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                />
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-bold text-gray-900">Hírlevél beállítások</h2>
              <p class="text-sm text-gray-500">Válaszd ki, milyen értesítéseket szeretnél kapni</p>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="loadingNewsletter" class="flex justify-center py-8">
            <svg
              class="animate-spin h-8 w-8 text-blue-600"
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

          <div v-else class="space-y-4">
            <!-- Weekly Digest -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-blue-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.weekly_digest"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-blue-600 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Heti összefoglaló</div>
                <p class="text-sm text-gray-500">Heti válogatás a legjobb ingatlanokból és piaci trendekből</p>
              </div>
            </label>

            <!-- New Listings -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-blue-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.new_listings"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-blue-600 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Új hirdetések</div>
                <p class="text-sm text-gray-500">Értesítés új ingatlanokról a preferenciáid alapján</p>
              </div>
            </label>

            <!-- Featured Properties -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-blue-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.featured_properties"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-blue-600 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Kiemelt ingatlanok</div>
                <p class="text-sm text-gray-500">Értesítés különleges, kiemelt ajánlatokról</p>
              </div>
            </label>

            <!-- Price Alerts -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-blue-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.price_alerts"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-blue-600 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Árváltozás értesítések</div>
                <p class="text-sm text-gray-500">Értesítés kedvelt ingatlanok árcsökkenéséről</p>
              </div>
            </label>

            <!-- Marketing Emails -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-blue-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.marketing_emails"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-blue-600 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Marketing hírlevelek</div>
                <p class="text-sm text-gray-500">Promóciók, tippek és ingatlanpiaci hírek</p>
              </div>
            </label>

            <!-- Success/Error Messages -->
            <div
              v-if="newsletterSuccess"
              class="bg-green-50 border-2 border-green-200 rounded-xl p-4 flex items-center gap-3 mt-4"
            >
              <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <p class="text-sm text-green-700 font-medium">Hírlevél beállítások mentve!</p>
            </div>

            <div
              v-if="newsletterError"
              class="bg-red-50 border-2 border-red-200 rounded-xl p-4 flex items-center gap-3 mt-4"
            >
              <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <p class="text-sm text-red-700">{{ newsletterError }}</p>
            </div>

            <!-- Updating indicator -->
            <div v-if="updatingNewsletter" class="flex items-center gap-2 text-sm text-blue-600">
              <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
              Mentés...
            </div>
          </div>
        </div>

        <!-- Seller Notifications Section -->
        <div class="bg-white rounded-3xl border-2 border-gray-100 p-8 mt-6">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
              <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                />
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-bold text-gray-900">Hirdetés értesítések</h2>
              <p class="text-sm text-gray-500">Értesítések a saját hirdetéseid teljesítményéről</p>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="loadingNewsletter" class="flex justify-center py-8">
            <svg
              class="animate-spin h-8 w-8 text-amber-600"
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

          <div v-else class="space-y-4">
            <!-- Seller Statistics -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-amber-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.seller_statistics"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-amber-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Statisztikák</div>
                <p class="text-sm text-gray-500">Heti összesítő a hirdetéseid megtekintéseiről</p>
              </div>
            </label>

            <!-- Seller Listing Alerts -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-amber-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.seller_listing_alerts"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-amber-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Hirdetés figyelő</div>
                <p class="text-sm text-gray-500">Értesítés kiugró érdeklődésről a hirdetéseid iránt</p>
              </div>
            </label>

            <!-- Seller Price Suggestions -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-amber-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.seller_price_suggestions"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-amber-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Intelligens árfigyelő</div>
                <p class="text-sm text-gray-500">Piaci összehasonlítások és árjavaslatok</p>
              </div>
            </label>

            <!-- Seller Reminders -->
            <label
              class="flex items-start gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-amber-200 transition-colors cursor-pointer group"
            >
              <div class="relative mt-0.5">
                <input
                  v-model="newsletterPreferences.seller_reminders"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateNewsletterPreferences"
                />
                <div class="w-12 h-6 bg-gray-200 rounded-full peer-checked:bg-amber-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"
                />
              </div>
              <div class="flex-1">
                <div class="font-semibold text-gray-900 mb-0.5">Emlékeztetők</div>
                <p class="text-sm text-gray-500">Hirdetés frissítés emlékeztetők és aktivitás értesítések</p>
              </div>
            </label>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'dashboard',
  middleware: 'auth',
})

const { user: _user, refreshUser } = useAuth()

// State
const loading = ref(true)
interface ProfileData {
  first_name?: string
  last_name?: string
  email?: string
  phone?: string
  show_phone?: boolean
  profile_picture?: { url: string }
}

const profileData = ref<ProfileData>({})
const formData = ref({
  first_name: '',
  last_name: '',
  email: '',
  phone: '',
  show_phone: true,
})

// Profile update state
const updating = ref(false)
const updateSuccess = ref(false)
const updateError = ref('')

// Profile picture state
const uploadingPicture = ref(false)
const pictureSuccessMessage = ref('')
const pictureError = ref('')

// Newsletter preferences state
const newsletterPreferences = ref({
  weekly_digest: true,
  featured_properties: true,
  price_alerts: true,
  new_listings: true,
  marketing_emails: false,
  // Seller-specific notifications
  seller_statistics: true,
  seller_listing_alerts: true,
  seller_price_suggestions: true,
  seller_reminders: true,
})
const loadingNewsletter = ref(false)
const updatingNewsletter = ref(false)
const newsletterSuccess = ref(false)
const newsletterError = ref('')

// Computed
const userInitials = computed(() => {
  if (!profileData.value.first_name || !profileData.value.last_name) {
    return profileData.value.name?.substring(0, 2).toUpperCase() || '??'
  }
  return `${profileData.value.first_name[0]}${profileData.value.last_name[0]}`.toUpperCase()
})

// Show warning if show_phone is enabled but no phone number
const showPhoneWarning = computed(() => {
  return formData.value.show_phone && !formData.value.phone?.trim()
})

// Handle show_phone toggle change
const handleShowPhoneChange = () => {
  // If turning on and no phone, show warning (computed handles this)
  // No need to prevent the toggle, just show the warning
}

// Fetch profile data
const fetchProfile = async () => {
  loading.value = true
  try {
    const response = await $fetch('/api/user/profile')
    profileData.value = response
    formData.value = {
      first_name: response.first_name || '',
      last_name: response.last_name || '',
      email: response.email || '',
      phone: response.phone || '',
      show_phone: response.show_phone !== undefined ? response.show_phone : true,
    }
  } catch {
    // Failed to fetch profile
  } finally {
    loading.value = false
  }
}

// Update profile
const updateProfile = async () => {
  updating.value = true
  updateError.value = ''
  updateSuccess.value = false

  // Validate: if show_phone is enabled, phone must be provided
  if (formData.value.show_phone && !formData.value.phone?.trim()) {
    updateError.value = 'Add meg a telefonszámod, ha szeretnéd megjeleníteni a hirdetéseidnél.'
    updating.value = false
    return
  }

  try {
    const response = await $fetch('/api/user/profile', {
      method: 'PUT',
      body: {
        first_name: formData.value.first_name,
        last_name: formData.value.last_name,
        phone: formData.value.phone,
        show_phone: formData.value.show_phone,
      },
    })

    if (response.success && response.user) {
      updateSuccess.value = true
      profileData.value = response.user

      // Refresh user data in auth composable
      await refreshUser()

      setTimeout(() => {
        updateSuccess.value = false
      }, 3000)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    updateError.value = fetchError.data?.message || 'Nem sikerült frissíteni a profilt'
  } finally {
    updating.value = false
  }
}

// Reset form
const resetForm = () => {
  formData.value = {
    first_name: profileData.value.first_name || '',
    last_name: profileData.value.last_name || '',
    email: profileData.value.email || '',
    phone: profileData.value.phone || '',
    show_phone: profileData.value.show_phone !== undefined ? profileData.value.show_phone : true,
  }
  updateError.value = ''
  updateSuccess.value = false
}

// Handle file change for profile picture
const handleFileChange = async (event: Event) => {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]

  if (!file) return

  // Validate file size (10MB max)
  if (file.size > 10 * 1024 * 1024) {
    pictureError.value = 'A fájl mérete nem lehet nagyobb 10MB-nál'
    return
  }

  // Validate file type
  const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp']
  if (!allowedTypes.includes(file.type)) {
    pictureError.value = 'Csak JPEG, PNG, JPG és WebP képek engedélyezettek'
    return
  }

  uploadingPicture.value = true
  pictureError.value = ''
  pictureSuccessMessage.value = ''

  try {
    const formData = new FormData()
    formData.append('photo', file)

    const response = await $fetch('/api/user/profile-picture', {
      method: 'POST',
      body: formData,
    })

    if (response.success && response.user) {
      profileData.value = response.user
      pictureSuccessMessage.value = 'Profilkép sikeresen feltöltve!'

      // Refresh user data in auth composable
      await refreshUser()

      setTimeout(() => {
        pictureSuccessMessage.value = ''
      }, 3000)
    }
  } catch (err: unknown) {
    const fetchErr = err as { data?: { message?: string } }
    pictureError.value = fetchErr.data?.message || 'Nem sikerült feltölteni a profilképet'
  } finally {
    uploadingPicture.value = false
    // Reset file input
    target.value = ''
  }
}

// Delete profile picture
const deleteProfilePicture = async () => {
  if (!confirm('Biztosan törölni szeretnéd a profilképed?')) return

  uploadingPicture.value = true
  pictureError.value = ''
  pictureSuccessMessage.value = ''

  try {
    const response = await $fetch('/api/user/profile-picture', {
      method: 'DELETE',
    })

    if (response.success) {
      profileData.value.profile_picture = null
      pictureSuccessMessage.value = 'Profilkép sikeresen törölve!'

      // Refresh user data in auth composable
      await refreshUser()

      setTimeout(() => {
        pictureSuccessMessage.value = ''
      }, 3000)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    pictureError.value = fetchError.data?.message || 'Nem sikerült törölni a profilképet'
  } finally {
    uploadingPicture.value = false
  }
}

// Fetch newsletter preferences
const fetchNewsletterPreferences = async () => {
  loadingNewsletter.value = true
  try {
    const response = await $fetch('/api/newsletter-preferences')
    if (response.success && response.data) {
      newsletterPreferences.value = {
        weekly_digest: response.data.weekly_digest ?? true,
        featured_properties: response.data.featured_properties ?? true,
        price_alerts: response.data.price_alerts ?? true,
        new_listings: response.data.new_listings ?? true,
        marketing_emails: response.data.marketing_emails ?? false,
        // Seller-specific notifications
        seller_statistics: response.data.seller_statistics ?? true,
        seller_listing_alerts: response.data.seller_listing_alerts ?? true,
        seller_price_suggestions: response.data.seller_price_suggestions ?? true,
        seller_reminders: response.data.seller_reminders ?? true,
      }
    }
  } catch {
    // Failed to fetch newsletter preferences
  } finally {
    loadingNewsletter.value = false
  }
}

// Update newsletter preferences
const updateNewsletterPreferences = async () => {
  updatingNewsletter.value = true
  newsletterError.value = ''
  newsletterSuccess.value = false

  try {
    const response = await $fetch('/api/newsletter-preferences', {
      method: 'PUT',
      body: newsletterPreferences.value,
    })

    if (response.success) {
      newsletterSuccess.value = true
      setTimeout(() => {
        newsletterSuccess.value = false
      }, 3000)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    newsletterError.value = fetchError.data?.message || 'Nem sikerült frissíteni a hírlevél beállításokat'
  } finally {
    updatingNewsletter.value = false
  }
}

// Load profile on mount
onMounted(() => {
  fetchProfile()
  fetchNewsletterPreferences()
})
</script>
