<template>
  <aside
    :class="[
      'fixed left-0 top-0 z-50 flex h-screen flex-col overflow-y-hidden border-r border-gray-200 bg-white duration-300 ease-linear dark:border-gray-700 dark:bg-gray-900',
      isExpanded || isHovered ? 'w-72' : 'lg:w-20 w-72',
      isMobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
    ]"
    @mouseenter="setHovered(true)"
    @mouseleave="setHovered(false)"
  >
    <!-- Logo -->
    <div class="flex items-center justify-between gap-2 px-6 py-5.5 lg:py-6.5">
      <NuxtLink to="/" class="flex items-center gap-2">
        <img src="~/assets/logo.svg" alt="Inki" class="h-8 w-8" />
        <span
          v-show="isExpanded || isHovered"
          class="text-xl font-semibold text-gray-900 transition-opacity duration-200 dark:text-white"
        >
          Inki Admin
        </span>
      </NuxtLink>
      <button class="block lg:hidden text-gray-600 dark:text-white" @click="toggleMobileSidebar">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Menu -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
      <nav :class="['mt-5 py-4', isExpanded || isHovered ? 'px-4 lg:px-6' : 'px-2 lg:px-2']">
        <!-- Main Menu -->
        <div>
          <h3
            v-show="isExpanded || isHovered"
            class="mb-4 ml-4 text-sm font-medium text-gray-500 uppercase dark:text-gray-400"
          >
            Menü
          </h3>
          <ul class="mb-6 flex flex-col gap-1.5">
            <!-- Dashboard -->
            <li>
              <NuxtLink
                to="/"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActive('/') && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Irányítópult</span>
              </NuxtLink>
            </li>

            <!-- Ingatlanok -->
            <li>
              <button
                :class="[
                  'group relative flex w-full items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/ingatlan']) &&
                    !isActiveGroup(['/ingatlan/kiemelt', '/ingatlan/kiemelesi-tipusok']) &&
                    'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
                @click="toggleSubmenu('ingatlan')"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Ingatlanok</span>
                <svg
                  v-show="isExpanded || isHovered"
                  :class="['ml-auto h-5 w-5 transition-transform', isSubmenuOpen('ingatlan') && 'rotate-180']"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div
                v-show="(isExpanded || isHovered) && isSubmenuOpen('ingatlan')"
                class="mt-1.5 ml-4 flex flex-col gap-1"
              >
                <NuxtLink to="/ingatlan" :class="submenuItemClassExact('/ingatlan')">Összes</NuxtLink>
                <NuxtLink
                  to="/ingatlan?status=pending_admin_review"
                  :class="submenuItemClassQuery('/ingatlan', 'status', 'pending_admin_review')"
                  >Ellenőrzésre vár</NuxtLink
                >
                <NuxtLink
                  to="/ingatlan?status=approved"
                  :class="submenuItemClassQuery('/ingatlan', 'status', 'approved')"
                  >Ellenőrzött</NuxtLink
                >
                <NuxtLink
                  to="/ingatlan?status=returned_to_draft"
                  :class="submenuItemClassQuery('/ingatlan', 'status', 'returned_to_draft')"
                  >Visszaküldött</NuxtLink
                >
                <NuxtLink
                  to="/ingatlan?status=archived"
                  :class="submenuItemClassQuery('/ingatlan', 'status', 'archived')"
                  >Törölt</NuxtLink
                >
              </div>
            </li>

            <!-- Kiemelések -->
            <li>
              <button
                :class="[
                  'group relative flex w-full items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/ingatlan/kiemelt', '/ingatlan/kiemelesi-tipusok']) &&
                    'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
                @click="toggleSubmenu('kiemelesek')"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Kiemelések</span>
                <svg
                  v-show="isExpanded || isHovered"
                  :class="['ml-auto h-5 w-5 transition-transform', isSubmenuOpen('kiemelesek') && 'rotate-180']"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div
                v-show="(isExpanded || isHovered) && isSubmenuOpen('kiemelesek')"
                class="mt-1.5 ml-4 flex flex-col gap-1"
              >
                <NuxtLink to="/ingatlan/kiemelt" :class="submenuItemClass('/ingatlan/kiemelt')"
                  >Kiemelt ingatlanok</NuxtLink
                >
                <NuxtLink to="/ingatlan/kiemelesi-tipusok" :class="submenuItemClass('/ingatlan/kiemelesi-tipusok')"
                  >Kiemelési típusok</NuxtLink
                >
              </div>
            </li>

            <!-- Users -->
            <li>
              <NuxtLink
                to="/users"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/users']) && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Felhasználók</span>
              </NuxtLink>
            </li>

            <!-- Companies -->
            <li>
              <NuxtLink
                to="/companies"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/companies']) && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Cégek</span>
              </NuxtLink>
            </li>

            <!-- Hírlevelek -->
            <li>
              <button
                :class="[
                  'group relative flex w-full items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/hirlevelek']) && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
                @click="toggleSubmenu('hirlevelek')"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Hírlevelek</span>
                <svg
                  v-show="isExpanded || isHovered"
                  :class="['ml-auto h-5 w-5 transition-transform', isSubmenuOpen('hirlevelek') && 'rotate-180']"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div
                v-show="(isExpanded || isHovered) && isSubmenuOpen('hirlevelek')"
                class="mt-1.5 ml-4 flex flex-col gap-1"
              >
                <NuxtLink to="/hirlevelek" :class="submenuItemClass('/hirlevelek')">Kampányok</NuxtLink>
                <NuxtLink to="/hirlevelek/feliratkozok" :class="submenuItemClass('/hirlevelek/feliratkozok')"
                  >Feliratkozók</NuxtLink
                >
                <NuxtLink to="/hirlevelek/automatizaciok" :class="submenuItemClass('/hirlevelek/automatizaciok')"
                  >Automatizációk</NuxtLink
                >
                <NuxtLink to="/email-sablonok" :class="submenuItemClass('/email-sablonok')">Email sablonok</NuxtLink>
              </div>
            </li>

            <!-- Riportok -->
            <li>
              <NuxtLink
                to="/riportok"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActive('/riportok') && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Riportok</span>
              </NuxtLink>
            </li>
          </ul>
        </div>

        <!-- CMS -->
        <div>
          <h3
            v-show="isExpanded || isHovered"
            class="mb-4 ml-4 text-sm font-medium text-gray-500 uppercase dark:text-gray-400"
          >
            Tartalom
          </h3>
          <ul class="mb-6 flex flex-col gap-1.5">
            <!-- Blog -->
            <li>
              <NuxtLink
                to="/cms/blog"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/cms/blog']) && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Blog</span>
              </NuxtLink>
            </li>

            <!-- Statikus oldalak -->
            <li>
              <NuxtLink
                to="/cms/oldalak"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActive('/cms/oldalak') && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Oldalak</span>
              </NuxtLink>
            </li>

            <!-- Landing Pages -->
            <li>
              <NuxtLink
                to="/landing-pages"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/landing-pages']) && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Landing oldalak</span>
              </NuxtLink>
            </li>

            <!-- Nyitólap -->
            <li>
              <NuxtLink
                to="/nyitolap-szerkeszto"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActive('/nyitolap-szerkeszto') && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Nyitólap</span>
              </NuxtLink>
            </li>
          </ul>
        </div>

        <!-- Settings -->
        <div>
          <h3
            v-show="isExpanded || isHovered"
            class="mb-4 ml-4 text-sm font-medium text-gray-500 uppercase dark:text-gray-400"
          >
            Beállítások
          </h3>
          <ul class="mb-6 flex flex-col gap-1.5">
            <!-- Hirdetés adatok -->
            <li>
              <button
                :class="[
                  'group relative flex w-full items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup([
                    '/listings/settings/categories',
                    '/listings/settings/subcategories',
                    '/listings/settings/attributes',
                    '/listings/settings/counties',
                    '/listings/settings/locations',
                    '/listings/settings/districts',
                  ]) && 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
                @click="toggleSubmenu('settings-data')"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Hirdetés adatok</span>
                <svg
                  v-show="isExpanded || isHovered"
                  :class="['ml-auto h-5 w-5 transition-transform', isSubmenuOpen('settings-data') && 'rotate-180']"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div
                v-show="(isExpanded || isHovered) && isSubmenuOpen('settings-data')"
                class="mt-1.5 ml-4 flex flex-col gap-1"
              >
                <NuxtLink to="/listings/settings/categories" :class="submenuItemClass('/listings/settings/categories')"
                  >Kategóriák</NuxtLink
                >
                <NuxtLink
                  to="/listings/settings/subcategories"
                  :class="submenuItemClass('/listings/settings/subcategories')"
                  >Alkategóriák</NuxtLink
                >
                <NuxtLink to="/listings/settings/attributes" :class="submenuItemClass('/listings/settings/attributes')"
                  >Attribútumok</NuxtLink
                >
                <NuxtLink to="/listings/settings/counties" :class="submenuItemClass('/listings/settings/counties')"
                  >Megyék</NuxtLink
                >
                <NuxtLink to="/listings/settings/locations" :class="submenuItemClass('/listings/settings/locations')"
                  >Települések</NuxtLink
                >
                <NuxtLink to="/listings/settings/districts" :class="submenuItemClass('/listings/settings/districts')"
                  >Városrészek</NuxtLink
                >
              </div>
            </li>

            <!-- Funkció kapcsolók -->
            <li>
              <NuxtLink
                to="/beallitasok/feature-flags"
                :class="[
                  'group relative flex items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActive('/beallitasok/feature-flags') &&
                    'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Funkció kapcsolók</span>
              </NuxtLink>
            </li>

            <!-- Munkafolyamatok -->
            <li>
              <button
                :class="[
                  'group relative flex w-full items-center gap-2.5 rounded-lg py-2 font-medium text-gray-700 duration-300 ease-in-out hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800',
                  isExpanded || isHovered ? 'px-4' : 'px-4 justify-center',
                  isActiveGroup(['/listings/settings/review-templates', '/ingatlan/takaritas']) &&
                    'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white',
                ]"
                @click="toggleSubmenu('settings-workflow')"
              >
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
                  />
                </svg>
                <span v-show="isExpanded || isHovered">Munkafolyamatok</span>
                <svg
                  v-show="isExpanded || isHovered"
                  :class="['ml-auto h-5 w-5 transition-transform', isSubmenuOpen('settings-workflow') && 'rotate-180']"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div
                v-show="(isExpanded || isHovered) && isSubmenuOpen('settings-workflow')"
                class="mt-1.5 ml-4 flex flex-col gap-1"
              >
                <NuxtLink
                  to="/listings/settings/review-templates"
                  :class="submenuItemClass('/listings/settings/review-templates')"
                  >Ellenőrzési sablonok</NuxtLink
                >
                <NuxtLink to="/ingatlan/takaritas" :class="submenuItemClass('/ingatlan/takaritas')">
                  <span class="flex items-center gap-2">
                    <svg class="h-3.5 w-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      />
                    </svg>
                    Takarítás
                  </span>
                </NuxtLink>
              </div>
            </li>
          </ul>
        </div>
      </nav>
    </div>
  </aside>
