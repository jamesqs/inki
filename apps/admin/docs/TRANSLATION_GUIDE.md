# Hungarian Translation Guide

## Status: Navigation ✅ Complete

The navigation menu is now fully translated. All pages need to follow the same pattern.

## Translation Pattern

Replace all hardcoded text with `$t('key')` or `{{ $t('key') }}`:

```vue
<!-- Before -->
<h1>Users</h1>
<p>Manage user accounts and permissions</p>
<button>Invite User</button>

<!-- After -->
<h1>{{ $t('users.title') }}</h1>
<p>{{ $t('users.description') }}</p>
<button>{{ $t('users.invite_user') }}</button>
```

## Files to Translate

### ✅ Completed
1. `/app/components/Navbar.vue` - Navigation menu
2. `/app/pages/cms/blog/create.vue` - Blog create page

### 🔄 Properties Pages (`/app/pages/ingatlan/`)
- `index.vue` - Replace: "Ingatlanok", "Manage your property listings", "Add Property", "Search properties...", etc.
- `create.vue` - Already partially using $t(), update remaining text
- `[id].vue` - Property detail page
- `edit/[id].vue` - Property edit page

**Keys to use:**
- `$t('properties.title')` - "Ingatlanok"
- `$t('properties.description')` - "Kezeld az ingatlan hirdetéseidet"
- `$t('properties.add_property')` - "Ingatlan hozzáadása"
- `$t('properties.search_properties')` - Search placeholder
- `$t('properties.basic_information')` - "Alapinformációk"
- `$t('properties.name')` - "Név"
- `$t('properties.price')` - "Ár"
- `$t('properties.location')` - "Helyszín"
- `$t('properties.description')` - "Leírás"

### 🔄 Users Pages (`/app/pages/users/`)
- `index.vue` - Users list
- `[id].vue` - User detail

**Keys to use:**
- `$t('users.title')` - "Felhasználók"
- `$t('users.description')` - "Felhasználói fiókok és jogosultságok kezelése"
- `$t('users.invite_user')` - "Felhasználó meghívása"
- `$t('users.search_users')` - "Felhasználók keresése név vagy e-mail alapján..."
- `$t('users.name')` - "Név"
- `$t('users.email')` - "E-mail"
- `$t('users.role')` - "Szerepkör"
- `$t('users.personal_information')` - "Személyes információk"

### 🔄 Companies Pages (`/app/pages/companies/`)
- `index.vue` - Companies list

**Keys to use:**
- `$t('companies.title')` - "Cégek"
- `$t('companies.description')` - "Cégek és szervezetek kezelése"
- `$t('companies.add_company')` - "Cég hozzáadása"
- `$t('companies.company_name')` - "Cégnév"
- `$t('companies.email')` - "E-mail"
- `$t('companies.phone')` - "Telefon"

### 🔄 Blog Pages (`/app/pages/cms/blog/`)
- `index.vue` - Blog list
- `[id].vue` - Blog detail
- `[id]/edit.vue` - Blog edit

**Keys to use:**
- `$t('blog.title')` - "Blog bejegyzések"
- `$t('blog.add_post')` - "Bejegyzés hozzáadása"
- `$t('blog.search_posts')` - "Blog bejegyzések keresése cím alapján..."
- `$t('blog.status')` - "Státusz"
- `$t('blog.published')` - "Publikálva"
- `$t('blog.draft')` - "Vázlat"
- `$t('blog.featured')` - "Kiemelt"

### 🔄 Settings Pages (`/app/pages/listings/settings/`)
- `counties.vue` - Counties
- `locations.vue` - Locations
- `attributes.vue` - Attributes
- `categories/index.vue` - Categories list
- `categories/[id].vue` - Category detail

**Keys to use:**
- `$t('counties.title')` - "Megyék"
- `$t('locations.title')` - "Települések"
- `$t('attributes.title')` - "Tulajdonságok"
- `$t('categories.title')` - "Kategóriák"

