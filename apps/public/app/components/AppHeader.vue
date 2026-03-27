<template>
  <div class="w-full mb-0 lg:sticky lg:top-0 border-white lg:z-50 lg:pt-0 lg:pb-0">
    <div class="flex items-center justify-between relative py-3 bg-white">
      <!-- Logo -->
      <NuxtLink to="/" class="mr-8 mt-3 lg:mt-0">
        <!--<Logo class="h-10 md:h-12" />-->
        <!--<LogoArrow class="h-10 md:h-12 rotate-180 mt-4" />-->
        <!--<LogoWide class="h-10 md:h-8 mt-4 -ml-2" />-->
        <!--<LogoWideLeft class="h-6 lg:h-10 md:h-8 mt-4" />-->
        <LogoNewWide class="h-8 lg:h-9 md:h-14 lg:-mt-1" />
      </NuxtLink>

      <!-- Quick Access Icons (Mobile Only) -->
      <div v-if="isAuthenticated" class="lg:hidden flex items-center gap-2">
        <!-- Properties Icon -->
        <NuxtLink
          to="/dashboard/properties"
          class="relative hover:bg-gray-50 hover:border-gray-200 w-10 h-10 rounded-full flex items-center justify-center border border-gray-100 transition-colors"
        >
          <HomeIcon class="w-4 h-4" />
        </NuxtLink>

        <!-- Favorites Icon -->
        <NuxtLink
          to="/dashboard/favorites"
          class="relative hover:bg-gray-50 hover:border-gray-200 w-10 h-10 rounded-full flex items-center justify-center border border-gray-100 transition-colors"
        >
          <HeartIcon class="w-4 h-4" />
          <span
            v-if="favoritesCount > 0"
            class="absolute -top-1 -right-1 bg-pink-500 text-white text-xs font-bold rounded-full w-4 h-4 flex items-center justify-center shadow-lg border-2 border-white"
          >
            {{ favoritesCount > 9 ? '9+' : favoritesCount }}
          </span>
        </NuxtLink>

        <!-- Messages Icon -->
        <NuxtLink
          to="/dashboard/messages"
          class="relative hover:bg-gray-50 hover:border-gray-200 w-10 h-10 rounded-full flex items-center justify-center border border-gray-100 transition-colors"
        >
          <ChatBubbleBottomCenterIcon class="w-4 h-4" />
          <span
            v-if="unreadCount > 0"
            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-4 h-4 flex items-center justify-center shadow-lg border-2 border-white"
          >
            {{ unreadCount > 9 ? '9+' : unreadCount }}
          </span>
        </NuxtLink>

        <!-- Dashboard Menu Button (only on dashboard pages) -->
        <button
          v-if="isDashboardPage && toggleDashboardMenu"
          class="w-10 h-10 bg-secondary text-white rounded-full flex items-center justify-center hover:bg-secondary/90 transition-colors"
          @click="toggleDashboardMenu"
        >
          <Bars3Icon class="w-5 h-5" />
        </button>
      </div>

      <!-- CTA Button for non-authenticated users (Mobile) -->
      <div v-else class="lg:hidden">
        <NuxtLink to="/property/sell" class="bg-secondary text-white rounded-full text-xs py-2.5 px-4 animate-pulse"
          >Eladnám ingatlanom</NuxtLink
        >
      </div>

      <!-- Desktop Navigation -->
      <div class="hidden lg:flex items-center grow ml-0">
        <nav class="flex grow space-x-8 uppercase text-sm text-gray-800">
          <NuxtLink to="/ingatlanok/elado" class="hover:text-black transition-colors"> Eladó ingatlanok </NuxtLink>
          <NuxtLink to="/ingatlanok/kiado" class="hover:text-black transition-colors"> Kiadó ingatlanok </NuxtLink>
          <NuxtLink to="/property/sell" class="hover:text-black transition-colors flex items-center relative">
            <div
              class="bg-secondary text-xs text-white absolute mx-auto rounded-full px-2 py-1 -top-6 -translate-x-1/2 left-1/2 animate-pulse"
            >
              ingyenes
            </div>
            Hirdetést adok fel
          </NuxtLink>
          <NuxtLink to="/blog" class="hover:text-black transition-colors"> Blog </NuxtLink>
        </nav>

        <!-- Auth Section -->
        <div class="flex items-center space-x-2">
          <!-- Guest: Show Login/Register -->
          <template v-if="!isAuthenticated">
            <NuxtLink to="/login">
              <InkiButton variant="brand">Bejelentkezés</InkiButton>
            </NuxtLink>
            <NuxtLink to="/register">
              <InkiButton variant="primary">Regisztráció</InkiButton>
            </NuxtLink>
          </template>

          <!-- Authenticated: Show User Menu -->
          <template v-else>
            <!-- Messages Icon (Desktop) -->
            <NuxtLink
              to="/dashboard/messages"
              class="relative hover:bg-gray-50 hover:border-gray-200 w-12 h-12 rounded-full flex items-center justify-center border border-gray-100 transition-colors group"
            >
              <ChatBubbleBottomCenterIcon class="w-5 h-5 group-hover:scale-110 transition-transform" />
              <span
                v-if="unreadCount > 0"
                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-lg border-2 border-white"
              >
                {{ unreadCount > 9 ? '9+' : unreadCount }}
              </span>
              <span
                class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-50"
              >
                Üzenetek
              </span>
            </NuxtLink>

            <Menu as="div" class="relative flex items-center gap-x-3">
              <MenuButton
                class="flex items-center space-x-3 border bg-gray-50 border-gray-100 hover:bg-gray-50 hover:border-gray-100 rounded-3xl px-4 py-3 transition-colors cursor-pointer hover:shadow-sm"
              >
                <div class="text-right">
                  <div class="text-sm font-semibold text-gray-900">{{ userName }}</div>
                  <div class="text-xs text-gray-500">{{ user?.email }}</div>
                </div>
                <div
                  class="w-10 h-10 rounded-full overflow-hidden bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold shadow-md"
                >
                  <img
                    v-if="user?.profile_picture?.url"
                    :src="user.profile_picture.url"
                    :alt="userName"
                    class="w-full h-full object-cover"
                  />
                  <span v-else>{{ userInitials }}</span>
                </div>
                <LogoArrow class="w-4 h-4 rotate-270" />
              </MenuButton>

              <transition
                enter-active-class="transition duration-100 ease-out"
                enter-from-class="transform scale-95 opacity-0"
                enter-to-class="transform scale-100 opacity-100"
                leave-active-class="transition duration-75 ease-in"
                leave-from-class="transform scale-100 opacity-100"
                leave-to-class="transform scale-95 opacity-0"
              >
                <MenuItems
                  class="absolute top-16 right-0 mt-2 w-60 origin-top-right rounded-2xl bg-white/100 backdrop-blur-xs ring-1 ring-white ring-opacity-5 focus:outline-none z-50 shadow-md"
                >
                  <div class="p-1">
                    <!-- Profilom - Temporarily disabled, will be a full dashboard later -->
                    <!--
                  <MenuItem v-slot="{ active }">
                    <NuxtLink
                      to="/dashboard"
                      :class="[
                        active ? 'bg-gray-100' : '',
                        'flex items-center w-full px-4 py-3 text-sm text-gray-900 rounded-xl'
                      ]"
                    >
                      <UserIcon class="w-5 h-5 mr-3 text-gray-400" />
                      Profilom
                    </NuxtLink>
                  </MenuItem>
                  -->

                    <MenuItem v-slot="{ active, close }">
                      <button
                        :class="[
                          active ? 'bg-gray-100' : '',
                          'flex items-center w-full px-4 py-3 text-sm text-gray-900 rounded-xl',
                        ]"
                        @click="
                          () => {
                            close()
                            navigateTo('/dashboard/properties')
                          }
                        "
                      >
                        <HomeIcon class="w-5 h-5 mr-3 text-gray-400" />
                        Hirdetéseim
                      </button>
                    </MenuItem>

                    <MenuItem v-slot="{ active, close }">
                      <button
                        :class="[
                          active ? 'bg-gray-100' : '',
                          'flex items-center w-full px-4 py-3 text-sm text-gray-900 rounded-xl',
                        ]"
                        @click="
                          () => {
                            close()
                            navigateTo('/dashboard/favorites')
                          }
                        "
                      >
                        <HeartIcon class="w-5 h-5 mr-3 text-gray-400" />
                        Kedvencek
                      </button>
                    </MenuItem>

                    <MenuItem v-slot="{ active, close }">
                      <button
                        :class="[
                          active ? 'bg-gray-100' : '',
                          'flex items-center w-full px-4 py-3 text-sm text-gray-900 rounded-xl',
                        ]"
                        @click="
                          () => {
                            close()
                            navigateTo('/dashboard/settings')
                          }
                        "
                      >
                        <CogIcon class="w-5 h-5 mr-3 text-gray-400" />
                        Beállítások
                      </button>
                    </MenuItem>

                    <div class="my-1 h-px bg-gray-200" />

                    <MenuItem v-slot="{ active }">
                      <button
                        :class="[
                          active ? 'bg-red-50' : '',
                          'flex items-center w-full px-4 py-3 text-sm text-red-600 rounded-xl',
                        ]"
                        @click="handleLogout"
                      >
                        <ArrowRightOnRectangleIcon class="w-5 h-5 mr-3" />
                        Kijelentkezés
                      </button>
                    </MenuItem>
                  </div>
                </MenuItems>
              </transition>
            </Menu>
          </template>
        </div>
      </div>
    </div>

    <!--<div class="h-8 w-full rounded-cutout bg-white"></div>-->
  </div>
