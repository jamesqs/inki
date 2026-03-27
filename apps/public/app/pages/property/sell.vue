<template>
  <!-- Path Selector Modal -->
  <PropertyPathSelectorModal
    :is-open="showPathModal"
    :category-options="propertyTypeOptions"
    @close="handlePathModalClose"
    @select-self="handleSelectSelf"
  />

  <!-- Progress Indicator -->
  <div
    class="z-40 lg:mb-8 bg-black/40 backdrop-blur-sm rounded-2xl p-6 border border-white/20 sticky md:hidden top-3 mx-0 mb-4"
  >
    <div class="flex items-center justify-between mb-3">
      <span class="text-sm font-semibold text-white">Hirdetés állapota</span>
      <span class="text-sm font-bold text-white">{{ completionPercentage }}%</span>
    </div>
    <div class="h-2 bg-white/20 rounded-full overflow-hidden">
      <div
        class="h-full bg-gradient-to-r from-green-400 to-emerald-500 rounded-full transition-all duration-500 ease-out"
        :style="{ width: completionPercentage + '%' }"
      />
    </div>
    <p class="text-xs text-blue-100 mt-2">{{ completionMessage }}</p>
  </div>

  <div class="w-full grid lg:grid-cols-2 gap-x-8">
    <div class="mb-6 lg:mb-0 order-last md:order-first">
      <!-- Hero Section - Redesigned with Dynamic Content -->
      <section class="sticky top-6 overflow-hidden rounded-3xl bg-black shadow-2xl min-h-[500px]">
        <!-- Dynamic Background Image -->
        <img
          :src="sectionContent[activeSection].image"
          class="h-full w-full object-cover absolute opacity-50 transition-all duration-700 ease-out"
        />
        <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]" />
        <div class="relative px-4 lg:px-8 py-4 lg:py-12 overflow-hidden">
          <!-- Animated Badge -->
          <div
            class="mb-6 inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-sm px-4 py-2 border border-white/20 transition-all duration-300"
          >
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75" />
              <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500" />
            </span>
            <span class="text-sm font-medium text-white">{{ sectionContent[activeSection].badge }}</span>
          </div>

          <!-- Dynamic Title -->
          <h1 class="text-2xl lg:text-5xl font-black text-white mb-4 leading-tight transition-all duration-300">
            {{ sectionContent[activeSection].title }}<br />
            <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">{{
              sectionContent[activeSection].highlight
            }}</span
            ><br />
            {{ sectionContent[activeSection].subtitle }}
          </h1>

          <!-- Dynamic Description -->
          <p class="text-lg text-blue-100 mb-8 leading-relaxed transition-all duration-300">
            {{ sectionContent[activeSection].description }}
          </p>

          <!-- Dynamic Tips Cards -->
          <div class="space-y-3 hidden lg:block">
            <div
              v-for="(tip, index) in sectionContent[activeSection].tips"
              :key="`${activeSection}-${index}`"
              class="group bg-white/10 backdrop-blur-sm hover:bg-white/15 transition-all duration-300 border border-white/20 rounded-xl p-4 flex items-center gap-4"
            >
              <div
                :class="`w-10 h-10 bg-gradient-to-br ${tip.color} rounded-full flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform`"
              >
                <!-- Dynamic Icons -->
                <svg
                  v-if="tip.icon === 'bolt'"
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13 10V3L4 14h7v7l9-11h-7z"
                  />
                </svg>
                <svg
                  v-else-if="tip.icon === 'eye'"
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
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
                <svg
                  v-else-if="tip.icon === 'currency'"
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
                <svg
                  v-else-if="tip.icon === 'home'"
                  class="w-5 h-5 text-white"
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
                <svg
                  v-else-if="tip.icon === 'key'"
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
                  />
                </svg>
                <svg
                  v-else-if="tip.icon === 'info'"
                  class="w-5 h-5 text-white"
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
                <svg
                  v-else-if="tip.icon === 'building'"
                  class="w-5 h-5 text-white"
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
                <svg
                  v-else-if="tip.icon === 'location'"
                  class="w-5 h-5 text-white"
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
                <svg
                  v-else-if="tip.icon === 'map'"
                  class="w-5 h-5 text-white"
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
                <svg
                  v-else-if="tip.icon === 'shield'"
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                  />
                </svg>
                <svg
                  v-else-if="tip.icon === 'chart'"
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                  />
                </svg>
                <svg
                  v-else-if="tip.icon === 'tag'"
                  class="w-5 h-5 text-white"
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
                <svg
                  v-else-if="tip.icon === 'sparkle'"
                  class="w-5 h-5 text-white"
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
                <svg
                  v-else-if="tip.icon === 'edit'"
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
              </div>
              <div>
                <h3 class="font-bold text-white text-sm">{{ tip.title }}</h3>
                <p class="text-xs text-blue-100">{{ tip.desc }}</p>
              </div>
            </div>
          </div>

          <!-- Desktop Progress Indicator -->
          <div class="mt-6 bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hidden lg:block">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm font-semibold text-white">Hirdetés állapota</span>
              <span class="text-sm font-bold text-white">{{ completionPercentage }}%</span>
            </div>
            <div class="h-2 bg-white/20 rounded-full overflow-hidden">
              <div
                class="h-full bg-gradient-to-r from-green-400 to-emerald-500 rounded-full transition-all duration-500 ease-out"
                :style="{ width: completionPercentage + '%' }"
              />
            </div>
            <p class="text-xs text-blue-100 mt-2">{{ completionMessage }}</p>

            <!-- Submit button at 100% -->
            <button
              v-if="completionPercentage === 100"
              :disabled="!isFormValid || publishing"
              class="w-full mt-4 px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl hover:from-green-600 hover:to-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all hover:scale-105 shadow-lg font-bold text-lg flex items-center gap-3 justify-center relative overflow-hidden group"
              @click="publishListing"
            >
              <div
                class="absolute inset-0 bg-white/20 transform translate-y-full group-hover:translate-y-0 transition-transform duration-300"
              />
              <svg
                v-if="publishing"
                class="animate-spin h-6 w-6 relative z-10"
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
              <span v-if="publishing" class="relative z-10">Létrehozás...</span>
              <span v-else class="relative z-10">Hirdetés létrehozása</span>
              <svg
                v-if="!publishing"
                class="w-6 h-6 relative z-10"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </button>
          </div>

          <!-- Decorative Elements -->
          <div class="absolute top-0 right-0 w-64 h-64 bg-blue-400/30 rounded-full blur-3xl -z-10" />
          <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-400/30 rounded-full blur-3xl -z-10" />
        </div>
      </section>
    </div>
    <div>
      <!-- Contact Information Section - Display logged in user info -->
      <section
        class="group bg-white hover:shadow-lg transition-all duration-300 border-2 border-gray-100 hover:border-blue-200 rounded-3xl p-4 lg:p-8 mb-6"
      >
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center space-x-4">
            <div class="relative">
              <div
                class="bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"
              >
                <span class="text-white font-bold text-sm">1</span>
              </div>
              <div
                class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white flex items-center justify-center"
              >
                <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Kapcsolattartó</h2>
          </div>
          <InkiBadge variant="success" label="Kész" />
        </div>

        <div class="bg-gray-50 border-2 border-gray-200 rounded-2xl p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <p class="text-sm text-gray-600 mb-1">Név</p>
              <p class="font-medium text-gray-900">{{ userDisplayName }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600 mb-1">E-mail</p>
              <p class="font-medium text-gray-900">{{ user?.email || 'Nincs bejelentkezve' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-600 mb-1">Telefonszám</p>
              <p class="font-medium text-gray-900">{{ user?.phone || 'Nincs megadva' }}</p>
            </div>
          </div>

          <p class="text-xs text-gray-500 mt-4">
            Ez a személy lesz a hirdetés kapcsolattartója. A profil adatok szerkesztéséhez látogasson el a
            beállításokhoz.
          </p>
        </div>
      </section>

      <!-- Property Type Selection -->
      <section
        class="group bg-white hover:shadow-lg transition-all duration-300 border-2 rounded-3xl p-4 lg:p-8 mb-6"
        :class="
          sellForm.listingType && sellForm.type && sellForm.subcategory
            ? 'border-green-200 bg-green-50/30'
            : 'border-gray-100 hover:border-blue-200'
        "
        @focusin="setActiveSection('listingType')"
        @mouseenter="setActiveSection('listingType')"
      >
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center space-x-4">
            <div class="relative">
              <div
                class="h-10 w-10 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"
                :class="
                  sellForm.listingType && sellForm.type && sellForm.subcategory
                    ? 'bg-gradient-to-br from-green-500 to-emerald-600'
                    : 'bg-primary'
                "
              >
                <span class="text-white font-bold text-sm">2</span>
              </div>
              <div
                v-if="sellForm.listingType && sellForm.type && sellForm.subcategory"
                class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white flex items-center justify-center"
              >
                <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Értékesítés módja</h2>
          </div>
          <InkiBadge
            v-if="sellForm.listingType && sellForm.type && sellForm.subcategory"
            variant="success"
            label="Kész"
          />
        </div>

        <div class="space-y-6 mt-6">
          <!-- New Building Toggle -->
          <div>
            <label class="flex items-center justify-between cursor-pointer group">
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
                <input v-model="sellForm.isNewBuilding" type="checkbox" class="sr-only peer" />
                <div
                  class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-amber-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-amber-400 peer-checked:to-orange-500"
                />
              </div>
            </label>
          </div>

          <!-- Sell / Rent Selection -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Eladó vagy kiadó az ingatlan?
              <span class="text-red-500">*</span>
            </label>
            <InkiButtonSwitch
              v-model="sellForm.listingType"
              :options="[
                { label: 'Eladó', value: 'sale' },
                { label: 'Kiadó', value: 'rent' },
              ]"
            />
          </div>

          <!-- Category Selection - Only show when listing type is selected -->
          <div v-if="sellForm.listingType">
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Kategória
              <span class="text-red-500">*</span>
            </label>
            <div v-if="categoriesPending" class="flex justify-center py-4">
              <svg
                class="animate-spin h-6 w-6 text-gray-400"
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
            <InkiSelect v-else v-model="sellForm.type" :options="propertyTypeOptions" :max-visible-items="4" />
          </div>

          <!-- Subcategory Selection - Only show when category is selected -->
          <div v-if="sellForm.type">
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Alkategória
              <span class="text-red-500">*</span>
            </label>
            <div v-if="subcategoriesPending" class="flex justify-center py-4">
              <svg
                class="animate-spin h-6 w-6 text-gray-400"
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
            <InkiSelect
              v-else-if="subcategoriesForCategory.length > 0"
              v-model="sellForm.subcategory"
              :options="subcategoriesForCategory.map((sub) => ({ label: sub.name, value: sub.id }))"
              :max-visible-items="4"
              placeholder="Válassz alkategóriát..."
            />
            <div v-else class="text-sm text-gray-500 py-2">Nincs elérhető alkategória ehhez a kategóriához</div>
          </div>
        </div>
      </section>

      <!-- Address Section -->
      <section
        class="group bg-white hover:shadow-lg transition-all duration-300 border-2 rounded-3xl p-4 lg:p-8 mb-6"
        :class="isAddressComplete ? 'border-green-200 bg-green-50/30' : 'border-gray-100 hover:border-blue-200'"
        @focusin="sellForm.listingType && sellForm.type && sellForm.subcategory && setActiveSection('address')"
        @mouseenter="sellForm.listingType && sellForm.type && sellForm.subcategory && setActiveSection('address')"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <div class="relative">
              <div
                class="h-10 w-10 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"
                :class="isAddressComplete ? 'bg-gradient-to-br from-green-500 to-emerald-600' : 'bg-primary'"
              >
                <span class="text-white font-bold text-sm">3</span>
              </div>
              <div
                v-if="isAddressComplete"
                class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white flex items-center justify-center"
              >
                <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Cím</h2>
          </div>
          <InkiBadge v-if="isAddressComplete" variant="success" label="Kész" />
        </div>

        <!-- Geolocation Button - Show only when listing type, category, and subcategory are selected -->
        <div v-if="sellForm.listingType && sellForm.type && sellForm.subcategory" class="mt-4">
          <button
            :disabled="geolocating"
            class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-xl hover:from-blue-600 hover:to-indigo-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all font-medium text-sm flex items-center justify-center gap-2"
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
            <svg v-else class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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

        <!-- Show content only when listing type, category, and subcategory are selected -->
        <div v-if="sellForm.listingType && sellForm.type && sellForm.subcategory" class="space-y-6 mt-6">
          <!--Zip code -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Irányítószám
              <span class="text-red-500">*</span>
            </label>
            <InkiInput
              v-model="sellForm.address.zip"
              placeholder="pl. 7635"
              :prefix-icon="MapPinIcon"
              @input="handleZipCodeChange"
              @blur="updateMapLocation"
            />
            <p v-if="zipCodeLoading" class="mt-2 text-xs text-gray-500 flex items-center gap-2">
              <svg class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
              Település keresése...
            </p>
          </div>

          <!-- Location/Settlement -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Település
              <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <InkiInput
                v-model="locationSearchQuery"
                placeholder="Kezdje el gépelni a település nevét..."
                :prefix-icon="MapPinIcon"
                :disabled="zipCodeLoading"
                @input="handleAddressLocationSearch"
                @focus="showLocationDropdown = true"
                @blur="handleLocationBlurAndUpdateMap"
              />

              <!-- Location Dropdown -->
              <div
                v-if="showLocationDropdown && locationSearchResults.length > 0"
                class="absolute z-50 mt-2 w-full bg-white border border-gray-200 rounded-2xl shadow-lg max-h-60 overflow-auto"
                @mousedown.prevent
              >
                <div
                  v-for="location in locationSearchResults"
                  :key="location.id"
                  class="px-4 py-3 text-sm cursor-pointer transition-colors hover:bg-gray-50"
                  @click="selectAddressLocation(location)"
                >
                  {{ location.label }}
                </div>
              </div>
            </div>

            <p class="mt-2 text-xs text-gray-500">Automatikusan kitöltődik az irányítószám alapján</p>
          </div>

          <!-- Street Address (Autocomplete) -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Utca, közterület neve
              <span class="text-red-500">*</span>
            </label>
            <InkiInput
              v-model="sellForm.address.street"
              placeholder="pl. Andrássy út"
              :prefix-icon="MapPinIcon"
              @blur="updateMapLocation"
            />
          </div>

          <!-- Grid for House Number and Plot Number -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- House Number (Private - not shown in listing) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-3"> Házszám </label>
              <InkiInput v-model="sellForm.address.houseNumber" placeholder="pl. 42" @blur="updateMapLocation" />
            </div>

            <!-- Plot Number (Optional) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-3">
                Helyrajzi szám
                <span class="text-gray-400 text-xs ml-1">(opcionális)</span>
              </label>
              <InkiInput v-model="sellForm.address.plotNumber" placeholder="pl. 1234/5" />
            </div>
          </div>

          <!-- Map Display Options -->
          <div v-if="sellForm.address.location" class="mt-6 space-y-4">
            <label class="block text-sm font-medium text-gray-700">Térkép beállítások</label>

            <div class="space-y-3">
              <!-- Hidden option -->
              <label class="flex items-start space-x-3 cursor-pointer group">
                <input
                  v-model="sellForm.address.displayMode"
                  type="radio"
                  value="hidden"
                  class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300"
                />
                <div class="flex-1">
                  <span class="text-sm font-medium text-gray-900 group-hover:text-gray-700">
                    Ne jelenjen meg a térképen
                  </span>
                  <p class="text-xs text-gray-500 mt-0.5">
                    Térkép egyáltalán nem jelenik meg a hirdetésben (maximális adatvédelem)
                  </p>
                </div>
              </label>

              <!-- Street only option -->
              <label class="flex items-start space-x-3 cursor-pointer group">
                <input
                  v-model="sellForm.address.displayMode"
                  type="radio"
                  value="street"
                  class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300"
                />
                <div class="flex-1">
                  <span class="text-sm font-medium text-gray-900 group-hover:text-gray-700">
                    Csak az utca jelölése a térképen
                  </span>
                  <p class="text-xs text-gray-500 mt-0.5">
                    Csak az utcát emeljük ki, a pontos házszám nélkül (jobb adatvédelem)
                  </p>
                </div>
              </label>

              <!-- Exact address option -->
              <label class="flex items-start space-x-3 cursor-pointer group">
                <input
                  v-model="sellForm.address.displayMode"
                  type="radio"
                  value="exact"
                  class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300"
                />
                <div class="flex-1">
                  <span class="text-sm font-medium text-gray-900 group-hover:text-gray-700">
                    Pontos cím mutatása a térképen
                  </span>
                  <p class="text-xs text-gray-500 mt-0.5">A pontos címet egy mozgatható jelölővel mutatjuk</p>
                </div>
              </label>
            </div>
          </div>

          <!-- Map Preview (only show if not hidden) -->
          <div
            v-if="
              sellForm.address.location && sellForm.address.displayMode && sellForm.address.displayMode !== 'hidden'
            "
            class="mt-4"
          >
            <ClientOnly>
              <AddressMapPreview
                ref="addressMapRef"
                :location-name="sellForm.address.location?.label"
                :address="sellForm.address.street"
                :zip="sellForm.address.zip"
                :house-number="sellForm.address.houseNumber"
                :display-mode="sellForm.address.displayMode"
                :initial-coordinates="sellForm.address.coordinates"
                @update:coordinates="handleCoordinatesUpdate"
              />
            </ClientOnly>
          </div>
        </div>
      </section>

      <!-- Price Section -->
      <section
        class="group bg-white hover:shadow-lg transition-all duration-300 border-2 rounded-3xl p-4 lg:p-8 mb-6"
        :class="sellForm.price.amount ? 'border-green-200 bg-green-50/30' : 'border-gray-100 hover:border-blue-200'"
        @focusin="isAddressComplete && setActiveSection('price')"
        @mouseenter="isAddressComplete && setActiveSection('price')"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <div class="relative">
              <div
                class="h-10 w-10 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"
                :class="sellForm.price.amount ? 'bg-gradient-to-br from-green-500 to-emerald-600' : 'bg-primary'"
              >
                <span class="text-white font-bold text-sm">4</span>
              </div>
              <div
                v-if="sellForm.price.amount"
                class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white flex items-center justify-center"
              >
                <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Ár meghatározása</h2>
          </div>
          <InkiBadge v-if="sellForm.price.amount" variant="success" label="Kész" />
        </div>

        <!-- Show content only when all previous required fields are filled -->
        <div
          v-if="sellForm.listingType && sellForm.type && sellForm.subcategory && sellForm.address.location"
          class="space-y-6 mt-6"
        >
          <!-- Price Type Selection -->
          <!--
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Ár típusa
              <span class="text-red-500">*</span>
            </label>
            <InkiButtonSwitch
                v-model="sellForm.price.type"
                :options="[
              { label: 'Fix ár', value: 'fixed' },
              { label: 'Árverés', value: 'auction' }
            ]"
            />
          </div>-->

          <!-- Currency Selection -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              Pénznem
              <span class="text-red-500">*</span>
            </label>
            <InkiButtonSwitch
              v-model="sellForm.price.currency"
              :options="[
                { label: 'Forint (Ft)', value: 'HUF' },
                { label: 'Euro (€)', value: 'EUR' },
              ]"
            />
          </div>

          <!-- Price Amount -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
              {{
                sellForm.price.type === 'auction'
                  ? 'Kikiáltási ár'
                  : sellForm.listingType === 'sale'
                    ? 'Eladási ár'
                    : 'Bérleti díj'
              }}
              <span class="text-red-500">*</span>
            </label>

            <div class="relative">
              <InkiInput
                v-model="sellForm.price.amount"
                type="number"
                :placeholder="getPricePlaceholder"
                min="0"
                step="1"
              />
              <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm">
                {{ sellForm.price.currency === 'HUF' ? 'Ft' : '€' }}
              </span>
            </div>

            <!-- Price Preview -->
            <div v-if="sellForm.price.amount" class="mt-4 p-4 bg-gray-50 rounded-2xl">
              <p class="text-sm text-gray-600 mb-1">
                {{ sellForm.price.type === 'auction' ? 'Kikiáltási ár:' : 'Teljes ár:' }}
              </p>
              <p class="text-2xl font-bold text-gray-900">
                {{ formatPrice(parseFloat(sellForm.price.amount), sellForm.price.currency) }}
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Title Section -->
      <section
        class="group bg-white hover:shadow-lg transition-all duration-300 border-2 rounded-3xl p-4 lg:p-8 mb-6"
        :class="sellForm.title.trim() ? 'border-green-200 bg-green-50/30' : 'border-gray-100 hover:border-blue-200'"
        @focusin="sellForm.price.amount && setActiveSection('title')"
        @mouseenter="sellForm.price.amount && setActiveSection('title')"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <div class="relative">
              <div
                class="h-10 w-10 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"
                :class="sellForm.title.trim() ? 'bg-gradient-to-br from-green-500 to-emerald-600' : 'bg-primary'"
              >
                <span class="text-white font-bold text-sm">5</span>
              </div>
              <div
                v-if="sellForm.title.trim()"
                class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white flex items-center justify-center"
              >
                <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Hirdetés címe</h2>
          </div>
          <InkiBadge v-if="sellForm.title.trim()" variant="success" label="Kész" />
        </div>

        <!-- Always show title input, auto-filled when data is available -->
        <div class="mt-6">
          <div class="mb-3">
            <label class="block text-sm font-medium text-gray-700">
              Hirdetés címe
              <span class="text-red-500">*</span>
            </label>
            <p class="text-xs text-gray-500 mt-1">
              <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                  clip-rule="evenodd"
                />
              </svg>
              A cím automatikusan generálódik az eladás módja, ingatlan típus és helyszín alapján
            </p>
          </div>

          <!-- Input field showing auto-generated title -->
          <div class="relative">
            <input
              type="text"
              :value="autoGeneratedTitle"
              readonly
              placeholder="Válaszd ki az eladás módját, ingatlan típust és helyszínt..."
              class="block w-full rounded-full border px-4 py-4 text-sm transition-all duration-200 focus:outline-none !bg-gray-50 !text-gray-900 !cursor-not-allowed border-gray-300 font-medium"
            />

            <!-- Success icon when title is generated -->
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
      </section>

      <!-- Save/Submit Section -->
      <section
        class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 border-2 border-blue-200 rounded-3xl p-8 mb-6"
      >
        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-200/30 rounded-full blur-3xl -z-10" />
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-200/30 rounded-full blur-3xl -z-10" />

        <div class="relative flex flex-col items-center justify-between gap-6">
          <div class="flex flex-col">
            <!--<div class="flex items-center gap-3 mb-2">
              <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <h3 class="text-2xl font-black text-gray-900">Készen állsz a következő lépésre?</h3>
            </div>-->
            <p class="text-sm text-gray-600 text-center">
              Ments el a hirdetést, majd töltsd fel a képeket és a további részleteket.
            </p>

            <!-- Progress badges -->
            <div v-if="!isFormValid" class="mt-4 flex flex-wrap gap-2 ml-15">
              <InkiBadge v-if="!sellForm.listingType || !sellForm.type" variant="warning" label="Kategória hiányzik" />
              <InkiBadge v-if="sellForm.type && !sellForm.subcategory" variant="warning" label="Alkategória hiányzik" />
              <InkiBadge v-if="!isAddressComplete" variant="warning" label="Cím hiányzik" />
              <InkiBadge v-else-if="!sellForm.title.trim()" variant="warning" label="Hirdetés címe hiányzik" />
              <InkiBadge v-if="!sellForm.price.amount" variant="warning" label="Ár hiányzik" />
            </div>
          </div>

          <div class="flex flex-col sm:flex-row gap-3">
            <!--<button
                @click="saveDraft"
                :disabled="saving || publishing"
                class="px-6 py-4 bg-white border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-gray-400 disabled:opacity-50 disabled:cursor-not-allowed transition-all hover:scale-105 shadow-md font-bold text-sm flex items-center gap-2 justify-center min-w-[180px]"
            >
              <svg v-if="saving" class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span v-if="saving">Mentés...</span>
              <span v-else>Piszkozat</span>
            </button>-->

            <button
              :disabled="!isFormValid || saving || publishing"
              class="px-8 py-5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl hover:from-green-600 hover:to-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all hover:scale-105 shadow-lg font-bold text-lg flex items-center gap-3 justify-center min-w-[240px] relative overflow-hidden group"
              @click="publishListing"
            >
              <div
                class="absolute inset-0 bg-white/20 transform translate-y-full group-hover:translate-y-0 transition-transform duration-300"
              />
              <svg
                v-if="publishing"
                class="animate-spin h-6 w-6 relative z-10"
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
              <span v-if="publishing" class="relative z-10">Létrehozás...</span>
              <span v-else class="relative z-10">Hirdetés létrehozása</span>
              <svg
                v-if="!publishing"
                class="w-6 h-6 relative z-10"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Success Message -->
        <InkiNotch
          v-if="saveMessage"
          variant="success"
          :label="saveMessage"
          :icon="CheckCircleIcon"
          block
          class="mt-4"
        />

        <!-- Error Message -->
        <InkiNotch
          v-if="saveError"
          variant="error"
          :label="saveError"
          :icon="ExclamationTriangleIcon"
          block
          class="mt-4"
        />
      </section>
    </div>

    <!-- Floating AI Assistant Button - TEMPORARILY DISABLED -->
    <!--
    <button
      v-if="!conversationCompleted"
      @click="startChat"
      class="fixed bottom-8 right-8 group z-40"
      title="AI asszisztens"
    >
      <div class="relative">
        <div class="absolute -inset-4 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl animate-ping opacity-75"></div>

        <div class="relative bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-2xl px-6 py-4 flex items-center gap-3 group-hover:scale-105 transition-transform duration-200">
          <div ref="lottieContainer" class="w-10 h-10 flex-shrink-0"></div>

          <div class="text-left">
            <div class="text-white font-bold text-sm leading-tight">Kattints ide és</div>
            <div class="text-white font-bold text-sm leading-tight">töltsük ki együtt az űrlapot!</div>
          </div>
        </div>

        <div class="absolute bottom-full right-0 mb-2 px-3 py-2 bg-gray-900 text-white text-sm rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
          Kattints ide és töltsük ki együtt az űrlapot!
          <div class="absolute top-full right-6 w-2 h-2 bg-gray-900 transform rotate-45 -mt-1"></div>
        </div>
      </div>
    </button>
   -->

    <!-- Voice Assistant Overlay (replaces iframe modal) -->
    <div v-if="showVoiceAssistant" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 flex flex-col">
      <!-- Close button (top right) -->
      <button
        class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-sm flex items-center justify-center text-white transition-colors z-10"
        @click="closeVoiceAssistant"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <!-- Chat Messages Area -->
      <div ref="voiceChatContainer" class="flex-1 overflow-y-auto px-4 pt-20 pb-6 space-y-4">
        <div
          v-for="(message, index) in voiceMessages"
          :key="index"
          :class="['flex', message.role === 'assistant' ? 'justify-start' : 'justify-end']"
        >
          <div
            :class="[
              'max-w-[85%] md:max-w-[70%] rounded-2xl px-5 py-3 shadow-sm',
              message.role === 'assistant' ? 'bg-white text-gray-900' : 'bg-blue-600 text-white',
            ]"
          >
            <p class="text-base">{{ message.content }}</p>
          </div>
        </div>

        <!-- Speaking Indicator -->
        <div v-if="isSpeaking" class="flex justify-start">
          <div class="bg-white rounded-2xl px-5 py-4 shadow-sm flex items-center gap-3">
            <div class="flex gap-1">
              <div class="w-2 h-2 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 0ms" />
              <div class="w-2 h-2 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 150ms" />
              <div class="w-2 h-2 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 300ms" />
            </div>
            <span class="text-sm text-gray-600">Beszélek...</span>
          </div>
        </div>
      </div>

      <!-- Bottom Control Area -->
      <div class="px-6 py-8">
        <!-- Status Message -->
        <div v-if="voiceStatus" class="text-center mb-4">
          <div class="flex items-center justify-center gap-3">
            <div v-if="isListening && !useWhisper" class="relative">
              <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse" />
              <div class="absolute inset-0 w-3 h-3 bg-red-400 rounded-full animate-ping opacity-75" />
            </div>
            <span class="text-sm text-gray-600 font-medium">{{ voiceStatus }}</span>
          </div>
        </div>

        <!-- Large Red Microphone Button (centered) -->
        <div
          v-if="useWhisper && !isSpeaking && !isVoiceProcessing"
          class="flex flex-col items-center gap-6 w-full px-4"
        >
          <!-- Instruction text ABOVE button -->
          <p class="text-2xl text-white font-bold text-center drop-shadow-lg">
            {{ isListening ? '🎤 Rögzítés...' : 'Nyomd meg és tartsd a beszéd alatt' }}
          </p>

          <button
            :class="[
              'relative w-full py-8 rounded-xl font-bold text-white transition-all duration-200 select-none touch-none flex items-center justify-center gap-4',
              isListening ? 'bg-red-600 scale-105 shadow-2xl' : 'bg-red-500 hover:bg-red-600 shadow-xl',
            ]"
            @pointerdown.prevent="startWhisperRecording"
            @pointerup.prevent="stopWhisperRecordingDelayed"
            @pointercancel.prevent="stopWhisperRecordingDelayed"
            @pointerleave.prevent="stopWhisperRecordingDelayed"
          >
            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
              <path
                fill-rule="evenodd"
                d="M7 4a3 3 0 016 0v4a3 3 0 11-6 0V4zm4 10.93A7.001 7.001 0 0017 8a1 1 0 10-2 0A5 5 0 015 8a1 1 0 00-2 0 7.001 7.001 0 006 6.93V17H6a1 1 0 100 2h8a1 1 0 100-2h-3v-2.07z"
                clip-rule="evenodd"
              />
            </svg>
            <span class="text-xl">{{ isListening ? 'Beszélj most...' : 'Érintsd meg' }}</span>

            <!-- IDLE PULSE animation when NOT listening -->
            <div v-if="!isListening" class="absolute inset-0 rounded-xl bg-red-400 animate-ping opacity-40" />

            <!-- Recording animation when listening -->
            <div v-if="isListening" class="absolute inset-0 rounded-xl bg-red-400 animate-ping opacity-75" />
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Zip Code Location Selector Modal -->
  <ZipCodeLocationSelectorModal
    v-model="showZipCodeLocationModal"
    :locations="zipCodeLocationOptions"
    :zip-code="sellForm.address.zip"
    @select="handleZipCodeLocationSelect"
  />
