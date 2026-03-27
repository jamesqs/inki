<template>
  <div class="min-h-screen bg-white">
    <!-- Public Header - Full Width -->
    <div class="sticky top-0 z-50 bg-white border-b border-gray-100 px-4 lg:px-6 xl:px-8">
      <AppHeader />
    </div>

    <!-- Main Content Area with Grid -->
    <div class="px-4 lg:px-6 xl:px-8 py-4 lg:py-6">
      <!-- Grid Layout like search page -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
          <!-- Mobile Overlay -->
          <div
            v-if="isMobileMenuOpen"
            class="fixed inset-0 bg-black/50 z-40 lg:hidden"
            @click="isMobileMenuOpen = false"
          />

          <!-- Sidebar Content -->
          <div
            :class="[
              'bg-gray-100 rounded-2xl p-4 lg:sticky lg:top-24',
              isMobileMenuOpen ? 'fixed left-4 right-4 top-20 z-50 max-h-[80vh] overflow-y-auto' : 'hidden lg:block',
            ]"
          >
            <!-- Dashboard Navigation -->
            <nav>
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 mb-2">Fiókom</p>
              <ul class="space-y-1">
                <li v-for="item in dashboardMenuItems" :key="item.to">
                  <NuxtLink
                    :to="item.to"
                    :class="[
                      'flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200',
                      isActive(item.to)
                        ? 'text-white shadow-md'
                        : 'text-gray-700 hover:bg-white hover:text-gray-900 hover:shadow-sm',
                    ]"
                    :style="isActive(item.to) ? { backgroundColor: '#7199BA' } : {}"
                    @click="isMobileMenuOpen = false"
                  >
                    <component :is="item.icon" class="w-5 h-5 flex-shrink-0" />
                    <span class="font-medium text-sm">{{ item.label }}</span>
                    <span
                      v-if="item.badge && item.badge > 0"
                      class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"
                    >
                      {{ item.badge }}
                    </span>
                  </NuxtLink>
                </li>
              </ul>
            </nav>

            <!-- Divider -->
            <div class="border-t border-gray-200 my-4" />

            <!-- Public Navigation (Mobile only) -->
            <nav class="lg:hidden">
              <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 mb-2">Navigáció</p>
              <ul class="space-y-1">
                <li v-for="item in publicMenuItems" :key="item.to">
                  <NuxtLink
                    :to="item.to"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-gray-700 hover:bg-white hover:text-gray-900 hover:shadow-sm"
                    @click="isMobileMenuOpen = false"
                  >
                    <component :is="item.icon" class="w-5 h-5 flex-shrink-0" />
                    <span class="font-medium text-sm">{{ item.label }}</span>
                  </NuxtLink>
                </li>
              </ul>
            </nav>

            <!-- Divider (Mobile only) -->
            <div class="border-t border-gray-200 my-4 lg:hidden" />

            <!-- User Section -->
            <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white shadow-sm">
              <div
                class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0 overflow-hidden"
              >
                <img
                  v-if="user?.profile_picture?.url"
                  :src="user.profile_picture.url"
                  :alt="userName"
                  class="w-full h-full object-cover"
                />
                <span v-else class="text-white font-semibold text-sm">
                  {{ userInitials }}
                </span>
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-gray-900 font-medium text-sm truncate">{{ userName }}</p>
                <p class="text-gray-500 text-xs truncate">{{ user?.email }}</p>
              </div>
              <button
                class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition-colors"
                title="Kijelentkezés"
                @click="logout"
              >
                <ArrowRightOnRectangleIcon class="w-5 h-5" />
              </button>
            </div>
          </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3">
          <slot />
        </div>
      </div>
    </div>

    <!-- Toast Notifications -->
    <Toast />
  </div>
</template>

<script setup lang="ts">
import {
  BuildingOfficeIcon,
  HeartIcon,
  ChatBubbleLeftRightIcon,
  Cog6ToothIcon,
  ArrowRightOnRectangleIcon,
  HomeIcon,
  TagIcon,
  PlusCircleIcon,
  NewspaperIcon,
  ChartBarIcon,
  MagnifyingGlassIcon,
} from '@heroicons/vue/24/outline'
import { useAuth } from '~/composables/useAuth'

const route = useRoute()
const { user, logout: authLogout } = useAuth()

// State
const isMobileMenuOpen = ref(false)

// Provide menu state for AppHeader to use
provide('dashboardMenuOpen', isMobileMenuOpen)
provide('toggleDashboardMenu', () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
})

// Dashboard menu items
const dashboardMenuItems = [
  { to: '/dashboard/properties', label: 'Hirdetéseim', icon: BuildingOfficeIcon },
  { to: '/dashboard/favorites', label: 'Kedvencek', icon: HeartIcon },
  { to: '/dashboard/saved-searches', label: 'Mentett keresések', icon: MagnifyingGlassIcon },
  { to: '/dashboard/messages', label: 'Üzenetek', icon: ChatBubbleLeftRightIcon, badge: 0 },
  { to: '/dashboard/settings', label: 'Beállítások', icon: Cog6ToothIcon },
]

// Public navigation items (for mobile menu)
const publicMenuItems = [
  { to: '/ingatlanok/elado', label: 'Eladó ingatlanok', icon: HomeIcon },
  { to: '/ingatlanok/kiado', label: 'Kiadó ingatlanok', icon: TagIcon },
  { to: '/property/sell', label: 'Hirdetést adok fel', icon: PlusCircleIcon },
  { to: '/blog', label: 'Blog', icon: NewspaperIcon },
  { to: '/news', label: 'Ingatlan Trendek', icon: ChartBarIcon },
]

// Computed
const userName = computed(() => user.value?.name || 'Felhasználó')
const userInitials = computed(() => {
  const name = userName.value
  return name
    .split(' ')
    .map((n) => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
})

// Methods
const isActive = (path: string) => {
  return route.path.startsWith(path)
}

const logout = async () => {
  await authLogout()
  navigateTo('/')
}

// Close mobile menu on route change
watch(
  () => route.path,
  () => {
    isMobileMenuOpen.value = false
  }
)
</script>
