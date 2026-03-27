# Kiemelési Rendszer - Gyors Referencia

## Composable Import

```typescript
import { useHighlightTypes } from '~/composables/useHighlightTypes'
import type { HighlightType, EstateWithHighlights } from '~/composables/useHighlightTypes'
```

## API Műveletek

### Kiemelési típusok lekérése
```typescript
const { fetchHighlightTypes } = useHighlightTypes()
const types = await fetchHighlightTypes()
```

### Ingatlanok lekérése típus szerint
```typescript
const { fetchEstatesByHighlightType } = useHighlightTypes()
const estates = await fetchEstatesByHighlightType('homepage')
```

### Kiemelés hozzáadása
```typescript
const { addHighlight } = useHighlightTypes()

await addHighlight(
  estateId,           // number
  highlightTypeId,    // number
  featuredFrom,       // string | null (ISO datetime)
  featuredUntil,      // string | null (ISO datetime)
  featuredOrder       // number (0 = első)
)
```

### Kiemelés eltávolítása
```typescript
const { removeHighlight } = useHighlightTypes()

await removeHighlight(estateId, highlightTypeId)
```

### Sorrend frissítése
```typescript
const { updateHighlightOrder } = useHighlightTypes()

await updateHighlightOrder(highlightTypeId, [
  { estate_id: 1, order: 0 },
  { estate_id: 2, order: 1 }
])
```

## Helper Funkciók

### Ingatlan kiemeléseinek lekérése
```typescript
const { getEstateHighlights } = useHighlightTypes()
const highlights = getEstateHighlights(estate)
```

### Ellenőrzés: van-e adott típusú kiemelés?
```typescript
const { hasHighlightType } = useHighlightTypes()
const hasHomepage = hasHighlightType(estate, 'homepage')
```

### Badge szín lekérése
```typescript
const { getHighlightBadgeColor } = useHighlightTypes()
const color = getHighlightBadgeColor('homepage') // 'blue'
```

### Badge címke lekérése
```typescript
const { getHighlightBadgeLabel } = useHighlightTypes()
const label = getHighlightBadgeLabel('homepage') // 'Főoldali'
```

## Badge Színek

| Slug | Badge Variant | Szín |
|------|---------------|------|
| `homepage` | `primary` | Kék |
| `central` | `secondary` | Szürke/Lila |
| `featured` | `warning` | Sárga/Narancssárga |

## Kiemelési Típusok

| Slug | Név | Leírás |
|------|-----|--------|
| `homepage` | Főoldali kiemelés | Az ingatlanok a főoldalon jelennek meg |
| `central` | Központi ingatlan | Különleges pozíció a főoldalon |

## TypeScript Típusok

```typescript
// Ingatlan kiemelésekkel
interface EstateWithHighlights extends Estate {
  highlight_types?: Array<HighlightType & { pivot: HighlightPivot }>
}

// Kiemelési típus
interface HighlightType {
  id: number
  name: string
  slug: string
  description: string
  active_estates_count?: number
  estates_count?: number
}

// Kapcsoló tábla adatok
interface HighlightPivot {
  highlight_type_id: number
  estate_id: number
  featured_from: string | null
  featured_until: string | null
  featured_order: number
  created_at: string
  updated_at: string
}
```

## Példa Komponens

```vue
<script setup lang="ts">
import { useHighlightTypes } from '~/composables/useHighlightTypes'
import type { EstateWithHighlights } from '~/composables/useHighlightTypes'

const {
  fetchHighlightTypes,
  addHighlight,
  removeHighlight,
  hasHighlightType,
  getHighlightBadgeLabel
} = useHighlightTypes()

const estate = ref<EstateWithHighlights>()
const types = ref([])

onMounted(async () => {
  types.value = await fetchHighlightTypes()
})

const add = async (typeId: number) => {
  await addHighlight(estate.value.id, typeId, null, null, 0)
}

const remove = async (typeId: number) => {
  await removeHighlight(estate.value.id, typeId)
}
</script>

<template>
  <!-- Kiemelés badge megjelenítése -->
  <UBadge
    v-for="hl in estate.highlight_types"
    :key="hl.id"
  >
    {{ getHighlightBadgeLabel(hl.slug) }}
  </UBadge>

  <!-- Kiemelés hozzáadása/eltávolítása -->
  <div v-for="type in types" :key="type.id">
    <button
      v-if="!hasHighlightType(estate, type.slug)"
      @click="add(type.id)"
    >
      + {{ type.name }}
    </button>
    <button v-else @click="remove(type.id)">
      - {{ type.name }}
    </button>
  </div>
</template>
```

## Főoldal Blokk Beállítások

A `featured-properties` blokk típusban:

```typescript
{
  count: 6,
  type: 'homepage' | 'central' | 'random' | 'latest'
}
```

## Gyakori Hibák

❌ **NEM JÓ**: `Estate` típus használata
```typescript
const estate = ref<Estate>()
const highlights = estate.value.highlight_types // TypeScript hiba!
```

✅ **JÓ**: `EstateWithHighlights` típus használata
```typescript
const estate = ref<EstateWithHighlights>()
const highlights = estate.value.highlight_types // OK
```

---

❌ **NEM JÓ**: Nem `approved` státuszú ingatlan kiemelése
```typescript
// Draft vagy pending_review státuszú ingatlan
await addHighlight(estate.id, typeId)
```

✅ **JÓ**: Státusz ellenőrzés
```typescript
if (estate.status === 'approved') {
  await addHighlight(estate.id, typeId)
}
```

---

❌ **NEM JÓ**: Nem töltjük újra az adatokat kiemelés után
```typescript
await addHighlight(estate.id, typeId)
// Az ingatlan adatok elavultak!
```

✅ **JÓ**: Újratöltés a művelet után
```typescript
await addHighlight(estate.id, typeId)
await loadProperty() // Frissítés
```

## API Végpontok

| Művelet | Metódus | Végpont |
|---------|---------|---------|
| Típusok listája | GET | `/private/v1/admin/highlight-type/statistics` |
| Ingatlanok típus szerint | GET | `/private/v1/admin/estate/by-highlight/{slug}` |
| Kiemelés hozzáadása | POST | `/private/v1/admin/estate/{id}/highlight` |
| Kiemelés eltávolítása | DELETE | `/private/v1/admin/estate/{id}/highlight/{type_id}` |
| Sorrend frissítése | POST | `/private/v1/admin/estate/highlight/{type_id}/order` |

## Oldalak

- **Kiemelési típusok kezelése**: `/ingatlan/kiemelesi-tipusok`
- **Kiemelt ingatlanok**: `/ingatlan/kiemelt`
- **Ingatlan szerkesztés**: `/ingatlan/edit/[id]`
- **Főoldal szerkesztő**: `/nyitolap-szerkeszto`
