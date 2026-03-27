# Backend & Admin Fejlesztési Prompt - AI Használat Tracking

## 🎯 Cél
Nyomon követni hogy hány hirdetés esetében használták az AI-t a leírás/cím generálására, hogy statisztikákat tudjunk készíteni.

## 📋 Backend Feladatok (Laravel)

### 1. Database Migration

Adj hozzá egy új oszlopot a `properties` táblához:

```php
// Migration file: add_ai_generated_fields_to_properties_table.php
Schema::table('properties', function (Blueprint $table) {
    $table->json('ai_meta')->nullable()->after('description');
});
```

Az `ai_meta` JSON mező tartalma:
```json
{
  "is_description_ai_generated": false,
  "is_title_ai_generated": false,
  "ai_description_generated_at": "2025-01-15 10:30:00",
  "ai_title_generated_at": "2025-01-15 10:31:00"
}
```

### 2. Property Model Módosítások

```php
// app/Models/Property.php

class Property extends Model
{
    protected $fillable = [
        // ... existing fields
        'ai_meta',
    ];

    protected $casts = [
        'ai_meta' => 'array',
        // ... other casts
    ];

    // Helper method to check if description was AI generated
    public function isDescriptionAiGenerated(): bool
    {
        return $this->ai_meta['is_description_ai_generated'] ?? false;
    }

    // Helper method to check if title was AI generated
    public function isTitleAiGenerated(): bool
    {
        return $this->ai_meta['is_title_ai_generated'] ?? false;
    }

    // Scope for filtering AI-generated properties
    public function scopeWithAiDescription($query)
    {
        return $query->whereRaw("JSON_EXTRACT(ai_meta, '$.is_description_ai_generated') = true");
    }

    public function scopeWithAiTitle($query)
    {
        return $query->whereRaw("JSON_EXTRACT(ai_meta, '$.is_title_ai_generated') = true");
    }
}
```

### 3. API Endpoint Módosítások

#### POST /api/properties (create)
#### PUT /api/properties/{id} (update)

A request-ben fogadj el egy `ai_meta` mezőt:

```php
// app/Http/Controllers/PropertyController.php

public function store(Request $request)
{
    $validated = $request->validate([
        // ... existing validations
        'ai_meta' => 'nullable|array',
        'ai_meta.is_description_ai_generated' => 'nullable|boolean',
        'ai_meta.is_title_ai_generated' => 'nullable|boolean',
    ]);

    $property = Property::create([
        // ... existing fields
        'ai_meta' => $validated['ai_meta'] ?? null,
    ]);

    return response()->json($property, 201);
}

public function update(Request $request, $id)
{
    // Same validation as store
    $property = Property::findOrFail($id);

    $validated = $request->validate([
        // ... existing validations
        'ai_meta' => 'nullable|array',
        'ai_meta.is_description_ai_generated' => 'nullable|boolean',
        'ai_meta.is_title_ai_generated' => 'nullable|boolean',
    ]);

    $property->update($validated);

    return response()->json($property);
}
```

### 4. Statistics API Endpoint (új)

Hozz létre egy új endpoint-ot AI usage statisztikákhoz:

```php
// routes/api.php
Route::get('/admin/statistics/ai-usage', [StatisticsController::class, 'aiUsage'])
    ->middleware(['auth:sanctum', 'admin']);
```

```php
// app/Http/Controllers/StatisticsController.php

public function aiUsage()
{
    $totalProperties = Property::count();
    $aiDescriptionCount = Property::withAiDescription()->count();
    $aiTitleCount = Property::withAiTitle()->count();
    $bothAiCount = Property::withAiDescription()
        ->withAiTitle()
        ->count();

    return response()->json([
        'total_properties' => $totalProperties,
        'ai_generated_descriptions' => $aiDescriptionCount,
        'ai_generated_titles' => $aiTitleCount,
        'both_ai_generated' => $bothAiCount,
        'ai_description_percentage' => $totalProperties > 0
            ? round(($aiDescriptionCount / $totalProperties) * 100, 2)
            : 0,
        'ai_title_percentage' => $totalProperties > 0
            ? round(($aiTitleCount / $totalProperties) * 100, 2)
            : 0,
    ]);
}
```

## 🎨 Admin Panel Fejlesztés

### 1. Properties List View

A properties listában jelenítsd meg, hogy AI-generált-e:

