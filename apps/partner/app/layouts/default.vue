<script setup lang="ts">
const auth = useAuthStore()
const colorMode = useColorMode()

const isDark = computed({
  get: () => colorMode.value === 'dark',
  set: (v: boolean) => { colorMode.preference = v ? 'dark' : 'light' },
})

const mobileMenuOpen = ref(false)
const { unreadCount, notifications, showPanel, loading: notifLoading, togglePanel, markAsRead, markAllRead, startPolling, stopPolling } = useNotifications()

function notifTimeAgo(dateStr: string): string {
  const diff = Date.now() - new Date(dateStr).getTime()
  const mins = Math.floor(diff / 60000)
  if (mins < 1) return 'most'
  if (mins < 60) return `${mins} perce`
  const hours = Math.floor(mins / 60)
  if (hours < 24) return `${hours} órája`
  const days = Math.floor(hours / 24)
  return `${days} napja`
}

const notifIcons: Record<string, string> = {
  inquiry_message: 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
  chat_message: 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z',
  estate_approved: 'M5 13l4 4L19 7',
  estate_rejected: 'M6 18L18 6M6 6l12 12',
  boost_depleted: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
  boost_ended: 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6',
  member_joined: 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
  feed_mention: 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z',
}

function handleNotifClick(n: { id: number; read_at: string | null; data: Record<string, unknown> | null }) {
  if (!n.read_at) markAsRead(n.id)
  showPanel.value = false
}

onMounted(() => {
  if (auth.isAuthenticated) startPolling()
})

onUnmounted(stopPolling)
</script>

