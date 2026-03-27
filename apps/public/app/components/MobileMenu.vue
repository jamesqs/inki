<template>
  <!-- Mobile Menu Button -->
  <button
    class="lg:hidden fixed top-5 right-2 z-[9998] w-12 h-12 bg-secondary rounded-full shadow-lg flex items-center justify-center hover:bg-gray-50 transition-colors"
    aria-label="Open menu"
    @click="isOpen = true"
  >
    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
  </button>

  <!-- Mobile Menu Overlay -->
  <Transition
    enter-active-class="transition-opacity duration-300"
    enter-from-class="opacity-0"
    enter-to-class="opacity-100"
    leave-active-class="transition-opacity duration-300"
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div v-if="isOpen" class="md:hidden fixed inset-0 backdrop-blur-xs z-[9999] bg-white/50" @click="isOpen = false" />
  </Transition>

  <!-- Mobile Menu Panel -->
  <Transition
    enter-active-class="transition-transform duration-500 ease-out"
    enter-from-class="translate-x-full"
    enter-to-class="translate-x-0"
    leave-active-class="transition-transform duration-500 ease-in"
    leave-from-class="translate-x-0"
    leave-to-class="translate-x-full"
  >
    <div
      v-if="isOpen"
      class="lg:hidden fixed right-0 top-0 bottom-0 w-full max-w-md bg-white shadow-2xl overflow-y-auto h-screen z-[10000]"
    >
      <!-- Header -->
      <div class="relative flex">
        <!-- Decorative circles -->

        <LogoNewWide class="h-8 lg:h-10 md:h-8 my-4 mt-4 ml-4" />

        <div class="absolute top-2 right-4 flex flex-col justify-between h-full">
          <!-- Close button -->
          <button
            class="self-end w-10 h-10 bg-secondary rounded-full flex items-center justify-center hover:bg-white/30 transition-colors"
            aria-label="Close menu"
            @click="isOpen = false"
          >
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="p-6">
        <!-- Main Navigation -->
        <div class="space-y-0 mb-8">
          <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Navigáció</h3>

          <NuxtLink
            v-for="(item, index) in mainNavItems"
            :key="item.to"
            :to="item.to"
            class="group flex items-center justify-between p-2 rounded-3xl hover:bg-gray-50 transition-all duration-200"
            :style="{ transitionDelay: `${index * 50}ms` }"
            @click="isOpen = false"
          >
            <div class="flex items-center space-x-4">
              <div
                class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center group-hover:bg-primary/20 transition-colors"
              >
                <component :is="item.icon" class="w-5 h-5 text-primary" />
              </div>
              <span class="font-medium text-gray-900">{{ item.label }}</span>
            </div>
            <LogoArrow
              class="w-3 h-3 rotate-180 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all duration-200"
            />
          </NuxtLink>

          <NuxtLink
            to="/property/sell"
            class="flex items-center space-x-3 p-2 bg-secondary/5 rounded-2xl hover:bg-secondary/10 transition-colors bg-secondary text-white animate-pulse"
            @click="isOpen = false"
          >
            <div class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                />
              </svg>
            </div>
            <div class="">
              <p class="font-medium">Ingatlan feltöltés</p>
              <p class="text-xs">Ingyenes hirdetés</p>
            </div>
          </NuxtLink>
        </div>

        <!-- Auth Section -->
        <div class="space-y-3">
          <!-- Guest: Show Login/Register Buttons -->
          <template v-if="!isAuthenticated">
            <NuxtLink to="/login" class="block" @click="isOpen = false">
              <InkiButton variant="secondary" class="w-full justify-center"> Bejelentkezés </InkiButton>
            </NuxtLink>
            <NuxtLink to="/register" class="block" @click="isOpen = false">
              <InkiButton variant="primary" class="w-full justify-center"> Regisztráció </InkiButton>
            </NuxtLink>
          </template>

          <!-- Authenticated: Show User Menu -->
          <template v-else>
            <!-- User Info Card -->
            <div class="bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl p-4 mb-4">
              <div class="flex items-center space-x-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-white font-bold">
                  {{ userInitials }}
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-gray-900">{{ userName }}</div>
                  <div class="text-xs text-gray-500">{{ user?.email }}</div>
                </div>
              </div>
            </div>

            <!-- User Menu Items -->
            <div class="space-y-1">
              <!-- Profilom - Temporarily disabled, will be a full dashboard later -->
              <!--
              <NuxtLink
                to="/dashboard"
                @click="isOpen = false"
                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors"
              >
                <UserIcon class="w-5 h-5 text-gray-400" />
                <span class="text-sm font-medium text-gray-900">Profilom</span>
              </NuxtLink>
              -->

              <NuxtLink
                to="/dashboard/properties"
                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors"
                @click="isOpen = false"
              >
                <HomeIconSolid class="w-5 h-5 text-gray-400" />
                <span class="text-sm font-medium text-gray-900">Hirdetéseim</span>
              </NuxtLink>

              <NuxtLink
                to="/dashboard/favorites"
                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors"
                @click="isOpen = false"
              >
                <HeartIcon class="w-5 h-5 text-gray-400" />
                <span class="text-sm font-medium text-gray-900">Kedvencek</span>
              </NuxtLink>

              <NuxtLink
                to="/dashboard/messages"
                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors"
                @click="isOpen = false"
              >
                <ChatBubbleLeftRightIcon class="w-5 h-5 text-gray-400" />
                <span class="text-sm font-medium text-gray-900">Üzenetek</span>
              </NuxtLink>

              <NuxtLink
                to="/dashboard/settings"
                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors"
                @click="isOpen = false"
              >
                <CogIcon class="w-5 h-5 text-gray-400" />
                <span class="text-sm font-medium text-gray-900">Beállítások</span>
              </NuxtLink>

              <div class="my-2 h-px bg-gray-200" />

              <button
                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-red-50 transition-colors w-full text-left"
                @click="handleLogout"
              >
                <ArrowRightOnRectangleIcon class="w-5 h-5 text-red-500" />
                <span class="text-sm font-medium text-red-600">Kijelentkezés</span>
              </button>
            </div>
          </template>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
          <p class="text-xs text-gray-500">© 2025 Inki. Minden jog fenntartva.</p>
        </div>
      </nav>
    </div>
  </Transition>
