<!-- layouts/login.vue -->
<template>
  <div class="min-h-screen flex">
    <!-- Left Side - Branding with Unsplash Image -->
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
      <!-- Background Image from Unsplash -->
      <div class="absolute inset-0">
        <img :src="backgroundImage" alt="Real Estate" class="w-full h-full object-cover" @error="handleImageError" />
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-blue-800/70 to-indigo-900/80"></div>
      </div>

      <!-- Content -->
      <div class="relative z-10 flex flex-col justify-between w-full p-12">
        <!-- Top - Logo and Title -->
        <div>
          <div class="flex items-center gap-4 mb-8">
            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-2xl">
              <img src="~/assets/logo.svg" alt="Inki" class="w-8 h-8" />
            </div>
            <div>
              <h1 class="text-2xl font-bold text-white">Inki Admin</h1>
              <p class="text-blue-200 text-sm">Ingatlankezelő rendszer</p>
            </div>
          </div>
        </div>

        <!-- Center - Main Message -->
        <div class="flex-1 flex items-center">
          <div>
            <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
              Professzionális<br />ingatlan kezelés
            </h2>
            <p class="text-xl text-blue-100 max-w-md">
              Modern eszközök az ingatlanok hatékony menedzseléséhez és értékesítéséhez.
            </p>
          </div>
        </div>

        <!-- Bottom - Features & Attribution -->
        <div>
          <!-- Features -->
          <div class="flex flex-wrap gap-3 mb-8">
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2">
              <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                />
              </svg>
              <span class="text-white text-sm">Ingatlanok</span>
            </div>
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2">
              <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                />
              </svg>
              <span class="text-white text-sm">Statisztikák</span>
            </div>
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2">
              <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                />
              </svg>
              <span class="text-white text-sm">Hírlevelek</span>
            </div>
          </div>

          <!-- Unsplash Attribution -->
          <p class="text-xs text-blue-300/60">
            Photo by <a :href="photographerUrl" target="_blank" class="hover:text-white transition-colors">Unsplash</a>
          </p>
        </div>
      </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-gray-50 dark:bg-gray-900">
      <slot />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';

// Unsplash real estate/architecture images - curated collection IDs
const unsplashImages = [
  'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200&q=80', // Modern house
  'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1200&q=80', // Luxury home
  'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&q=80', // Modern villa
  'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80', // House exterior
  'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80', // Modern architecture
  'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1200&q=80', // Luxury property
  'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=1200&q=80', // Contemporary home
  'https://images.unsplash.com/photo-1583608205776-bfd35f0d9f83?w=1200&q=80', // Real estate
];

const backgroundImage = ref('');
const photographerUrl = ref('https://unsplash.com');

// Fallback gradient if image fails
const fallbackGradient = 'linear-gradient(135deg, #1e40af 0%, #3730a3 50%, #4338ca 100%)';

const selectRandomImage = () => {
  const randomIndex = Math.floor(Math.random() * unsplashImages.length);
  backgroundImage.value = unsplashImages[randomIndex];
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  img.style.display = 'none';
  const parent = img.parentElement;
  if (parent) {
    parent.style.background = fallbackGradient;
  }
};

onMounted(() => {
  selectRandomImage();
});
</script>
