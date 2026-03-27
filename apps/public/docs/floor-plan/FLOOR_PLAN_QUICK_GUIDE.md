# Floor Plan Editor - Quick User Guide

## ✅ Component Fixed!

All buttons and icons should now be visible. The FloorPlanEditor component has been converted from Nuxt UI to Inki components.

## How to Use the Floor Plan Editor

### 1. Access the Editor
1. Go to your property edit page: `/dashboard/properties/[id]/edit`
2. Click on the **"Alaprajz"** tab (Floor Plan tab)
3. Click **"Alaprajz rajzolása"** (Draw Floor Plan) button

### 2. Drawing a Wall

**Step-by-step:**
1. The **Wall tool** is selected by default (minus icon "-")
2. Click on the canvas to place your first wall point
3. Move your mouse and click again to place the second point
4. Continue clicking to add more points (you need at least 4 points)
5. **Tips:**
   - Hold `Shift` key for straight horizontal/vertical lines
   - Move cursor near the starting point to close the room (you'll see a green circle indicating snap point)
   - The wall will automatically create a closed shape when you connect back to start

**Finishing the Wall:**
- After placing 4+ points, a **green button with a checkmark** appears at the bottom center
- Click this **"Fal befejezése"** (Finish Wall) button to complete the wall
- The room area will be calculated and displayed in m²

### 3. Toolbar Overview

**Location:** Bottom center of the screen

**Drawing Tools (left section):**
- 🖱️ **Select** (cursor icon) - Select and move existing shapes
- ➖ **Wall** (minus icon) - Draw walls
- 🏠 **Door** (house icon) - Add doors (click and drag)
- ⊞ **Window** (grid icon) - Add windows (click and drag)
- 📄 **Text** (document icon) - Add text labels
- 📦 **Objects** (box icon) - Furniture dropdown (bed, table, chair, sofa, bathtub, toilet, sink, stove)

**Zoom Controls (middle section):**
- 🔍➖ Zoom out
- **100%** Current zoom level
- 🔍➕ Zoom in
- ⤢ Reset zoom

**Actions (right section):**
- ✅ **Finish Wall** (green) - Complete the current wall (appears when drawing)
- ❌ **Cancel Wall** (white X) - Cancel current wall drawing
- 🗑️ **Delete Selected** (red) - Delete selected shape
- ↶ **Undo** - Undo last action
- 🗑️ **Clear All** (red) - Clear entire canvas

### 4. Adding Other Elements

**Doors & Windows:**
1. Click the Door or Window tool
2. Click and drag on the canvas
3. They auto-snap to nearby walls

**Furniture (Bed, Table, etc.):**
1. Click the Objects (box) icon
2. Select furniture from dropdown
3. Click on canvas to place
4. Use Select tool to move or resize

**Text Labels:**
1. Click Text tool
2. Click anywhere on canvas
3. A dialog appears - enter your text
4. Click "Szöveg hozzáadása" (Add Text)

### 5. Multi-Level Floor Plans

**Top bar controls:**
- **Floor selector** dropdown - Switch between floors
- **➕ Button** - Add new floor level

### 6. Saving Your Floor Plan

The floor plan data is automatically saved in `estate.floor_plan_data`.

**To save:**
1. Draw your floor plan
2. Click the **"Módosítások mentése"** (Save Changes) button at the top of the page
3. The entire floor plan (all levels, all shapes) will be sent to the backend

### 7. Keyboard Shortcuts

- **Shift** - Hold while drawing walls for straight lines
- **Delete** - Delete selected shape (when using Select tool)
- **Esc** - Cancel current operation

### 8. Troubleshooting

**Buttons not visible?**
- ✅ Already fixed! All buttons now use InkiButton components
- Refresh the page if you still don't see them

**Can't finish wall?**
- You need at least 4 points placed
- The green "Finish Wall" button only appears with 4+ points

**Wall won't close automatically?**
- Move your cursor very close to the starting point
- Look for the green circle (snap indicator)
- Click when you see the green circle

**Objects not appearing?**
- Make sure you're in "Draw" mode (not "Upload" mode)
- The canvas should be visible with grid dots

**Can't move objects?**
- Switch to Select tool (cursor icon)
- Then click and drag objects

## Backend Integration

See `BACKEND_FLOOR_PLAN_SAVE_PROMPT.md` for full backend implementation details.

**Quick Summary:**
- Floor plan data saved in `floor_plan_data` JSON column
- Two modes: `upload` (image URL) or `draw` (canvas data with levels and shapes)
- Automatically included in property GET/PUT/POST endpoints

## Example Floor Plan Data Structure

```json
{
  "mode": "draw",
  "levels": [
    {
      "id": "level-1",
      "name": "Földszint",
      "shapes": [
        {
          "type": "wall",
          "points": [100, 200, 300, 200, 300, 400, 100, 400],
          "level": "level-1"
        },
        {
          "type": "door",
          "points": [150, 200, 200, 200],
          "level": "level-1"
        }
      ]
    }
  ],
  "zoom": 1,
  "pan": { "x": 0, "y": 0 }
}
```

## Support

If you encounter any issues:
1. Check browser console for errors
2. Verify Konva is loaded (`npm list konva`)
3. Ensure translations are loaded (`locales/hu.json`)
4. Try clearing browser cache and refreshing