</template>

<script setup>
import { ref } from 'vue'
import {
  HomeIcon,
  MagnifyingGlassIcon,
  BuildingOfficeIcon,
  NewspaperIcon,
  HeartIcon,
  CogIcon,
  ArrowRightOnRectangleIcon,
  ChatBubbleLeftRightIcon,
} from '@heroicons/vue/24/outline'
import { HomeIcon as HomeIconSolid } from '@heroicons/vue/24/solid'

const isOpen = ref(false)

// Get auth state
const { user, isAuthenticated, logout } = useAuth()

// Computed properties for user display
const userName = computed(() => {
  if (!user.value) return ''

  // If we have first_name and last_name, use those
  if (user.value.first_name && user.value.last_name) {
    return `${user.value.first_name} ${user.value.last_name}`
  }

  // Otherwise use the full name field
  return user.value.name || user.value.email?.split('@')[0] || 'Felhasználó'
})

const userInitials = computed(() => {
  if (!user.value) return '?'

  // Try to get initials from first_name and last_name
  if (user.value.first_name && user.value.last_name) {
    return `${user.value.first_name[0]}${user.value.last_name[0]}`.toUpperCase()
  }

  // Try to get from full name
  if (user.value.name) {
    const parts = user.value.name.split(' ')
    if (parts.length >= 2) {
      return `${parts[0][0]}${parts[1][0]}`.toUpperCase()
    }
    return user.value.name.substring(0, 2).toUpperCase()
  }

  // Fallback to email
  return user.value.email?.substring(0, 2).toUpperCase() || '??'
})

// Handle logout
const handleLogout = async () => {
  isOpen.value = false
  await logout()
}

const mainNavItems = [
  {
    label: 'Eladó ingatlanok',
    to: '/property/search?sellingType=sell',
    icon: HomeIcon,
  },
  {
    label: 'Kiadó ingatlanok',
    to: '/property/search?sellingType=rent',
    icon: BuildingOfficeIcon,
  },
  {
    label: 'Ingatlanok Keresése',
    to: '/property/search',
    icon: MagnifyingGlassIcon,
  },
  {
    label: 'Hírek & Blog',
    to: '/blog',
    icon: NewspaperIcon,
  },
]

// Close menu on escape key
if (import.meta.client) {
  const handleEscape = (e) => {
    if (e.key === 'Escape' && isOpen.value) {
      isOpen.value = false
    }
  }

  watch(isOpen, (value) => {
    if (value) {
      document.addEventListener('keydown', handleEscape)
      document.body.style.overflow = 'hidden'
    } else {
      document.removeEventListener('keydown', handleEscape)
      document.body.style.overflow = ''
    }
  })
}
</script>
