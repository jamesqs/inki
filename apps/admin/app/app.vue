<template>
  <div>
    <NuxtLoadingIndicator />

    <!-- Only show content when auth is checked -->
    <div v-if="authChecked">
      <NuxtLayout>
        <NuxtPage />
      </NuxtLayout>
    </div>
    <div v-else class="loading-container">
      <!-- Add a loading spinner or placeholder here -->
      <div class="loading-spinner"></div>
    </div>
  </div>
</template>

<script setup>
const authStore = useAuthStore();
const authChecked = ref(false);

// Initialize color mode
const { colorMode, setColorMode } = useColorMode();

// Run auth check on initial load and set authChecked when complete
onMounted(async () => {
  await authStore.checkAuth();
  authChecked.value = true;

  // Ensure color mode is applied
  if (import.meta.client && colorMode?.value) {
    setColorMode(colorMode.value);
  }
});
</script>

<style>
.loading-container {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.loading-spinner {
  /* Add your spinner styling here */
  width: 50px;
  height: 50px;
  border: 5px solid #f3f3f3;
  border-top: 5px solid #3498db;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}
</style>
