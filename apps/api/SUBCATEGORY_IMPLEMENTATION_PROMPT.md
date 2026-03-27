# Subcategory Rendszer Implementálása - PHPStorm Prompt

## Háttér

A jelenlegi rendszerben a tulajdonságokat (attributes) közvetlenül a kategóriákhoz (categories) rendeljük.
Át kell alakítanunk a struktúrát úgy, hogy:
1. Bevezetünk egy új **subcategories** (alkategóriák) szintet
2. A kategóriáknak lehetnek alkategóriái
3. A tulajdonságokat **NEM a kategóriához, hanem az alkategóriához** rendeljük

## Jelenlegi adatbázis struktúra

### categories tábla
```sql
- id (bigint)
- name (string)
- slug (string, unique)
- description (text, nullable)
- group_order (json, nullable)
- deleted_at (timestamp, nullable)
- created_at, updated_at
```

### attributes tábla
```sql
- id (bigint)
- name (string)
- slug (string, nullable)
- description (text, nullable)
- type (string, default: 'text')
- options (json, nullable)
- conditional_fields_true (json, nullable)
- conditional_fields_false (json, nullable)
- conditional_fields_map (json, nullable)
- is_required (boolean)
- is_searchable (boolean)
- deleted_at (timestamp, nullable)
- created_at, updated_at
```

### attribute_category pivot tábla
```sql
- id (bigint)
- attribute_id (foreignId, cascade onDelete)
- category_id (foreignId, cascade onDelete)
- required (boolean, default: false)
- order (integer, default: 0)
- group (string, nullable)
- created_at, updated_at
- unique constraint: [attribute_id, category_id]
- index: [category_id, order]
```

## Implementálandó feladatok

### 1. Subcategories tábla létrehozása

Hozz létre egy migration-t a `subcategories` táblához:
- Modul helye: `app/Modules/Categories/Database/Migrations/`
- Fájl név pattern: `{timestamp}_create_subcategories_table.php`

**Tábla struktúra:**
```sql
- id (bigint, primary key)
- category_id (foreignId, references categories.id, cascade onDelete)
- name (string)
- slug (string)
- description (text, nullable)
- deleted_at (timestamp, nullable)
- created_at, updated_at
- index: category_id
- unique constraint: [category_id, slug] (egy kategórián belül az alkategória slug unique kell legyen)
```

### 2. attribute_subcategory pivot tábla létrehozása

Hozz létre egy migration-t az `attribute_subcategory` pivot táblához:
- Hely: `database/migrations/`
- Fájl név pattern: `{timestamp}_create_attribute_subcategory_table.php`

**Tábla struktúra:**
```sql
- id (bigint, primary key)
- attribute_id (foreignId, references attributes.id, cascade onDelete)
- subcategory_id (foreignId, references subcategories.id, cascade onDelete)
- required (boolean, default: false)
- order (integer, default: 0)
- group (string, nullable)
- created_at, updated_at
- unique constraint: [attribute_id, subcategory_id]
- index: [subcategory_id, order]
```

### 3. Subcategory Model létrehozása

Hozz létre egy Subcategory modelt:
- Hely: `app/Modules/Categories/Models/Subcategory.php`
- Namespace: `App\Modules\Categories\Models`

**Model követelmények:**
```php
<?php

namespace App\Modules\Categories\Models;

use App\Modules\Attributes\Models\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subcategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['category_id', 'name', 'slug', 'description'];

    // Relationships:
    // - belongsTo Category
    // - belongsToMany Attribute (pivot: attribute_subcategory, withPivot: required, order, group)
}
```

### 4. Category Model frissítése

Frissítsd a Category modelt (`app/Modules/Categories/Models/Category.php`):
- Add hozzá a `subcategories()` hasMany kapcsolatot

```php
public function subcategories(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Subcategory::class);
}
```

**FONTOS:** Az `attributes()` kapcsolatot NE töröld ki egyelőre! Később data migrációnál kell még.

### 5. Attribute Model frissítése

Frissítsd az Attribute modelt (`app/Modules/Attributes/Models/Attribute.php`):
- Add hozzá a `subcategories()` belongsToMany kapcsolatot

```php
public function subcategories()
{
    return $this->belongsToMany(Subcategory::class)
        ->withPivot('required', 'order', 'group')
        ->withTimestamps();
}
```

**FONTOS:** A `categories()` kapcsolatot NE töröld ki egyelőre!

### 6. SubcategoryController létrehozása

Hozz létre egy SubcategoryController-t:
- Hely: `app/Modules/Categories/Http/Controllers/SubcategoryController.php`