</template>

<script setup lang="ts">
import { computed, ref, watch, onMounted, nextTick } from 'vue'
import { useApi, useLocations, useSubcategories, useAuth } from '#imports'
import { useLazyAsyncData } from '#app'
import { MapPinIcon } from '@heroicons/vue/20/solid'
import { CheckCircleIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline'
import lottie from 'lottie-web'

// use the selling.vue layout and require authentication
definePageMeta({
  layout: 'default',
  middleware: 'auth',
})

// Auth composable
const { user } = useAuth()

// User display name - combines first_name + last_name, falls back to name
const userDisplayName = computed(() => {
  if (!user.value) return 'Nincs bejelentkezve'
  const firstName = user.value.first_name || ''
  const lastName = user.value.last_name || ''
  const fullName = `${firstName} ${lastName}`.trim()
  return fullName || user.value.name || 'Nincs bejelentkezve'
})

// API composable
const { fetchCategories } = useApi()

// Subcategories composable
const {
  getSubcategoriesByCategory,
  getSubcategoryAttributes,
  subcategoryOptions: _subcategoryOptions,
  subcategories: _subcategories,
} = useSubcategories()

// Locations composable
const { locationOptions, searchLocationsDebounced, searchLocationsImmediate } = useLocations()

// Address location search state
const locationSearchQuery = ref('')
const showLocationDropdown = ref(false)
const locationSearchResults = ref([])
const addressMapRef = ref<{ updateLocation: () => Promise<void> } | null>(null)
const zipCodeLoading = ref(false)

// Zip code location selector modal state
const showZipCodeLocationModal = ref(false)
const zipCodeLocationOptions = ref<Array<{ id: number; name: string; slug: string }>>([])

// Dynamic sidebar content based on active section
type SectionKey = 'default' | 'listingType' | 'propertyType' | 'address' | 'price' | 'title'
const activeSection = ref<SectionKey>('default')

const sectionContent = {
  default: {
    image:
      'https://images.unsplash.com/photo-1737442724990-af0fa0885312?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=2940',
    badge: 'Teljesen ingyenes',
    title: 'Hirdesd meg',
    highlight: 'ingatlanodat',
    subtitle: 'ingyen!',
    description: 'Több ezer aktív kereső vár. Professzionális megjelenés, rejtett költségek nélkül.',
    tips: [
      {
        icon: 'bolt',
        title: 'Néhány perc',
        desc: 'Gyors és egyszerű kitöltés',
        color: 'from-yellow-400 to-orange-500',
      },
      {
        icon: 'eye',
        title: 'Több ezer érdeklődő',
        desc: 'Nagy láthatóság minden hirdetésnek',
        color: 'from-green-400 to-emerald-500',
      },
      {
        icon: 'currency',
        title: '0 Ft költség',
        desc: 'Nincs rejtett díj vagy felár',
        color: 'from-pink-400 to-rose-500',
      },
    ],
  },
  listingType: {
    image: 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2940',
    badge: '1. lépés',
    title: 'Válaszd ki az',
    highlight: 'értékesítés',
    subtitle: 'módját!',
    description: 'Eladnád vagy kiadnád az ingatlanodat? A választásod alapján más-más információkat kérünk majd.',
    tips: [
      { icon: 'home', title: 'Eladás', desc: 'Végleges tulajdonosváltás', color: 'from-blue-400 to-blue-600' },
      { icon: 'key', title: 'Kiadás', desc: 'Bérleti díj ellenében', color: 'from-purple-400 to-purple-600' },
      { icon: 'info', title: 'Tipp', desc: 'Később bármikor módosíthatod', color: 'from-gray-400 to-gray-600' },
    ],
  },
  propertyType: {
    image:
      'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2940',
    badge: '2. lépés',
    title: 'Milyen típusú',
    highlight: 'ingatlan',
    subtitle: 'ez?',
    description: 'Válaszd ki az ingatlan típusát és altípusát, hogy a keresők könnyebben megtalálják.',
    tips: [
      { icon: 'building', title: 'Lakás', desc: 'Társasházi vagy szövetkezeti', color: 'from-cyan-400 to-cyan-600' },
      { icon: 'home', title: 'Ház', desc: 'Családi ház, villa, tanya', color: 'from-green-400 to-green-600' },
      { icon: 'info', title: 'Tipp', desc: 'A pontos típus segít a keresésben', color: 'from-amber-400 to-amber-600' },
    ],
  },
  address: {
    image:
      'https://images.unsplash.com/photo-1524813686514-a57563d77965?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2940',
    badge: '3. lépés',
    title: 'Hol található',
    highlight: 'az ingatlan',
    subtitle: '?',
    description: 'Add meg az ingatlan pontos címét. Az irányítószám beírása után automatikusan kitöltjük a települést.',
    tips: [
      { icon: 'location', title: 'Irányítószám', desc: 'Írd be a 4 számjegyű kódot', color: 'from-red-400 to-red-600' },
      { icon: 'map', title: 'Település', desc: 'Automatikusan kitöltődik', color: 'from-teal-400 to-teal-600' },
      {
        icon: 'shield',
        title: 'Házszám',
        desc: 'Csak neked látható, védett adat',
        color: 'from-indigo-400 to-indigo-600',
      },
    ],
  },
  price: {
    image:
      'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2940',
    badge: '4. lépés',
    title: 'Mennyiért',
    highlight: 'hirdeted',
    subtitle: '?',
    description: 'Add meg az árat. Fix ár vagy alkuképes - te döntöd el! A reális ár gyorsabb eladást eredményez.',
    tips: [
      {
        icon: 'chart',
        title: 'Piaci ár',
        desc: 'Nézd meg a hasonló hirdetéseket',
        color: 'from-emerald-400 to-emerald-600',
      },
      {
        icon: 'tag',
        title: 'Alkuképes',
        desc: 'Jelezd, ha tárgyalsz az árról',
        color: 'from-orange-400 to-orange-600',
      },
      {
        icon: 'currency',
        title: 'Valuta',
        desc: 'Forint vagy euró - válassz!',
        color: 'from-yellow-400 to-yellow-600',
      },
    ],
  },
  title: {
    image:
      'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2940',
    badge: '5. lépés',
    title: 'Adj neki egy',
    highlight: 'figyelemfelkeltő',
    subtitle: 'címet!',
    description: 'A cím az első, amit a keresők látnak. Automatikusan generálunk egyet az adatok alapján.',
    tips: [
      {
        icon: 'sparkle',
        title: 'Automatikus',
        desc: 'AI generált cím az adataid alapján',
        color: 'from-violet-400 to-violet-600',
      },
      { icon: 'eye', title: 'Első benyomás', desc: 'Ez jelenik meg a keresésben', color: 'from-pink-400 to-pink-600' },
    ],
  },
}

const setActiveSection = (section: SectionKey) => {
  activeSection.value = section
}

// Geolocation state
const geolocating = ref(false)
const geoLocationError = ref('')

// Voice Assistant state (replaces AI Modal)
const showVoiceAssistant = ref(false)
const voiceMessages = ref<Array<{ role: 'user' | 'assistant'; content: string }>>([])
const voiceChatContainer = ref<HTMLElement | null>(null)
const isSpeaking = ref(false)
const isListening = ref(false)
const voiceStatus = ref('')
const isVoiceProcessing = ref(false)
const lottieContainer = ref<HTMLElement | null>(null)
const conversationCompleted = ref(false)
let stopRecordingTimer: NodeJS.Timeout | null = null

// Voice conversation state
const voiceConversationState = ref<{
  listingType?: 'sale' | 'rent'
  propertyType?: 'house' | 'apartment'
  subcategory?: number
  zipCode?: string
  zipCodeConfirmed?: boolean
  location?: { id: number; name: string; slug: string } | null
  address?: string
  houseNumber?: string
  price?: number
  generatedTitle?: string
}>({})

// Voice Assistant subcategories data
interface VoiceSubcategoryItem {
  id: number
  name: string
  slug: string
}

const voiceHouseSubcategories = ref<VoiceSubcategoryItem[]>([])
const voiceApartmentSubcategories = ref<VoiceSubcategoryItem[]>([])

// Web Speech API
let voiceRecognition: SpeechRecognition | null = null
let shouldBeListening = false
const useWhisper = ref(false)
let currentStream: MediaStream | null = null

// iOS Safari audio unlock
let globalAudioElement: HTMLAudioElement | null = null
let audioUnlocked = false

// Web Audio API for recording (iOS Safari)
let audioContext: AudioContext | null = null
let mediaStreamSource: MediaStreamAudioSourceNode | null = null
let processorNode: ScriptProcessorNode | null = null
let recordedBuffers: Float32Array[] = []
let recordingSampleRate = 0

// Fetch categories for property types with proper hydration handling
const { data: categories, pending: categoriesPending } = await useLazyAsyncData('categories', async () => {
  try {
    return await fetchCategories()
  } catch {
    return []
  }
})

// Subcategory and attributes state
const subcategoriesForCategory = ref([])
const subcategoriesPending = ref(false)
const categoryAttributes = ref([])
const attributesPending = ref(false)

// Computed options for selects
const propertyTypeOptions = computed(() => {
  if (!categories.value || !Array.isArray(categories.value)) {
    return []
  }
  return categories.value.map((category) => ({
    id: category.id,
    label: category.name,
    value: category.id, // Use ID instead of slug for validation
  }))
})

// Helper functions for pricing insights
const _getCategoryIdFromType = (typeId: string | number) => {
  return typeId
}

const getCategoryNameFromType = (typeId: string | number) => {
  if (!categories.value || !Array.isArray(categories.value)) {
    return ''
  }
  const category = categories.value.find((cat) => cat.id === typeId)
  return category?.name || ''
}

const getSubcategoryNameFromId = (subcategoryId: string | number) => {
  if (!subcategoriesForCategory.value || !Array.isArray(subcategoriesForCategory.value)) {
    return ''
  }
  const subcategory = subcategoriesForCategory.value.find((sub) => sub.id === subcategoryId)
  return subcategory?.name || ''
}

// Form data
const sellForm = ref({
  type: '',
  subcategory: '', // Subcategory ID
  listingType: '', // Empty by default - user must choose
  isNewBuilding: false, // New construction flag
  title: '',
  description: '',
  price: {
    type: 'fixed' as 'fixed' | 'auction',
    currency: 'HUF' as 'HUF' | 'EUR',
    amount: '',
  },
  location: '',
  priceRange: '',
  photos: [],
  attributes: {} as Record<string, string | number | boolean | string[] | null>,
  address: {
    location: null,
    zip: '',
    street: '',
    houseNumber: '',
    plotNumber: '',
    displayMode: 'exact' as 'exact' | 'street',
    coordinates: null as [number, number] | null,
  },
  ai_meta: {
    is_description_ai_generated: false,
    is_title_ai_generated: false,
    ai_description_generated_at: null as string | null,
    ai_title_generated_at: null as string | null,
  },
})

// Helper function to add proper Hungarian locative suffix to city names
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

  // Default rules for Hungarian locative case (superessive: -n/-on/-en/-ön)
  const lastChar = originalName[originalName.length - 1].toLowerCase()

  // Vowel categories
  const vowels = 'aáeéiíoóöőuúüű'
  const backVowels = 'aáoóuú'
  const _frontUnroundedVowels = 'eéií'
  const frontRoundedVowels = 'öőüű'

  // Words ending in vowels
  if (vowels.includes(lastChar)) {
    // -a végű szavak: a → á + n (Tolna → Tolnán)
    if (lastChar === 'a') {
      return `${originalName.slice(0, -1)}án`
    }
    // -e végű szavak: e → é + n (Bicske → Bicskén)
    if (lastChar === 'e') {
      return `${originalName.slice(0, -1)}én`
    }
    // Other vowel endings just take -n
    return `${originalName}n`
  }

  // Words ending in consonants - use vowel harmony based on the LAST vowel
  const cityVowels = originalName
    .toLowerCase()
    .split('')
    .filter((char) => vowels.includes(char))

  if (cityVowels.length === 0) {
    // No vowels - default to -en
    return `${originalName}en`
  }

  const lastVowel = cityVowels[cityVowels.length - 1]

  // Determine suffix based on the last vowel (vowel harmony)
  if (backVowels.includes(lastVowel)) {
    // Back vowels (a, á, o, ó, u, ú) → -on
    return `${originalName}on`
  } else if (frontRoundedVowels.includes(lastVowel)) {
    // Front rounded vowels (ö, ő, ü, ű) → -ön
    return `${originalName}ön`
  } else {
    // Front unrounded vowels (e, é, i, í) → -en
    return `${originalName}en`
  }
}

