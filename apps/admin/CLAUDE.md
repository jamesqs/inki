# Claude Code Standards - Inki Admin

Ez a dokumentum a kód minőségi standardokat tartalmazza, amelyeket követni kell a Qodana hibák elkerülése érdekében.

## TypeScript / JavaScript

### 1. Async/Await
- **MINDIG** használj `await`-et async függvények hívásakor
- Különösen figyelj: `router.push()`, `navigateTo()`, store actions

```typescript
// ❌ ROSSZ
router.push('/home')
store.fetchData()

// ✅ JÓ
await router.push('/home')
await store.fetchData()
```

### 2. Unused Variables
- Használatlan paramétereket `_` prefixszel jelöld
- Használatlan importokat távolítsd el

```typescript
// ❌ ROSSZ
const handleClick = (event, index) => { /* event nem használt */ }

// ✅ JÓ
const handleClick = (_event, index) => { /* _event jelzi hogy szándékosan nem használt */ }
```

### 3. Exception Handling
- **NE** dobj hibát try блоkon belül, amit ugyanott elkapnál
- Validációkat és előfeltétel-ellenőrzéseket a try blokk **ELÉ** tedd
- Response hibáknál használj early return-t throw helyett

```typescript
// ❌ ROSSZ
async function fetchData() {
  try {
    const token = authStore.token
    if (!token) throw new Error('No token')  // Caught locally!
    // ...
  } catch (err) {
    console.error(err)
  }
}

// ✅ JÓ
async function fetchData() {
  const token = authStore.token
  if (!token) {
    error.value = 'No token'
    return
  }

  try {
    // csak hálózati/API hibákat kapjuk el
  } catch (err) {
    console.error(err)
  }
}
```

### 4. Deprecated Methods
- `substr()` helyett használj `slice()`-t

```typescript
// ❌ ROSSZ
str.substr(2, 9)

// ✅ JÓ
str.slice(2, 11)
```

### 5. Vue Script Setup
- **MINDIG** használj `lang="ts"`-t ha TypeScript szintaxist használsz

```vue
// ❌ ROSSZ
<script setup>
const fn = (param: string) => {}  // TypeScript syntax without lang="ts"
</script>

// ✅ JÓ
<script setup lang="ts">
const fn = (param: string) => {}
</script>
```

## Vue Components

### 6. Form/API Error Handling Pattern
Komponensekben és composable-ökben ez a minta követendő:

```typescript
const submitForm = async () => {
  // 1. Validáció ELŐSZÖR
  if (!validateForm()) return

  // 2. Auth ellenőrzés a try ELŐTT
  const token = authStore.token
  if (!token) {
    toast.add({ title: 'Hiba', description: 'Nincs bejelentkezve', color: 'danger' })
    return
  }

  // 3. Loading state
  isSubmitting.value = true

  try {
    const response = await fetch(...)

    // 4. Response hiba: early return, NE throw
    if (!response.ok) {
      const errorData = await response.json()
      toast.add({ title: 'Hiba', description: errorData.message, color: 'danger' })
      return
    }

    // 5. Siker
    toast.add({ title: 'Siker', ... })
  } catch (err) {
    // 6. Csak hálózati hibák kerülnek ide
    console.error(err)
    toast.add({ title: 'Hiba', description: 'Hálózati hiba', color: 'danger' })
  } finally {
    isSubmitting.value = false
  }
}
```

## Server API (Nuxt)

### 7. Server API Handler Pattern

```typescript
export default defineEventHandler(async (event) => {
  // 1. Body parse és validáció a try ELŐTT
  const body = await readBody(event)

  if (!body.requiredField) {
    throw createError({ statusCode: 400, statusMessage: 'Field required' })
  }

  try {
    // 2. Üzleti logika
    const result = await doSomething(body)

    // 3. Belső hibák: return createError, NE throw
    if (!result) {
      return createError({ statusCode: 500, statusMessage: 'Failed' })
    }

    return { success: true, data: result }
  } catch (error: any) {
    throw createError({
      statusCode: error.statusCode || 500,
      statusMessage: error.message || 'Server error'
    })
  }
})
```

## Workflow

### 8. Linter futtatása
- Minden kódmódosítás után futtasd az `npm run lint:fix` parancsot
- Javítsd az összes lint hibát mielőtt befejezettnek tekintenéd a feladatot
- Ha a lint:fix nem tudja automatikusan javítani, kézzel javítsd a maradék hibákat

### 9. Backend API
- A Laravel backend API forráskódja a szülő mappában található: `../api/`
- Ha egy fejlesztés API módosítást is igényel, ott kell keresni és szerkeszteni a végpontokat
- A Nuxt szerver (`server/api/`) csak proxy-ként működik a Laravel API felé

## NPM Dependencies

### 10. Vulnerable Packages
- Rendszeresen futtass `npm audit`-ot
- Frissítsd a sebezhetőségeket tartalmazó csomagokat

---

Utolsó frissítés: 2026-01-07
