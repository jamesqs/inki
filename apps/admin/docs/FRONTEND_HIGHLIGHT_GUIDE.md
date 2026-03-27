# Ingatlan Kiemelési Rendszer - Frontend Útmutató

## Áttekintés

Az ingatlan platform kétféle kiemelési rendszert használ:

1. **Featured rendszer**: Egyszerű flag-alapú rendszer (`is_featured`)
2. **Highlight Types rendszer**: Típus-alapú rendszer különböző kiemelési kategóriákkal

## Highlight Types Rendszer

### Elérhető Kiemelési Típusok

A rendszer támogatja a következő kiemelési típusokat:

- **homepage**: Főoldali kiemelés - Az ingatlanok a főoldalon jelennek meg
- **central**: Központi ingatlan - Különleges pozíció a főoldalon

Ezeket a típusokat a backend kezeli, és dinamikusan lekérdezhető a `/private/v1/admin/highlight-type/statistics` API végponton keresztül.

### API Végpontok

#### 1. Kiemelési típusok lekérdezése
```typescript
GET /private/v1/admin/highlight-type/statistics
```

Válasz:
```json
{
  "data": [
    {
      "id": 1,
      "name": "Főoldali kiemelés",
      "slug": "homepage",
      "description": "Főoldalon megjelenő kiemelt ingatlanok",
      "active_estates_count": 5,
      "estates_count": 8
    },
    {
      "id": 2,
      "name": "Központi ingatlan",
      "slug": "central",
      "description": "Központi pozícióban megjelenő kiemelt ingatlan",
      "active_estates_count": 1,
      "estates_count": 1
    }
  ]
}
```

#### 2. Ingatlanok lekérdezése kiemelési típus szerint
```typescript
GET /private/v1/admin/estate/by-highlight/{slug}
```

Példa: `GET /private/v1/admin/estate/by-highlight/homepage`

#### 3. Kiemelés hozzáadása ingatlanhoz
```typescript
POST /private/v1/admin/estate/{estate_id}/highlight

Body:
{
  "highlight_type_id": 1,
  "featured_from": "2025-01-01T00:00:00", // opcionális
  "featured_until": "2025-12-31T23:59:59", // opcionális
  "featured_order": 0
}
```

#### 4. Kiemelés eltávolítása ingatlanról
```typescript
DELETE /private/v1/admin/estate/{estate_id}/highlight/{highlight_type_id}
```

#### 5. Kiemelési sorrend frissítése
```typescript
POST /private/v1/admin/estate/highlight/{highlight_type_id}/order

Body:
{
  "orders": [
    { "estate_id": 1, "order": 0 },
    { "estate_id": 2, "order": 1 }
  ]
}
```

## Frontend Használat

### 1. Composable Használata

A `useHighlightTypes` composable biztosítja az összes szükséges funkciót:

```typescript
import { useHighlightTypes } from '~/composables/useHighlightTypes'

const {
  fetchHighlightTypes,           // Kiemelési típusok lekérdezése
  fetchEstatesByHighlightType,   // Ingatlanok lekérdezése típus szerint
  addHighlight,                   // Kiemelés hozzáadása
  removeHighlight,                // Kiemelés eltávolítása
  updateHighlightOrder,           // Sorrend frissítése
  getEstateHighlights,            // Ingatlan kiemeléseinek lekérése
  hasHighlightType,               // Ellenőrzi, hogy van-e adott típusú kiemelés
  getHighlightBadgeColor,         // Badge szín lekérése
  getHighlightBadgeLabel          // Badge címke lekérése
} = useHighlightTypes()
```

### 2. Kiemelések Megjelenítése az Ingatlan Kártyákon

A `PropertyReviewCard` komponens automatikusan megjeleníti az ingatlan kiemelésekeit:

```vue
<PropertyReviewCard :estate="estate" />
```

A komponens kiolvassa az `estate.highlight_types` tömböt és megjeleníti a megfelelő badge-eket.

