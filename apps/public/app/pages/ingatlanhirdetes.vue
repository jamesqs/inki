<template>
  <div>
    <!-- SEO Meta Tags -->
    <Head>
      <Title>Okos és gyors ingatlaneladás – INKI.hu</Title>
      <Meta
        name="description"
        content="Ingatlaneladás gyorsan és ingyen. Okos, modern felület, AI-asszisztenssel támogatott hirdetésfeladás. inki.hu – otthon az eladásban."
      />
      <Meta name="keywords" content="ingatlaneladás, ingatlan hirdetés, ingyenes hirdetésfeladás, AI hirdetés" />

      <!-- Open Graph Meta Tags -->
      <Meta property="og:title" content="Okos és gyors ingatlaneladás – INKI.hu" />
      <Meta
        property="og:description"
        content="Ingatlaneladás gyorsan és ingyen. Okos, modern felület, AI-asszisztenssel támogatott hirdetésfeladás. inki.hu – otthon az eladásban."
      />
      <Meta property="og:image" content="https://inki.hu/og-image.jpg" />
      <Meta property="og:type" content="website" />
      <Meta property="og:url" content="https://inki.hu/ingatlaneladas" />

      <!-- Twitter Meta Tags -->
      <Meta name="twitter:card" content="summary_large_image" />
      <Meta name="twitter:title" content="Okos és gyors ingatlaneladás – INKI.hu" />
      <Meta
        name="twitter:description"
        content="Ingatlaneladás gyorsan és ingyen. Okos, modern felület, AI-asszisztenssel támogatott hirdetésfeladás. inki.hu – otthon az eladásban."
      />
      <Meta name="twitter:image" content="https://inki.hu/og-image.jpg" />

      <!-- Google Search Console Meta Tags -->
      <Meta name="robots" content="index, follow" />
      <Meta name="googlebot" content="index, follow" />
      <Link rel="canonical" href="https://inki.hu/ingatlaneladas" />
    </Head>

    <!-- 1. Hero Section -->
    <section class="relative overflow-hidden to-primary/10 mt-8">
      <div class="w-full px-4 py-16 md:py-8 relative">
        <!-- Background Image -->
        <img
          src="@/assets/hirdetes_kiemelt_kep.jpg"
          class="absolute w-full h-full top-0 left-0 rounded-4xl object-cover object-right z-0"
        />

        <!-- Content (above image) -->
        <div class="grid md:grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-center relative z-10">
          <!-- Left: Content -->
          <div class="space-y-6 md:space-y-8 pl-16 backdrop-blur-xs p-12 bg-white/20 rounded-3xl">
            <LogoNewWide class="h-12" />
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black urbanist leading-tight text-black drop-shadow-lg">
              Gyors, okos, <span class="text-primary">ingyenes</span> ingatlaneladás az inki.hu-n.
            </h1>

            <div class="space-y-3 text-lg md:text-xl text-black">
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center flex-shrink-0 mt-1">
                  <div class="w-2 h-2 rounded-full bg-white" />
                </div>
                <p class="font-semibold drop-shadow-md">Ingyenes hirdetésfeltöltés</p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center flex-shrink-0 mt-1">
                  <div class="w-2 h-2 rounded-full bg-white" />
                </div>
                <p class="font-semibold drop-shadow-md">Profi AI-hirdetésszöveg egy pillanat alatt</p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center flex-shrink-0 mt-1">
                  <div class="w-2 h-2 rounded-full bg-white" />
                </div>
                <p class="font-semibold drop-shadow-md">2 perc alatt kész a hirdetésed</p>
              </div>
            </div>

            <div class="pt-4">
              <a href="https://inki.hu/property/sell" target="_blank">
                <InkiButton variant="error" class="text-lg px-8 py-4 shadow-lg hover:shadow-xl transition-all">
                  Feltöltöm a hirdetésem
                </InkiButton>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Features Section -->
    <section class="py-16 md:py-24 bg-white">
      <div class="w-full px-4">
        <!-- Section Header -->
        <div class="text-center mb-12 md:mb-16 max-w-3xl mx-auto">
          <h2 class="text-3xl md:text-4xl lg:text-5xl font-black urbanist mb-4">
            Az inki.hu-n élmény a hirdetésfeladás – éld át te is!
          </h2>
          <p class="text-lg text-gray-600">Minden eszköz a kezedben, hogy gyorsan és hatékonyan add el ingatlanodat</p>
        </div>

        <!-- Feature Boxes -->
        <div class="space-y-6 max-w-5xl mx-auto">
          <!-- Feature 1 -->
          <div
            class="bg-primary border-2 border-gray-100 rounded-3xl p-8 md:p-10 hover:shadow-xl transition-all duration-300"
          >
            <div class="flex items-start gap-6">
              <div class="flex-shrink-0">
                <div class="w-16 h-16 rounded-2xl bg-white flex items-center justify-center">
                  <CheckCircleIcon class="w-8 h-8 text-primary" />
                </div>
              </div>
              <div>
                <h3 class="text-2xl font-bold mb-3 text-white">Ingyenes minden funkció</h3>
                <p class="text-white text-lg leading-relaxed mb-2">
                  Nincs csomagdíj, rejtett költség, nincs apróbetűs rész.
                </p>
                <p class="text-white font-semibold text-lg">A hirdetésfeladás mindenkinek 0 Ft.</p>
              </div>
            </div>
          </div>

          <!-- Feature 2 -->
          <div
            class="bg-white border-2 border-gray-100 rounded-3xl p-8 md:p-10 hover:shadow-xl transition-all duration-300"
          >
            <div class="flex items-start gap-6">
              <div class="flex-shrink-0">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center">
                  <ClockIcon class="w-8 h-8 text-primary" />
                </div>
              </div>
              <div>
                <h3 class="text-2xl font-bold mb-3">2 perc alatt fent van a hirdetésed</h3>
                <p class="text-gray-600 text-lg leading-relaxed mb-2">Nyugodtan indítsd el a stoppert.</p>
                <p class="text-gray-900 font-semibold text-lg">
                  Nálunk tényleg villámgyors a folyamat — mobilon és laptopon is.
                </p>
              </div>
            </div>
          </div>

          <!-- Feature 3 -->
          <div
            class="bg-white border-2 border-gray-100 rounded-3xl p-8 md:p-10 hover:shadow-xl transition-all duration-300"
          >
            <div class="flex items-start gap-6">
              <div class="flex-shrink-0">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center">
                  <SparklesIcon class="w-8 h-8 text-primary" />
                </div>
              </div>
              <div>
                <h3 class="text-2xl font-bold mb-3">AI-asszisztens, ha szeretnéd</h3>
                <p class="text-gray-600 text-lg leading-relaxed mb-2">Nem kötelező, de bármikor kérhetsz segítséget.</p>
                <p class="text-gray-900 font-semibold text-lg mb-3">
                  Csak mesélj pár mondatban az ingatlanodról, akár hangfelvétellel, és az AI megírja azt a
                  hirdetésszöveget, ami képes valóban felkelteni a vevők figyelmét.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed">
                  Egy igényes hirdetésszöveget hosszadalmas és nehéz megírni. Az AI-asszisztens viszont pillanatok alatt
                  elkészíti helyetted.
                </p>
              </div>
            </div>
          </div>

          <!-- Feature 4 -->
          <div
            class="bg-white border-2 border-gray-100 rounded-3xl p-8 md:p-10 hover:shadow-xl transition-all duration-300"
          >
            <div class="flex items-start gap-6">
              <div class="flex-shrink-0">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center">
                  <DevicePhoneMobileIcon class="w-8 h-8 text-primary" />
                </div>
              </div>
              <div>
                <h3 class="text-2xl font-bold mb-3">Mobilra optimalizált minden lépés</h3>
                <p class="text-gray-600 text-lg leading-relaxed mb-2">Bárhol, bármikor feltöltheted.</p>
                <p class="text-gray-900 font-semibold text-lg">
                  Nem szükséges számítógéphez ülnöd, intézheted a teljes folyamatot a mobilodról.
                </p>
              </div>
            </div>
          </div>

          <!-- Feature 5 -->
          <div
            class="bg-white border-2 border-gray-100 rounded-3xl p-8 md:p-10 hover:shadow-xl transition-all duration-300"
          >
            <div class="flex items-start gap-6">
              <div class="flex-shrink-0">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center">
                  <ArrowPathIcon class="w-8 h-8 text-primary" />
                </div>
              </div>
              <div>
                <h3 class="text-2xl font-bold mb-3">Nincs kizárólagosság</h3>
                <p class="text-gray-600 text-lg leading-relaxed mb-2">Hirdess nálunk is!</p>
                <p class="text-gray-900 font-semibold text-lg">
                  Adj esélyt a gyorsabb eladásnak – töltsd fel a hirdetésed az inki.hu-ra is!
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-12 flex justify-center">
          <a href="https://inki.hu/property/sell" target="_blank">
            <InkiButton variant="secondary" class="text-lg px-8 py-4"> Kipróbálom </InkiButton>
          </a>
        </div>
      </div>
    </section>

    <!-- 3. Smart Selling Section -->
    <section class="py-16 md:py-24 bg-primary w-full rounded-4xl">
      <div class="w-full px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center max-w-6xl mx-auto text-white">
          <!-- Left: Content -->
          <div class="space-y-6">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-black urbanist">Okos eladás? Próbáld ki most!</h2>

            <p class="text-xl text-white leading-relaxed">
              A hirdetésed egy modern, átlátható felületre kerül. A vevők és bérlők regisztráció nélkül, korlátlanul
              böngészhetnek — így könnyebben rád találnak.
            </p>

            <div class="space-y-4 pt-4">
              <div class="flex items-start gap-4">
                <div class="w-6 h-6 flex-shrink-0 mt-1">
                  <div class="w-full h-full border-2 border-white rounded-sm flex items-center justify-center">
                    <CheckIcon class="w-4 h-4 text-white" />
                  </div>
                </div>
                <div>
                  <h4 class="font-bold text-lg mb-1">Ingyenes böngészés</h4>
                  <p class="text-white">A hirdetésed bárki számára látható. Nem rejtjük regisztráció mögé.</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div class="w-6 h-6 flex-shrink-0 mt-1">
                  <div class="w-full h-full border-2 border-white rounded-sm flex items-center justify-center">
                    <CheckIcon class="w-4 h-4 text-white" />
                  </div>
                </div>
                <div>
                  <h4 class="font-bold text-lg mb-1">Letisztult, átlátható adatlap</h4>
                  <p class="text-white">A fontos információk jól láthatók, zavaró elemek nélkül.</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div class="w-6 h-6 flex-shrink-0 mt-1">
                  <div class="w-full h-full border-2 border-white rounded-sm flex items-center justify-center">
                    <CheckIcon class="w-4 h-4 text-white" />
                  </div>
                </div>
                <div>
                  <h4 class="font-bold text-lg mb-1">Fotó, videó, alaprajz feltöltés egyszerűen</h4>
                  <p class="text-white">Hogy a vevők egy pillanat alatt átlássák az ingatlanod adottságait.</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div class="w-6 h-6 flex-shrink-0 mt-1">
                  <div class="w-full h-full border-2 border-white rounded-sm flex items-center justify-center">
                    <CheckIcon class="w-4 h-4 text-white" />
                  </div>
                </div>
                <div>
                  <h4 class="font-bold text-lg mb-1">Biztonságos kapcsolatfelvétel</h4>
                  <p class="text-white">A kommunikáció átlátható, kényelmes és könnyen kezelhető.</p>
                </div>
              </div>
            </div>

            <div class="pt-6">
              <a href="https://inki.hu/property/sell" target="_blank">
                <InkiButton variant="error" class="text-lg px-8 py-4"> Elkezdem a hirdetésfeladást </InkiButton>
              </a>
            </div>
          </div>

          <!-- Right: Screenshot/Visual -->
          <div class="relative">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
              <img src="@/assets/inki_oldal.jpg" />
              <!-- Placeholder for screenshot -->
            </div>
            <!-- Decorative element -->
            <div class="absolute -bottom-6 -right-6 w-40 h-40 bg-primary/20 rounded-full blur-3xl -z-10" />
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Mini CTA Section -->
    <section class="py-16 md:py-20 bg-gradient-to-br from-primary/5 via-primary/10 to-primary/5">
      <div class="w-full px-4">
        <div class="max-w-3xl mx-auto text-center space-y-6">
          <h3 class="text-2xl md:text-3xl lg:text-4xl font-bold urbanist leading-tight">Miért ne próbálnád ki?</h3>

          <div class="space-y-3 text-lg md:text-xl text-gray-700">
            <p class="leading-relaxed">A hirdetés feladása <strong>teljesen ingyenes</strong>.</p>
            <p class="leading-relaxed">
              Megtapasztalhatod, milyen profi hirdetést készíthetsz <strong>AI segítségével</strong>.
            </p>
            <p class="leading-relaxed">És adsz magadnak még egy esélyt az eladásra.</p>
          </div>

          <div class="pt-4 flex items-center justify-center">
            <a href="https://inki.hu/property/sell" target="_blank">
              <InkiButton variant="primary" class="text-lg px-10 py-4 shadow-lg"> Feltöltöm most </InkiButton>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. Trust Section -->
    <section class="py-16 md:py-24 bg-white">
      <div class="w-full px-4">
        <div class="max-w-4xl mx-auto text-center">
          <div class="mb-12">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-primary/10 mb-6">
              <ShieldCheckIcon class="w-12 h-12 text-primary" />
            </div>
            <h2 class="text-3xl md:text-4xl font-black urbanist mb-8">Biztonságos ingatlaneladás</h2>
          </div>

          <div class="grid md:grid-cols-3 gap-8 md:gap-12">
            <div class="space-y-3">
              <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary/10 mb-2">
                <CheckBadgeIcon class="w-8 h-8 text-primary" />
              </div>
              <h4 class="text-xl font-bold">Ellenőrzött hirdetések</h4>
              <p class="text-gray-600">Minden hirdetést átnézünk a biztonságod érdekében</p>
            </div>

            <div class="space-y-3">
              <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary/10 mb-2">
                <LockClosedIcon class="w-8 h-8 text-primary" />
              </div>
              <h4 class="text-xl font-bold">Biztonságos kapcsolatfelvétel</h4>
              <p class="text-gray-600">Adataid védve vannak, te döntöd el kit engedsz be</p>
            </div>

            <div class="space-y-3">
              <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary/10 mb-2">
                <BanknotesIcon class="w-8 h-8 text-primary" />
              </div>
              <h4 class="text-xl font-bold">Nincsenek rejtett költségek</h4>
              <p class="text-gray-600">Amit látsz, az van. Minden funkció ingyenes</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. FAQ Section -->
    <section class="py-16 md:py-24 bg-gray-50">
      <div class="w-full px-4">
        <div class="max-w-3xl mx-auto">
          <h2 class="text-3xl md:text-4xl lg:text-5xl font-black urbanist text-center mb-12 md:mb-16">
            Gyakori kérdések ingatlaneladás előtt
          </h2>

          <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <div
              class="bg-white rounded-2xl border-2 border-gray-100 overflow-hidden transition-all duration-300"
              :class="{ 'shadow-lg': openFaq === 1 }"
            >
              <button
                class="w-full px-6 md:px-8 py-6 flex items-center justify-between text-left hover:bg-gray-50 transition-colors"
                @click="toggleFaq(1)"
              >
                <span class="text-lg md:text-xl font-bold pr-4">Valóban minden ingyenes?</span>
                <ChevronDownIcon
                  class="w-6 h-6 flex-shrink-0 transition-transform duration-300"
                  :class="{ 'rotate-180': openFaq === 1 }"
                />
              </button>
              <div v-show="openFaq === 1" class="px-6 md:px-8 pb-6 text-gray-700 text-lg leading-relaxed">
                <p>
                  Igen. Az inki.hu-n minden funkciót ingyen használhatsz. Nincs csomagdíj, nincsenek rejtett költségek,
                  nincs apróbetűs rész.
                </p>
              </div>
            </div>

            <!-- FAQ Item 2 -->
            <div
              class="bg-white rounded-2xl border-2 border-gray-100 overflow-hidden transition-all duration-300"
              :class="{ 'shadow-lg': openFaq === 2 }"
            >
              <button
                class="w-full px-6 md:px-8 py-6 flex items-center justify-between text-left hover:bg-gray-50 transition-colors"
                @click="toggleFaq(2)"
              >
                <span class="text-lg md:text-xl font-bold pr-4">Hogyan működik az AI-asszisztens?</span>
                <ChevronDownIcon
                  class="w-6 h-6 flex-shrink-0 transition-transform duration-300"
                  :class="{ 'rotate-180': openFaq === 2 }"
                />
              </button>
              <div v-show="openFaq === 2" class="px-6 md:px-8 pb-6 text-gray-700 text-lg leading-relaxed">
                <p>
                  Mesélj pár mondatot az ingatlanodról és az AI megírja helyetted a hirdetésszöveget, igényes,
                  figyelemfelkeltő formában.
                </p>
              </div>
            </div>

            <!-- FAQ Item 3 -->
            <div
              class="bg-white rounded-2xl border-2 border-gray-100 overflow-hidden transition-all duration-300"
              :class="{ 'shadow-lg': openFaq === 3 }"
            >
              <button
                class="w-full px-6 md:px-8 py-6 flex items-center justify-between text-left hover:bg-gray-50 transition-colors"
                @click="toggleFaq(3)"
              >
                <span class="text-lg md:text-xl font-bold pr-4">Mennyi idő feltölteni egy hirdetést?</span>
                <ChevronDownIcon
                  class="w-6 h-6 flex-shrink-0 transition-transform duration-300"
                  :class="{ 'rotate-180': openFaq === 3 }"
                />
              </button>
              <div v-show="openFaq === 3" class="px-6 md:px-8 pb-6 text-gray-700 text-lg leading-relaxed space-y-3">
                <p>
                  Az AI-asszisztens jelentősen felgyorsítja a folyamatot, így akár 2 perc alatt is feltöltheted a
                  hirdetésedet.
                </p>
                <p>A teljes folyamat mobilról is kényelmes és gyors.</p>
              </div>
            </div>

            <!-- FAQ Item 4 -->
            <div
              class="bg-white rounded-2xl border-2 border-gray-100 overflow-hidden transition-all duration-300"
              :class="{ 'shadow-lg': openFaq === 4 }"
            >
              <button
                class="w-full px-6 md:px-8 py-6 flex items-center justify-between text-left hover:bg-gray-50 transition-colors"
                @click="toggleFaq(4)"
              >
                <span class="text-lg md:text-xl font-bold pr-4">Kell regisztráció a böngészéshez?</span>
                <ChevronDownIcon
                  class="w-6 h-6 flex-shrink-0 transition-transform duration-300"
                  :class="{ 'rotate-180': openFaq === 4 }"
                />
              </button>
              <div v-show="openFaq === 4" class="px-6 md:px-8 pb-6 text-gray-700 text-lg leading-relaxed">
                <p>
                  Nem. A böngészés az inki.hu-n nem regisztrációhoz kötött — a vevők és bérlők korlátlanul megnézhetik a
                  hirdetéseket.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. Final CTA Section -->
    <section class="py-20 md:py-28 bg-primary relative overflow-hidden">
      <!-- Decorative elements -->
      <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full blur-3xl" />
      <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl" />

      <div class="w-full px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white space-y-8">
          <h2 class="text-3xl md:text-4xl lg:text-5xl font-black urbanist leading-tight">
            Éld át te is az INKI-élményt.
          </h2>

          <p class="text-xl md:text-2xl font-light leading-relaxed">
            Hirdesd meg az ingatlanod okosabban, gyorsabban, hatékonyabban.
          </p>

          <div class="pt-4 flex justify-center">
            <a href="https://inki.hu/property/sell" target="_blank">
              <InkiButton
                variant="secondary"
                class="text-lg px-12 py-5 shadow-2xl bg-white text-black hover:bg-gray-100"
              >
                Kipróbálom
              </InkiButton>
            </a>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import {
  CheckCircleIcon,
  ClockIcon,
  SparklesIcon,
  DevicePhoneMobileIcon,
  ArrowPathIcon,
  CheckIcon,
  ShieldCheckIcon,
  CheckBadgeIcon,
  LockClosedIcon,
  BanknotesIcon,
  ChevronDownIcon,
} from '@heroicons/vue/24/outline'

definePageMeta({
  layout: 'selling',
})

// FAQ state
const openFaq = ref<number | null>(null)

const toggleFaq = (index: number) => {
  openFaq.value = openFaq.value === index ? null : index
}
</script>

<style scoped>
/* Additional smooth transitions */
.hover\:shadow-xl {
  transition: box-shadow 0.3s ease;
}
</style>
