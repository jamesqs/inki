<template>
  <header class="sticky top-0 z-40 flex w-full bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-gray-700">
    <div class="flex flex-grow items-center justify-between px-4 py-4 shadow-sm md:px-6 2xl:px-11">
      <!-- Left: Hamburger & Search -->
      <div class="flex items-center gap-2 sm:gap-4">
        <!-- Hamburger Toggle -->
        <button
          class="block rounded-lg border border-gray-200 bg-white p-1.5 shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:hidden"
          @click="toggleMobileSidebar"
        >
          <svg class="h-5 w-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <!-- Sidebar Toggle (Desktop) -->
        <button
          class="hidden lg:block rounded-lg border border-gray-200 bg-white p-1.5 shadow-sm dark:border-gray-700 dark:bg-gray-800"
          @click="toggleSidebar"
        >
          <svg class="h-5 w-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
        </button>
      </div>

      <!-- Right: Theme Toggle & User -->
      <div class="flex items-center gap-3">
        <!-- Theme Toggle -->
        <button
          class="rounded-lg border border-gray-200 bg-white p-2 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700"
          @click="toggleTheme"
        >
          <!-- Sun icon -->
          <svg v-if="isDark" class="h-5 w-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"
            />
          </svg>
          <!-- Moon icon -->
          <svg v-else class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"
            />
          </svg>
        </button>

        <!-- User Menu -->
        <div ref="userMenuRef" class="relative">
          <button
            class="flex items-center gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700"
            @click="showUserMenu = !showUserMenu"
          >
            <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-medium">
              {{ userInitials }}
            </div>
            <div class="hidden sm:block text-left">
              <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ userName }}</p>
            </div>
            <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <!-- Dropdown -->
          <div
            v-if="showUserMenu"
            class="absolute right-0 mt-2 w-48 rounded-lg border border-gray-200 bg-white py-2 shadow-lg dark:border-gray-700 dark:bg-gray-800"
          >
            <button
              class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700"
              @click="logout"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                />
              </svg>
              Kijelentkezés
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { onClickOutside } from '@vueuse/core';

const { toggleMobileSidebar, toggleSidebar } = useSidebar();
const { isDark, toggleTheme } = useTheme();
const authStore = useAuthStore();

const showUserMenu = ref(false);
const userMenuRef = ref<HTMLElement | null>(null);

// Close menu on outside click
onClickOutside(userMenuRef, () => {
  showUserMenu.value = false;
});

// User info
const userName = computed(() => {
  return authStore.user?.name || 'Admin';
});

const userInitials = computed(() => {
  return userName.value.substring(0, 2).toUpperCase();
});

const logout = async () => {
  showUserMenu.value = false;
  await authStore.logout();
  await navigateTo('/login');
};
</script>
