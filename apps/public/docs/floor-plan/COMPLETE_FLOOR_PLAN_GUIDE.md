# ✅ Complete Floor Plan Editor Setup Guide

## Backend Status: ✅ COMPLETE
The backend is fully configured and ready to save floor plan data!

**What's been implemented:**
- ✅ Database migration: `floor_plan_data` JSON column added to `estates` table
- ✅ Estate model updated: `floor_plan_data` added to fillable and casts
- ✅ Validation: `EstateRequest` validates floor plan data structure
- ✅ Controller: Automatically handles floor plan data in create/update/show
- ✅ Resource: Returns floor plan data in API responses

## Frontend Status: ✅ COMPLETE
The frontend FloorPlanEditor component is fully functional!

**What's been fixed:**
- ✅ All buttons now use InkiButton (was UButton from Nuxt UI)
- ✅ All icons replaced with inline SVGs (was Lucide icons)
- ✅ Data emission updated to send proper JSON structure
- ✅ Data loading updated to parse floor plan from database

---

## 🎨 How to Use the Floor Plan Editor

### Step 1: Access the Editor

1. Go to your property edit page: `/dashboard/properties/[id]/edit`
2. Click the **"Alaprajz"** tab
3. You'll see two mode buttons:
   - **"Kép feltöltése"** (Upload Image) - For uploading an existing floor plan image
   - **"Alaprajz rajzolása"** (Draw Floor Plan) - For creating an interactive floor plan

4. Click **"Alaprajz rajzolása"**

### Step 2: Draw Your First Wall

The interface will appear in fullscreen mode with:
- Canvas with grid dots in the center
- Floor selector at the top center
- Toolbar at the bottom center

**Drawing a wall:**

1. The **Wall tool** (➖ minus icon) is already selected
2. Click anywhere on the canvas to place your **first point**
3. Move your mouse and click to place your **second point**
4. Continue clicking to add more points
5. **Tips:**
   - Hold `Shift` key while moving mouse = straight horizontal/vertical lines
   - Move cursor near the starting point = you'll see a **green circle** (snap point)
   - This indicates you can close the room

6. After placing **4 or more points**, look at the bottom toolbar
7. A **GREEN BUTTON with a CHECKMARK** (✅) will appear
8. This button says **"Fal befejezése"** (Finish Wall)
9. **CLICK THIS GREEN BUTTON** to complete the wall

**Result:**
- The wall is now complete
- If you closed the shape, the room area will be calculated and displayed in m²
- The room interior will have a white background

### Step 3: Add More Elements

Now that you have a wall, you can add:

#### Doors
1. Click the **Door tool** (🏠 house icon)
2. Click and drag on a wall
3. The door will snap to the wall automatically
4. Shows an arc indicating the door swing

#### Windows
1. Click the **Window tool** (⊞ grid icon)
2. Click and drag on a wall
3. The window will snap to the wall

#### Furniture & Objects
1. Click the **Objects tool** (📦 box icon)
2. A dropdown menu appears with:
   - 🛏️ Ágy (Bed)
   - 🪑 Szék (Chair)
   - 🛋️ Kanapé (Sofa)
   - 🪑 Asztal (Table)
   - 🛁 Fürdőkád (Bathtub)
   - 🚽 Toalett (Toilet)
   - 🚰 Mosdó (Sink)
   - 🍳 Tűzhely (Stove)
3. Click any object
4. Click on the canvas to place it
5. Switch to **Select tool** (🖱️ cursor icon) to move/resize it

#### Text Labels
1. Click the **Text tool** (📄 document icon)
2. Click anywhere on the canvas
3. A dialog appears: "Szöveg megadása"
4. Type your text (e.g., "Nappali", "Hálószoba", "Konyha")
5. Click **"Szöveg hozzáadása"** (Add Text)

### Step 4: Edit and Adjust

**Select and Move Objects:**
1. Click the **Select tool** (🖱️ cursor icon)
2. Click any shape/object to select it (turns red)
3. Drag to move it
4. Some objects have resize handles

**Delete Objects:**
1. Select an object with the Select tool
2. A **red Delete button** (🗑️) appears in the toolbar
3. Click it to delete the selected object

**Undo:**
- Click the **Undo button** (↶) to undo the last action

**Clear All:**
- Click the **Clear All button** (🗑️ red) to delete everything

**Zoom Controls:**
- 🔍➖ Zoom out
- 🔍➕ Zoom in
- ⤢ Reset zoom to 100%
- Mouse wheel also zooms
- Click and drag canvas to pan

### Step 5: Multiple Floors (Optional)

**Top toolbar buttons:**
- **Floor dropdown** - Shows current floor (default: "Földszint")
- **➕ Plus button** - Add a new floor level

**To add another floor:**
1. Click the ➕ button next to the floor selector
2. A dialog appears for the floor name
3. Enter name (e.g., "Emelet", "Alagsor")
4. The new floor is created
5. Switch between floors using the dropdown

**Note:** Shapes are tied to their floor level, so you can have different layouts per floor.

### Step 6: Save Your Floor Plan

**IMPORTANT: The floor plan auto-saves to component state!**

To persist it to the database:

1. **Exit fullscreen mode** - Look for an exit/close button or press `Esc`
2. You're back at the property edit page
3. Scroll to the **top of the page**
4. Click the **"Módosítások mentése"** (Save Changes) button
   - This is the main blue button in the page header
   - Next to "Előnézet" (Preview)

