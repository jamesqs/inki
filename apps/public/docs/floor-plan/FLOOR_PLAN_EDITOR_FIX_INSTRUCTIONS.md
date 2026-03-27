# Floor Plan Editor Component Fix Instructions

## Problem
The FloorPlanEditor component copied from the admin project uses Nuxt UI components (`UButton`, `Icon`) which are not available in the public project. The public project uses the Inki component library (`InkiButton`, etc.) and Heroicons.

## Solution Overview
Replace all Nuxt UI components with Inki equivalents and Heroicons.

## Component Replacements

### 1. Replace `UButton` with `InkiButton`

**Nuxt UI Button:**
```vue
<UButton
  :variant="drawingTool === 'select' ? 'primary' : 'outline'"
  @click="drawingTool = 'select'"
  size="sm"
  rounded="full"
>
  <Icon name="i-lucide-mouse-pointer" class="w-4 h-4" />
</UButton>
```

**Inki Button:**
```vue
<InkiButton
  :variant="drawingTool === 'select' ? 'primary' : 'ghost'"
  @click="drawingTool = 'select'"
  size="sm"
>
  <CursorArrowRaysIcon class="w-4 h-4" />
</InkiButton>
```

### 2. Replace `Icon` with Heroicons

**Install Heroicons** (if not already installed):
```bash
npm install @heroicons/vue
```

**Icon Mappings:**

| Lucide Icon (admin) | Heroicon (public) | Import |
|---------------------|-------------------|--------|
| `i-lucide-upload` | `ArrowUpTrayIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-pencil` | `PencilIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-mouse-pointer` | `CursorArrowRaysIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-minus` | `MinusIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-door-open` | Custom SVG or `HomeIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-layout-grid` | `Squares2X2Icon` | `@heroicons/vue/24/outline` |
| `i-lucide-type` | `DocumentTextIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-box` | `CubeIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-zoom-out` | `MagnifyingGlassMinusIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-zoom-in` | `MagnifyingGlassPlusIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-maximize-2` | `ArrowsPointingOutIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-check` | `CheckIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-x` | `XMarkIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-trash-2` | `TrashIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-undo` | `ArrowUturnLeftIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-trash` | `TrashIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-layers` | `Squares2X2Icon` | `@heroicons/vue/24/outline` |
| `i-lucide-plus` | `PlusIcon` | `@heroicons/vue/24/outline` |
| `i-lucide-image` | `PhotoIcon` | `@heroicons/vue/24/outline` |

### 3. Update Script Section

**Add Heroicon imports at the top of the script:**

```typescript
import {
  ArrowUpTrayIcon,
  PencilIcon,
  CursorArrowRaysIcon,
  MinusIcon,
  HomeIcon,
  Squares2X2Icon,
  DocumentTextIcon,
  CubeIcon,
  MagnifyingGlassMinusIcon,
  MagnifyingGlassPlusIcon,
  ArrowsPointingOutIcon,
  CheckIcon,
  XMarkIcon,
  TrashIcon,
  ArrowUturnLeftIcon,
  PlusIcon,
  PhotoIcon
} from '@heroicons/vue/24/outline'
```

### 4. Variant Mappings

| Nuxt UI Variant | Inki Variant |
|-----------------|--------------|
| `primary` | `primary` |
| `outline` | `ghost` |
| `solid` | `primary` |

### 5. Color Props

Nuxt UI buttons have a `color` prop, but InkiButton uses `variant`. Handle colors by:

**Nuxt UI:**
```vue
<UButton color="red" variant="primary">Delete</UButton>
```

**Inki:**
```vue
<InkiButton variant="error">Delete</InkiButton>
```

Or use custom classes:
```vue
<InkiButton variant="primary" class="bg-red-600 hover:bg-red-700">Delete</InkiButton>
```

### 6. Size Mappings

Both use the same sizes: `xs`, `sm`, `md`, `lg`

### 7. Complete Example Conversion

