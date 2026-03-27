<template>
  <div class="container mx-auto px-4 py-12 max-w-4xl">
    <h1 class="text-4xl font-bold mb-8">Sütiszabályzat (Cookie Policy)</h1>

    <div class="prose prose-lg max-w-none">
      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Mi az a süti (cookie)?</h2>
        <p class="mb-4">
          A sütik (cookies) kis méretű szöveges fájlok, amelyeket a weboldal az Ön böngészőjében tárol. Ezek segítenek a
          weboldal működésében, a felhasználói élmény javításában és információk gyűjtésében a látogatókról.
        </p>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Milyen sütiket használunk?</h2>

        <h3 class="text-xl font-semibold mb-3 mt-6">1. Feltétlenül szükséges sütik</h3>
        <p class="mb-4">
          Ezek a sütik elengedhetetlenek a weboldal alapvető funkcióinak működéséhez, mint például a bejelentkezés,
          navigáció és a weboldal biztonságos területeihez való hozzáférés.
        </p>
        <ul class="list-disc pl-6 mb-4">
          <li><strong>Munkamenet sütik</strong> - A bejelentkezési állapot fenntartása</li>
          <li><strong>Biztonsági sütik</strong> - CSRF védelem és hitelesítés</li>
          <li><strong>Preferenciák</strong> - Nyelvi beállítások tárolása</li>
        </ul>

        <h3 class="text-xl font-semibold mb-3 mt-6">2. Analitikai sütik</h3>
        <p class="mb-4">
          Ezek a sütik névtelen információkat gyűjtenek arról, hogy hogyan használják a látogatók a weboldalt. Az
          összegyűjtött információkat arra használjuk, hogy javítsuk a weboldal működését.
        </p>
        <ul class="list-disc pl-6 mb-4">
          <li><strong>Google Analytics</strong> - Látogatói statisztikák és viselkedés elemzése</li>
          <li><strong>Google Tag Manager</strong> - Marketing eszközök kezelése</li>
        </ul>

        <h3 class="text-xl font-semibold mb-3 mt-6">3. Funkcionális sütik</h3>
        <p class="mb-4">
          Ezek a sütik fokozzák a felhasználói élményt azáltal, hogy megjegyzik az Ön választásait és beállításait.
        </p>
        <ul class="list-disc pl-6 mb-4">
          <li><strong>Preferenciák tárolása</strong> - Keresési szűrők, nézet beállítások</li>
          <li><strong>Helyi tárolás</strong> - Űrlap kitöltések mentése</li>
        </ul>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Harmadik féltől származó sütik</h2>
        <p class="mb-4">Bizonyos esetekben harmadik fél szolgáltatók is használnak sütiket az oldalunkon:</p>
        <ul class="list-disc pl-6 mb-4">
          <li><strong>Google</strong> - Bejelentkezés, analitika, térképek</li>
          <li><strong>Facebook</strong> - Közösségi média integráció</li>
        </ul>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Hogyan kezelheti a sütiket?</h2>
        <p class="mb-4">
          A legtöbb böngésző automatikusan elfogadja a sütiket, de Ön módosíthatja a böngésző beállításait, hogy
          elutasítsa a sütiket vagy értesítést kapjon, amikor egy süti kerül elhelyezésre.
        </p>
        <p class="mb-4">Figyelem: A sütik letiltása esetén a weboldal egyes funkciói nem fognak megfelelően működni.</p>

        <h3 class="text-xl font-semibold mb-3 mt-6">Sütik törlése a böngészőben:</h3>
        <ul class="list-disc pl-6 mb-4">
          <li><strong>Chrome:</strong> Beállítások → Adatvédelem és biztonság → Sütik és egyéb webhelyadatok</li>
          <li><strong>Firefox:</strong> Beállítások → Adatvédelem és biztonság → Sütik és oldaladatok</li>
          <li><strong>Safari:</strong> Beállítások → Adatvédelem → Sütik kezelése</li>
          <li><strong>Edge:</strong> Beállítások → Sütik és webhelyek engedélyei</li>
        </ul>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Hozzájárulás és választás</h2>
        <p class="mb-4">
          Az oldal használatával Ön elfogadja a sütik használatát a jelen szabályzatban leírtak szerint. Ha nem járul
          hozzá a sütik használatához, kérjük, állítsa be böngészőjét a sütik blokkolására vagy ne használja
          weboldalunkat.
        </p>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Kapcsolat</h2>
        <p class="mb-4">Ha kérdése van a sütiszabályzattal kapcsolatban, vegye fel velünk a kapcsolatot:</p>
        <p class="mb-4">E-mail: privacy@inki.hu</p>
      </section>

      <p class="text-sm text-gray-600 mt-12">Utolsó frissítés: {{ new Date().toLocaleDateString('hu-HU') }}</p>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'default',
})

useSeoMeta({
  title: 'Sütiszabályzat',
  description: 'Az Inki.hu sütiszabályzata (Cookie Policy) - Hogyan használjuk a sütiket',
})
</script>
