<template>
  <Transition name="banner-slide">
    <div
      v-if="!dismissed"
      class="mb-6 overflow-hidden rounded-2xl border border-violet-200 bg-gradient-to-r from-violet-50 via-purple-50 to-fuchsia-50"
    >
      <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center">
        <!-- Left: icon + text -->
        <div class="flex min-w-0 flex-1 items-start gap-3.5 sm:items-center">
          <div
            class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-violet-600 shadow-sm shadow-violet-200"
          >
            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
              />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-sm font-bold text-violet-900">Próbáld az AI keresőt!</p>
            <p class="text-xs text-violet-600/80">
              Írj le természetes szóval mit keresel — az AI megtalálja a legjobb találatokat
            </p>
          </div>
        </div>

        <!-- Right: fake input + dismiss -->
        <div class="flex items-center gap-2">
          <button
            class="flex flex-1 items-center gap-2 rounded-xl border border-violet-200 bg-white px-4 py-2.5 text-sm text-gray-400 shadow-sm transition-all hover:border-violet-400 hover:text-gray-600 hover:shadow-md sm:min-w-64"
            @click="showModal = true"
          >
            <svg class="h-4 w-4 flex-shrink-0 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>
            <span class="truncate">Pl: 3 szobás ház Pécs közelében...</span>
            <span class="ml-auto flex-shrink-0 rounded-lg bg-violet-600 px-2.5 py-1 text-xs font-semibold text-white">
              AI
            </span>
          </button>

          <button
            class="flex-shrink-0 rounded-lg p-1.5 text-violet-400 transition-colors hover:bg-violet-100 hover:text-violet-600"
            aria-label="Bezárás"
            @click="dismissed = true"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </Transition>

  <AISearchModal v-model="showModal" />
</template>

<script setup lang="ts">
const dismissed = ref(false)
const showModal = ref(false)
</script>

<style scoped>
.banner-slide-leave-active {
  transition:
    opacity 0.2s ease,
    max-height 0.3s ease,
    margin-bottom 0.3s ease;
  max-height: 200px;
  overflow: hidden;
}
.banner-slide-leave-to {
  opacity: 0;
  max-height: 0;
  margin-bottom: 0;
}
</style>
