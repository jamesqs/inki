# Kiemelt Ingatlanok (Featured Properties) Implementálása - API Prompt

## Háttér

A rendszerben szükség van arra, hogy az adminisztrátorok kiválaszthassák, mely ingatlanok jelenjenek meg kiemelt pozícióban a publikus oldal nyitólapján.

A funkció lehetővé teszi:
1. Ingatlanok kiemeltté tételét admin felületről
2. Kiemelt státusz időtartamának meghatározását (opcionális lejárati dátum)
3. Kiemelt ingatlanok sorrendjének beállítását
4. Kiemelt ingatlanok lekérdezését a publikus felületen

## Jelenlegi estates tábla struktúra (releváns mezők)

```sql
estates tábla:
- id (bigint)
- user_id (foreignId)
- name (string)
- slug (string, unique)
- description (text, nullable)
- price (decimal)
- price_type (string)
- currency (string)
- listing_type (enum: 'sale', 'rent')
- status (enum: 'draft', 'pending_review', 'approved', 'rejected', 'archived')
- rejection_reason (text, nullable)
- removal_reason (text, nullable)
- submitted_at (timestamp, nullable)
- reviewed_at (timestamp, nullable)
- published_at (timestamp, nullable)
- reviewed_by (foreignId, nullable)
- location_id (foreignId)
- district_id (foreignId, nullable)
- category_id (foreignId)
- subcategory_id (foreignId, nullable)
- address (string, nullable)
- zip (string, nullable)
- address_data (json, nullable)
- custom_attributes (json, nullable)
- photos (json, nullable)
- floor_plan_data (json, nullable)
- youtube_url (string, nullable)
- views (integer, default: 0)
- deleted_at (timestamp, nullable)
- created_at, updated_at
```

## Implementálandó feladatok

### 1. Estates tábla bővítése - Migration

Hozz létre egy migration-t a kiemelt ingatlan mezők hozzáadásához:
- Modul helye: `app/Modules/Estates/Database/Migrations/`
- Fájl név pattern: `{timestamp}_add_featured_fields_to_estates_table.php`

**Új mezők:**
```sql
- is_featured (boolean, default: false) - Kiemelt-e az ingatlan
- featured_from (timestamp, nullable) - Kitől kiemelt (opcionális, automatikusan beállítható)
- featured_until (timestamp, nullable) - Meddig kiemelt (opcionális, NULL = határozatlan ideig)
- featured_order (integer, default: 0) - Sorrend a kiemelt ingatlanok között (alacsonyabb = előrébb)
- featured_by (foreignId, nullable, references users.id) - Ki állította be kiemeltnek (admin user_id)
- featured_at (timestamp, nullable) - Mikor lett kiemeltté téve

Indexek:
- index: [is_featured, featured_order]
- index: [is_featured, featured_until]
- index: featured_by
```

**Migration struktúra:**
```php
public function up()
{
    Schema::table('estates', function (Blueprint $table) {
        $table->boolean('is_featured')->default(false)->after('status');
        $table->timestamp('featured_from')->nullable()->after('is_featured');
        $table->timestamp('featured_until')->nullable()->after('featured_from');
        $table->integer('featured_order')->default(0)->after('featured_until');
        $table->foreignId('featured_by')->nullable()->constrained('users')->nullOnDelete()->after('featured_order');
        $table->timestamp('featured_at')->nullable()->after('featured_by');

        $table->index(['is_featured', 'featured_order']);
        $table->index(['is_featured', 'featured_until']);
        $table->index('featured_by');
    });
}

public function down()
{
    Schema::table('estates', function (Blueprint $table) {
        $table->dropIndex(['is_featured', 'featured_order']);
        $table->dropIndex(['is_featured', 'featured_until']);
        $table->dropIndex('featured_by');

        $table->dropForeign(['featured_by']);
        $table->dropColumn([
            'is_featured',
            'featured_from',
            'featured_until',
            'featured_order',
            'featured_by',
            'featured_at'
        ]);
    });
}
```

### 2. Estate Model frissítése

Frissítsd az Estate modelt (`app/Modules/Estates/Models/Estate.php`):

**Fillable mezők bővítése:**
```php
protected $fillable = [
    // ... meglévő mezők ...
    'is_featured',
    'featured_from',
    'featured_until',
    'featured_order',
    'featured_by',
    'featured_at',
];
```

**Casts hozzáadása:**
```php
protected $casts = [
    // ... meglévő casts ...
    'is_featured' => 'boolean',
    'featured_from' => 'datetime',
    'featured_until' => 'datetime',
    'featured_at' => 'datetime',
];
```

**Kapcsolat hozzáadása:**
```php
public function featuredBy()
{
    return $this->belongsTo(User::class, 'featured_by');
}
```

