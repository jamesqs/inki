# Backend Javítások a Kiemelési Rendszerhez

## Probléma összefoglalás

A frontend most már támogatja a highlight types rendszert, de a backend nem küldi vissza megfelelően az adatokat:

1. ✅ A kiemelés hozzáadása működik (`POST /private/v1/admin/estate/{id}/highlight`)
2. ❌ Az ingatlan lekérdezésekor nem érkezik vissza a `highlight_types` kapcsolat
3. ❌ A kiemelt lista még a régi `is_featured` flag-et használja

## Szükséges backend módosítások

### 1. Estate lekérdezés - Highlight Types eager loading

**Endpoint:** `GET /private/v1/admin/estate/{id}`

**Probléma:** A visszaküldött Estate objektum nem tartalmazza a `highlight_types` kapcsolatot.

**Megoldás:**

```php
// Estate Controller - show method
public function show($id)
{
    $estate = Estate::with([
        'location',
        'category',
        'subcategory.attributes',
        'user',
        'photos',
        'highlightTypes' // <- EZT HOZZÁ KELL ADNI!
    ])->findOrFail($id);

    return response()->json([
        'success' => true,
        'estate' => $estate
    ]);
}
```

**Elvárt JSON válasz struktúra:**

```json
{
  "success": true,
  "estate": {
    "id": 211,
    "name": "Lakás Budapest",
    "status": "approved",
    ...
    "highlight_types": [
      {
        "id": 2,
        "name": "Központi ingatlan",
        "slug": "central",
        "description": "Központi pozícióban megjelenő kiemelt ingatlan",
        "pivot": {
          "estate_id": 211,
          "highlight_type_id": 2,
          "featured_from": "2025-01-13 15:30:00",
          "featured_until": null,
          "featured_order": 0,
          "created_at": "2025-01-13T15:30:00.000000Z",
          "updated_at": "2025-01-13T15:30:00.000000Z"
        }
      }
    ]
  }
}
```

### 2. Estate lista lekérdezés - Highlight Types eager loading

**Endpoint:** `GET /private/v1/admin/estate`

**Probléma:** A lista lekérdezéskor sem érkezik a `highlight_types` kapcsolat.

**Megoldás:**

```php
// Estate Controller - index method
public function index(Request $request)
{
    $query = Estate::with([
        'location',
        'category',
        'subcategory',
        'user',
        'photos',
        'highlightTypes' // <- EZT HOZZÁ KELL ADNI!
    ]);

    // ... filtering logic

    return response()->json([
        'success' => true,
        'data' => $query->get(),
        'total' => $query->count()
    ]);
}
```

### 3. Kiemelt ingatlanok endpoint - Highlight Types filter

**Probléma:** A `/private/v1/admin/estate/featured` endpoint a régi `is_featured = 1` flag alapján dolgozik, nem a `estate_highlight_type` kapcsoló tábla alapján.

**Jelenlegi logika:**
```php
// ❌ RÉGI - NEM JÓ
Estate::where('is_featured', true)->get();
```

**Új megoldás:**

Két opció:

#### Opció A: Bővítsük a meglévő endpoint-ot

```php
// Estate Controller
public function featuredEstates(Request $request)
{
    $highlightType = $request->query('type'); // 'homepage', 'central', vagy null

    if ($highlightType) {
        // Új rendszer - highlight types alapján
        $estates = Estate::whereHas('highlightTypes', function ($query) use ($highlightType) {
            $query->where('slug', $highlightType);
        })
        ->with(['location', 'category', 'photos', 'highlightTypes'])
        ->orderBy('featured_order')
        ->get();
    } else {
        // Régi rendszer - backward compatibility
        $estates = Estate::where('is_featured', true)
            ->with(['location', 'category', 'photos', 'highlightTypes'])
            ->orderBy('featured_order')
            ->get();
    }

    return response()->json([
        'data' => $estates,
        'meta' => [
            'total' => $estates->count(),
            'current_page' => 1,
            'per_page' => $estates->count(),
            'last_page' => 1
        ]
    ]);
}
```

#### Opció B: Használjuk a már létező endpoint-ot

