<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200">
      <div class="w-full px-4 py-8">
        <h1 class="text-3xl md:text-4xl font-black text-gray-900">Impresszum</h1>
        <p class="text-gray-600 mt-2">Jogi információk és elérhetőségek</p>
      </div>
    </div>

    <!-- Content -->
    <div class="w-full px-4 py-12">
      <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl border-2 border-gray-100 p-8 md:p-12 shadow-sm">
          <!-- Szolgáltató -->
          <section class="mb-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
              <svg class="w-6 h-6 mr-3 text-[#7199BA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                />
              </svg>
              Szolgáltató / Üzemeltető
            </h2>

            <div class="space-y-4 ml-9">
              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Cégnév:</div>
                <div class="flex-1 text-gray-900 font-semibold">inki.hu Kft.</div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Székhely:</div>
                <div class="flex-1 text-gray-900">7621 Pécs, Citrom utca 2–6.</div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Telephely:</div>
                <div class="flex-1 text-gray-900">7623 Pécs, Garay utca 12. (ingatlankínálat)</div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Cégjegyzékszám:</div>
                <div class="flex-1 text-gray-900 font-mono">02-09-089084</div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Adószám:</div>
                <div class="flex-1 text-gray-900 font-mono">32847314-2-02</div>
              </div>
            </div>
          </section>

          <hr class="my-10 border-gray-200" />

          <!-- Elérhetőség -->
          <section class="mb-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
              <svg class="w-6 h-6 mr-3 text-[#7199BA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                />
              </svg>
              Elérhetőség
            </h2>

            <div class="space-y-4 ml-9">
              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">E-mail:</div>
                <div class="flex-1">
                  <a
                    href="mailto:info@inki.hu"
                    class="text-[#7199BA] hover:text-[#B02929] font-medium transition-colors"
                  >
                    info@inki.hu
                  </a>
                </div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Weboldal:</div>
                <div class="flex-1">
                  <a
                    href="https://inki.hu"
                    target="_blank"
                    class="text-[#7199BA] hover:text-[#B02929] font-medium transition-colors"
                  >
                    https://inki.hu
                  </a>
                </div>
              </div>
            </div>
          </section>

          <hr class="my-10 border-gray-200" />

          <!-- Szolgáltatás -->
          <section class="mb-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
              <svg class="w-6 h-6 mr-3 text-[#7199BA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              Szolgáltatás információk
            </h2>

            <div class="space-y-4 ml-9">
              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Jellege:</div>
                <div class="flex-1 text-gray-900">
                  Online ingatlanhirdetési portál (elektronikus kereskedelmi szolgáltatás – Eker. tv. 2. § f))
                </div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Nyilvántartás:</div>
                <div class="flex-1 text-gray-900">Pécsi Törvényszék Cégbírósága</div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Díjszabás:</div>
                <div class="flex-1">
                  <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800"
                  >
                    Ingyenes szolgáltatás
                  </span>
                </div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Ügyfélszolgálat:</div>
                <div class="flex-1 text-gray-900">Elektronikusan elérhető a fenti e-mail címen</div>
              </div>

              <div class="flex items-start">
                <div class="text-sm font-semibold text-gray-500 w-40">Hatályos ÁSZF:</div>
                <div class="flex-1">
                  <NuxtLink to="/aszf" class="text-[#7199BA] hover:text-[#B02929] font-medium transition-colors">
                    https://inki.hu/aszf
                  </NuxtLink>
                </div>
              </div>
            </div>
          </section>

          <!-- Info Box -->
          <div class="bg-blue-50 border-l-4 border-[#7199BA] p-6 rounded-r-xl mt-10">
            <div class="flex items-start">
              <svg
                class="w-6 h-6 text-[#7199BA] mr-3 flex-shrink-0 mt-0.5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <div class="flex-1">
                <p class="text-sm text-gray-700">
                  Az inki.hu egy online ingatlanhirdetési platform, ahol magánszemélyek és vállalkozások egyaránt
                  közzétehetik ingatlanjaik hirdetéseit. A szolgáltatás használata teljesen ingyenes, és célja a
                  hirdetők és az ingatlanokat keresők összekötése.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
          <NuxtLink to="/" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Vissza a főoldalra
          </NuxtLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Set page meta
definePageMeta({
  layout: 'default',
})

// SEO
useHead({
  title: 'Impresszum - Inki.hu',
  meta: [{ name: 'description', content: 'Az inki.hu jogi információi, elérhetőségek és céginformációk.' }],
})
</script>
