<template>
  <div class="flex min-h-screen bg-gray-100 dark:bg-gray-900 overflow-x-hidden max-w-full">
    <!-- Sidebar -->
    <LayoutAppSidebar />

    <!-- Backdrop for mobile -->
    <div v-if="isMobileOpen" class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="closeMobileSidebar" />

    <!-- Main Content Area -->
    <div
      :class="[
        'flex flex-1 flex-col transition-all duration-300 ease-linear min-w-0 overflow-hidden',
        isExpanded || isHovered ? 'lg:pl-72' : 'lg:pl-20',
      ]"
    >
      <!-- Header -->
      <LayoutAppHeader />

      <!-- Page Content -->
      <main class="flex-grow p-4 md:p-6 2xl:p-10 overflow-x-hidden min-w-0 w-full">
        <div class="mx-auto max-w-screen-2xl min-w-0 overflow-hidden w-full">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
const { isExpanded, isHovered, isMobileOpen, closeMobileSidebar } = useSidebar();
const { initTheme } = useTheme();

onMounted(() => {
  initTheme();
});
</script>