**Scope-ok hozzáadása:**
```php
public function scopeFeatured($query)
{
    return $query->where('is_featured', true)
        ->where(function ($q) {
            $q->whereNull('featured_until')
              ->orWhere('featured_until', '>', now());
        });
}

public function scopeActiveFeatured($query)
{
    return $query->featured()
        ->where('status', 'approved')
        ->where(function ($q) {
            $q->whereNull('featured_from')
              ->orWhere('featured_from', '<=', now());
        })
        ->orderBy('featured_order', 'asc')
        ->orderBy('featured_at', 'desc');
}
```

### 3. Admin EstateController bővítése

Frissítsd az admin EstateController-t (`app/Modules/Estates/Http/Controllers/Admin/EstateController.php` vagy hasonló):

**Új metódusok hozzáadása:**

```php
/**
 * Ingatlan kiemeltté tétele
 */
public function setFeatured(SetFeaturedRequest $request, Estate $estate)
{
    $estate->update([
        'is_featured' => true,
        'featured_from' => $request->input('featured_from', now()),
        'featured_until' => $request->input('featured_until'),
        'featured_order' => $request->input('featured_order', 0),
        'featured_by' => auth()->id(),
        'featured_at' => now(),
    ]);

    return response()->json([
        'message' => 'Ingatlan sikeresen kiemeltté téve',
        'data' => new EstateResource($estate->fresh()),
    ]);
}

/**
 * Kiemelt státusz eltávolítása
 */
public function removeFeatured(Estate $estate)
{
    $estate->update([
        'is_featured' => false,
        'featured_from' => null,
        'featured_until' => null,
        'featured_order' => 0,
        'featured_by' => null,
        'featured_at' => null,
    ]);

    return response()->json([
        'message' => 'Kiemelt státusz eltávolítva',
        'data' => new EstateResource($estate->fresh()),
    ]);
}

/**
 * Kiemelt ingatlanok listázása (admin)
 */
public function getFeatured(Request $request)
{
    $query = Estate::query()
        ->with(['category', 'subcategory', 'location', 'user', 'featuredBy'])
        ->where('is_featured', true);

    // Szűrés aktív/lejárt kiemeltekre
    if ($request->has('active_only') && $request->boolean('active_only')) {
        $query->featured();
    }

    $estates = $query->orderBy('featured_order', 'asc')
        ->orderBy('featured_at', 'desc')
        ->paginate($request->input('per_page', 15));

    return EstateResource::collection($estates);
}

/**
 * Kiemelt ingatlanok sorrendjének frissítése
 */
public function updateFeaturedOrder(UpdateFeaturedOrderRequest $request)
{
    $orders = $request->input('orders'); // [{id: 1, order: 0}, {id: 2, order: 1}, ...]

    foreach ($orders as $item) {
        Estate::where('id', $item['id'])
            ->where('is_featured', true)
            ->update(['featured_order' => $item['order']]);
    }

    return response()->json([
        'message' => 'Sorrend sikeresen frissítve',
    ]);
}
```

### 4. Public EstateController bővítése

Frissítsd a publikus EstateController-t (`app/Modules/Estates/Http/Controllers/Public/EstateController.php` vagy hasonló):

**Új metódus hozzáadása:**

```php
/**
 * Kiemelt ingatlanok lekérése (publikus)
 */
public function getFeatured(Request $request)
{
    $limit = $request->input('limit', 6);
    $limit = min($limit, 20); // Maximum 20

    $estates = Estate::query()
        ->activeFeatured()
        ->with(['category', 'subcategory', 'location'])
        ->limit($limit)
        ->get();

    return EstateResource::collection($estates);
}
```

### 5. Request validációs osztályok létrehozása

Hozz létre a következő Request osztályokat:

**`app/Modules/Estates/Http/Requests/SetFeaturedRequest.php`**
```php
<?php

namespace App\Modules\Estates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SetFeaturedRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Middleware által védett
    }

    public function rules()
    {
        return [
            'featured_from' => 'nullable|date|before_or_equal:featured_until',
            'featured_until' => 'nullable|date|after_or_equal:featured_from',
            'featured_order' => 'nullable|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'featured_from.before_or_equal' => 'A kezdő dátum nem lehet későbbi a lejárati dátumnál',
            'featured_until.after_or_equal' => 'A lejárati dátum nem lehet korábbi a kezdő dátumnál',
        ];
    }
}
```

**`app/Modules/Estates/Http/Requests/UpdateFeaturedOrderRequest.php`**
```php
<?php

namespace App\Modules\Estates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFeaturedOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'orders' => 'required|array',
            'orders.*.id' => 'required|integer|exists:estates,id',
            'orders.*.order' => 'required|integer|min:0',
        ];
    }
}
```

### 6. EstateResource frissítése

Frissítsd az EstateResource-t (`app/Modules/Estates/Http/Resources/EstateResource.php`):

**Új mezők hozzáadása a toArray metódushoz:**
```php
public function toArray($request)
{
    return [
        // ... meglévő mezők ...
        'is_featured' => $this->is_featured,
        'featured_from' => $this->featured_from,
        'featured_until' => $this->featured_until,
        'featured_order' => $this->featured_order,
        'featured_at' => $this->featured_at,
        'featured_by' => $this->whenLoaded('featuredBy', function () {
            return [
                'id' => $this->featuredBy->id,
                'name' => $this->featuredBy->name,
            ];
        }),
    ];
}
```