// Auto-generated title based on listing type, subcategory, and location
const autoGeneratedTitle = computed(() => {
  if (!sellForm.value.listingType || !sellForm.value.subcategory || !sellForm.value.address.location) {
    return ''
  }

  // Get listing type text (Eladó/Kiadó)
  const listingTypeText = sellForm.value.listingType === 'sale' ? 'Eladó' : 'Kiadó'

  // Get subcategory name (e.g., "tégla", "panel", "családi ház")
  const subcategoryName = getSubcategoryNameFromId(sellForm.value.subcategory)

  // Get category name (e.g., "lakás", "ház")
  const categoryName = getCategoryNameFromType(sellForm.value.type)

  // Get location name (e.g., "Pécs", "Budapest")
  const locationName = sellForm.value.address.location?.label || ''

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

  // Get street name if available and user allows address display
  const streetName = sellForm.value.address.street || ''
  const displayMode = sellForm.value.address.displayMode
  const showStreetInTitle = streetName && displayMode !== 'hidden'

  // Format: "Eladó panel lakás Pécs Csoronika dűlő" (with street)
  // or "Eladó családi ház Budapesten" (without street)
  let locationString = ''
  if (showStreetInTitle) {
    // When showing street, use city name without suffix + street
    locationString = `${locationName} ${streetName}`
  } else {
    // When not showing street, use city name with Hungarian locative suffix
    locationString = addHungarianLocationSuffix(locationName)
  }

  const title = `${listingTypeText} ${propertyType} ${locationString}`
  return title
})

