# AI Usage Tracking - Frontend Implementation Guide

## ✅ Már Implementálva

### 1. Form Setup
A `property/sell.vue`-ban már be van állítva az `ai_meta` objektum:

```typescript
ai_meta: {
  is_description_ai_generated: false,
  is_title_ai_generated: false,
  ai_description_generated_at: null as string | null,
  ai_title_generated_at: null as string | null
}
```

### 2. Title Generation Tracking
Amikor a **voice assistant** címet generál, automatikusan beállítódik:

```typescript
// property/sell.vue:2849-2851
sellForm.value.ai_meta.is_title_ai_generated = true
sellForm.value.ai_meta.ai_title_generated_at = new Date().toISOString()
```

### 3. API Integration
A `preparePropertyData()` függvény már küldi az `ai_meta` mezőt a backend-nek:

```typescript
// property/sell.vue:1220-1221
ai_meta: sellForm.value.ai_meta
```

---

## 📝 Példa: Description Generation Implementálás

Ha később szeretnél **description generálást** is AI-val, így kell implementálni:

### 1. AI Description Generation Button (UI)

Adj hozzá egy gombot a description mező mellé:

```vue
<template>
  <div>
    <label>Leírás</label>
    <div class="relative">
      <textarea
        v-model="sellForm.description"
        placeholder="Írja le az ingatlant..."
        rows="6"
      />

      <!-- AI Generate Button -->
      <button
        @click="generateDescriptionWithAI"
        :disabled="generatingDescription"
        class="absolute top-2 right-2 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 disabled:opacity-50"
      >
        <span v-if="generatingDescription">
          <svg class="animate-spin h-4 w-4 inline mr-2" ... />
          Generálás...
        </span>
        <span v-else>
          ✨ AI Leírás
        </span>
      </button>
    </div>

    <!-- AI Generated Badge -->
    <p v-if="sellForm.ai_meta.is_description_ai_generated" class="mt-2 text-xs text-purple-600">
      ✨ Ez a leírás AI-val lett generálva
    </p>
  </div>
</template>
```

### 2. Generate Description Function

```typescript
const generatingDescription = ref(false)

const generateDescriptionWithAI = async () => {
  if (generatingDescription.value) return

  // Validation - ellenőrizd hogy van elég adat
  if (!sellForm.value.title || !sellForm.value.address.location) {
    alert('Kérlek add meg a címet és helyszínt először!')
    return
  }

  generatingDescription.value = true

  try {
    const response = await $fetch('/api/ai/generate-property-description', {
      method: 'POST',
      body: {
        transcription: sellForm.value.title, // vagy bármilyen user által megadott szöveg
        propertyType: getCategoryName(sellForm.value.type),
        propertyName: sellForm.value.title,
        location: sellForm.value.address.location?.name,
        price: sellForm.value.price.amount,
        attributes: sellForm.value.attributes
      }
    })

    if (response.success && response.description) {
      // Beállítjuk a generált leírást
      sellForm.value.description = response.description

      // ✅ FONTOS: Beállítjuk az AI tracking flag-eket
      sellForm.value.ai_meta.is_description_ai_generated = true
      sellForm.value.ai_meta.ai_description_generated_at = new Date().toISOString()

      // Feedback a usernek
      const toast = useToast()
      toast.success('Leírás generálva!', 'Az AI elkészítette a javasolt leírást.')
    }
  } catch (error) {
    console.error('Failed to generate description:', error)
    alert('Hiba történt a leírás generálása közben. Próbáld újra!')
  } finally {
    generatingDescription.value = false
  }
}
```

### 3. Manual Edit Detection (Opcionális)

Ha szeretnéd detektálni amikor a user manuálisan szerkeszti az AI-generált leírást:

```typescript
// Watch for manual description edits
let descriptionEditTimeout: NodeJS.Timeout

watch(() => sellForm.value.description, (newDesc, oldDesc) => {
  // Ha volt AI-generált leírás, és most módosította a user
  if (sellForm.value.ai_meta.is_description_ai_generated && newDesc !== oldDesc) {
    clearTimeout(descriptionEditTimeout)

    // Debounce - csak akkor jelezzük ha 2mp-ig nem változtatja
    descriptionEditTimeout = setTimeout(() => {
      // Opcionális: jelezd hogy már nem "tiszta" AI leírás
      console.log('User manually edited AI-generated description')

      // Vagy: állítsd vissza a flag-et
      // sellForm.value.ai_meta.is_description_ai_generated = false

      // Vagy: add hozzá egy új flag-et
      // sellForm.value.ai_meta.ai_description_manually_edited = true
    }, 2000)
  }
})
```

---

## 📊 Backend Response Check

A backend már készen áll fogadni az `ai_meta` mezőt:

```typescript
// POST /api/private/v1/user/estate
{
  title: "AI által generált cím",
  description: "AI által generált leírás",
  // ... other fields
  ai_meta: {
    is_description_ai_generated: true,
    is_title_ai_generated: true,
    ai_description_generated_at: "2025-11-27T12:34:56.789Z",
    ai_title_generated_at: "2025-11-27T12:35:01.123Z"
  }
}
```

---

## 🔍 Admin Statistics

A backend statistics endpoint már elérhető:

```typescript
// Admin only
const stats = await $fetch('/api/private/v1/admin/statistics/ai-usage', {
  headers: {
    'Authorization': `Bearer ${adminToken}`
  }
})

// Response:
{
  success: true,
  data: {
    total_estates: 150,
    ai_generated_descriptions: 45,
    ai_generated_titles: 67,
    both_ai_generated: 30,
    ai_description_percentage: 30.0,
    ai_title_percentage: 44.67
  }
}
```

---

## ✅ Testing Checklist

- [ ] Title generálás beállítja az `ai_meta.is_title_ai_generated` flag-et
- [ ] Description generálás beállítja az `ai_meta.is_description_ai_generated` flag-et
- [ ] `ai_meta` mező elküldésre kerül az API-nak property létrehozáskor
- [ ] Backend helyesen menti az `ai_meta` JSON mezőt
- [ ] Admin statistics endpoint helyes adatokat ad vissza
- [ ] Manuális szerkesztés esetén megfelelően működik a tracking

---

## 🎯 Quick Implementation Steps

1. ✅ Form setup - DONE
2. ✅ Title tracking - DONE
3. ✅ API integration - DONE
4. ⏳ Description generation button - TODO (lásd fent)
5. ⏳ Admin dashboard - TODO (backend fejlesztő)

---

**Megjegyzés:** Jelenleg csak a **title generation tracking** van implementálva a voice assistant-ban. A description generation még nincs UI-ban, de az API endpoint (`/api/ai/generate-property-description`) már létezik és használható!