### 7. API Routes regisztrálása

Add hozzá a route-okat a megfelelő routes fájlhoz (`routes/api.php`):

```php
// Admin routes (védett: auth:sanctum, role:admin)
Route::prefix('private/v1/admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Kiemelt ingatlanok kezelése
    Route::get('estate/featured', [EstateController::class, 'getFeatured']);
    Route::post('estate/{estate}/feature', [EstateController::class, 'setFeatured']);
    Route::delete('estate/{estate}/feature', [EstateController::class, 'removeFeatured']);
    Route::post('estate/featured/order', [EstateController::class, 'updateFeaturedOrder']);
});

// Public routes
Route::prefix('public/v1')->group(function () {
    Route::get('estate/featured', [PublicEstateController::class, 'getFeatured']);
});
```

### 8. Automatikus lejárat kezelése (opcionális, ajánlott)

Hozz létre egy scheduled command-ot, ami automatikusan eltávolítja a lejárt kiemelt státuszokat:

**`app/Console/Commands/RemoveExpiredFeaturedEstates.php`**
```php
<?php

namespace App\Console\Commands;

use App\Modules\Estates\Models\Estate;
use Illuminate\Console\Command;

class RemoveExpiredFeaturedEstates extends Command
{
    protected $signature = 'estates:remove-expired-featured';
    protected $description = 'Remove featured status from expired estates';

    public function handle()
    {
        $count = Estate::where('is_featured', true)
            ->whereNotNull('featured_until')
            ->where('featured_until', '<', now())
            ->update([
                'is_featured' => false,
            ]);

        $this->info("Removed featured status from {$count} expired estates.");
    }
}
```

**Regisztráld a Kernel.php-ben (app/Console/Kernel.php):**
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('estates:remove-expired-featured')->hourly();
}
```

## Tesztelési checklist

A implementáció után teszteld:
- [ ] Ingatlan kiemeltté tehető admin API-n keresztül
- [ ] Kiemelt státusz eltávolítható
- [ ] Lejárati dátummal rendelkező kiemelt ingatlanok automatikusan lejárnak
- [ ] Kiemelt ingatlanok sorrendje beállítható
- [ ] Publikus API csak az aktív, jóváhagyott, nem lejárt kiemelt ingatlanokat adja vissza
- [ ] Admin API látja az összes kiemelt ingatlant (lejártakat is)
- [ ] A featured scope-ok megfelelően működnek
- [ ] A kapcsolat a featuredBy userrel működik

## API Endpoint példák

### Admin - Kiemeltté tétel
```http
POST /private/v1/admin/estate/{id}/feature
Authorization: Bearer {token}
Content-Type: application/json

{
  "featured_from": "2025-11-01T00:00:00Z",
  "featured_until": "2025-12-01T00:00:00Z",
  "featured_order": 0
}
```

### Admin - Kiemelt státusz eltávolítása
```http
DELETE /private/v1/admin/estate/{id}/feature
Authorization: Bearer {token}
```

### Admin - Kiemelt ingatlanok listázása
```http
GET /private/v1/admin/estate/featured?active_only=true
Authorization: Bearer {token}
```

### Admin - Sorrend frissítése
```http
POST /private/v1/admin/estate/featured/order
Authorization: Bearer {token}
Content-Type: application/json

{
  "orders": [
    {"id": 123, "order": 0},
    {"id": 456, "order": 1},
    {"id": 789, "order": 2}
  ]
}
```

### Publikus - Kiemelt ingatlanok
```http
GET /public/v1/estate/featured?limit=6
```

## Fontos megjegyzések

1. **Csak jóváhagyott** (approved státuszú) ingatlanok jelenhetnek meg kiemelt pozícióban a publikus felületen
2. A `featured_from` és `featured_until` mezők opcionálisak:
   - Ha nincs `featured_from`, azonnal aktív
   - Ha nincs `featured_until`, határozatlan ideig kiemelt
3. A `featured_order` alacsonyabb száma = előrébb jelenik meg (0 = legelső)
4. Az `activeFeatured` scope biztosítja, hogy csak az érvényes kiemelt ingatlanok jelenjenek meg
5. A scheduled command óránként fut és automatikusan eltávolítja a lejárt státuszokat

## Bővítési lehetőségek (később)

- Limit a kiemelt ingatlanok számára (max. X ingatlan lehet egyszerre kiemelt)
- Email értesítés adminoknak, amikor egy kiemelt ingatlan hamarosan lejár
- Statisztika a kiemelt ingatlanok megtekintéseiről
- "Premium" kategóriák különböző megjelenítéssel

---

**Implementáció dátuma:** 2025-11-01
**Projekt:** Inki v4 - Real Estate Platform
**Modul:** Estates - Featured Properties