<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Mobile menu overlay -->
    <div
      v-if="mobileMenuOpen && auth.isAuthenticated"
      class="fixed inset-0 z-40 bg-black/50 lg:hidden"
      @click="mobileMenuOpen = false"
    />

    <!-- Sidebar -->
    <aside
      v-if="auth.isAuthenticated"
      class="fixed inset-y-0 left-0 z-50 w-64 transform border-r border-gray-200 bg-white transition-transform duration-200 dark:border-gray-700 dark:bg-gray-800 lg:translate-x-0"
      :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'"
    >
      <div class="flex h-full flex-col">
        <!-- Logo + Company name -->
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <div class="flex items-center gap-2">
            <span class="text-xl font-bold text-blue-600 dark:text-blue-400">inki</span>
            <span class="rounded bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-900 dark:text-blue-300">partner</span>
          </div>
          <p v-if="auth.companyName" class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">{{ auth.companyName }}</p>
        </div>

        <!-- Navigation -->
        <nav class="mt-4 flex-1 space-y-1 px-3">
          <NuxtLink
            to="/"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
          </NuxtLink>
          <NuxtLink
            to="/feed"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
            </svg>
            Hírfolyam
          </NuxtLink>
          <NuxtLink
            to="/estates"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            Ingatlanok
          </NuxtLink>
          <NuxtLink
            to="/messages"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
            Üzenetek
          </NuxtLink>
          <NuxtLink
            to="/highlights"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
            </svg>
            Kiemelések
          </NuxtLink>
          <NuxtLink
            to="/documents"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            Dokumentumok
          </NuxtLink>
          <NuxtLink
            v-if="auth.isOwner"
            to="/credits"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Kreditek
            <span v-if="auth.user?.credit_balance" class="ml-auto rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
              {{ auth.user.credit_balance }}
            </span>
          </NuxtLink>
        </nav>

        <!-- Bottom section: dark mode + user -->
        <div class="border-t border-gray-200 p-3 dark:border-gray-700">
          <!-- Dark mode toggle -->
          <button
            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="isDark = !isDark"
          >
            <svg v-if="isDark" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
            {{ isDark ? 'Világos mód' : 'Sötét mód' }}
          </button>

          <!-- Settings -->
          <NuxtLink
            to="/settings/profile"
            class="mt-1 flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            active-class="bg-blue-50 !text-blue-700 dark:bg-blue-900/50 dark:!text-blue-300"
            @click="mobileMenuOpen = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Beállítások
          </NuxtLink>

          <!-- User section -->
          <NuxtLink
            to="/settings/profile"
            class="mt-1 flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700"
            active-class="bg-blue-50 dark:bg-blue-900/50"
            @click="mobileMenuOpen = false"
          >
            <img
              v-if="auth.user?.profile_picture?.url"
              :src="auth.user.profile_picture.url"
              :alt="auth.user?.name"
              class="h-8 w-8 shrink-0 rounded-full object-cover"
            >
            <div
              v-else
              class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300"
            >
              {{ auth.initials }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ auth.user?.last_name }} {{ auth.user?.first_name }}</p>
              <p class="truncate text-xs text-gray-500 dark:text-gray-400">Profil beállítások</p>
            </div>
            <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </NuxtLink>
        </div>
      </div>
    </aside>

    <!-- Main content -->
    <main :class="auth.isAuthenticated ? 'lg:ml-64' : ''">
      <!-- Top bar -->
      <header
        v-if="auth.isAuthenticated"
        class="flex h-16 items-center justify-between border-b border-gray-200 bg-white px-4 dark:border-gray-700 dark:bg-gray-800 lg:px-6"
      >
        <!-- Mobile menu button -->
        <button
          class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 lg:hidden"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <div class="hidden lg:block" />

        <div class="flex items-center gap-4">
          <!-- Notification bell -->
          <div class="relative">
            <button
              class="relative rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
              @click="togglePanel"
            >
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
              <span
                v-if="unreadCount > 0"
                class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white"
              >
                {{ unreadCount > 99 ? '99+' : unreadCount }}
              </span>
            </button>

            <!-- Notification overlay (click outside to close) -->
            <div v-if="showPanel" class="fixed inset-0 z-40" @click="showPanel = false" />

            <!-- Notification dropdown -->
            <div
              v-if="showPanel"
              class="absolute right-0 top-full z-50 mt-2 w-80 rounded-xl border border-gray-200 bg-white shadow-xl dark:border-gray-700 dark:bg-gray-800"
            >
              <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Értesítések</h3>
                <button
                  v-if="unreadCount > 0"
                  class="text-xs text-blue-600 hover:underline dark:text-blue-400"
                  @click="markAllRead"
                >
                  Mind olvasott
                </button>
              </div>

              <div class="max-h-80 overflow-y-auto">
                <div v-if="notifLoading" class="py-6 text-center text-sm text-gray-400">Betöltés...</div>
                <div v-else-if="!notifications.length" class="py-6 text-center text-sm text-gray-400">Nincs értesítés</div>
                <button
                  v-for="n in notifications"
                  :key="n.id"
                  class="flex w-full items-start gap-3 px-4 py-3 text-left transition hover:bg-gray-50 dark:hover:bg-gray-700/50"
                  :class="{ 'bg-blue-50/50 dark:bg-blue-900/10': !n.read_at }"
                  @click="handleNotifClick(n)"
                >
                  <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="notifIcons[n.type] || 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'" />
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <p class="text-sm text-gray-900 dark:text-gray-100">
                      <span class="font-medium">{{ n.title }}</span>
                    </p>
                    <p v-if="n.body" class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">{{ n.body }}</p>
                    <p class="mt-0.5 text-[11px] text-gray-400">{{ notifTimeAgo(n.created_at) }}</p>
                  </div>
                  <div v-if="!n.read_at" class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-500" />
                </button>
              </div>

              <NuxtLink
                to="/settings/notifications"
                class="block border-t border-gray-100 px-4 py-2.5 text-center text-xs font-medium text-blue-600 hover:bg-gray-50 dark:border-gray-700 dark:text-blue-400 dark:hover:bg-gray-700/50"
                @click="showPanel = false"
              >
                Összes értesítés
              </NuxtLink>
            </div>
          </div>

          <span class="text-sm text-gray-600 dark:text-gray-400">{{ auth.user?.last_name }} {{ auth.user?.first_name }}</span>
          <button
            class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
            @click="auth.logout()"
          >
            Kijelentkezés
          </button>
        </div>
      </header>

      <div class="p-4 lg:p-6">
        <slot />
      </div>
    </main>
  </div>
</template>
