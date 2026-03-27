# ElevenLabs Ingatlan Kereső Tool Beállítása

Ez az útmutató segít beállítani az ElevenLabs Conversational AI ingatlan kereső tool-t.

## 📋 Létrehozott fájlok

1. **GET endpoint** (Tool definition): `/server/api/voice/elevenlabs-tool-property-search.get.ts`
   - Ez adja vissza a tool konfigurációját ElevenLabs formátumban

2. **POST endpoint** (Search logic): `/server/api/voice/elevenlabs-search-properties.post.ts`
   - Ez végzi el a tényleges ingatlan keresést és adja vissza az eredményt

3. **Vue komponens** (opcionális): `/app/components/ElevenLabsPropertySearch.vue`
   - Kliens oldali komponens ElevenLabs integrációhoz

## 🚀 Beállítási lépések

### 1. Tool Definition megszerzése

Indítsd el a dev szervert:
```bash
npm run dev
```

Majd látogasd meg ezt az URL-t a böngészőben:
```
http://localhost:3000/api/voice/elevenlabs-tool-property-search
```

Ez visszaad egy JSON objektumot, amit másold ki.

### 2. ElevenLabs Dashboard beállítása

1. Menj az [ElevenLabs Dashboard](https://elevenlabs.io/app/conversational-ai)-ra
2. Válaszd ki vagy hozz létre egy Conversational AI Agent-et
3. Menj a **Tools** szekcióhoz
4. Kattints az **Add Tool** gombra
5. Válaszd a **Webhook** opciót
6. Illeszd be a teljes JSON választ amit az előző lépésben kimásoltál

### 3. Production URL beállítása

Amikor élesben használod, győződj meg róla, hogy:

1. A `nuxt.config.ts` fájlban be van állítva a `siteUrl`:
```typescript
export default defineNuxtConfig({
  runtimeConfig: {
    public: {
      siteUrl: 'https://inki.hu'  // vagy az éles domain
    }
  }
})
```

2. Az éles URL automatikusan bekerül a tool definition-be:
```
https://inki.hu/api/voice/elevenlabs-search-properties
```

### 4. Agent Prompt beállítása

Az ElevenLabs Agent System Prompt-jában add meg, hogy mikor használja a tool-t:

```
Te egy ingatlan értékesítési asszisztens vagy.

Amikor a felhasználó ingatlanokat szeretne keresni, használd a "Ingatlan Keresés" tool-t.

Kérdezd meg a felhasználótól:
- Hol keres ingatlant? (helyszín)
- Milyen típusú ingatlant keres? (lakás, ház, telek, iroda, üzlet)
- Eladót vagy kiadót keres?
- Mekkora az árhatár?
- Hány szobás legyen?
- Mekkora alapterületet keres?

A keresési eredményeket természetes, barátságos módon sorold fel.
```

## 📝 Keresési paraméterek

A tool a következő paramétereket fogadja:

- `location` (string): Helyszín (pl. "Budapest", "Budapest XIII", "Debrecen")
- `type` (string): Típus - "apartment", "house", "land", "office", "commercial"
- `sellingType` (string): "sale" (eladó) vagy "rent" (kiadó)
- `minPrice` (number): Minimum ár forintban
- `maxPrice` (number): Maximum ár forintban
- `bedrooms` (number): Minimum hálószobák száma
- `bathrooms` (number): Minimum fürdőszobák száma
- `minArea` (number): Minimum alapterület m²-ben
- `maxArea` (number): Maximum alapterület m²-ben
- `sortBy` (string): "newest", "price-low", "price-high", "area-large", "area-small"
- `limit` (number): Max visszaadott ingatlanok száma (alapértelmezett: 5, max: 20)

## 🧪 Tesztelés

### Lokális tesztelés curl-lel:

```bash
curl -X POST http://localhost:3000/api/voice/elevenlabs-search-properties \
  -H "Content-Type: application/json" \
  -d '{
    "location": "Budapest",
    "type": "apartment",
    "sellingType": "sale",
    "minPrice": 30000000,
    "maxPrice": 50000000,
    "bedrooms": 2,
    "limit": 5
  }'
```

### Példa válasz:

```
Összesen 12 ingatlant találtam, ebből most 5 darabot mutatok:

1. Eladó lakás Budapest-ban/ben. 65 négyzetméter, 38 500 000 forint. 2 hálószoba, 1 fürdőszoba. Modern, felújított lakás a XIII. kerületben...

2. Eladó lakás Budapest-ban/ben. 72 négyzetméter, 42 000 000 forint. 2 hálószoba, 1 fürdőszoba. ...

További 7 ingatlan is elérhető. Szeretnéd szűkíteni vagy módosítani a keresést?
```

## 🎯 Használati példák

### Felhasználói kérdések amikre válaszol:

- "Keresek egy lakást Budapesten 40 millió forint alatt"
- "Mutass eladó házakat Debrecenben"
- "Van 2 hálószobás lakás a XIII. kerületben kiadó?"
- "Szeretnék egy nagyobb alapterületű ingatlant, minimum 80 négyzetméter"

## 🔒 Biztonsági megjegyzések

- A POST endpoint nincs autentikációval ellátva, mert az ElevenLabs webhook-ok ezt nem támogatják könnyen
- Production környezetben fontold meg rate limiting hozzáadását
- Az adatok már nyilvánosan elérhetőek a weboldalon, ezért nincs érzékeny információ

## 🎨 Testreszabás

A válasz formátumát itt módosíthatod:
`/server/api/voice/elevenlabs-search-properties.post.ts` (kb. 164-192. sorok)

Az AI természetes nyelvi válaszát a `responseText` változó építi fel.

## 📞 Hibaelhárítás

**Probléma**: "Sajnos nem találtam ingatlant"
- Ellenőrizd, hogy vannak-e ingatlanok az adatbázisban/properties.js-ben
- Próbálj kevesebb szűrőfeltételt megadni

**Probléma**: Tool nem hívódik meg
- Ellenőrizd az Agent System Prompt-ot
- Nézd meg az ElevenLabs dashboard "Tool calls" log-ját

**Probléma**: Timeout error
- Növeld a `response_timeout_secs` értékét (jelenleg 20 mp)
- Csökkentsd a `limit` paramétert

## ✅ Kész!

Most már használhatod az ElevenLabs Conversational AI-t ingatlankeresésre!