**Szükséges metódusok:**
```php
- index(): Lista az összes subcategory-ről (támogatva pagination, filtering, raw mode)
- store(SubcategoryRequest): Új subcategory létrehozása
- show(Subcategory): Egy subcategory megjelenítése
- update(SubcategoryRequest, Subcategory): Subcategory frissítése
- destroy(Subcategory): Subcategory törlése
- getAttributes(Subcategory): Subcategory-hoz rendelt attributes lekérése (hasonlóan mint CategoryController::getAttributes)
- syncAttributes(SubcategoryAttributeRequest, Subcategory): Attributes szinkronizálása subcategory-hoz
- getByCategoryId($categoryId): Egy kategória összes alkategóriájának lekérése
```

**FONTOS:** A controller implementációja legyen hasonló a CategoryController-hez, különösen a getAttributes metódus!

### 7. Request validációs osztályok létrehozása

Hozz létre a következő Request osztályokat:
- `app/Modules/Categories/Http/Requests/SubcategoryRequest.php`
  - Validation rules: name (required, string), slug (nullable, string), description (nullable, string), category_id (required, exists:categories,id)

- `app/Modules/Categories/Http/Requests/SubcategoryAttributeRequest.php`
  - Hasonló a CategoryAttributeRequest-hez, de subcategory_id-val

### 8. Resource osztályok létrehozása

Hozz létre:
- `app/Modules/Categories/Http/Resources/SubcategoryResource.php`
  - Formázza a subcategory adatokat (id, name, slug, description, category_id, category név, timestamps)

### 9. API Routes regisztrálása

Add hozzá a routes-okat a megfelelő routes fájlhoz (valószínűleg `routes/api.php` vagy a Categories modulban):

```php
// Subcategories
Route::apiResource('subcategories', SubcategoryController::class);
Route::get('categories/{category}/subcategories', [SubcategoryController::class, 'getByCategoryId']);
Route::get('subcategories/{subcategory}/attributes', [SubcategoryController::class, 'getAttributes']);
Route::post('subcategories/{subcategory}/attributes/sync', [SubcategoryController::class, 'syncAttributes']);
```

### 10. Factory és Seeder (opcionális, de ajánlott)

Hozz létre:
- `app/Modules/Categories/Database/Factories/SubcategoryFactory.php`
- `app/Modules/Categories/Database/Seeders/SubcategorySeeder.php`

## Adatmigrációs stratégia (később)

**FONTOS:** Az adatmigráció egy külön lépés lesz! Egyelőre csak az új struktúra létrehozása a cél.

Később szükség lesz egy migration-re amely:
1. Létrehoz subcategory rekordokat a jelenlegi category-attribute kapcsolatok alapján
2. Áthelyezi az attribute_category kapcsolatokat attribute_subcategory-ra
3. Törli a régi attribute_category kapcsolatokat

**De ezt most még NE implementáld!**

## Tesztelési checklist

A implementáció után teszteld:
- [ ] Subcategory CRUD műveletek működnek
- [ ] Category-hoz lehet subcategory-kat hozzárendelni
- [ ] Subcategory-hoz lehet attribute-okat rendelni
- [ ] Az attribute pivot adatok (required, order, group) megfelelően tárolódnak
- [ ] A soft delete működik subcategory-knál
- [ ] A cascade delete működik (ha category törlődik, a subcategory-k is)

## Fontos megjegyzések

1. **Ne töröld** a régi attribute-category kapcsolatokat a modelekből és az adatbázisból! Ezekre még szükség lesz az adatmigrációnál.
2. Az új rendszer és a régi párhuzamosan fog működni átmenetileg.
3. A slug generálás legyen automatikus, ha nincs megadva (használd a `Str::slug()` helpet).
4. Minden migration legyen visszafordítható (down() metódus).
5. Használj soft delete-et a subcategory-knál is.

## Fájlok helye és elnevezése

Követni kell a projekt jelenlegi struktúráját:
- Modelek: `app/Modules/{ModuleName}/Models/`
- Controllers: `app/Modules/{ModuleName}/Http/Controllers/`
- Requests: `app/Modules/{ModuleName}/Http/Requests/`
- Resources: `app/Modules/{ModuleName}/Http/Resources/`
- Migrations (modul): `app/Modules/{ModuleName}/Database/Migrations/`
- Migrations (globális): `database/migrations/`
- Factories: `app/Modules/{ModuleName}/Database/Factories/`
- Seeders: `app/Modules/{ModuleName}/Database/Seeders/`

## Végső lépések

Miután minden kész:
1. Futtasd a migration-öket: `php artisan migrate`
2. Ellenőrizd, hogy az adatbázis táblák létrejöttek-e
3. Teszteld az API endpoint-okat (Postman / Thunder Client / curl)
4. Ellenőrizd a kapcsolatokat (relationships) tinker-rel vagy tesztekkel

---

**Implementáció dátuma:** 2025-10-31
**Projekt:** Inki v4 - Real Estate Platform
**Modul:** Categories + Subcategories