**Before (Nuxt UI):**
```vue
<template>
  <div class="flex gap-2">
    <UButton
      :variant="mode === 'upload' ? 'primary' : 'outline'"
      @click="switchMode('upload')"
      size="sm"
      rounded="full"
    >
      <Icon name="i-lucide-upload" class="w-4 h-4 mr-2" />
      {{ $t('properties.floor_plan.upload_image') }}
    </UButton>
    <UButton
      :variant="mode === 'draw' ? 'primary' : 'outline'"
      @click="switchMode('draw')"
      size="sm"
      rounded="full"
    >
      <Icon name="i-lucide-pencil" class="w-4 h-4 mr-2" />
      {{ $t('properties.floor_plan.draw_plan') }}
    </UButton>
  </div>
</template>

<script setup lang="ts">
// ... code
</script>
```

**After (Inki):**
```vue
<template>
  <div class="flex gap-2">
    <InkiButton
      :variant="mode === 'upload' ? 'primary' : 'ghost'"
      @click="switchMode('upload')"
      size="sm"
    >
      <ArrowUpTrayIcon class="w-4 h-4 mr-2" />
      {{ $t('properties.floor_plan.upload_image') }}
    </InkiButton>
    <InkiButton
      :variant="mode === 'draw' ? 'primary' : 'ghost'"
      @click="switchMode('draw')"
      size="sm"
    >
      <PencilIcon class="w-4 h-4 mr-2" />
      {{ $t('properties.floor_plan.draw_plan') }}
    </InkiButton>
  </div>
</template>

<script setup lang="ts">
import {
  ArrowUpTrayIcon,
  PencilIcon
} from '@heroicons/vue/24/outline'

// ... code
</script>
```

## Quick Find & Replace Guide

Use your IDE's find and replace with regex:

1. **Replace UButton with InkiButton:**
   - Find: `<UButton`
   - Replace: `<InkiButton`
   - Find: `</UButton>`
   - Replace: `</InkiButton>`

2. **Replace variant="outline" with variant="ghost":**
   - Find: `variant="outline"`
   - Replace: `variant="ghost"`

3. **Remove rounded="full" (not needed for Inki):**
   - Find: `rounded="full"`
   - Replace: (empty)

4. **Replace each Icon individually** (see table above)

## How to Finish Drawing in the Floor Plan Editor

Once all buttons are visible, here's how to use the editor:

### Drawing a Wall:
1. Click the **Wall** tool (minus icon button)
2. Click on the canvas to place wall points
3. Hold `Shift` for straight horizontal/vertical lines
4. Click near the starting point to close the room (you'll see a green circle)
5. Click the **green checkmark button** to finish the wall

### The Finish Button:
- Appears at the bottom center toolbar
- Only visible when you have at least 4 wall points placed
- Green background with checkmark icon
- Text: "Fal befejezése" (Finish Wall)

### Cancel Drawing:
- Red X button next to the finish button
- Cancels the current wall without saving

### Other Tools:
- **Select** (cursor icon) - Select and move objects
- **Door** - Click and drag to place doors (auto-snaps to walls)
- **Window** - Click and drag to place windows (auto-snaps to walls)
- **Text** - Click to add text labels
- **Objects** (cube icon) - Dropdown with furniture (bed, table, chair, etc.)

### Saving:
The floor plan auto-saves to the `estate.floor_plan_data` property. When you click "Módosítások mentése" (Save Changes) on the property edit page, the entire floor plan is sent to the backend.

## Testing After Conversion

1. Start the dev server: `npm run dev`
2. Navigate to a property edit page
3. Go to the "Alaprajz" tab
4. Click "Alaprajz rajzolása" (Draw Floor Plan)
5. You should see:
   - Top bar with floor selector and add floor button
   - Bottom toolbar with all drawing tools
   - Canvas with grid dots
   - Zoom controls
6. Try drawing a wall:
   - Click wall tool
   - Place 4+ points
   - Green finish button should appear
   - Click finish button to complete the wall

## Common Issues After Conversion

### Issue: Buttons still not visible
**Solution**: Make sure InkiButton component exists and is auto-imported by Nuxt

### Issue: Icons not showing
**Solution**: Check Heroicon imports are correct and components are in template

### Issue: Toolbar position wrong
**Solution**: Check `fixed` positioning classes are preserved (bottom-6, left-1/2, etc.)

### Issue: Finish button never appears
**Solution**: Check `wallPoints.length >= 4` reactive condition is working

## Need Help?

If buttons are still not visible after conversion, check:
1. Browser console for errors
2. InkiButton component source to verify API
3. Tailwind classes are working (backdrop-blur, bg-white/30, etc.)
4. z-index values allow toolbar to appear above canvas