5. Wait for the success toast: "Mentve! Módosítások sikeresen mentve."

**What happens when you save:**
```javascript
// This data structure is sent to the backend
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
  "pan": { "x": 0, "y": 0 },
  "created_at": "2025-10-21T12:00:00Z",
  "updated_at": "2025-10-21T12:00:00Z"
}
```

The backend receives this and saves it to the `estates.floor_plan_data` JSON column.

### Step 7: Reload and Verify

1. Refresh the page
2. Go back to the "Alaprajz" tab
3. Click "Alaprajz rajzolása"
4. **Your floor plan should be loaded!**
   - All walls, doors, windows, furniture appear
   - Zoom and pan position restored
   - All floor levels preserved

---

## 🔍 Troubleshooting

### "I can't see the green finish button"

**Solution:**
- You need at least **4 wall points** placed
- The button only appears when drawing a wall with 4+ points
- Make sure you're in **Draw mode**, not Upload mode

### "The floor plan doesn't save"

**Check these:**
1. Did you click the **main "Módosítások mentése" button** at the top of the page?
2. Check browser console for errors (F12 → Console tab)
3. Check Network tab to see if the PUT request includes `floor_plan_data`
4. Verify backend migration ran: `php artisan migrate:status`

### "Floor plan is empty when I reload"

**Possible causes:**
1. Data didn't save - check Network tab for errors
2. Backend validation failed - check Laravel logs
3. Data format issue - verify `floor_plan_data` in database is valid JSON

**How to verify in database:**
```sql
SELECT id, name, floor_plan_data FROM estates WHERE id = YOUR_PROPERTY_ID;
```

Should show JSON data, not NULL.

### "Buttons are invisible or icons don't show"

**This should be fixed, but if it happens:**
1. Hard refresh: Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)
2. Clear browser cache
3. Check browser console for component errors
4. Verify InkiButton component exists in your project

### "Can't move or delete objects"

**Solution:**
- Make sure you're using the **Select tool** (cursor icon)
- Click the object to select it (should turn red)
- Then you can drag it or click the delete button

---

## 🎯 Complete Workflow Example

Let's create a simple apartment floor plan:

1. **Access editor** → Dashboard → Property Edit → Alaprajz tab → Alaprajz rajzolása

2. **Draw outer walls:**
   - Click wall tool
   - Place 4 points forming a rectangle (hold Shift for straight lines)
   - Click near first point to close
   - Click green "Fal befejezése" button

3. **Add interior walls:**
   - Wall tool still selected
   - Draw walls to divide rooms
   - Finish each wall with the green button

4. **Add doors:**
   - Click door tool
   - Click and drag on walls where doors should be
   - Doors appear with swing arcs

5. **Add windows:**
   - Click window tool
   - Click and drag on exterior walls
   - Windows snap to walls

6. **Label rooms:**
   - Click text tool
   - Click in center of each room
   - Type: "Nappali", "Hálószoba", "Konyha", "Fürdőszoba"

7. **Add furniture:**
   - Click objects tool
   - Select bed → Place in bedroom
   - Select bathtub → Place in bathroom
   - Select stove → Place in kitchen
   - Select sofa → Place in living room

8. **Adjust positions:**
   - Click select tool
   - Drag furniture to better positions
   - Resize if needed

9. **Save:**
   - Exit fullscreen
   - Click "Módosítások mentése" at top
   - See success toast
   - Done! ✅

---

## 📊 Technical Details

### Data Flow

```
User draws → FloorPlanEditor emits → handleFloorPlanUpdate() → estate.floor_plan_data → saveChanges() → Backend API → Database
```

**Key files:**
- **Frontend:** `/app/components/FloorPlanEditor.vue`
- **Edit Page:** `/app/pages/dashboard/properties/[id]/edit.vue`
- **Backend Model:** `app/Modules/Estates/Models/Estate.php`
- **Backend Controller:** `app/Modules/Estates/Http/Controllers/EstateController.php`
- **Migration:** `database/migrations/2025_10_21_174023_add_floor_plan_data_to_estates_table.php`

### API Endpoints

**Update Property with Floor Plan:**
```bash
PUT /api/private/v1/user/estate/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Property Name",
  "description": "...",
  "floor_plan_data": {
    "mode": "draw",
    "levels": [...]
  }
}
```

**Get Property with Floor Plan:**
```bash
GET /api/private/v1/user/estate/{id}
Authorization: Bearer {token}

Response includes floor_plan_data field
```

### Database Schema

```sql
-- estates table
floor_plan_data JSON NULL
```

Stores either:
- Upload mode: `{"mode": "upload", "image_url": "...", "uploaded_at": "..."}`
- Draw mode: `{"mode": "draw", "levels": [...], "zoom": 1, "pan": {...}}`

---

## ✨ You're All Set!

The floor plan editor is **fully functional** and **ready to use**:
- ✅ Frontend component working with all buttons visible
- ✅ Backend configured to save/load floor plan data
- ✅ Data flows correctly from editor → database → back to editor
- ✅ Multiple floor support
- ✅ Professional drawing tools (walls, doors, windows, furniture)
- ✅ Zoom, pan, undo, delete functionality

**Start creating floor plans now!** 🎨🏠