```php
// Admin blade view: resources/views/admin/properties/index.blade.php

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>AI Generated</th> <!-- ÚJ OSZLOP -->
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($properties as $property)
        <tr>
            <td>{{ $property->id }}</td>
            <td>
                {{ $property->title }}
                @if($property->isTitleAiGenerated())
                    <span class="badge bg-info">AI Title</span>
                @endif
            </td>
            <td>
                {{ Str::limit($property->description, 50) }}
                @if($property->isDescriptionAiGenerated())
                    <span class="badge bg-info">AI Desc</span>
                @endif
            </td>
            <td>
                @if($property->isDescriptionAiGenerated() || $property->isTitleAiGenerated())
                    <span class="badge bg-primary">
                        @if($property->isDescriptionAiGenerated() && $property->isTitleAiGenerated())
                            Both AI
                        @elseif($property->isDescriptionAiGenerated())
                            Desc only
                        @else
                            Title only
                        @endif
                    </span>
                @else
                    <span class="badge bg-secondary">Manual</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.properties.edit', $property) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
```

### 2. Statistics Dashboard

Készíts egy AI Usage Statistics widget-et a dashboardra:

```php
// resources/views/admin/dashboard.blade.php

<div class="card">
    <div class="card-header">
        <h3>AI Usage Statistics</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>AI Generated Descriptions</h5>
                <p class="display-4">{{ $aiStats['ai_generated_descriptions'] }}</p>
                <p class="text-muted">{{ $aiStats['ai_description_percentage'] }}% of total</p>
            </div>
            <div class="col-md-6">
                <h5>AI Generated Titles</h5>
                <p class="display-4">{{ $aiStats['ai_generated_titles'] }}</p>
                <p class="text-muted">{{ $aiStats['ai_title_percentage'] }}% of total</p>
            </div>
        </div>
        <div class="mt-4">
            <canvas id="aiUsageChart"></canvas>
        </div>
    </div>
</div>

<script>
// Chart.js pie chart for visualization
const ctx = document.getElementById('aiUsageChart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['AI Generated', 'Manual'],
        datasets: [{
            data: [
                {{ $aiStats['ai_generated_descriptions'] }},
                {{ $aiStats['total_properties'] - $aiStats['ai_generated_descriptions'] }}
            ],
            backgroundColor: ['#36A2EB', '#FF6384']
        }]
    }
});
</script>
```

### 3. Filters

Adj hozzá filter-t a properties listához:

```php
// Admin Controller

public function index(Request $request)
{
    $query = Property::query();

    // AI filter
    if ($request->has('ai_filter')) {
        switch ($request->ai_filter) {
            case 'ai_description':
                $query->withAiDescription();
                break;
            case 'ai_title':
                $query->withAiTitle();
                break;
            case 'both_ai':
                $query->withAiDescription()->withAiTitle();
                break;
            case 'manual':
                $query->whereRaw("(JSON_EXTRACT(ai_meta, '$.is_description_ai_generated') IS NULL OR JSON_EXTRACT(ai_meta, '$.is_description_ai_generated') = false)");
                break;
        }
    }

    $properties = $query->paginate(20);

    return view('admin.properties.index', compact('properties'));
}
```

```html
<!-- Filter UI -->
<form method="GET">
    <select name="ai_filter" onchange="this.form.submit()">
        <option value="">All Properties</option>
        <option value="ai_description" {{ request('ai_filter') == 'ai_description' ? 'selected' : '' }}>
            AI Description Only
        </option>
        <option value="ai_title" {{ request('ai_filter') == 'ai_title' ? 'selected' : '' }}>
            AI Title Only
        </option>
        <option value="both_ai" {{ request('ai_filter') == 'both_ai' ? 'selected' : '' }}>
            Both AI Generated
        </option>
        <option value="manual" {{ request('ai_filter') == 'manual' ? 'selected' : '' }}>
            Manual Only
        </option>
    </select>
</form>
```

## ✅ Tesztelés

1. Hozz létre egy új property-t AI-generált leírással
2. Ellenőrizd hogy az `ai_meta` mező megfelelően mentődik
3. Ellenőrizd a statistics endpoint-ot: `GET /api/admin/statistics/ai-usage`
4. Nézd meg az admin panelben hogy látszik-e az AI badge
5. Próbáld ki a filter-t

## 📊 Export (opcionális)

Ha szeretnél CSV export-ot:

```php
public function exportAiUsage()
{
    $properties = Property::withAiDescription()->get();

    return Excel::download(new AiGeneratedPropertiesExport($properties), 'ai-properties.xlsx');
}
```

---

**Kérdések?** Ez a struktúra később bővíthető további AI usage tracking-gel (pl. AI-generált fotó címkék, AI-alapú ár javaslatok, stb.)
