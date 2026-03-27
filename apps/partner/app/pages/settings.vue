<script setup lang="ts">
const auth = useAuthStore()
const route = useRoute()

const menuItems = computed(() => {
  const items = [
    {
      label: 'Profil',
      to: '/settings/profile',
      icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
    },
  ]

  if (auth.isOwner) {
    items.push(
      {
        label: 'Iroda adatok',
        to: '/settings/company',
        icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
      },
      {
        label: 'Csapat',
        to: '/settings/team',
        icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
      },
      {
        label: 'Értesítések',
        to: '/settings/notifications',
        icon: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
      },
    )
  }

  return items
})

function isActive(to: string): boolean {
  return route.path === to
}
</script>

<template>
  <div class="mx-auto flex max-w-5xl gap-6">
    <!-- Settings sidebar -->
    <div class="hidden w-56 shrink-0 lg:block">
      <div class="sticky top-20">
        <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Beállítások</h2>
        <nav class="space-y-1">
          <NuxtLink
            v-for="item in menuItems"
            :key="item.to"
            :to="item.to"
            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
            :class="isActive(item.to)
              ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300'
              : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200'"
          >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
            </svg>
            {{ item.label }}
          </NuxtLink>
        </nav>
      </div>
    </div>

    <!-- Settings content -->
    <div class="min-w-0 flex-1">
      <!-- Mobile menu -->
      <div class="mb-4 flex gap-1 overflow-x-auto rounded-lg bg-gray-100 p-1 lg:hidden dark:bg-gray-800">
        <NuxtLink
          v-for="item in menuItems"
          :key="item.to"
          :to="item.to"
          class="shrink-0 rounded-md px-3 py-2 text-sm font-medium whitespace-nowrap transition-colors"
          :class="isActive(item.to)
            ? 'bg-white text-gray-900 shadow dark:bg-gray-700 dark:text-white'
            : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'"
        >
          {{ item.label }}
        </NuxtLink>
      </div>

      <NuxtPage />
    </div>
  </div>
</template>