</template>

<script setup lang="ts">
const route = useRoute();
const { isExpanded, isMobileOpen, isHovered, setHovered, toggleMobileSidebar, toggleSubmenu, isSubmenuOpen } =
  useSidebar();

const isActive = (path: string) => {
  if (path === '/') {
    return route.path === '/';
  }
  return route.path === path;
};

const isActiveGroup = (paths: string[]) => {
  return paths.some((path) => route.path.startsWith(path));
};

const submenuItemClass = (path: string) => {
  const base =
    'block rounded-lg py-2 px-4 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white';
  return route.path === path || route.path.startsWith(path + '/')
    ? `${base} bg-gray-100 text-gray-900 dark:bg-gray-800/50 dark:text-white`
    : base;
};

const submenuItemClassExact = (path: string) => {
  const base =
    'block rounded-lg py-2 px-4 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white';
  // Only match if path is exact AND no query params (or status query is empty)
  const isExactMatch = route.path === path && !route.query.status;
  return isExactMatch ? `${base} bg-gray-100 text-gray-900 dark:bg-gray-800/50 dark:text-white` : base;
};

const submenuItemClassQuery = (path: string, queryKey: string, queryValue: string) => {
  const base =
    'block rounded-lg py-2 px-4 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white';
  const isMatch = route.path === path && route.query[queryKey] === queryValue;
  return isMatch ? `${base} bg-gray-100 text-gray-900 dark:bg-gray-800/50 dark:text-white` : base;
};
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