### 3. Kiemelési Típusok Listázása

```vue
<script setup>
const { fetchHighlightTypes } = useHighlightTypes()
const highlightTypes = ref([])

onMounted(async () => {
  highlightTypes.value = await fetchHighlightTypes()
})
</script>

<template>
  <div v-for="type in highlightTypes" :key="type.id">
    <h3>{{ type.name }}</h3>
    <p>{{ type.description }}</p>
    <p>Aktív: {{ type.active_estates_count }} / {{ type.estates_count }}</p>
  </div>
</template>
```

### 4. Kiemelés Hozzáadása/Eltávolítása

```vue
<script setup>
const { addHighlight, removeHighlight } = useHighlightTypes()
const toast = useToast()

const handleAddHighlight = async (estateId: number, highlightTypeId: number) => {
  try {
    await addHighlight(
      estateId,
      highlightTypeId,
      new Date().toISOString(), // featured_from (opcionális)
      null,                      // featured_until (opcionális)
      0                          // featured_order
    )

    toast.add({
      title: 'Kiemelés hozzáadva',
      color: 'green'
    })
  } catch (error) {
    toast.add({
      title: 'Hiba történt',
      color: 'red'
    })
  }
}

const handleRemoveHighlight = async (estateId: number, highlightTypeId: number) => {
  try {
    await removeHighlight(estateId, highlightTypeId)

    toast.add({
      title: 'Kiemelés eltávolítva',
      color: 'green'
    })
  } catch (error) {
    toast.add({
      title: 'Hiba történt',
      color: 'red'
    })
  }
}
</script>
```

### 5. Ingatlan Típus Definíció

A TypeScript típusok a következőképpen vannak definiálva:

```typescript
// Estate típus a highlight_types kapcsolattal
export interface EstateWithHighlights extends Estate {
  highlight_types?: Array<HighlightType & { pivot: HighlightPivot }>
}

// Kiemelési típus
export interface HighlightType {
  id: number
  name: string
  slug: string
  description: string
  active_estates_count?: number
  estates_count?: number
}

// Pivot adatok (kapcsoló tábla adatok)
export interface HighlightPivot {
  highlight_type_id: number
  estate_id: number
  featured_from: string | null
  featured_until: string | null
  featured_order: number
  created_at: string
  updated_at: string
}
```

## Főoldal Szerkesztő Integráció

A főoldal szerkesztőben (`/nyitolap-szerkeszto`) a `featured-properties` blokk típusban lehet beállítani, hogy milyen típusú ingatlanokat jelenítsen meg:

```vue
<template>
  <select v-model="localSettings.type">
    <option value="random">Véletlenszerű</option>
    <option value="latest">Legfrissebb</option>
    <option value="homepage">Főoldali kiemelés</option>
    <option value="central">Központi ingatlan</option>
  </select>
</template>
```

Amikor a `type` értéke `homepage` vagy `central`, a frontend API-nak az adott kiemelési típusú ingatlanokat kell lekérdeznie.

### Frontend API hívás példa (a felhasználói oldalon)

```typescript
// Főoldali kiemelt ingatlanok lekérése
const featuredProperties = await $fetch('/api/properties/featured', {
  query: {
    type: 'homepage',  // vagy 'central'
    limit: 6
  }
})
```

## Badge Színek és Stílusok

A badge színek slug alapján:

- `homepage`: **primary** (kék)
- `central`: **secondary** (szürke/lila)
- `featured`: **warning** (sárga/narancssárga)

```typescript
const getHighlightBadgeVariant = (slug: string) => {
  const colorMap = {
    homepage: 'primary',
    central: 'secondary',
    featured: 'warning'
  }
  return colorMap[slug] || 'neutral'
}
```

## Ingatlan Szerkesztő Oldal

Az `/ingatlan/edit/[id]` oldalon az `approved` státuszú ingatlanoknál megjelenik a kiemelési menedzsment szekció, ahol:

