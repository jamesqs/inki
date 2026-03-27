<template>
  <!-- Secondary Footer - Blue Section -->
  <div class="bg-[#7199BA] text-white relative overflow-hidden mt-12">
    <!-- Decorative circles -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32" />
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-white/5 rounded-full -ml-48 -mb-48" />

    <div class="w-full py-16 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-center">
        <!-- CTA Section -->
        <div class="lg:col-span-2">
          <div class="flex items-start gap-4 mb-6">
            <LogoArrow class="h-8 rotate-180 mt-1" color="white" />
            <div>
              <h2 class="text-3xl md:text-4xl font-black mb-3">
                Hirdesd meg ingatlanod néhány kattintással, teljesen ingyen!
              </h2>
              <p class="text-white/90 text-lg mb-6">Ingyenes hirdetésfeladás, gyorsan, egyszerűen. Kezdd el most!</p>
              <div class="flex flex-wrap gap-3">
                <NuxtLink to="/property/sell">
                  <InkiButton variant="secondary" class="!bg-white !text-[#7199BA] hover:!bg-gray-100">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="w-5 h-5 mr-2"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"
                      />
                    </svg>
                    Hirdetésfeladás
                  </InkiButton>
                </NuxtLink>
                <NuxtLink to="/blog">
                  <InkiButton variant="outline" class="!border-white !text-white hover:!bg-white/10">
                    Tudj meg többet
                  </InkiButton>
                </NuxtLink>
              </div>
            </div>
          </div>
        </div>

        <!-- Newsletter Section -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 class="text-xl font-bold mb-2">Iratkozz fel hírlevelünkre</h3>
          <p class="text-white/80 text-sm mb-4">Kapd meg a legfrissebb ingatlanokat és tippeket!</p>
          <form class="space-y-3" @submit.prevent="handleNewsletterSubmit">
            <input
              v-model="newsletterEmail"
              type="email"
              placeholder="E-mail címed"
              required
              class="w-full px-4 py-3 rounded-xl bg-white/90 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white"
            />
            <InkiButton
              type="submit"
              variant="secondary"
              class="!bg-[#B02929] !text-white hover:!bg-black"
              :disabled="newsletterLoading"
            >
              <span v-if="newsletterLoading" class="loading-spinner mr-2" />
              {{ newsletterLoading ? 'Küldés...' : 'Feliratkozás' }}
            </InkiButton>
          </form>
          <p v-if="newsletterSuccess" class="text-xs text-white/80 mt-2">✓ Sikeresen feliratkoztál!</p>
        </div>
      </div>

      <!-- Stats Section -->
      <!--
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-12 pt-12 border-t border-white/20">
        <div class="text-center">
          <div class="text-4xl font-black mb-2">10,000+</div>
          <div class="text-white/80 text-sm">Aktív hirdetés</div>
        </div>
        <div class="text-center">
          <div class="text-4xl font-black mb-2">50,000+</div>
          <div class="text-white/80 text-sm">Regisztrált felhasználó</div>
        </div>
        <div class="text-center">
          <div class="text-4xl font-black mb-2">1,000+</div>
          <div class="text-white/80 text-sm">Sikeres tranzakció</div>
        </div>
        <div class="text-center">
          <div class="text-4xl font-black mb-2">100%</div>
          <div class="text-white/80 text-sm">Ingyenes regisztráció</div>
        </div>
      </div>-->
    </div>
  </div>

  <footer class="bg-black text-white">
    <div class="w-full py-12">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- Company Info -->
        <div class="col-span-1 md:col-span-2">
          <div class="flex items-center space-x-2 mb-4">
            <LogoArrow class="h-6 rotate-180 mr-5 mt-0.5" />
            <span class="text-3xl font-bold">Inki.hu</span>
          </div>
          <p class="text-gray-300 mt-8 mb-4 max-w-md mx-8 lg:mx-0">
            A megbízható partnered az ingatlan piacon. Hiteles, ellenőrzött ingatlanok egy kattintásnyira.
          </p>
          <div class="flex space-x-4 mt-12 mx-8 lg:mx-0">
            <a
              href="https://www.facebook.com/profile.php?id=61582258022879"
              class="text-gray-400 hover:text-white transition-colors"
            >
              <span class="sr-only">Facebook</span>
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                />
              </svg>
            </a>
            <a href="https://www.tiktok.com/@inki.hu" class="text-gray-400 hover:text-white transition-colors">
              <span class="sr-only">TikTok</span>
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"
                />
              </svg>
            </a>
            <a href="https://www.instagram.com/inki.hu/" class="text-gray-400 hover:text-white transition-colors">
              <span class="sr-only">Instagram</span>
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                />
              </svg>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="mx-8 lg:mx-0">
          <h3 class="text-lg font-semibold mb-4">Gyors hivatkozások</h3>
          <ul class="space-y-2">
            <li><NuxtLink to="/" class="text-gray-300 hover:text-white transition-colors">Kezdőlap</NuxtLink></li>
            <li>
              <NuxtLink to="/ingatlanok/osszes+lakas" class="text-gray-300 hover:text-white transition-colors"
                >Lakások</NuxtLink
              >
            </li>
            <li>
              <NuxtLink to="/ingatlanok/osszes+haz" class="text-gray-300 hover:text-white transition-colors"
                >Házak</NuxtLink
              >
            </li>
            <li>
              <NuxtLink to="/ingatlanok" class="text-gray-300 hover:text-white transition-colors">Keresés</NuxtLink>
            </li>
            <li><NuxtLink to="/blog" class="text-gray-300 hover:text-white transition-colors">Blog</NuxtLink></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="mx-8 lg:mx-0">
          <h3 class="text-lg font-semibold mb-4">Elérhetőség</h3>
          <ul class="space-y-2 text-gray-300">
            <li>7621 Pécs, Citrom utca 2-6</li>
            <li>Email: info@inki.hu</li>
          </ul>
        </div>
      </div>

      <div class="border-t border-gray-800 mt-8 pt-8">
        <div class="flex flex-col items-center gap-4">
          <div class="flex gap-6 text-sm">
            <NuxtLink to="/aszf" class="text-gray-400 hover:text-white transition-colors"> ÁSZF </NuxtLink>
            <NuxtLink to="/impresszum" class="text-gray-400 hover:text-white transition-colors"> Impresszum </NuxtLink>
          </div>
          <p class="text-gray-400 text-center">&copy; 2025 Inki.hu Minden jog fenntartva.</p>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup lang="ts">
const newsletterEmail = ref('')
const newsletterLoading = ref(false)
const newsletterSuccess = ref(false)

const handleNewsletterSubmit = async () => {
  newsletterLoading.value = true
  newsletterSuccess.value = false

  try {
    // Simulate API call
    await new Promise((resolve) => setTimeout(resolve, 1000))

    // Here you would normally send the email to your backend
    // await $fetch('/api/newsletter/subscribe', {
    //   method: 'POST',
    //   body: { email: newsletterEmail.value }
    // })

    newsletterSuccess.value = true
    newsletterEmail.value = ''

    // Hide success message after 3 seconds
    setTimeout(() => {
      newsletterSuccess.value = false
    }, 3000)
  } catch {
    // Newsletter subscription failed silently
  } finally {
    newsletterLoading.value = false
  }
}
</script>