// Price-related computed properties
const getPricePlaceholder = computed(() => {
  if (sellForm.value.price.currency === 'EUR') {
    return 'pl. 250000'
  }
  return 'pl. 45000000'
})

const formatPrice = (price: number, currency: string) => {
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(price)
}

// Form validation
const isFormValid = computed(() => {
  return !!(
    sellForm.value.listingType &&
    sellForm.value.type &&
    sellForm.value.subcategory &&
    sellForm.value.title.trim() &&
    sellForm.value.price.type &&
    sellForm.value.price.amount &&
    sellForm.value.address.location
  )
})

// Address completion check
const isAddressComplete = computed(() => {
  return !!(sellForm.value.address.location && sellForm.value.address.zip && sellForm.value.address.street)
})

// Completion percentage calculation
const completionPercentage = computed(() => {
  let completed = 0
  const total = 5

  // 1. Contact info (always complete if logged in)
  if (user.value) completed++

  // 2. Property type (category + subcategory)
  if (sellForm.value.listingType && sellForm.value.type && sellForm.value.subcategory) completed++

  // 3. Address
  if (isAddressComplete.value) completed++

  // 4. Title
  if (sellForm.value.title.trim()) completed++

  // 5. Price
  if (sellForm.value.price.amount) completed++

  return Math.round((completed / total) * 100)
})

// Completion message
const completionMessage = computed(() => {
  const percentage = completionPercentage.value

  if (percentage === 0) return 'Kezdd el a kitöltést!'
  if (percentage < 40) return 'Jó kezdés, folytasd!'
  if (percentage < 70) return 'Már majdnem kész!'
  if (percentage < 100) return 'Már csak egy lépés!'
  return 'Minden mező ki van töltve! 🎉'
})

// Watch for category changes and fetch subcategories
watch(
  () => sellForm.value.type,
  async (newCategoryId, oldCategoryId) => {
    // Only reset subcategory if the category ACTUALLY changed (not just set to the same value)
    if (newCategoryId !== oldCategoryId && oldCategoryId !== undefined) {
      sellForm.value.subcategory = ''
      categoryAttributes.value = []
      sellForm.value.attributes = {}
    }

    // Always clear and reload subcategories list
    subcategoriesForCategory.value = []

    if (newCategoryId) {
      subcategoriesPending.value = true
      try {
        const subs = await getSubcategoriesByCategory(newCategoryId)
        subcategoriesForCategory.value = subs || []
      } catch {
        subcategoriesForCategory.value = []
      } finally {
        subcategoriesPending.value = false
      }
    }
  }
)

// Watch for auto-generated title changes and update the form
watch(autoGeneratedTitle, (newTitle) => {
  if (newTitle) {
    sellForm.value.title = newTitle
  }
})

// Watch for subcategory changes and fetch attributes
watch(
  () => sellForm.value.subcategory,
  async (newSubcategoryId) => {
    categoryAttributes.value = []
    sellForm.value.attributes = {}

    if (newSubcategoryId) {
      attributesPending.value = true
      try {
        const attributes = await getSubcategoryAttributes(newSubcategoryId)
        categoryAttributes.value = attributes || []
      } catch {
        categoryAttributes.value = []
      } finally {
        attributesPending.value = false
      }
    }
  }
)

// Auto-scroll chat to bottom when new messages arrive
watch(
  () => voiceMessages.value.length,
  () => {
    nextTick(() => {
      if (voiceChatContainer.value) {
        voiceChatContainer.value.scrollTop = voiceChatContainer.value.scrollHeight
      }
    })
  }
)

// Loading and message states
const saving = ref(false)
const publishing = ref(false)
const saveMessage = ref('')
const saveError = ref('')

// Contact info detection patterns (regex-based, instant)
const contactPatterns = {
  phone: [
    /\+36[\s.-]?\d{1,2}[\s.-]?\d{3}[\s.-]?\d{3,4}/g,
    /06[\s.-]?\d{1,2}[\s.-]?\d{3}[\s.-]?\d{3,4}/g,
    /\b(20|30|31|50|70)[\s//-]?\d{3}[\s-]?\d{4}\b/g,
  ],
  email: [/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/g],
  url: [/(https?:\/\/|www\.)[^\s<>[\]]+/gi],
}

// Sanitize description on blur (instant, no API call)
const _handleDescriptionBlur = () => {
  if (!sellForm.value.description || sellForm.value.description.trim().length < 10) {
    return
  }

  const text = sellForm.value.description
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
    sellForm.value.description = cleanedText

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

// Save and publish handlers
const _saveDraft = async () => {
  saving.value = true
  saveError.value = ''
  saveMessage.value = ''

  try {
    const propertyData = preparePropertyData('draft')

    const config = useRuntimeConfig()
    const { token } = useAuth()

    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: propertyData,
    })

    if (response.success) {
      saveMessage.value = 'Hirdetés sikeresen elmentve piszkozatként!'

      // Redirect to property edit page after 2 seconds
      setTimeout(() => {
        navigateTo(`/dashboard/properties/${response.property.id}/edit`)
      }, 2000)
    }
  } catch (error: unknown) {
    const fetchError = error as { data?: { message?: string } }
    saveError.value = fetchError.data?.message || 'Hiba történt a mentés során. Kérjük, próbáld újra.'
  } finally {
    saving.value = false
  }
}

const publishListing = async () => {
  if (!isFormValid.value) {
    saveError.value = 'Kérjük, töltsd ki az összes kötelező mezőt!'
    return
  }

  publishing.value = true
  saveError.value = ''
  saveMessage.value = ''

  try {
    // Create as draft first - status will always be 'draft' on backend
    const propertyData = preparePropertyData('draft')

    const config = useRuntimeConfig()
    const { token } = useAuth()

    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: propertyData,
    })

    if (response.success) {
      saveMessage.value = 'Hirdetés létrehozva! Irányítás a szerkesztő oldalra...'

      // Redirect to edit page to continue editing (add photos, attributes, etc.)
      setTimeout(() => {
        navigateTo(`/dashboard/properties/${response.property.id}/edit`)
      }, 1500)
    }
  } catch (error: unknown) {
    const fetchError = error as { data?: { message?: string } }
    saveError.value = fetchError.data?.message || 'Hiba történt a hirdetés létrehozása során. Kérjük, próbáld újra.'
  } finally {
    publishing.value = false
  }
}

// Prepare property data for API
const preparePropertyData = (status: 'draft' | 'published') => {
  return {
    // Basic info
    status: status,
    listing_type: sellForm.value.listingType,
    category_id: sellForm.value.type, // Now always a numeric ID
    subcategory_id: sellForm.value.subcategory || null, // NEW: Subcategory ID
    is_new_building: sellForm.value.isNewBuilding, // New construction flag
    title: sellForm.value.title,
    description: sellForm.value.description,

    // Price
    price: parseFloat(sellForm.value.price.amount) || 0,
    price_type: sellForm.value.price.type,
    currency: sellForm.value.price.currency,

    // Location
    location_id: sellForm.value.address.location?.id || null,
    address: {
      zip: sellForm.value.address.zip,
      street: sellForm.value.address.street,
      house_number: sellForm.value.address.houseNumber,
      plot_number: sellForm.value.address.plotNumber,
      display_mode: sellForm.value.address.displayMode,
      coordinates: sellForm.value.address.coordinates,
    },

    // Attributes
    attributes: sellForm.value.attributes,

    // Photos (if any)
    photos: sellForm.value.photos,

    // AI Meta - Only send if AI was actually used
    ...(sellForm.value.ai_meta.is_title_ai_generated || sellForm.value.ai_meta.is_description_ai_generated
      ? { ai_meta: sellForm.value.ai_meta }
      : {}),
  }
}

// Address location search handlers
const handleAddressLocationSearch = async () => {
  if (locationSearchQuery.value.length < 2) {
    locationSearchResults.value = []
    return
  }

  await searchLocationsDebounced(locationSearchQuery.value)
  locationSearchResults.value = locationOptions.value
  showLocationDropdown.value = true
}

// Handle zip code change - auto-fill location
let zipCodeTimeout: NodeJS.Timeout
const handleZipCodeChange = async () => {
  const zipCode = sellForm.value.address.zip

  // Clear previous timeout
  clearTimeout(zipCodeTimeout)

  // Only search if zip is 4 digits
  if (!zipCode || zipCode.length !== 4) {
    return
  }

  // Debounce the search
  zipCodeTimeout = setTimeout(async () => {
    zipCodeLoading.value = true

    try {
      const config = useRuntimeConfig()
      const url = `${config.public.apiUrl}/public/v1/location/search-by-zip?zip=${zipCode}`

      const locationResponse = await $fetch<{
        success: boolean
        data: { id: number; name: string; slug: string } | { id: number; name: string; slug: string }[]
        multiple?: boolean
      }>(url)

      if (locationResponse.success && locationResponse.data) {
        // Check if multiple locations returned
        if (locationResponse.multiple) {
          // Multiple locations - show modal for selection
          zipCodeLocationOptions.value = (locationResponse.data as { id: number; name: string; slug: string }[]).map(
            (loc) => ({
              id: loc.id,
              name: loc.name,
              slug: loc.slug,
            })
          )
          showZipCodeLocationModal.value = true
        } else {
          // Single location - auto-fill directly
          const location = {
            id: locationResponse.data.id,
            value: locationResponse.data.id,
            label: locationResponse.data.name,
            slug: locationResponse.data.slug,
          }

          sellForm.value.address.location = location
          locationSearchQuery.value = location.label

          // Update map
          setTimeout(() => {
            updateMapLocation()
          }, 100)
        }
      }
    } catch {
      // Failed to fetch location by zip
    } finally {
      zipCodeLoading.value = false
    }
  }, 500)
}

// Handle location selection from zip code modal
const handleZipCodeLocationSelect = (location: { id: number; name: string; slug: string }) => {
  const formattedLocation = {
    id: location.id,
    value: location.id,
    label: location.name,
    slug: location.slug,
  }

  sellForm.value.address.location = formattedLocation
  locationSearchQuery.value = formattedLocation.label

  // Update map
  setTimeout(() => {
    updateMapLocation()
  }, 100)
}

const selectAddressLocation = (location) => {
  sellForm.value.address.location = location
  locationSearchQuery.value = location.label
  showLocationDropdown.value = false

  // Update map when location is selected from dropdown
  setTimeout(() => {
    updateMapLocation()
  }, 100)
}