1. Látható az összes elérhető kiemelési típus
2. Látható, hogy az ingatlannak mely kiemelései vannak aktívak
3. Hozzá lehet adni új kiemelést (dátumokkal és sorrenddel)
4. El lehet távolítani meglévő kiemelést

## Best Practices

1. **Mindig ellenőrizd a státuszt**: Csak `approved` státuszú ingatlanokat lehet kiemelni
2. **Használj optimista UI-t**: A művelet végrehajtása közben mutass loading állapotot
3. **Hibakezelés**: Mindig kezelje a network hibákat és mutass érthető hibaüzeneteket
4. **Újratöltés**: Kiemelés hozzáadása/eltávolítása után töltsd újra az ingatlan adatait
5. **Típusellenőrzés**: Használd a `EstateWithHighlights` típust, amikor kiemeléseket kezelsz

## Példa: Teljes Kiemelési Munkafolyamat

```vue
<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useHighlightTypes } from '~/composables/useHighlightTypes'
import type { HighlightType, EstateWithHighlights } from '~/composables/useHighlightTypes'

const {
  fetchHighlightTypes,
  addHighlight,
  removeHighlight,
  hasHighlightType,
  getEstateHighlights
} = useHighlightTypes()

const estate = ref<EstateWithHighlights | null>(null)
const highlightTypes = ref<HighlightType[]>([])
const showModal = ref(false)
const selectedType = ref<HighlightType | null>(null)

onMounted(async () => {
  // Betöltjük az ingatlan és a kiemelési típusok adatait
  await Promise.all([
    loadEstate(),
    loadHighlightTypes()
  ])
})

const loadHighlightTypes = async () => {
  highlightTypes.value = await fetchHighlightTypes()
}

const openAddDialog = (type: HighlightType) => {
  selectedType.value = type
  showModal.value = true
}

const handleAdd = async () => {
  if (!estate.value || !selectedType.value) return

  await addHighlight(
    estate.value.id,
    selectedType.value.id,
    new Date().toISOString(),
    null,
    0
  )

  await loadEstate() // Újratöltés
  showModal.value = false
}

const handleRemove = async (type: HighlightType) => {
  if (!estate.value) return

  await removeHighlight(estate.value.id, type.id)
  await loadEstate() // Újratöltés
}
</script>

<template>
  <div v-if="estate">
    <!-- Kiemelések megjelenítése -->
    <div v-for="highlight in getEstateHighlights(estate)" :key="highlight.id">
      <UBadge>{{ highlight.name }}</UBadge>
    </div>

    <!-- Kiemelési típusok listája -->
    <div v-for="type in highlightTypes" :key="type.id">
      <button
        v-if="!hasHighlightType(estate, type.slug)"
        @click="openAddDialog(type)"
      >
        Hozzáadás: {{ type.name }}
      </button>

      <button
        v-else
        @click="handleRemove(type)"
      >
        Eltávolítás: {{ type.name }}
      </button>
    </div>
  </div>
</template>
```

## Troubleshooting

### A kiemelések nem jelennek meg

1. Ellenőrizd, hogy az ingatlan `approved` státuszban van-e
2. Győződj meg arról, hogy az API válaszban benne van a `highlight_types` kapcsolat
3. Nézd meg a network tabot a DevTools-ban

### A kiemelések hozzáadása/eltávolítása nem működik

1. Ellenőrizd az autentikációs tokent
2. Győződj meg arról, hogy a megfelelő API végpontot hívod meg
3. Ellenőrizd a request body formátumát

### A típushibák

Használd a `EstateWithHighlights` típust ahelyett, hogy `Estate`-et használnál, amikor kiemeléseket kezelsz.

## További Információk

- Backend API dokumentáció: `/api/docs`
- Kiemelési típusok kezelése: `/ingatlan/kiemelesi-tipusok`
- Kiemelt ingatlanok listája: `/ingatlan/kiemelt`
- Főoldal szerkesztő: `/nyitolap-szerkeszto`