A `/private/v1/admin/estate/by-highlight/{slug}` endpoint már jó, csak meg kell győződni róla, hogy:

```php
// Estate Controller
public function estatesByHighlight($slug)
{
    $highlightType = HighlightType::where('slug', $slug)->firstOrFail();

    $estates = Estate::whereHas('highlightTypes', function ($query) use ($highlightType) {
        $query->where('highlight_type_id', $highlightType->id)
              ->where(function ($q) {
                  $q->whereNull('featured_from')
                    ->orWhere('featured_from', '<=', now());
              })
              ->where(function ($q) {
                  $q->whereNull('featured_until')
                    ->orWhere('featured_until', '>=', now());
              });
    })
    ->with(['location', 'category', 'photos', 'highlightTypes'])
    ->orderBy('featured_order')
    ->get();

    return response()->json([
        'data' => $estates
    ]);
}
```

### 4. Query parameter támogatás

**Opcionális, de ajánlott:**

```php
// Bármely Estate endpoint-on
if ($request->has('with')) {
    $relations = explode(',', $request->query('with'));
    $query->with($relations);
}
```

Ez lehetővé teszi:
```
GET /private/v1/admin/estate/211?with=highlight_types,photos,category
```

## Modell kapcsolat ellenőrzés

Győződj meg róla, hogy az `Estate` modellben van a kapcsolat:

```php
// app/Models/Estate.php

public function highlightTypes()
{
    return $this->belongsToMany(
        HighlightType::class,
        'estate_highlight_type', // kapcsoló tábla
        'estate_id',
        'highlight_type_id'
    )
    ->withPivot(['featured_from', 'featured_until', 'featured_order'])
    ->withTimestamps()
    ->orderBy('featured_order');
}
```

## Tesztelés

### 1. Estate lekérdezés tesztelése

```bash
curl -X GET "http://inki.api.test/api/private/v1/admin/estate/211" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Elvárt:** A válaszban szerepel a `highlight_types` tömb.

### 2. Kiemelés hozzáadása után lekérdezés

```bash
# 1. Kiemelés hozzáadása
curl -X POST "http://inki.api.test/api/private/v1/admin/estate/211/highlight" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "highlight_type_id": 2,
    "featured_from": "2025-01-13T15:30:00",
    "featured_order": 0
  }'

# 2. Újra lekérdezés
curl -X GET "http://inki.api.test/api/private/v1/admin/estate/211" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Elvárt:** A `highlight_types` tömbben megjelenik az új kiemelés.

### 3. Kiemelt lista tesztelése

```bash
curl -X GET "http://inki.api.test/api/private/v1/admin/estate/by-highlight/central" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Elvárt:** Csak azok az ingatlanok jelennek meg, amelyeknek van `central` highlight type-ja.

## Frontend változások összefoglalása

A frontend már készen van a highlight types kezelésére:

✅ `useHighlightTypes` composable
✅ Kiemelés hozzáadása/eltávolítása az ingatlan edit és detail oldalon
✅ Badge megjelenítés az ingatlan kártyákon
✅ Dokumentáció elkészítve

❌ **Hiányzik:** A backend nem küldi vissza a highlight_types-ot!

## Prioritás

🔴 **Magas prioritás:**
1. Estate lekérdezésnél highlight_types eager loading
2. By highlight endpoint megfelelő működése

🟡 **Közepes prioritás:**
3. Query parameter támogatás (`?with=highlight_types`)

🟢 **Alacsony prioritás:**
4. Régi `is_featured` flag deprecation (fokozatos átállás)

## Kérdések

Ha bármilyen kérdés van a backend implementációval kapcsolatban, ellenőrizd:
- Az `estate_highlight_type` kapcsoló tábla struktúrája
- Az `Estate::highlightTypes()` kapcsolat definíciója
- Az eager loading helyes működése

## Következő lépések

1. ✅ Implementáld a backend módosításokat
2. ✅ Teszteld az API válaszokat
3. ✅ Ellenőrizd a frontend-et, hogy most már megjelennek-e a kiemelések
4. ✅ Fokozatosan térj át a highlight types-ra a régi featured rendszerről