</template>

<script setup lang="ts">
import { Menu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue'
import {
  HomeIcon,
  HeartIcon,
  CogIcon,
  ChatBubbleBottomCenterIcon,
  ArrowRightOnRectangleIcon,
  Bars3Icon,
} from '@heroicons/vue/24/outline'

// Get auth state
const { user, isAuthenticated, logout, fetchUser } = useAuth()

// Dashboard menu integration (provided by dashboard layout)
const _dashboardMenuOpen = inject('dashboardMenuOpen', null)
const toggleDashboardMenu = inject('toggleDashboardMenu', null)

// Check if we're on a dashboard page
const route = useRoute()
const isDashboardPage = computed(() => route.path.startsWith('/dashboard'))

// Get favorites state
const { getFavoritesCount } = useFavorites()

// Debug: Log user data to see if profile_picture is present
watch(user, (_newUser) => {}, { immediate: true })

// Fetch fresh user data on mount to ensure profile picture is loaded
onMounted(() => {
  if (isAuthenticated.value) {
    fetchUser()
  }
})

// Unread messages count
const unreadCount = ref(0)

// Favorites count - computed from favorites composable
const favoritesCount = computed(() => getFavoritesCount())

// Fetch unread count
const fetchUnreadCount = async () => {
  if (!isAuthenticated.value) return

  try {
    const response = await $fetch('/api/messages/unread-count')

    // The API returns {success: true, unread_count: N} directly
    if (response.success && response.unread_count !== undefined) {
      unreadCount.value = response.unread_count || 0
    }
  } catch {
    // Failed to fetch unread count silently
  }
}

// Fetch unread count on mount and set up polling
onMounted(() => {
  if (isAuthenticated.value) {
    fetchUnreadCount()

    // Poll every 30 seconds for updates
    setInterval(() => {
      fetchUnreadCount()
    }, 30000)
  }
})

// Watch for auth changes
watch(isAuthenticated, (newValue) => {
  if (newValue) {
    fetchUnreadCount()
  } else {
    unreadCount.value = 0
  }
})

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
  await logout()
}
</script>

<style scoped>
/* Rounded cutout effect - fehér div átlátszó lekerekített sarkokkal a széleken */
.rounded-cutout {
  position: relative;
  background:
    radial-gradient(circle at 100% 100%, transparent 24px, white 24px) 0% 100% / 24px 24px no-repeat,
    radial-gradient(circle at 0% 100%, transparent 24px, white 24px) 100% 100% / 24px 24px no-repeat;
}

/* Nagyobb lekerekítés desktop-on */
@media (min-width: 1024px) {
  .rounded-cutout {
    background:
      radial-gradient(circle at 100% 100%, transparent 32px, white 32px) 0% 100% / 32px 32px no-repeat,
      radial-gradient(circle at 0% 100%, transparent 32px, white 32px) 100% 100% / 32px 32px no-repeat;
  }
}
</style>
