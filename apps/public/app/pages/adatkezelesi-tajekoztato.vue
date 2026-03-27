<template>
  <div class="container mx-auto px-4 py-12 max-w-4xl">
    <h1 class="text-4xl font-bold mb-8">Adatkezelési tájékoztató</h1>

    <div class="prose prose-lg max-w-none">
      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">1. Adatkezelő</h2>
        <p class="mb-4">
          Az Inki.hu weboldal (a továbbiakban: "Szolgáltatás") adatkezelője a GDPR és a magyar adatvédelmi jogszabályok
          szerint kezeli a felhasználók személyes adatait.
        </p>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">2. Kezelt adatok köre</h2>
        <p class="mb-4">A Szolgáltatás az alábbi személyes adatokat kezeli:</p>
        <ul class="list-disc pl-6 mb-4">
          <li>Regisztráció során megadott adatok (név, e-mail cím, telefonszám)</li>
          <li>Hirdetésekben feltüntetett adatok és elérhetőségek</li>
          <li>Technikai adatok (IP-cím, cookie-k, böngésző adatok)</li>
          <li>Google vagy Facebook bejelentkezés esetén a szolgáltató által megosztott adatok</li>
        </ul>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">3. Az adatkezelés célja</h2>
        <ul class="list-disc pl-6 mb-4">
          <li>A Szolgáltatás működtetése és fejlesztése</li>
          <li>Felhasználói fiókok kezelése</li>
          <li>Hirdetések közzététele és kezelése</li>
          <li>Felhasználók közötti kapcsolatfelvétel elősegítése</li>
          <li>Statisztikai elemzések készítése</li>
          <li>Jogsértések megelőzése és kivizsgálása</li>
        </ul>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">4. Az adatkezelés jogalapja</h2>
        <p class="mb-4">Az adatkezelés jogalapja:</p>
        <ul class="list-disc pl-6 mb-4">
          <li>A felhasználó önkéntes hozzájárulása</li>
          <li>A szolgáltatási szerződés teljesítése</li>
          <li>Jogszabályi kötelezettség teljesítése</li>
          <li>Az adatkezelő vagy harmadik fél jogos érdeke</li>
        </ul>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">5. Az adatok megőrzési ideje</h2>
        <p class="mb-4">
          A személyes adatokat csak a szükséges ideig őrizzük meg. A felhasználói fiók törlését követően az adatokat 30
          napon belül töröljük, kivéve ahol jogszabály hosszabb megőrzést ír elő.
        </p>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">6. Érintetti jogok</h2>
        <p class="mb-4">A felhasználókat az alábbi jogok illetik meg:</p>
        <ul class="list-disc pl-6 mb-4">
          <li>Hozzáférési jog - tájékoztatás kérése a kezelt adatokról</li>
          <li>Helyesbítés joga - pontatlan adatok javítása</li>
          <li>Törléshez való jog - adatok törlésének kérése</li>
          <li>Adatkezelés korlátozásához való jog</li>
          <li>Adathordozhatósághoz való jog</li>
          <li>Tiltakozáshoz való jog</li>
        </ul>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">7. Sütik (Cookies)</h2>
        <p class="mb-4">
          A Szolgáltatás sütiket használ a felhasználói élmény javítása és a weboldal működésének biztosítása érdekében.
          További információk a
          <NuxtLink to="/cookie-policy" class="text-[#7199BA] hover:underline">Sütiszabályzatban</NuxtLink>.
        </p>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">8. Adatbiztonság</h2>
        <p class="mb-4">
          A személyes adatok védelmére megfelelő technikai és szervezési intézkedéseket alkalmazunk, hogy megvédjük
          azokat a jogosulatlan hozzáféréstől, módosítástól vagy nyilvánosságra hozataltól.
        </p>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">9. Kapcsolat</h2>
        <p class="mb-4">
          Adatkezeléssel kapcsolatos kérdésekben vagy jogai gyakorlása érdekében vegye fel velünk a kapcsolatot az
          alábbi elérhetőségeken keresztül:
        </p>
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
  title: 'Adatkezelési tájékoztató',
  description: 'Az Inki.hu adatkezelési tájékoztatója - Személyes adatok védelme és kezelése',
})
</script>
