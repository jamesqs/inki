<template>
  <!-- Mobile Overlay -->
  <div v-if="isMobileOpen" class="fixed inset-0 bg-black/50 z-40 lg:hidden" @click="closeMobile" />

  <!-- Floating Sidebar -->
  <aside
    :class="[
      'fixed left-3 top-[90px] z-30 h-[calc(100vh-106px)] bg-gray-100 rounded-2xl transition-all duration-300 ease-in-out flex flex-col overflow-hidden',
      isMobileOpen ? 'translate-x-0 w-64' : '-translate-x-[120%]',
      'lg:translate-x-0',
      isCollapsed ? 'lg:w-20' : 'lg:w-60',
    ]"
  >
    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-3 px-2">
      <ul class="space-y-1">
        <li v-for="item in menuItems" :key="item.to">
          <NuxtLink
            :to="item.to"
            :class="[
              'flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group',
              isActive(item.to)
                ? 'bg-primary text-white shadow-sm'
                : 'text-gray-700 hover:bg-white hover:text-gray-900 hover:shadow-sm',
            ]"
            @click="closeMobile"
          >
            <component :is="item.icon" :class="['w-5 h-5 flex-shrink-0', isCollapsed ? 'mx-auto' : '']" />
            <span v-if="!isCollapsed" class="font-medium text-sm whitespace-nowrap">
              {{ item.label }}
            </span>

            <!-- Badge -->
            <span
              v-if="item.badge && item.badge > 0 && !isCollapsed"
              class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"
            >
              {{ item.badge }}
            </span>
          </NuxtLink>
        </li>
      </ul>
    </nav>

    <!-- User Section -->
    <div class="p-2">
      <div
        :class="[
          'flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white shadow-sm',
          isCollapsed ? 'justify-center' : '',
        ]"
      >
        <div
          class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0 overflow-hidden"
        >
          <img
            v-if="user?.profile_picture?.url"
            :src="user.profile_picture.url"
            :alt="userName"
            class="w-full h-full object-cover"
          />
          <span v-else class="text-white font-semibold text-xs">
            {{ userInitials }}
          </span>
        </div>
        <div v-if="!isCollapsed" class="flex-1 min-w-0">
          <p class="text-gray-900 font-medium text-sm truncate">{{ userName }}</p>
        </div>
        <button
          v-if="!isCollapsed"
          class="text-gray-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition-colors"
          title="Kijelentkezés"
          @click="logout"
        >
          <ArrowRightOnRectangleIcon class="w-4 h-4" />
        </button>
      </div>
    </div>

    <!-- Collapse Toggle (Desktop only) -->
    <button
      class="hidden lg:flex absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white border border-gray-200 rounded-full items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors shadow-sm"
      @click="toggleCollapse"
    >
      <ChevronLeftIcon :class="['w-3 h-3 transition-transform duration-300', isCollapsed ? 'rotate-180' : '']" />
    </button>
  </aside>
</template>

<script setup lang="ts">
import {
  BuildingOfficeIcon,
  HeartIcon,
  ChatBubbleLeftRightIcon,
  Cog6ToothIcon,
  ChevronLeftIcon,
  ArrowRightOnRectangleIcon,
} from '@heroicons/vue/24/outline'
import { useAuth } from '~/composables/useAuth'

const route = useRoute()
const { user, logout: authLogout } = useAuth()

// Props
defineProps<{
  isMobileOpen: boolean
}>()

const emit = defineEmits<{
  (e: 'close-mobile'): void
  (e: 'collapse-change', collapsed: boolean): void
}>()

// State
const isCollapsed = ref(false)

// Menu items
const menuItems = [
  { to: '/dashboard/properties', label: 'Hirdetéseim', icon: BuildingOfficeIcon },
  { to: '/dashboard/favorites', label: 'Kedvencek', icon: HeartIcon },
  { to: '/dashboard/messages', label: 'Üzenetek', icon: ChatBubbleLeftRightIcon, badge: 0 },
  { to: '/dashboard/settings', label: 'Beállítások', icon: Cog6ToothIcon },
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

const toggleCollapse = () => {
  isCollapsed.value = !isCollapsed.value
  emit('collapse-change', isCollapsed.value)
}

const closeMobile = () => {
  emit('close-mobile')
}

const logout = async () => {
  await authLogout()
  navigateTo('/')
}

// Save collapse state to localStorage and emit
watch(isCollapsed, (value) => {
  if (import.meta.client) {
    localStorage.setItem('sidebar-collapsed', String(value))
    window.dispatchEvent(
      new StorageEvent('storage', {
        key: 'sidebar-collapsed',
        newValue: String(value),
      })
    )
  }
})

// Restore collapse state
onMounted(() => {
  if (import.meta.client) {
    const saved = localStorage.getItem('sidebar-collapsed')
    if (saved === 'true') {
      isCollapsed.value = true
      emit('collapse-change', true)
    }
  }
})
</script>
