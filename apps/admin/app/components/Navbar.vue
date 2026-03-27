<template>
  <header class="px-4 md:px-12">
    <div class="py-4">
      <div class="flex items-center justify-between">
        <!-- Logo -->
        <NuxtLink to="/" class="flex items-center space-x-3 z-50">
          <div class="bg-white border-gray-200 h-10 w-10 md:h-12 md:w-12 rounded-2xl flex">
            <img src="~/assets/logo.svg" class="h-6 md:h-8 mx-auto mt-2" />
          </div>
          <div class="hidden sm:block">
            <h1 class="text-base md:text-lg font-semibold text-slate-900">Inki Admin</h1>
          </div>
        </NuxtLink>

        <!-- Mobile Menu Button -->
        <button
          class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors z-50"
          :class="{ 'bg-gray-100': mobileMenuOpen }"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <Icon :name="mobileMenuOpen ? 'i-lucide-x' : 'i-lucide-menu'" class="w-6 h-6 text-slate-700" />
        </button>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center justify-between space-x-8 w-full ml-8">
          <!-- Navigation -->
          <nav class="flex items-center justify-center space-x-1 grow">
            <!-- Dashboard -->
            <NuxtLink
              to="/"
              class="px-5 py-4 text-sm font-medium rounded-full transition-colors"
              :class="isActive('/') ? 'bg-black text-white' : 'text-slate-700 hover:bg-white hover:text-primary'"
            >
              <div class="flex items-center space-x-2">
                <span>{{ $t('nav.dashboard') }}</span>
              </div>
            </NuxtLink>

            <!-- Properties Dropdown -->
            <div class="relative" @mouseenter="openDropdown = 'properties'" @mouseleave="openDropdown = null">
              <button
                class="px-5 py-4 text-sm font-medium rounded-full transition-colors flex items-center space-x-1"
                :class="
                  isActiveSection('/ingatlan')
                    ? 'bg-black text-white'
                    : 'text-slate-700 hover:bg-white hover:text-primary'
                "
              >
                <span>{{ $t('nav.properties') }}</span>
                <Icon name="i-lucide-chevron-down" class="w-3 h-3" />
              </button>

              <div
                v-if="openDropdown === 'properties'"
                class="absolute top-12 left-0 mt-1 w-48 gap-y-2 flex flex-col py-2 z-50"
              >
                <NuxtLink
                  to="/ingatlan"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.all_properties') }}
                </NuxtLink>
                <NuxtLink
                  to="/ingatlan/kiemelt"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-star" class="w-4 h-4 text-amber-500" />
                  {{ $t('nav.featured_properties') }}
                </NuxtLink>
                <NuxtLink
                  to="/ingatlan/kiemelesi-tipusok"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-sparkles" class="w-4 h-4 text-purple-500" />
                  Kiemelési típusok
                </NuxtLink>
                <NuxtLink
                  to="/projektek"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-folder-kanban" class="w-4 h-4 text-blue-500" />
                  Projektek
                </NuxtLink>
              </div>
            </div>

            <!-- Listings Dropdown -->
            <div class="relative" @mouseenter="openDropdown = 'listings'" @mouseleave="openDropdown = null">
              <button
                class="px-5 py-4 text-sm font-medium rounded-full transition-colors flex items-center space-x-1"
                :class="
                  isActiveSection('/listings')
                    ? 'bg-black text-white'
                    : 'text-slate-700 hover:bg-white hover:text-primary'
                "
              >
                <span>{{ $t('nav.listings') }}</span>
                <Icon name="i-lucide-chevron-down" class="w-3 h-3" />
              </button>

              <div
                v-if="openDropdown === 'listings'"
                class="absolute top-12 left-0 mt-1 w-48 gap-y-2 flex flex-col py-2 z-50"
              >
                <NuxtLink
                  to="/listings/settings/counties"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.counties') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/locations"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.locations') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/attributes"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.attributes') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/categories"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.categories') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/subcategories"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.subcategories') }}
                </NuxtLink>
              </div>
            </div>

            <!-- Companies -->
            <NuxtLink
              to="/companies"
              class="px-5 py-4 text-sm font-medium rounded-full transition-colors"
              :class="
                isActive('/companies') ? 'bg-black text-white' : 'text-slate-700 hover:bg-white hover:text-primary'
              "
            >
              <div class="flex items-center space-x-2">
                <Icon name="i-lucide-building" class="w-4 h-4" />
                <span>{{ $t('nav.companies') }}</span>
              </div>
            </NuxtLink>

            <!-- Users -->
            <NuxtLink
              to="/users"
              class="px-5 py-4 text-sm font-medium rounded-full transition-colors"
              :class="isActive('/users') ? 'bg-black text-white' : 'text-slate-700 hover:bg-white hover:text-primary'"
            >
              <div class="flex items-center space-x-2">
                <Icon name="i-lucide-users" class="w-4 h-4" />
                <span>{{ $t('nav.users') }}</span>
              </div>
            </NuxtLink>

            <!-- CMS Dropdown -->
            <div class="relative" @mouseenter="openDropdown = 'cms'" @mouseleave="openDropdown = null">
              <button
                class="px-5 py-4 text-sm font-medium rounded-full transition-colors flex items-center space-x-1"
                :class="
                  isActiveSection('/cms') ? 'bg-black text-white' : 'text-slate-700 hover:bg-white hover:text-primary'
                "
              >
                <Icon name="i-lucide-edit-3" class="w-4 h-4" />
                <span>{{ $t('nav.cms') }}</span>
                <Icon name="i-lucide-chevron-down" class="w-3 h-3" />
              </button>

              <div
                v-if="openDropdown === 'cms'"
                class="absolute top-12 left-0 mt-1 w-56 gap-y-2 flex flex-col py-2 z-50"
              >
                <NuxtLink
                  to="/nyitolap-szerkeszto"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-layout-dashboard" class="w-4 h-4 text-blue-500" />
                  Nyitólap szerkesztő
                </NuxtLink>
                <NuxtLink
                  to="/landing-pages"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-file-text" class="w-4 h-4 text-green-500" />
                  Landing Page-ek
                </NuxtLink>
                <NuxtLink
                  to="/cms/blog"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.blog') }}
                </NuxtLink>
                <NuxtLink
                  to="/cms/news"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50"
                >
                  {{ $t('nav.news') }}
                </NuxtLink>
                <NuxtLink
                  to="/email-sablonok"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-mail" class="w-4 h-4 text-purple-500" />
                  Email sablonok
                </NuxtLink>
                <NuxtLink
                  to="/hirlevelek"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-send" class="w-4 h-4 text-orange-500" />
                  Hírlevelek
                </NuxtLink>
                <NuxtLink
                  to="/hirlevelek/automatizaciok"
                  class="block px-5 py-3 backdrop-blur-md text-sm bg-white/40 border border-white/80 rounded-full text-slate-700 hover:bg-slate-50 flex items-center gap-2"
                >
                  <Icon name="i-lucide-zap" class="w-4 h-4 text-yellow-500" />
                  Automatizációk
                </NuxtLink>
              </div>
            </div>

            <!-- Reports -->
            <NuxtLink
              to="/riportok"
              class="px-5 py-4 text-sm font-medium rounded-full transition-colors flex items-center space-x-2"
              :class="
                isActive('/riportok') ? 'bg-black text-white' : 'text-slate-700 hover:bg-white hover:text-primary'
              "
            >
              <Icon name="i-lucide-bar-chart-2" class="w-4 h-4" />
              <span>Riportok</span>
            </NuxtLink>

            <!-- Settings Dropdown -->
            <div class="relative" @mouseenter="openDropdown = 'settings'" @mouseleave="openDropdown = null">
              <button
                class="px-5 py-4 text-sm font-medium rounded-full transition-colors flex items-center space-x-1 text-black hover:bg-white"
              >
                <Icon name="i-lucide-settings" class="w-4 h-4" />
                <Icon name="i-lucide-chevron-down" class="w-3 h-3" />
              </button>

              <div
                v-if="openDropdown === 'settings'"
                class="absolute top-full left-0 mt-1 w-48 bg-white border border-slate-200 rounded-lg shadow-lg py-1 z-50"
              >
                <button class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                  {{ $t('nav.settings') }}
                </button>
                <button class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                  Profil
                </button>
                <button
                  class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                  @click="logout"
                >
                  {{ $t('nav.logout') }}
                </button>
              </div>
            </div>
          </nav>

          <!-- Right: Actions & User -->
          <div class="flex items-center justify-end space-x-3">
            <!-- Notifications -->
            <button class="p-2 hover:bg-slate-50 rounded-lg transition-colors relative">
              <Icon name="i-lucide-bell" class="w-5 h-5 text-slate-600" />
              <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
            </button>

            <!-- User Menu -->
            <div class="flex items-center space-x-3 pl-3 border-l border-slate-200">
              <div
                class="w-9 h-9 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-sm"
              >
                <span class="text-white text-sm font-semibold">{{ userInitials }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Mobile Navigation Menu -->
      <transition
        enter-active-class="transition-all duration-300 ease-out"
        enter-from-class="opacity-0 -translate-y-4"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition-all duration-200 ease-in"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 -translate-y-4"
      >
        <div
          v-if="mobileMenuOpen"
          class="md:hidden fixed inset-0 top-[72px] bg-gradient-to-br from-[#E5FEFC] to-[#D7E2F7] z-40 overflow-y-auto"
        >
          <nav class="p-4 space-y-2">
            <!-- Dashboard -->
            <NuxtLink
              to="/"
              class="block px-4 py-3 rounded-xl font-medium transition-colors"
              :class="isActive('/') ? 'bg-black text-white' : 'bg-white/40 text-slate-700 hover:bg-white'"
              @click="mobileMenuOpen = false"
            >
              <div class="flex items-center space-x-3">
                <Icon name="i-lucide-layout-dashboard" class="w-5 h-5" />
                <span>{{ $t('nav.dashboard') }}</span>
              </div>
            </NuxtLink>

            <!-- Properties -->
            <div>
              <button
                class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors"
                :class="
                  isActiveSection('/ingatlan') ? 'bg-black text-white' : 'bg-white/40 text-slate-700 hover:bg-white'
                "
                @click="toggleMobileSection('properties')"
              >
                <div class="flex items-center space-x-3">
                  <Icon name="i-lucide-building-2" class="w-5 h-5" />
                  <span>{{ $t('nav.properties') }}</span>
                </div>
                <Icon
                  name="i-lucide-chevron-down"
                  class="w-4 h-4 transition-transform"
                  :class="{ 'rotate-180': mobileSections.properties }"
                />
              </button>
              <div v-if="mobileSections.properties" class="mt-2 ml-4 space-y-1">
                <NuxtLink
                  to="/ingatlan"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.all_properties') }}
                </NuxtLink>
                <NuxtLink
                  to="/ingatlan/kiemelt"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-star" class="w-4 h-4 text-amber-500" />
                  {{ $t('nav.featured_properties') }}
                </NuxtLink>
                <NuxtLink
                  to="/ingatlan/kiemelesi-tipusok"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-sparkles" class="w-4 h-4 text-purple-500" />
                  Kiemelési típusok
                </NuxtLink>
                <NuxtLink
                  to="/projektek"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-folder-kanban" class="w-4 h-4 text-blue-500" />
                  Projektek
                </NuxtLink>
              </div>
            </div>

            <!-- Listings -->
            <div>
              <button
                class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors"
                :class="
                  isActiveSection('/listings') ? 'bg-black text-white' : 'bg-white/40 text-slate-700 hover:bg-white'
                "
                @click="toggleMobileSection('listings')"
              >
                <div class="flex items-center space-x-3">
                  <Icon name="i-lucide-list" class="w-5 h-5" />
                  <span>{{ $t('nav.listings') }}</span>
                </div>
                <Icon
                  name="i-lucide-chevron-down"
                  class="w-4 h-4 transition-transform"
                  :class="{ 'rotate-180': mobileSections.listings }"
                />
              </button>
              <div v-if="mobileSections.listings" class="mt-2 ml-4 space-y-1">
                <NuxtLink
                  to="/listings/settings/counties"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.counties') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/locations"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.locations') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/attributes"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.attributes') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/categories"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.categories') }}
                </NuxtLink>
                <NuxtLink
                  to="/listings/settings/subcategories"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.subcategories') }}
                </NuxtLink>
              </div>
            </div>

            <!-- Companies -->
            <NuxtLink
              to="/companies"
              class="block px-4 py-3 rounded-xl font-medium transition-colors"
              :class="isActive('/companies') ? 'bg-black text-white' : 'bg-white/40 text-slate-700 hover:bg-white'"
              @click="mobileMenuOpen = false"
            >
              <div class="flex items-center space-x-3">
                <Icon name="i-lucide-building" class="w-5 h-5" />
                <span>{{ $t('nav.companies') }}</span>
              </div>
            </NuxtLink>

            <!-- Users -->
            <NuxtLink
              to="/users"
              class="block px-4 py-3 rounded-xl font-medium transition-colors"
              :class="isActive('/users') ? 'bg-black text-white' : 'bg-white/40 text-slate-700 hover:bg-white'"
              @click="mobileMenuOpen = false"
            >
              <div class="flex items-center space-x-3">
                <Icon name="i-lucide-users" class="w-5 h-5" />
                <span>{{ $t('nav.users') }}</span>
              </div>
            </NuxtLink>

            <!-- CMS -->
            <div>
              <button
                class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors"
                :class="isActiveSection('/cms') ? 'bg-black text-white' : 'bg-white/40 text-slate-700 hover:bg-white'"
                @click="toggleMobileSection('cms')"
              >
                <div class="flex items-center space-x-3">
                  <Icon name="i-lucide-edit-3" class="w-5 h-5" />
                  <span>{{ $t('nav.cms') }}</span>
                </div>
                <Icon
                  name="i-lucide-chevron-down"
                  class="w-4 h-4 transition-transform"
                  :class="{ 'rotate-180': mobileSections.cms }"
                />
              </button>
              <div v-if="mobileSections.cms" class="mt-2 ml-4 space-y-1">
                <NuxtLink
                  to="/nyitolap-szerkeszto"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-layout-dashboard" class="w-4 h-4 text-blue-500" />
                  Nyitólap szerkesztő
                </NuxtLink>
                <NuxtLink
                  to="/landing-pages"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-file-text" class="w-4 h-4 text-green-500" />
                  Landing Page-ek
                </NuxtLink>
                <NuxtLink
                  to="/cms/blog"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.blog') }}
                </NuxtLink>
                <NuxtLink
                  to="/cms/news"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60"
                  @click="mobileMenuOpen = false"
                >
                  {{ $t('nav.news') }}
                </NuxtLink>
                <NuxtLink
                  to="/email-sablonok"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-mail" class="w-4 h-4 text-purple-500" />
                  Email sablonok
                </NuxtLink>
                <NuxtLink
                  to="/hirlevelek"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-send" class="w-4 h-4 text-orange-500" />
                  Hírlevelek
                </NuxtLink>
                <NuxtLink
                  to="/hirlevelek/automatizaciok"
                  class="block px-4 py-2 text-sm rounded-lg text-slate-700 hover:bg-white/60 flex items-center gap-2"
                  @click="mobileMenuOpen = false"
                >
                  <Icon name="i-lucide-zap" class="w-4 h-4 text-yellow-500" />
                  Automatizációk
                </NuxtLink>
              </div>
            </div>

            <!-- Reports -->
            <NuxtLink
              to="/riportok"
              class="block px-4 py-3 rounded-xl font-medium transition-colors"
              :class="isActive('/riportok') ? 'bg-black text-white' : 'bg-white/40 text-slate-700 hover:bg-white'"
              @click="mobileMenuOpen = false"
            >
              <div class="flex items-center space-x-3">
                <Icon name="i-lucide-bar-chart-2" class="w-5 h-5" />
                <span>Riportok</span>
              </div>
            </NuxtLink>

            <!-- Divider -->
            <div class="border-t border-white/40 my-4"></div>

            <!-- Settings & User -->
            <button
              class="w-full px-4 py-3 rounded-xl font-medium transition-colors bg-white/40 text-slate-700 hover:bg-white"
            >
              <div class="flex items-center space-x-3">
                <Icon name="i-lucide-settings" class="w-5 h-5" />
                <span>{{ $t('nav.settings') }}</span>
              </div>
            </button>

            <button
              class="w-full px-4 py-3 rounded-xl font-medium transition-colors bg-red-50 text-red-600 hover:bg-red-100"
              @click="logout"
            >
              <div class="flex items-center space-x-3">
                <Icon name="i-lucide-log-out" class="w-5 h-5" />
                <span>{{ $t('nav.logout') }}</span>
              </div>
            </button>
          </nav>
        </div>
      </transition>
    </div>
  </header>
</template>

<script setup lang="ts">
const route = useRoute();
const authStore = useAuthStore();
const { colorMode: _colorMode, toggleColorMode: _toggleColorMode } = useColorMode();

const openDropdown = ref<string | null>(null);
const mobileMenuOpen = ref(false);
const mobileSections = ref({
  properties: false,
  listings: false,
  cms: false,
});

const userInitials = 'A';

const isActive = (path: string) => {
  return route.path === path;
};

const isActiveSection = (section: string) => {
  return route.path.startsWith(section);
};

const toggleMobileSection = (section: 'properties' | 'listings' | 'cms') => {
  mobileSections.value[section] = !mobileSections.value[section];
};

const logout = async () => {
  await authStore.logout();
  await navigateTo('/login');
};

// Close mobile menu on route change
watch(
  () => route.path,
  () => {
    mobileMenuOpen.value = false;
  },
);
</script>