const _clearAddressLocation = () => {
  sellForm.value.address.location = null
  locationSearchQuery.value = ''
  locationSearchResults.value = []
}

const handleLocationBlur = () => {
  // Delay closing to allow click events on dropdown items to fire
  setTimeout(() => {
    showLocationDropdown.value = false
  }, 200)
}

const handleLocationBlurAndUpdateMap = () => {
  handleLocationBlur()
  // Update map after blur
  updateMapLocation()
}

// Trigger map update manually
const updateMapLocation = () => {
  if (addressMapRef.value && sellForm.value.address.location) {
    addressMapRef.value.updateLocation()
  }
}

// Handle coordinate updates from map marker dragging
const handleCoordinatesUpdate = (coordinates: [number, number]) => {
  sellForm.value.address.coordinates = coordinates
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
    if (address) {
      // City/Town
      const city = address.city || address.town || address.village || address.municipality
      if (city) {
        locationSearchQuery.value = city
        // Use immediate search instead of debounced for GPS
        await searchLocationsImmediate(city)

        // Wait a bit for the computed property to update
        await nextTick()

        if (locationOptions.value.length > 0) {
          selectAddressLocation(locationOptions.value[0])
        }
      }

      // Postal code
      if (address.postcode) {
        sellForm.value.address.zip = address.postcode
      }

      // Street
      const street = address.road || address.street || address.pedestrian
      if (street) {
        sellForm.value.address.street = street
      }

      // House number
      if (address.house_number) {
        sellForm.value.address.houseNumber = address.house_number
      }

      // Set coordinates
      sellForm.value.address.coordinates = [latitude, longitude]

      // Update map
      await nextTick()
      if (addressMapRef.value && sellForm.value.address.location) {
        try {
          await addressMapRef.value.updateLocation()
        } catch {
          // Map update failed
        }
      }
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

// ========================================
// VOICE ASSISTANT FUNCTIONS
// ========================================

// Magyar számok szövegből számjegyekké konvertálása
const parseHungarianNumber = (text: string): string | null => {
  const lowerText = text.toLowerCase()

  // Szám szótár - ATOMBIZTOS minden variációval
  const numbers: { [key: string]: number } = {
    nulla: 0,
    egy: 1,
    kettő: 2,
    kettó: 2,
    ketto: 2,
    köttő: 2,
    kötto: 2,
    három: 3,
    négy: 4,
    negy: 4,
    öt: 5,
    ot: 5,
    hat: 6,
    hát: 6,
    hét: 7,
    het: 7,
    hit: 7,
    nyolc: 8,
    kilenc: 9,
    // TIZEN variációk
    tíz: 10,
    tiz: 10,
    tizen: 10,
    tízen: 10,
    tizenegy: 11,
    tizenkettő: 12,
    tizenketto: 12,
    tizenhárom: 13,
    tizenharom: 13,
    tizennégy: 14,
    tizennegy: 14,
    tizenöt: 15,
    tizenot: 15,
    tizenhat: 16,
    tizenhét: 17,
    tizenhet: 17,
    tizennyolc: 18,
    tizenkilenc: 19,
    // HÚSZ/HUSZON variációk (MINDEN LEHETŐSÉG!)
    húsz: 20,
    husz: 20,
    huszon: 20,
    húszon: 20,
    huszen: 20,
    húszen: 20,
    huszonegy: 21,
    huszonkettő: 22,
    huszonketto: 22,
    huszonhárom: 23,
    huszonharom: 23,
    huszonnégy: 24,
    huszonnegy: 24,
    huszonöt: 25,
    huszonot: 25,
    huszonhat: 26,
    huszonhét: 27,
    huszonhet: 27,
    huszonnyolc: 28,
    huszonkilenc: 29,
    // HARMINC variációk
    harminc: 30,
    harmincz: 30,
    harminca: 30,
    harmincvan: 30,
    // NEGYVEN variációk
    negyven: 40,
    negyvenes: 40,
    negyvenvan: 40,
    // ÖTVEN variációk
    ötven: 50,
    otven: 50,
    ötvenes: 50,
    ötvenvan: 50,
    // HATVAN variációk
    hatvan: 60,
    hatvanas: 60,
    hatvenvan: 60,
    // HETVEN variációk
    hetven: 70,
    hetvenes: 70,
    hetvenvan: 70,
    // NYOLCVAN variációk
    nyolcvan: 80,
    nyolcvanas: 80,
    nyolcvenvan: 80,
    // KILENCVEN variációk
    kilencven: 90,
    kilencvenes: 90,
    kilencvenvan: 90,
    száz: 100,
    szaz: 100,
    ezer: 1000,
  }

  // Összetett számok kezelése
  const words = lowerText
    .split(/\s+/)
    .map((w) => w.trim())
    .filter((w) => w.length > 0)

  if (words.length >= 2) {
    const digitWords: number[] = []

    for (const word of words) {
      const cleanWord = word.replace(/[.,!?;:]/g, '')
      const num = numbers[cleanWord]
      if (num !== undefined) {
        digitWords.push(num)
      }
    }

    if (digitWords.length > 0) {
      // INTELLIGENS POST-PROCESSING: Összevonjuk a tizen/huszon/harminc/stb számokat
      // Példa: [7, 6, 20, 7] -> "huszon" (20) + "hét" (7) = 27 -> [7, 6, 27]
      const mergedDigits: number[] = []
      let i = 0

      while (i < digitWords.length) {
        const current = digitWords[i]
        const next = digitWords[i + 1]

        // Ha current egy kerek tízes (10, 20, 30...90) ÉS next egy egyjegyű (0-9)
        // akkor összevonjuk őket (pl. 20 + 7 = 27)
        if (current >= 10 && current <= 90 && current % 10 === 0 && next !== undefined && next >= 0 && next <= 9) {
          mergedDigits.push(current + next)
          i += 2 // Ugorjuk át mindkettőt
        } else {
          mergedDigits.push(current)
          i++
        }
      }

      // Számokat stringként konkatenálunk
      const concatenated = mergedDigits.map((n) => n.toString()).join('')

      // Ha pontosan 4 számjegy, akkor irányítószám!
      // Példa: [7, 6, 2, 7] -> "7627"
      // Példa: [72, 27] -> "7227"
      // Példa: [7, 6, 27] -> "7627" (huszon hét összevonva)
      if (concatenated.length === 4) {
        return concatenated
      }

      // Ha nem 4 számjegy, akkor ár vagy más szám -> összeadás
      // Példa: [70, 9] millió -> 79 millió
      const total = mergedDigits.reduce((sum, n) => sum + n, 0)
      if (total > 0) {
        return total.toString()
      }
    }
  }

  // Próbáljuk egy szóként
  const singleWord = lowerText.replace(/\s+/g, '').replace(/[.,!?;:]/g, '')
  if (numbers[singleWord] !== undefined) {
    return numbers[singleWord].toString()
  }

  // Speciális eset: "hétezerkétszázhuszonhét" formátum (egyetlen szó, összetett számok)
  // Helyettesítjük a szavakat számokkal és értelmezzük
  let tempText = lowerText
  for (const [word, digit] of Object.entries(numbers)) {
    if (tempText.includes(word)) {
      tempText = tempText.replace(new RegExp(word, 'g'), digit + ' ')
    }
  }

  // Most már van számunk a tempText-ben, próbáljuk megérteni
  const digitsInText = tempText.match(/\d+/g)
  if (digitsInText) {
    // Számokat összefűzzük stringként
    const parts = digitsInText.map((d) => parseInt(d))
    const concatenated = parts.join('')

    // Ha pontosan 4 karakter, irányítószám
    if (concatenated.length === 4) {
      return concatenated
    }

    // Ha nem 4 karakter, próbáljuk összeadni (pl. "hét ezer két száz huszonhét" = 7227)
    let finalNumber = 0
    let i = 0

    while (i < parts.length) {
      if (i + 1 < parts.length && (parts[i + 1] === 1000 || parts[i + 1] === 100)) {
        // Következő elem multiplikátor (ezer vagy száz)
        // Pl: "hét ezer" = 7 * 1000
        finalNumber += parts[i] * parts[i + 1]
        i += 2
      } else {
        // Sima szám hozzáadása
        finalNumber += parts[i]
        i++
      }
    }

    if (finalNumber.toString().length === 4) {
      return finalNumber.toString()
    }
  }

  // Direkt konvertálás ha már számjegyek vannak
  let digitOnly = text.replace(/\D/g, '')
  if (digitOnly.length === 4) {
    return digitOnly
  }

  // Kötőjeles formátum kezelése
  const withDashes = text.match(/[\d-]+/g)
  if (withDashes && withDashes.length > 0) {
    digitOnly = withDashes.join('').replace(/-/g, '')
    if (digitOnly.length === 4) {
      return digitOnly
    }
  }

  // SPECIÁLIS: Irányítószám - vesszővel elválasztott számok
  const zipWords = text
    .toLowerCase()
    .split(/[\s,]+/)
    .filter((w) => w.length > 0)
  const convertedDigits: string[] = []

  for (let word of zipWords) {
    word = word.replace(/[.,!?;:]/g, '')

    if (/^\d$/.test(word)) {
      convertedDigits.push(word)
    } else if (numbers[word] && numbers[word].toString().length === 1) {
      convertedDigits.push(numbers[word].toString())
    }

    if (convertedDigits.length === 4) {
      break
    }
  }

  if (convertedDigits.length === 4) {
    return convertedDigits.join('')
  }

  return null
}

// Magyar ár felismerés (forintban) - minden lehetséges variációval
const parseHungarianPrice = (text: string): number | null => {
  const lowerText = text.toLowerCase()

  // Törtek és fél/negyed felismerése
  const fractions: { [key: string]: number } = {
    fél: 0.5,
    fel: 0.5,
    negyed: 0.25,
    háromnegyed: 0.75,
    'három negyed': 0.75,
  }

  let totalPrice = 0
  let millionPart = 0
  let thousandPart = 0

  // 1. Ellenőrizzük a decimális formátumot (pl. "29.5 millió" vagy "29,5 millió")
  const decimalMatch = lowerText.match(/(\d+)[.,](\d+)/)
  if (decimalMatch) {
    const wholePart = parseInt(decimalMatch[1])
    const decimalPart = parseInt(decimalMatch[2])
    const decimal = parseFloat(`${wholePart}.${decimalPart}`)

    if (lowerText.includes('millió') || lowerText.includes('millio')) {
      totalPrice = decimal * 1000000
      return totalPrice
    } else if (lowerText.includes('ezer')) {
      totalPrice = decimal * 1000
      return totalPrice
    }
  }

  // 2. Tört felismerés (pl. "29 és fél millió", "30 és negyed millió")
  for (const [fractionText, fractionValue] of Object.entries(fractions)) {
    if (lowerText.includes(fractionText) || lowerText.includes(`és ${fractionText}`)) {
      // Keressük meg a számot ami előtte van
      const beforeFraction = lowerText.split(fractionText)[0]
      const numberMatch = beforeFraction.match(/(\d+)/)

      if (!numberMatch) {
        // Próbáljuk magyar szóként
        const hungarianNum = parseHungarianNumber(beforeFraction)
        if (hungarianNum) {
          const baseNumber = parseInt(hungarianNum)
          const totalWithFraction = baseNumber + fractionValue

          if (lowerText.includes('millió') || lowerText.includes('millio')) {
            totalPrice = totalWithFraction * 1000000
            return totalPrice
          }
        }
      } else {
        const baseNumber = parseInt(numberMatch[1])
        const totalWithFraction = baseNumber + fractionValue

        if (lowerText.includes('millió') || lowerText.includes('millio')) {
          totalPrice = totalWithFraction * 1000000
          return totalPrice
        } else if (lowerText.includes('ezer')) {
          totalPrice = totalWithFraction * 1000
          return totalPrice
        }
      }
    }
  }

  // 3. Komplex formátum: "29 millió hatszázezer"
  // Szétválasztjuk a millió és ezer részeket
  const millionIndex = lowerText.search(/millió|millio/)
  const thousandIndex = lowerText.search(/ezer/)

  if (millionIndex !== -1) {
    // Van millió rész
    const beforeMillion = lowerText.substring(0, millionIndex).trim()
    const afterMillion = millionIndex !== -1 ? lowerText.substring(millionIndex + 6).trim() : ''

    // Millió rész feldolgozása
    const millionNumber = beforeMillion.match(/\d+/)
    if (millionNumber) {
      millionPart = parseInt(millionNumber[0]) * 1000000
    } else {
      // Magyar szóként próbáljuk
      const hungarianMillion = parseHungarianNumber(beforeMillion)
      if (hungarianMillion) {
        millionPart = parseInt(hungarianMillion) * 1000000
      }
    }

    // Ezer rész feldolgozása (ha van)
    if (thousandIndex !== -1 && afterMillion) {
      const beforeThousand = afterMillion.substring(0, afterMillion.search(/ezer/)).trim()
      const thousandNumber = beforeThousand.match(/\d+/)

      if (thousandNumber) {
        thousandPart = parseInt(thousandNumber[0]) * 1000
      } else {
        // Magyar szóként próbáljuk
        const hungarianThousand = parseHungarianNumber(beforeThousand)
        if (hungarianThousand) {
          thousandPart = parseInt(hungarianThousand) * 1000
        }
      }
    }

    totalPrice = millionPart + thousandPart
    if (totalPrice > 0) {
      return totalPrice
    }
  }

  // 4. Csak ezer (pl. "hatszázezer")
  if (thousandIndex !== -1 && millionIndex === -1) {
    const beforeThousand = lowerText.substring(0, thousandIndex).trim()
    const thousandNumber = beforeThousand.match(/\d+/)

    if (thousandNumber) {
      totalPrice = parseInt(thousandNumber[0]) * 1000
      return totalPrice
    } else {
      const hungarianThousand = parseHungarianNumber(beforeThousand)
      if (hungarianThousand) {
        totalPrice = parseInt(hungarianThousand) * 1000
        return totalPrice
      }
    }
  }

  // 5. Csak számjegy millió/ezer nélkül (direkt forint)
  const directNumber = lowerText.match(/\d+/)
  if (directNumber) {
    totalPrice = parseInt(directNumber[0])

    // Ha van millió/millio szó, megszorozzuk
    if (lowerText.includes('millió') || lowerText.includes('millio')) {
      totalPrice *= 1000000
    } else if (lowerText.includes('ezer')) {
      totalPrice *= 1000
    }

    return totalPrice
  }

  // 6. Magyar szóként próbáljuk (pl. "kilencmillió")
  const hungarianNumber = parseHungarianNumber(lowerText.replace(/millió|millio|ezer/g, '').trim())
  if (hungarianNumber) {
    totalPrice = parseInt(hungarianNumber)

    if (lowerText.includes('millió') || lowerText.includes('millio')) {
      totalPrice *= 1000000
    } else if (lowerText.includes('ezer')) {
      totalPrice *= 1000
    }

    return totalPrice
  }

  return null
}

// Kulcsszó ellenőrzés
const checkForKeyword = (text: string): boolean => {
  const lowerText = text.toLowerCase()

  // Első kérdés kulcsszavai: eladni vagy kiadni
  if (!voiceConversationState.value.listingType) {
    return (
      lowerText.includes('elad') ||
      lowerText.includes('kiad') ||
      lowerText.includes('bérel') ||
      lowerText.includes('bérbe')
    )
  }

  // Második kérdés kulcsszavai: ház vagy lakás
  if (!voiceConversationState.value.propertyType) {
    return (
      lowerText.includes('ház') ||
      lowerText.includes('haz') ||
      lowerText.includes('lakás') ||
      lowerText.includes('lakas') ||
      lowerText.includes('családi') ||
      lowerText.includes('iker') ||
      lowerText.includes('sor') ||
      lowerText.includes('tégla') ||
      lowerText.includes('panel')
    )
  }

  // Harmadik kérdés kulcsszavai: alkategória nevek
  if (!voiceConversationState.value.subcategory) {
    const currentSubcategories =
      voiceConversationState.value.propertyType === 'house'
        ? voiceHouseSubcategories.value
        : voiceApartmentSubcategories.value

    if (Array.isArray(currentSubcategories) && currentSubcategories.length > 0) {
      return currentSubcategories.some((sub) => lowerText.includes(sub.name.toLowerCase()))
    }
  }

  // Negyedik kérdés kulcsszavai: irányítószám (4 számjegy)
  if (!voiceConversationState.value.zipCode) {
    const zipCode = parseHungarianNumber(text)
    return zipCode !== null && zipCode.length === 4
  }

  // Negyedik és fél kérdés: irányítószám megerősítése
  if (voiceConversationState.value.zipCode && !voiceConversationState.value.zipCodeConfirmed) {
    // Elfogadjuk az igen/nem típusú válaszokat
    return (
      lowerText.includes('igen') ||
      lowerText.includes('nem') ||
      lowerText.includes('helyes') ||
      lowerText.includes('jó') ||
      lowerText.includes('rendben') ||
      lowerText.includes('rossz') ||
      lowerText.includes('hibás') ||
      lowerText.includes('javít')
    )
  }

  // Ötödik kérdés kulcsszavai: cím (utca, házszám)
  if (!voiceConversationState.value.address) {
    const hasNumber = /\d+/.test(text)
    return text.trim().length >= 10 && hasNumber
  }

  // Hatodik kérdés kulcsszavai: ár
  if (!voiceConversationState.value.price) {
    // Ellenőrizzük, hogy van-e számjegy vagy magyar szám
    const hasDigit = /\d+/.test(text)
    const hasHungarianNumber =
      /egy|kettő|három|négy|öt|hat|hét|nyolc|kilenc|tíz|tizen|húsz|huszon|harminc|negyven|ötven|hatvan|hetven|nyolcvan|kilencven|száz/i.test(
        text
      )

    const hasCurrency =
      lowerText.includes('millió') ||
      lowerText.includes('millio') ||
      lowerText.includes('ezer') ||
      lowerText.includes('forint')

    // Elfogadjuk, ha van számjegy vagy magyar szám ÉS van pénznem kifejezés
    // VAGY ha egyszerűen próbáljuk parse-olni (ha sikerül, akkor valid)
    if ((hasDigit || hasHungarianNumber) && hasCurrency) {
      return true
    }

    // Alternatívaként: ha parseHungarianPrice fel tudja dolgozni, akkor valid
    const testPrice = parseHungarianPrice(text)
    return testPrice !== null && testPrice > 0
  }

  return false
}

// iOS Safari audio unlock
const unlockAudio = () => {
  if (!useWhisper.value || audioUnlocked) return

  try {
    if (!globalAudioElement) {
      globalAudioElement = new Audio()
      globalAudioElement.setAttribute('playsinline', 'true')
      globalAudioElement.setAttribute('webkit-playsinline', 'true')

      if ('mediaSession' in navigator) {
        try {
          const mediaSession = navigator.mediaSession
          mediaSession.metadata = null
          mediaSession.setActionHandler('play', null)
          mediaSession.setActionHandler('pause', null)
        } catch {
          // Ignore
        }
      }
    }

    const silentAudio = 'data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA'
    globalAudioElement.src = silentAudio
    const playPromise = globalAudioElement.play()

    if (playPromise !== undefined) {
      playPromise
        .then(() => {
          audioUnlocked = true
          globalAudioElement!.pause()
          globalAudioElement!.currentTime = 0
        })
        .catch(() => {
          // Failed to unlock audio
        })
    }
  } catch {
    // Error unlocking audio
  }
}

// TTS (Text-to-Speech) - Piper TTS
const speak = async (text: string): Promise<void> => {
  try {
    isSpeaking.value = true

    const response = await $fetch('/api/tts/generate', {
      method: 'POST',
      body: { text },
    })

    if (!response.success || !response.audio) {
      throw new Error('Failed to generate speech')
    }

    // Convert base64 to audio blob
    const audioData = atob(response.audio)
    const audioArray = new Uint8Array(audioData.length)
    for (let i = 0; i < audioData.length; i++) {
      audioArray[i] = audioData.charCodeAt(i)
    }
    const audioBlob = new Blob([audioArray], { type: response.mimeType })

    // Create audio URL
    const audioUrl = URL.createObjectURL(audioBlob)

    // Use global audio element for iOS Safari or create new one for desktop
    const audio = useWhisper.value && globalAudioElement ? globalAudioElement : new Audio(audioUrl)

    // Set source for global element
    if (useWhisper.value && globalAudioElement) {
      audio.pause()
      audio.currentTime = 0
      audio.src = audioUrl
      audio.volume = 1.0 // MAX VOLUME
      audio.load()
    } else {
      audio.setAttribute('playsinline', 'true')
      audio.setAttribute('webkit-playsinline', 'true')
      audio.volume = 1.0 // MAX VOLUME

      if ('mediaSession' in navigator) {
        try {
          const mediaSession = navigator.mediaSession
          mediaSession.metadata = null
          mediaSession.setActionHandler('play', null)
          mediaSession.setActionHandler('pause', null)
        } catch {
          // Ignore
        }
      }
    }

    // Wait for audio to finish
    await new Promise<void>((resolve, reject) => {
      let resolved = false
      let checkInterval: ReturnType<typeof setInterval> | null = null

      const onEnded = () => {
        cleanup()
        resolve()
      }

      const onError = (error: Event | string) => {
        cleanup()
        reject(error)
      }

      const onLoadedMetadata = () => {
        if (checkInterval) {
          clearInterval(checkInterval)
          checkInterval = null
        }

        checkInterval = setInterval(() => {
          if (!audio.paused && (audio.ended || (audio.duration > 0 && audio.currentTime >= audio.duration - 0.1))) {
            cleanup()
            resolve()
          }
        }, 100)
      }

      const cleanup = () => {
        if (resolved) return
        resolved = true

        audio.removeEventListener('ended', onEnded)
        audio.removeEventListener('error', onError)
        audio.removeEventListener('loadedmetadata', onLoadedMetadata)

        if (checkInterval) {
          clearInterval(checkInterval)
          checkInterval = null
        }

        URL.revokeObjectURL(audioUrl)
      }

      audio.addEventListener('ended', onEnded)
      audio.addEventListener('error', onError)
      audio.addEventListener('loadedmetadata', onLoadedMetadata)

      const playPromise = audio.play()
      if (playPromise !== undefined) {
        playPromise.catch((error) => {
          cleanup()
          reject(error)
        })
      }
    })

    isSpeaking.value = false
  } catch (error) {
    isSpeaking.value = false
    throw error
  }
}

// Chat indítása
const _startChat = async () => {
  // Blur any focused element to hide keyboard
  if (document.activeElement instanceof HTMLElement) {
    document.activeElement.blur()
  }

  showVoiceAssistant.value = true
  voiceMessages.value = []
  voiceStatus.value = 'Mikrofon engedély...'
  conversationCompleted.value = false
  voiceConversationState.value = {}

  // iOS Safari - unlock audio immediately from user gesture
  unlockAudio()

  // Várunk egy kicsit hogy a modal megjelenjen
  await new Promise((resolve) => setTimeout(resolve, 300))

  // Kérjük el a mikrofon engedélyt ELŐRE
  try {
    await navigator.mediaDevices.getUserMedia({ audio: true })
  } catch {
    voiceStatus.value = 'Mikrofon engedély megtagadva!'
    return
  }

  voiceStatus.value = 'Kapcsolódás...'

  // Assistant üzenet hozzáadása - dinamikus keresztnév használata
  const userName = user.value?.first_name || 'Szia'
  const greeting = `Szia ${userName}, segítek neked kitölteni az ingatlan űrlapot!`
  const instruction = useWhisper.value ? ' A válaszoláshoz tartsd nyomva a mikrofon gombot.' : ''
  const firstQuestion = ' Először szeretném tudni, hogy eladni vagy kiadni szeretnéd az ingatlanodat?'

  const assistantMessage = greeting + instruction + firstQuestion

  voiceMessages.value.push({
    role: 'assistant',
    content: assistantMessage,
  })

  voiceStatus.value = 'Felolvasás...'

  try {
    // Hang felolvasása
    await speak(assistantMessage)

    // iOS Safari - push-to-talk, várunk a gombnyomásra
    if (useWhisper.value) {
      voiceStatus.value = 'Nyomd meg a gombot a válaszhoz'
    } else {
      // Desktop/Android - automatikus mikrofon indítás
      voiceStatus.value = 'Hallgatlak...'
      await new Promise((resolve) => setTimeout(resolve, 500))
      await startListening()
    }
  } catch {
    voiceStatus.value = 'Hiba történt a felolvasás során'
  }
}

// Web Speech API initialization
const initializeWebSpeechAPI = () => {
  if (typeof window === 'undefined' || useWhisper.value) return

  const SpeechRecognition =
    window.SpeechRecognition ||
    (window as unknown as Record<string, typeof window.SpeechRecognition>).webkitSpeechRecognition
  if (SpeechRecognition) {
    voiceRecognition = new SpeechRecognition()
    voiceRecognition.lang = 'hu-HU'
    voiceRecognition.continuous = true
    voiceRecognition.interimResults = true

    voiceRecognition.onresult = async (event: SpeechRecognitionEvent) => {
      if (isSpeaking.value) {
        return
      }

      if (isVoiceProcessing.value) {
        return
      }

      // Only process final results to avoid premature cutoff
      const results = Array.from(event.results)
      const finalResults = results.filter((result: SpeechRecognitionResult) => result.isFinal)

      if (finalResults.length === 0) {
        return
      }

      const transcript = finalResults.map((result: SpeechRecognitionResult) => result[0].transcript).join('')

      if (checkForKeyword(transcript)) {
        voiceMessages.value.push({
          role: 'user',
          content: transcript,
        })

        isVoiceProcessing.value = true
        try {
          await processUserResponse(transcript)
        } finally {
          isVoiceProcessing.value = false
        }
      }
    }

    voiceRecognition.onerror = (event: SpeechRecognitionErrorEvent) => {
      if (event.error === 'no-speech') {
        return
      }
    }

    voiceRecognition.onend = () => {
      if (shouldBeListening && showVoiceAssistant.value) {
        isListening.value = false
        setTimeout(() => {
          try {
            voiceRecognition.start()
            isListening.value = true
          } catch (_e: unknown) {
            setTimeout(() => {
              if (shouldBeListening && showVoiceAssistant.value) {
                try {
                  voiceRecognition.start()
                  isListening.value = true
                } catch {
                  // Second restart attempt failed
                }
              }
            }, 500)
          }
        }, 100)
      } else {
        isListening.value = false
      }
    }
  }
}

const startListening = async () => {
  if (useWhisper.value) {
    return
  }

  if (!voiceRecognition) {
    voiceStatus.value = 'Beszédfelismerés nem támogatott'
    return
  }

  if (shouldBeListening && isListening.value) {
    return
  }

  try {
    shouldBeListening = true
    await new Promise((resolve) => setTimeout(resolve, 200))

    isListening.value = true
    voiceStatus.value = 'Hallgatlak...'

    voiceRecognition.start()
  } catch (error: unknown) {
    const errorMessage = error instanceof Error ? error.message : 'Unknown error'
    isListening.value = false
    shouldBeListening = false
    voiceStatus.value = 'Hiba: ' + errorMessage

    if (errorMessage.includes('already')) {
      shouldBeListening = true
      isListening.value = true
      voiceStatus.value = 'Hallgatlak...'
    }
  }
}

// Push-to-talk: Start recording (iOS Safari)
const startWhisperRecording = async () => {
  // Töröljük a leállítási timer-t, ha be van állítva
  if (stopRecordingTimer) {
    clearTimeout(stopRecordingTimer)
    stopRecordingTimer = null
  }

  if (isListening.value || isVoiceProcessing.value || isSpeaking.value) {
    voiceStatus.value = isSpeaking.value ? 'Várj, beszélek...' : 'Feldolgozás folyamatban...'
    return
  }

  try {
    unlockAudio()

    recordedBuffers = []

    isListening.value = true
    voiceStatus.value = 'Engedély kérése...'

    const stream = await navigator.mediaDevices.getUserMedia({
      audio: {
        echoCancellation: true,
        noiseSuppression: true,
        autoGainControl: true,
        channelCount: 1,
        sampleRate: 16000, // Whisper számára optimális 16kHz
      },
    })

    if (!isListening.value) {
      stream.getTracks().forEach((track) => track.stop())
      currentStream = null
      return
    }

    currentStream = stream
    voiceStatus.value = 'Beszélj...'

    audioContext = new (
      window.AudioContext || (window as unknown as Record<string, typeof AudioContext>).webkitAudioContext
    )()
    recordingSampleRate = audioContext.sampleRate

    mediaStreamSource = audioContext.createMediaStreamSource(stream)
    processorNode = audioContext.createScriptProcessor(4096, 1, 1)

    processorNode.onaudioprocess = (e) => {
      if (!isListening.value) return

      const inputData = e.inputBuffer.getChannelData(0)
      const buffer = new Float32Array(inputData.length)
      buffer.set(inputData)
      recordedBuffers.push(buffer)
    }

    mediaStreamSource.connect(processorNode)
    processorNode.connect(audioContext.destination)
  } catch {
    isListening.value = false
    voiceStatus.value = 'Hiba történt - próbáld újra'

    if (currentStream) {
      currentStream.getTracks().forEach((track) => track.stop())
      currentStream = null
    }
  }
}

// Convert Float32Array audio buffers to WAV blob
const bufferToWav = (buffers: Float32Array[], sampleRate: number): Blob => {
  const totalLength = buffers.reduce((acc, buffer) => acc + buffer.length, 0)

  const merged = new Float32Array(totalLength)
  let offset = 0
  for (const buffer of buffers) {
    merged.set(buffer, offset)
    offset += buffer.length
  }

  const int16Data = new Int16Array(merged.length)
  for (let i = 0; i < merged.length; i++) {
    const sample = Math.max(-1, Math.min(1, merged[i]))
    int16Data[i] = sample < 0 ? sample * 0x8000 : sample * 0x7fff
  }

  const wavBuffer = new ArrayBuffer(44 + int16Data.length * 2)
  const view = new DataView(wavBuffer)

  const writeString = (offset: number, string: string) => {
    for (let i = 0; i < string.length; i++) {
      view.setUint8(offset + i, string.charCodeAt(i))
    }
  }

  writeString(0, 'RIFF')
  view.setUint32(4, 36 + int16Data.length * 2, true)
  writeString(8, 'WAVE')
  writeString(12, 'fmt ')
  view.setUint32(16, 16, true)
  view.setUint16(20, 1, true)
  view.setUint16(22, 1, true)
  view.setUint32(24, sampleRate, true)
  view.setUint32(28, sampleRate * 2, true)
  view.setUint16(32, 2, true)
  view.setUint16(34, 16, true)
  writeString(36, 'data')
  view.setUint32(40, int16Data.length * 2, true)

  const dataView = new Int16Array(wavBuffer, 44)
  dataView.set(int16Data)

  return new Blob([wavBuffer], { type: 'audio/wav' })
}

// Push-to-talk: Stop recording and process
// Wrapper funkció ami 1 másodperc késleltetéssel állítja le a felvételt
const stopWhisperRecordingDelayed = () => {
  // Töröljük az előző timer-t, ha létezik
  if (stopRecordingTimer) {
    clearTimeout(stopRecordingTimer)
  }

  // 1 másodperc után állítjuk le a felvételt
  stopRecordingTimer = setTimeout(() => {
    stopWhisperRecording()
    stopRecordingTimer = null
  }, 1000)
}

const stopWhisperRecording = async () => {
  // Debug: alert hogy biztosan lássuk meghívódik-e

  // MINDIG állítsuk le, még ha isListening false is!
  isListening.value = false
  voiceStatus.value = 'Feldolgozás...'

  // Várunk egy kicsit hogy a cleanup biztosan megtörténjen
  await new Promise((resolve) => setTimeout(resolve, 50))

  if (processorNode) {
    try {
      processorNode.disconnect()
    } catch {
      // Cleanup failed
    }
    processorNode = null
  }

  if (mediaStreamSource) {
    try {
      mediaStreamSource.disconnect()
    } catch {
      // Cleanup failed
    }
    mediaStreamSource = null
  }

  if (audioContext) {
    try {
      await audioContext.close()
    } catch {
      // Cleanup failed
    }
    audioContext = null
  }

  if (currentStream) {
    currentStream.getTracks().forEach((track) => {
      try {
        track.stop()
      } catch {
        // Cleanup failed
      }
    })
    currentStream = null
  }

  // Ha nincs buffer, ne folytassuk
  if (recordedBuffers.length === 0) {
    voiceStatus.value = ''
    return
  }

  const audioBlob = bufferToWav(recordedBuffers, recordingSampleRate)

  voiceStatus.value = 'Feldolgozás...'
  isVoiceProcessing.value = true

  try {
    const formData = new FormData()
    formData.append('audio', audioBlob, 'recording.wav')

    const response = await fetch('/api/stt/transcribe', {
      method: 'POST',
      body: formData,
    })

    if (!response.ok) {
      throw new Error(`Transcription failed: ${response.status}`)
    }

    const result = await response.json()

    if (result.success && result.text) {
      voiceMessages.value.push({
        role: 'user',
        content: result.text,
      })

      await processUserResponse(result.text)
    } else {
      voiceStatus.value = 'Nem sikerült felismerni, próbáld újra'
    }
  } catch {
    voiceStatus.value = 'Hiba történt, próbáld újra'
  } finally {
    isVoiceProcessing.value = false
  }
}

const stopListening = () => {
  if (useWhisper.value) {
    stopWhisperRecording()
    return
  }

  if (!voiceRecognition) {
    return
  }

  shouldBeListening = false

  if (!isListening.value) {
    return
  }

  try {
    voiceRecognition.stop()
  } catch {
    // Failed to stop recognition
  }

  isListening.value = false
}

// Send current progress to parent (for progressive form filling)
const sendProgressToSellForm = () => {
  const resultData = {
    listingType: voiceConversationState.value.listingType,
    propertyType: voiceConversationState.value.propertyType,
    subcategory: voiceConversationState.value.subcategory,
    zipCode: voiceConversationState.value.zipCode,
    location: voiceConversationState.value.location,
    address: voiceConversationState.value.address,
    houseNumber: voiceConversationState.value.houseNumber,
    price: voiceConversationState.value.price,
    generatedTitle: voiceConversationState.value.generatedTitle,
    generatedDescription: voiceConversationState.value.generatedDescription,
    timestamp: Date.now(),
    isPartial: true,
  }

  fillFormFromAiData(resultData, true)
}

// Felhasználó válaszának feldolgozása
const processUserResponse = async (userText: string) => {
  // Ha a beszélgetés már befejeződött, ne dolgozzuk fel újra
  if (conversationCompleted.value) {
    return
  }

  const lowerText = userText.toLowerCase()
  let response = ''

  // 1. Első kérdés: eladni vagy kiadni?
  if (!voiceConversationState.value.listingType) {
    if (lowerText.includes('elad') || lowerText.includes('eladó') || lowerText.includes('eladás')) {
      voiceConversationState.value.listingType = 'sale'
      sendProgressToSellForm()
      response =
        'Rendben, eladásra szeretnéd hirdetni az ingatlanodat. Következő kérdés: Milyen típusú ingatlanról van szó? Ház vagy lakás?'
    } else if (
      lowerText.includes('kiad') ||
      lowerText.includes('kiadó') ||
      lowerText.includes('bérel') ||
      lowerText.includes('bérbe')
    ) {
      voiceConversationState.value.listingType = 'rent'
      sendProgressToSellForm()
      response =
        'Értem, kiadásra szeretnéd hirdetni az ingatlanodat. Következő kérdés: Milyen típusú ingatlanról van szó? Ház vagy lakás?'
    } else {
      response = 'Elnézést, nem értettem teljesen. Kérlek mondd el újra: eladni vagy kiadni szeretnéd?'
    }
  }
  // 2. Második kérdés: ház vagy lakás?
  else if (!voiceConversationState.value.propertyType) {
    if (
      lowerText.includes('ház') ||
      lowerText.includes('haz') ||
      lowerText.includes('családi') ||
      lowerText.includes('iker') ||
      lowerText.includes('sor')
    ) {
      voiceConversationState.value.propertyType = 'house'
      sendProgressToSellForm()

      if (Array.isArray(voiceHouseSubcategories.value) && voiceHouseSubcategories.value.length > 0) {
        const subcategoryList = voiceHouseSubcategories.value.map((sub) => sub.name).join(', ')
        const lastCommaIndex = subcategoryList.lastIndexOf(',')
        const formattedList =
          lastCommaIndex !== -1
            ? subcategoryList.substring(0, lastCommaIndex) + ' vagy' + subcategoryList.substring(lastCommaIndex + 1)
            : subcategoryList

        response = `Remek, házról van szó! Milyen típusú házról van szó? ${formattedList}?`
      } else {
        response = 'Remek, házról van szó! Köszönöm az információkat!'
      }
    } else if (
      lowerText.includes('lakás') ||
      lowerText.includes('lakas') ||
      lowerText.includes('tégla') ||
      lowerText.includes('panel')
    ) {
      voiceConversationState.value.propertyType = 'apartment'
      sendProgressToSellForm()

      if (Array.isArray(voiceApartmentSubcategories.value) && voiceApartmentSubcategories.value.length > 0) {
        const subcategoryList = voiceApartmentSubcategories.value.map((sub) => sub.name).join(', ')
        const lastCommaIndex = subcategoryList.lastIndexOf(',')
        const formattedList =
          lastCommaIndex !== -1
            ? subcategoryList.substring(0, lastCommaIndex) + ' vagy' + subcategoryList.substring(lastCommaIndex + 1)
            : subcategoryList

        response = `Értem, lakásról van szó! Milyen típusú lakásról van szó? ${formattedList}?`
      } else {
        response = 'Értem, lakásról van szó! Köszönöm az információkat!'
      }
    } else {
      response = 'Elnézést, nem értettem. Kérlek mondd el újra: ház vagy lakás?'
    }
  }
  // 3. Harmadik kérdés: alkategória (AI-alapú felismerés)
  else if (!voiceConversationState.value.subcategory) {
    const currentSubcategories =
      voiceConversationState.value.propertyType === 'house'
        ? voiceHouseSubcategories.value
        : voiceApartmentSubcategories.value

    if (Array.isArray(currentSubcategories) && currentSubcategories.length > 0) {
      try {
        // AI-alapú alkategória felismerés
        const matchResult = await $fetch<{ success: boolean; subcategoryId?: number }>('/api/ai/match-subcategory', {
          method: 'POST',
          body: {
            userText: userText,
            subcategories: currentSubcategories.map((sub) => ({ id: sub.id, name: sub.name })),
          },
        })

        if (matchResult.success && matchResult.subcategoryId) {
          const matchedSubcategory = currentSubcategories.find((sub) => sub.id === matchResult.subcategoryId)

          if (matchedSubcategory) {
            voiceConversationState.value.subcategory = matchedSubcategory.id
            sendProgressToSellForm()
            response = `Rendben, ${matchedSubcategory.name}! Következő kérdés: Hol található az ingatlan? Mondd el a négy számjegyű irányítószámot. Fontos: mondd egyesével a számjegyeket! Például ha az irányítószám kettő ezer száz, akkor mondd: kettő, egy, nulla, nulla.`
          } else {
            throw new Error('Matched subcategory not found')
          }
        } else {
          throw new Error('AI matching failed')
        }
      } catch {
        const subcategoryList = currentSubcategories.map((sub) => sub.name).join(', ')
        const lastCommaIndex = subcategoryList.lastIndexOf(',')
        const formattedList =
          lastCommaIndex !== -1
            ? subcategoryList.substring(0, lastCommaIndex) + ' vagy' + subcategoryList.substring(lastCommaIndex + 1)
            : subcategoryList

        response = `Elnézést, nem értettem. Kérlek válassz a következők közül: ${formattedList}?`
      }
    } else {
      response = 'Köszönöm az információkat!'
    }
  }
  // 4. Negyedik kérdés: irányítószám
  else if (!voiceConversationState.value.zipCode) {
    const zipCode = parseHungarianNumber(userText)

    if (zipCode && zipCode.length === 4) {
      voiceConversationState.value.zipCode = zipCode

      try {
        const config = useRuntimeConfig()
        const url = `${config.public.apiUrl}/public/v1/location/search-by-zip?zip=${zipCode}`
        const locationResponse = await $fetch<{ success: boolean; data?: { id: number; name: string; slug: string } }>(
          url
        )

        if (locationResponse.success && locationResponse.data) {
          voiceConversationState.value.location = locationResponse.data
          sendProgressToSellForm()
          // Megerősítést kérünk a felismert irányítószámra
          response = `Köszönöm! Felismertem az irányítószámot: ${zipCode}, és a város ${locationResponse.data.name}. Ez helyes?`
        } else {
          voiceConversationState.value.zipCode = undefined
          response =
            'Elnézést, ezt az irányítószámot nem találom az adatbázisban. Kérlek mondd el újra a négy számjegyű irányítószámot! Fontos: mondd egyesével a számjegyeket!'
        }
      } catch {
        voiceConversationState.value.zipCode = undefined
        response =
          'Elnézést, nem sikerült megtalálnom az irányítószámot. Kérlek mondd el újra a négy számjegyű irányítószámot!'
      }
    } else {
      response =
        'Elnézést, nem értettem az irányítószámot. Kérlek mondd el újra a négy számjegyű irányítószámot! Fontos: mondd egyesével a számjegyeket!'
    }
  }
  // 4.5. Irányítószám megerősítése
  else if (voiceConversationState.value.zipCode && !voiceConversationState.value.zipCodeConfirmed) {
    const lowerText = userText.toLowerCase()

    // Ellenőrizzük, hogy helyes-e vagy sem
    if (
      lowerText.includes('igen') ||
      lowerText.includes('helyes') ||
      lowerText.includes('jó') ||
      lowerText.includes('rendben')
    ) {
      voiceConversationState.value.zipCodeConfirmed = true
      response = 'Köszönöm! Mi a pontos cím? Utca és házszám.'
    } else if (
      lowerText.includes('nem') ||
      lowerText.includes('rossz') ||
      lowerText.includes('hibás') ||
      lowerText.includes('javít')
    ) {
      // Törljük az irányítószámot és kérjük újra
      voiceConversationState.value.zipCode = undefined
      voiceConversationState.value.location = undefined
      response = 'Rendben, akkor kérlek mondd el újra az irányítószámot! Fontos: mondd egyesével a négy számjegyet!'
    } else {
      // Nem értettük a választ, kérjük újra
      response = `Az irányítószám ${voiceConversationState.value.zipCode}, és a város ${voiceConversationState.value.location?.name}. Helyes? Mondd azt, hogy igen vagy nem.`
    }
  }
  // 5. Ötödik kérdés: pontos cím (utca, házszám)
  else if (!voiceConversationState.value.address) {
    // Intelligens szétválasztás: utca és házszám
    // "csoronika dűlő 4" → utca: "csoronika dűlő", házszám: "4"
    // "Fő utca 12" → utca: "Fő utca", házszám: "12"
    // "Petőfi út 3/A" → utca: "Petőfi út", házszám: "3/A"
    // "Petőfi út 19 per b" → utca: "Petőfi út", házszám: "19/B"

    // Először konvertáljuk a "per" szót "/" jelre (speech recognition probléma)
    const cleanedText = userText.replace(/(\d+)\s*per\s*([a-záéíóöőúüű])/gi, '$1/$2')

    let street = cleanedText
    let houseNumber = ''

    // Regex: keressük az utolsó számcsoportot (opcionálisan betűvel/perrel)
    // Példa: "4", "12", "3/A", "5 B", "négy"
    const houseNumberMatch = cleanedText.match(/(\d+[\s/]*[A-Za-z]?|\w+)$/i)

    if (houseNumberMatch) {
      houseNumber = houseNumberMatch[1].trim()
      street = cleanedText.substring(0, houseNumberMatch.index).trim()

      // Uppercase-eljük a betűt ha van (pl. "19/b" → "19/B")
      houseNumber = houseNumber.replace(/([/\s])([a-záéíóöőúüű])/gi, (_match, sep, letter) => {
        return sep + letter.toUpperCase()
      })

      // Ha a házszám szöveg (pl. "négy"), alakítsuk számmá
      const parsedHouseNumber = parseHungarianNumber(houseNumber)
      if (parsedHouseNumber) {
        houseNumber = parsedHouseNumber
      }
    }

    voiceConversationState.value.address = street
    voiceConversationState.value.houseNumber = houseNumber
    sendProgressToSellForm()

    if (voiceConversationState.value.listingType === 'sale') {
      response =
        'Rendben, rögzítettem a címet. Mennyiért szeretnéd eladni az ingatlanodat? Mondd meg az árat forintban. Például: huszonkilenc millió, huszonkilenc és fél millió, vagy huszonkilenc millió hatszázezer forint.'
    } else {
      response =
        'Rendben, rögzítettem a címet. Mennyiért szeretnéd kiadni az ingatlanodat? Mondd meg a havi bérleti díjat forintban. Például: kétszázezer forint vagy kétszáz ezer forint.'
    }
  }
  // 6. Hatodik kérdés: ár
  else if (!voiceConversationState.value.price) {
    const priceText = userText.toLowerCase()

    // Használjuk az új parseHungarianPrice függvényt
    const finalPrice = parseHungarianPrice(priceText)

    if (finalPrice && finalPrice > 0) {
      voiceConversationState.value.price = finalPrice
      sendProgressToSellForm()

      // Formázzuk az árat olvasható formátumba
      const formattedPrice = new Intl.NumberFormat('hu-HU').format(finalPrice)

      if (voiceConversationState.value.listingType === 'sale') {
        response = `Rendben, az ingatlan ára ${formattedPrice} forint.`
      } else {
        response = `Rendben, a havi bérleti díj ${formattedPrice} forint.`
      }

      // Generáljuk a címet és leírást ChatGPT-vel
      try {
        const titleResponse = await $fetch<{ success: boolean; title?: string }>('/api/ai/generate-title', {
          method: 'POST',
          body: {
            listingType: voiceConversationState.value.listingType,
            propertyType: voiceConversationState.value.propertyType,
            subcategory: voiceConversationState.value.subcategory,
            location: voiceConversationState.value.location?.name,
            address: voiceConversationState.value.address,
            price: voiceConversationState.value.price,
          },
        })

        if (titleResponse.success && titleResponse.title) {
          voiceConversationState.value.generatedTitle = titleResponse.title

          // Track AI usage for title generation
          sellForm.value.ai_meta.is_title_ai_generated = true
          sellForm.value.ai_meta.ai_title_generated_at = new Date().toISOString()

          sendProgressToSellForm()
          response += ` Kész! A javasolt cím: ${titleResponse.title}.`
        } else {
          response += ' Köszönöm az adatokat!'
        }

        // Generáljuk a leírást is
        try {
          const descriptionResponse = await $fetch<{ success: boolean; suggestion?: string }>(
            '/api/properties/suggestions',
            {
              method: 'POST',
              body: {
                suggestionType: 'description',
                type: voiceConversationState.value.propertyType === 'house' ? 'Ház' : 'Lakás',
                title: voiceConversationState.value.generatedTitle || '',
                price: voiceConversationState.value.price?.toString() || '',
                location: voiceConversationState.value.location?.name || '',
                attributes: {},
              },
            }
          )

          if (descriptionResponse.success && descriptionResponse.suggestion) {
            // Parse the first description option from "OPTION 1: ... OPTION 2: ..."
            const parts = descriptionResponse.suggestion.split(/OPTION \d+:/i).filter((part) => part.trim())
            const firstDescription = parts[0]?.trim() || descriptionResponse.suggestion

            voiceConversationState.value.generatedDescription = firstDescription

            // Track AI usage for description generation
            sellForm.value.ai_meta.is_description_ai_generated = true
            sellForm.value.ai_meta.ai_description_generated_at = new Date().toISOString()

            sendProgressToSellForm()
            response += ' A leírást is elkészítettem. Köszönöm, minden adatot rögzítettem!'
          } else {
            response += ' Köszönöm, minden adatot rögzítettem!'
          }
        } catch {
          response += ' Köszönöm, minden adatot rögzítettem!'
        }
      } catch {
        response += ' Köszönöm, minden adatot rögzítettem!'
      }
    } else {
      response = 'Elnézést, nem értettem az árat. Kérlek mondd el újra!'
    }
  }

  // Ha nincs válasz (minden ki van töltve), ne folytassuk
  if (!response) {
    return
  }

  // Assistant válasz hozzáadása
  voiceMessages.value.push({
    role: 'assistant',
    content: response,
  })

  voiceStatus.value = 'Felolvasás...'

  // Hang felolvasása
  try {
    await speak(response)

    // Ha még vannak kérdések
    if (
      !voiceConversationState.value.listingType ||
      !voiceConversationState.value.propertyType ||
      !voiceConversationState.value.subcategory ||
      !voiceConversationState.value.zipCode ||
      !voiceConversationState.value.zipCodeConfirmed ||
      !voiceConversationState.value.address ||
      !voiceConversationState.value.price
    ) {
      if (useWhisper.value) {
        isVoiceProcessing.value = false

        await new Promise((resolve) => setTimeout(resolve, 500))
        voiceStatus.value = 'Nyomd meg a gombot a válaszhoz'
      } else {
        voiceStatus.value = 'Hallgatlak...'
      }
    } else {
      // Beszélgetés vége - flag beállítása, hogy ne dolgozza fel többször
      conversationCompleted.value = true
      isVoiceProcessing.value = false
      stopListening()
      voiceStatus.value = 'Kész!'

      const resultData = {
        listingType: voiceConversationState.value.listingType,
        propertyType: voiceConversationState.value.propertyType,
        subcategory: voiceConversationState.value.subcategory,
        zipCode: voiceConversationState.value.zipCode,
        location: voiceConversationState.value.location,
        address: voiceConversationState.value.address,
        price: voiceConversationState.value.price,
        generatedTitle: voiceConversationState.value.generatedTitle,
        generatedDescription: voiceConversationState.value.generatedDescription,
        timestamp: Date.now(),
      }

      // Final completion - fill form and close
      fillFormFromAiData(resultData, false)
    }
  } catch {
    voiceStatus.value = 'Hiba történt'
    isVoiceProcessing.value = false
  }
}

// Voice assistant bezárása
const closeVoiceAssistant = () => {
  // Töröljük a leállítási timer-t, ha be van állítva
  if (stopRecordingTimer) {
    clearTimeout(stopRecordingTimer)
    stopRecordingTimer = null
  }

  stopListening()

  isSpeaking.value = false
  isVoiceProcessing.value = false
  showVoiceAssistant.value = false
  voiceMessages.value = []
  voiceStatus.value = ''
  voiceConversationState.value = {}
  conversationCompleted.value = false
}

// Helper function to fill form from AI data
const fillFormFromAiData = (
  data: {
    listingType?: string
    propertyType?: string
    subcategory?: number
    location?: { id: number; name: string; slug: string }
    zipCode?: string
    address?: string
    houseNumber?: string
    price?: number
    generatedTitle?: string
    generatedDescription?: string
  },
  isPartial: boolean = false
) => {
  // Map listingType: 'sale' or 'rent'
  if (data.listingType) {
    sellForm.value.listingType = data.listingType
  }

  // Map propertyType to category ID
  // house -> 19, apartment -> 18 (based on subcategories structure)
  if (data.propertyType === 'house') {
    sellForm.value.type = 19
  } else if (data.propertyType === 'apartment') {
    sellForm.value.type = 18
  }

  // Map subcategory ID
  if (data.subcategory) {
    sellForm.value.subcategory = data.subcategory
  }

  // Map location
  if (data.location) {
    sellForm.value.location = data.location.id
    sellForm.value.address.location = data.location
  }

  // Map zipCode
  if (data.zipCode) {
    sellForm.value.address.zip = data.zipCode
  }

  // Map address (street)
  if (data.address) {
    sellForm.value.address.street = data.address
  }

  // Map house number
  if (data.houseNumber) {
    sellForm.value.address.houseNumber = data.houseNumber
  }

  // Map price
  if (data.price) {
    sellForm.value.price.amount = data.price.toString()
  }

  // Map generated title
  if (data.generatedTitle) {
    sellForm.value.title = data.generatedTitle
  }

  // Map generated description
  if (data.generatedDescription) {
    sellForm.value.description = data.generatedDescription
  }

  // Only close modal and show alert if this is the final completion
  if (!isPartial) {
    // Close modal
    showVoiceAssistant.value = false

    // Show success message
    setTimeout(() => {
      alert('✅ Az űrlap kitöltve a hanggal rögzített adatokkal! Kérlek, ellenőrizd át az adatokat.')
    }, 300)
  }
}

// Path selector modal — controlled by feature flag
const { isEnabled } = useFeatureFlags()
const showPathModal = ref(isEnabled('path_selector_modal'))

const handlePathModalClose = () => {
  showPathModal.value = false
}

const handleSelectSelf = () => {
  showPathModal.value = false
}

// Check for AI chat result on mount
onMounted(async () => {
  if (typeof window !== 'undefined') {
    // Initialize Lottie animation for AI button
    if (lottieContainer.value) {
      lottie.loadAnimation({
        container: lottieContainer.value,
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: 'https://assets-v2.lottiefiles.com/a/97fc9faa-117f-11ee-a3b3-5fb6ab9865dc/Ln634Ghild.json', // Robot greeting animation
      })
    }

    // Detect iOS Safari for Whisper API
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent)
    const isSafari = /Safari/.test(navigator.userAgent) && !/Chrome/.test(navigator.userAgent)

    if (isIOS && isSafari) {
      useWhisper.value = true
    } else {
      // Initialize Web Speech API for non-iOS devices
      initializeWebSpeechAPI()
    }

    // Load voice assistant subcategories
    try {
      const config = useRuntimeConfig()

      // Fetch house subcategories (category_id = 19)
      const houseResponse = await $fetch<VoiceSubcategoryItem[] | { data: VoiceSubcategoryItem[] }>(
        `${config.public.apiUrl}/public/v1/category/19/subcategories`
      )
      voiceHouseSubcategories.value = Array.isArray(houseResponse) ? houseResponse : houseResponse?.data || []

      // Fetch apartment subcategories (category_id = 18)
      const apartmentResponse = await $fetch<VoiceSubcategoryItem[] | { data: VoiceSubcategoryItem[] }>(
        `${config.public.apiUrl}/public/v1/category/18/subcategories`
      )
      voiceApartmentSubcategories.value = Array.isArray(apartmentResponse)
        ? apartmentResponse
        : apartmentResponse?.data || []
    } catch {
      // Failed to load voice assistant subcategories
    }
  }
})
</script>

<style scoped>
/* No complex transitions needed - using simple CSS transitions on elements */
</style>