### 🔄 Other Pages
- `/app/pages/index.vue` - Dashboard
- `/app/pages/login.vue` - Login page

**Dashboard keys:**
- `$t('dashboard.title')` - "Irányítópult"
- `$t('dashboard.welcome')` - "Üdvözöljük"

**Login keys:**
- `$t('auth.login')` - "Bejelentkezés"
- `$t('auth.email')` - "E-mail cím"
- `$t('auth.password')` - "Jelszó"
- `$t('auth.sign_in')` - "Bejelentkezés"

### 🔄 Components
- `/app/components/Modal/User/invite.vue` - User invite modal
- `/app/components/Modal/Company/Create.vue` - Company create modal
- `/app/components/EstateCard.vue` - Already has some $t(), check for more

## Common Patterns

### 1. Page Headers
```vue
<h1>{{ $t('properties.title') }}</h1>
<p>{{ $t('properties.description') }}</p>
```

### 2. Buttons
```vue
<UButton>{{ $t('common.save') }}</UButton>
<UButton>{{ $t('common.cancel') }}</UButton>
<UButton>{{ $t('common.delete') }}</UButton>
```

### 3. Form Labels
```vue
<UFormText
  v-model="form.name"
  :label="$t('properties.name')"
  :placeholder="$t('properties.name')"
/>
```

### 4. Search Inputs
```vue
<UFormText
  v-model="searchTerm"
  :placeholder="$t('properties.search_properties')"
/>
```

### 5. Empty States
```vue
<h3>{{ $t('properties.no_properties_found') }}</h3>
<p>{{ $t('properties.try_different_search') }}</p>
```

### 6. Table Columns
```vue
const tableColumns = [
  { key: 'name', label: t('properties.name'), sortable: true },
  { key: 'price', label: t('properties.price'), sortable: true },
  { key: 'created_at', label: t('properties.created_at'), sortable: true },
]
```

### 7. Status Badges
```vue
<UBadge>{{ blogPost.published ? $t('blog.published') : $t('blog.draft') }}</UBadge>
```

### 8. Dynamic Options in Script
```vue
const { t } = useI18n()

const statusOptions = computed(() => [
  { label: t('blog.all_statuses'), value: '' },
  { label: t('blog.published'), value: 'true' },
  { label: t('blog.draft'), value: 'false' }
])
```

## Quick Replace Guide

Use find & replace in your editor:

| Find | Replace |
|------|---------|
| `"Users"` | `{{ $t('users.title') }}` |
| `"Companies"` | `{{ $t('companies.title') }}` |
| `"Properties"` | `{{ $t('properties.title') }}` |
| `"Blog Posts"` | `{{ $t('blog.title') }}` |
| `"Search..."` | `{{ $t('common.search') }}` |
| `"Save"` | `{{ $t('common.save') }}` |
| `"Cancel"` | `{{ $t('common.cancel') }}` |
| `"Delete"` | `{{ $t('common.delete') }}` |
| `"Edit"` | `{{ $t('common.edit') }}` |
| `"Create"` | `{{ $t('common.create') }}` |
| `"Back"` | `{{ $t('common.back') }}` |

## All Available Translation Keys

All translation keys are available in `/locales/hu.json`:
- `common.*` - Common UI elements
- `nav.*` - Navigation items
- `properties.*` - All property-related text
- `users.*` - All user-related text
- `companies.*` - All company-related text
- `blog.*` - All blog-related text
- `categories.*`, `locations.*`, `counties.*`, `attributes.*` - Settings pages
- `forms.*` - Form labels and messages
- `errors.*` - Error messages
- `pagination.*` - Pagination controls
- `auth.*` - Login/authentication

## Testing

After translating each page, test by:
1. Navigating to the page
2. Checking all text displays in Hungarian
3. Testing buttons and form interactions
4. Checking error messages display correctly

## Need More Translations?

If you need additional translation keys not in `/locales/hu.json`, add them following this pattern:

```json
{
  "your_section": {
    "new_key": "Magyar szöveg"
  }
}
```
