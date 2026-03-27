<template>
  <div class="flex min-h-screen">
    <!-- Left Side - Branding -->
    <div class="relative hidden overflow-hidden lg:flex lg:w-1/2">
      <!-- Background Image -->
      <div class="absolute inset-0">
        <img
          :src="backgroundImage"
          alt="Real Estate"
          class="h-full w-full object-cover"
          @error="handleImageError"
        />
        <div
          class="absolute inset-0 bg-gradient-to-br from-emerald-900/80 via-emerald-800/70 to-teal-900/80"
        />
      </div>

      <!-- Content -->
      <div class="relative z-10 flex w-full flex-col justify-between p-12">
        <!-- Top - Logo -->
        <div>
          <div class="mb-8 flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-2xl">
              <img src="~/assets/logo.svg" alt="Inki" class="h-8 w-8" />
            </div>
            <div>
              <h1 class="text-2xl font-bold text-white">Inki Partner</h1>
              <p class="text-sm text-emerald-200">Ingatlaniroda portál</p>
            </div>
          </div>
        </div>

        <!-- Center - Main Message -->
        <div class="flex flex-1 items-center">
          <div>
            <h2 class="mb-6 text-4xl leading-tight font-bold text-white lg:text-5xl">
              Az irodád,<br />egy helyen
            </h2>
            <p class="max-w-md text-xl text-emerald-100">
              Kezeld az ingatlanokat, kommunikálj az ügyfelekkel és emeld ki
              a legjobb ajánlataidat.
            </p>
          </div>
        </div>

        <!-- Bottom - Features -->
        <div>
          <div class="mb-8 flex flex-wrap gap-3">
            <div
              class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 backdrop-blur-sm"
            >
              <svg
                class="h-4 w-4 text-emerald-300"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                />
              </svg>
              <span class="text-sm text-white">Ingatlanok</span>
            </div>
            <div
              class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 backdrop-blur-sm"
            >
              <svg
                class="h-4 w-4 text-emerald-300"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                />
              </svg>
              <span class="text-sm text-white">Üzenetek</span>
            </div>
            <div
              class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 backdrop-blur-sm"
            >
              <svg
                class="h-4 w-4 text-emerald-300"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                />
              </svg>
              <span class="text-sm text-white">Kiemelések</span>
            </div>
            <div
              class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 backdrop-blur-sm"
            >
              <svg
                class="h-4 w-4 text-emerald-300"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"
                />
              </svg>
              <span class="text-sm text-white">Csapat</span>
            </div>
          </div>

          <p class="text-xs text-emerald-300/60">
            Photo by
            <a
              href="https://unsplash.com"
              target="_blank"
              class="transition-colors hover:text-white"
              >Unsplash</a
            >
          </p>
        </div>
      </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="flex w-full items-center justify-center bg-gray-50 p-6 lg:w-1/2">
      <slot />
    </div>
  </div>
</template>

<script setup lang="ts">
const unsplashImages = [
  'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1200&q=80',
  'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=80',
  'https://images.unsplash.com/photo-1554469384-e58fac16e23a?w=1200&q=80',
  'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80',
  'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80',
  'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1200&q=80',
]

const backgroundImage = ref('')

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement
  img.style.display = 'none'
  const parent = img.parentElement
  if (parent) {
    parent.style.background = 'linear-gradient(135deg, #065f46 0%, #0f766e 50%, #115e59 100%)'
  }
}

onMounted(() => {
  backgroundImage.value = unsplashImages[Math.floor(Math.random() * unsplashImages.length)]
})
</script>
