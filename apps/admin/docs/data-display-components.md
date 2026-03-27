# Data Display Components Documentation

Components for displaying and managing data: tables, grids, pagination, and filters.

---

## UTable

Powerful table component with sorting, pagination, and custom cell rendering.

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `data` | Array | `[]` | Array of data objects to display |
| `columns` | Column[] | `[]` | Column definitions |
| `sortBy` | String | - | Current sort column key |
| `sortOrder` | 'asc' \| 'desc' | `'asc'` | Sort direction |
| `currentPage` | Number | `1` | Current page number |
| `pageSize` | Number | `10` | Items per page |
| `showPagination` | Boolean | `true` | Show pagination controls |
| `showFilter` | Boolean | `false` | Show filter slot |
| `striped` | Boolean | `false` | Alternate row colors |
| `hoverable` | Boolean | `true` | Highlight row on hover |
| `bordered` | Boolean | `true` | Show table border |
| `dense` | Boolean | `false` | Compact row spacing |
| `emptyText` | String | `'No data available'` | Text when no data |
| `rowKey` | String | `'id'` | Key for row identification |

### Column Definition

```typescript
interface Column {
  key: string              // Data key (supports nested like 'user.name')
  label: string            // Column header text
  sortable?: boolean       // Enable sorting for this column
  width?: string          // Column width (e.g., '200px')
  align?: 'left' | 'center' | 'right'  // Text alignment
}
```

### Events

| Event | Payload | Description |
|-------|---------|-------------|
| `row-click` | row: any | Emitted when a row is clicked |
| `update:sortBy` | key: string | Emitted when sort column changes |
| `update:sortOrder` | order: 'asc' \| 'desc' | Emitted when sort order changes |
| `update:currentPage` | page: number | Emitted when page changes |
| `update:pageSize` | size: number | Emitted when page size changes |

### Slots

| Slot | Props | Description |
|------|-------|-------------|
| `filters` | - | Content for filter section |
| `cell-{key}` | row, value | Custom cell content for specific column |

### Usage

**Basic table**
```vue
<template>
  <UTable :data="users" :columns="columns" />
</template>

<script setup>
const users = ref([
  { id: 1, name: 'John Doe', email: 'john@example.com', role: 'Admin' },
  { id: 2, name: 'Jane Smith', email: 'jane@example.com', role: 'User' }
])

const columns = [
  { key: 'id', label: 'ID', sortable: true, width: '80px' },
  { key: 'name', label: 'Name', sortable: true },
  { key: 'email', label: 'Email', sortable: true },
  { key: 'role', label: 'Role', sortable: true }
]
</script>
```

**With custom cells**
```vue
<template>
  <UTable :data="users" :columns="columns">
    <template #cell-name="{ row, value }">
      <div class="flex items-center gap-2">
        <img :src="row.avatar" class="w-8 h-8 rounded-full" />
        <span class="font-semibold">{{ value }}</span>
      </div>
    </template>

    <template #cell-role="{ value }">
      <UBadge :variant="value === 'Admin' ? 'primary' : 'neutral'">
        {{ value }}
      </UBadge>
    </template>

    <template #cell-actions="{ row }">
      <div class="flex gap-2">
        <UButton size="xs" variant="outline" @click="edit(row)">
          Edit
        </UButton>
        <UButton size="xs" variant="danger" @click="deleteUser(row)">
          Delete
        </UButton>
      </div>
    </template>
  </UTable>
</template>

<script setup>
const columns = [
  { key: 'name', label: 'Name', sortable: true },
  { key: 'email', label: 'Email', sortable: true },
  { key: 'role', label: 'Role', sortable: true },
  { key: 'actions', label: 'Actions', align: 'right' }
]

const edit = (user) => console.log('Edit', user)
const deleteUser = (user) => console.log('Delete', user)
</script>
```

**With filters and pagination**
```vue
<template>
  <UTable
    :data="filteredUsers"
    :columns="columns"
    v-model:current-page="currentPage"
    v-model:page-size="pageSize"
    show-filter
    striped
    hoverable
  >
    <template #filters>
      <UFilters title="Filter Users" layout="horizontal">
        <UFormText
          v-model="searchQuery"
          placeholder="Search users..."
          size="sm"
        />
        <UFormSelect
          v-model="roleFilter"
          :options="['All', 'Admin', 'User']"
          size="sm"
        />
      </UFilters>
    </template>
  </UTable>
</template>

<script setup>
const searchQuery = ref('')
const roleFilter = ref('All')
const currentPage = ref(1)
const pageSize = ref(10)

const filteredUsers = computed(() => {
  let result = users.value

  if (searchQuery.value) {
    result = result.filter(u =>
      u.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }

  if (roleFilter.value !== 'All') {
    result = result.filter(u => u.role === roleFilter.value)
  }

  return result
})
</script>
```

**With row click handler**
```vue
<template>
  <UTable
    :data="orders"
    :columns="columns"
    @row-click="viewOrderDetails"
  />
</template>

<script setup>
const viewOrderDetails = (order) => {
  router.push(`/orders/${order.id}`)
}
</script>
```

**Nested data access**
```vue
<script setup>
const columns = [
  { key: 'user.name', label: 'User Name', sortable: true },
  { key: 'user.email', label: 'Email' },
  { key: 'address.city', label: 'City' }
]
</script>
```

---

## UGrid

Grid layout component for displaying data as cards with pagination and sorting.

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `data` | Array | `[]` | Array of items to display |
| `columns` | 1-6 \| 'auto' | `3` | Number of grid columns |
| `gap` | 'none' \| 'sm' \| 'md' \| 'lg' \| 'xl' | `'md'` | Gap between items |
| `sortBy` | String | - | Sort key |
| `sortOrder` | 'asc' \| 'desc' | `'asc'` | Sort direction |
| `currentPage` | Number | `1` | Current page |
| `pageSize` | Number | `12` | Items per page |
| `showPagination` | Boolean | `true` | Show pagination |
| `showFilter` | Boolean | `false` | Show filter slot |
| `emptyText` | String | `'No items to display'` | Empty state text |
| `itemKey` | String | `'id'` | Key for item identification |
| `responsive` | Boolean | `true` | Responsive column layout |

### Events

| Event | Payload | Description |
|-------|---------|-------------|
| `item-click` | item: any | Emitted when an item is clicked |
| `update:sortBy` | key: string | Sort column changed |
| `update:sortOrder` | order: string | Sort order changed |
| `update:currentPage` | page: number | Page changed |
| `update:pageSize` | size: number | Page size changed |

### Slots

| Slot | Props | Description |
|------|-------|-------------|
| `filters` | - | Filter section content |
| `item` | item, index | Content for each grid item |

### Usage

**Basic grid**
```vue
<template>
  <UGrid :data="products" :columns="3">
    <template #item="{ item }">
      <div class="border rounded-lg p-4">
        <img :src="item.image" class="w-full h-48 object-cover rounded" />
        <h3 class="font-semibold mt-2">{{ item.name }}</h3>
        <p class="text-gray-600">{{ item.price }}</p>
      </div>
    </template>
  </UGrid>
</template>
```

**Product grid with filters**
```vue
<template>
  <UGrid
    :data="filteredProducts"
    :columns="4"
    gap="lg"
    v-model:current-page="currentPage"
    show-filter
  >
    <template #filters>
      <UFilters title="Filter Products" layout="horizontal">
        <UFormText
          v-model="search"
          placeholder="Search products..."
        />
        <UFormSelect
          v-model="category"
          :options="categories"
          placeholder="Category"
        />
        <UFormSelect
          v-model="priceRange"
          :options="priceRanges"
          placeholder="Price Range"
        />
      </UFilters>
    </template>

    <template #item="{ item }">
      <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
        <img :src="item.image" class="w-full h-56 object-cover" />
        <div class="p-4">
          <div class="flex items-start justify-between">
            <h3 class="font-semibold">{{ item.name }}</h3>
            <UBadge v-if="item.new" variant="success" size="sm">New</UBadge>
          </div>
          <p class="text-gray-600 text-sm mt-1">{{ item.description }}</p>
          <div class="flex items-center justify-between mt-4">
            <span class="text-lg font-bold">${{ item.price }}</span>
            <UButton size="sm" @click="addToCart(item)">
              Add to Cart
            </UButton>
          </div>
        </div>
      </div>
    </template>
  </UGrid>
</template>

<script setup>
const products = ref([...])
const search = ref('')
const category = ref('')
const priceRange = ref('')
const currentPage = ref(1)

const filteredProducts = computed(() => {
  // Filter logic here
  return products.value
})
</script>
```

**Responsive grid**
```vue
<template>
  <!-- 1 column on mobile, 2 on tablet, 4 on desktop -->
  <UGrid :data="items" :columns="4" responsive>
    <template #item="{ item }">
      <div class="border rounded p-4">{{ item.name }}</div>
    </template>
  </UGrid>
</template>
```

**User/team member grid**
```vue
<template>
  <UGrid :data="team" :columns="3" gap="xl">
    <template #item="{ item }">
      <div class="text-center border rounded-lg p-6">
        <img
          :src="item.avatar"
          class="w-24 h-24 rounded-full mx-auto"
        />
        <h3 class="font-semibold mt-4">{{ item.name }}</h3>
        <p class="text-gray-600 text-sm">{{ item.role }}</p>
        <div class="flex justify-center gap-2 mt-4">
          <UButton size="sm" variant="outline">
            View Profile
          </UButton>
          <UButton size="sm" variant="ghost">
            Message
          </UButton>
        </div>
      </div>
    </template>
  </UGrid>
</template>
```

---

## UPagination

Pagination controls with page size selector and info display.

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `currentPage` | Number | `1` | Current active page |
| `totalPages` | Number | `1` | Total number of pages |
| `pageSize` | Number | `10` | Items per page |
| `total` | Number | `0` | Total number of items |
| `pageSizes` | Number[] | `[10, 25, 50, 100]` | Page size options |
| `maxVisible` | Number | `7` | Max visible page buttons |
| `showPageSize` | Boolean | `true` | Show page size selector |
| `showInfo` | Boolean | `true` | Show item range info |

### Events

| Event | Payload | Description |
|-------|---------|-------------|
| `update:currentPage` | page: number | Page changed |
| `update:pageSize` | size: number | Page size changed |

### Usage

**Basic pagination**
```vue
<template>
  <UPagination
    v-model:current-page="currentPage"
    :total-pages="10"
    :total="100"
  />
</template>
```

**Custom page sizes**
```vue
<template>
  <UPagination
    v-model:current-page="currentPage"
    v-model:page-size="pageSize"
    :total-pages="totalPages"
    :total="items.length"
    :page-sizes="[5, 10, 20, 50]"
  />
</template>
```

**Without info display**
```vue
<template>
  <UPagination
    v-model:current-page="currentPage"
    :total-pages="20"
    :show-info="false"
    :show-page-size="false"
  />
</template>
```

---

## UFilters

Container component for organizing filter controls.

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `title` | String | - | Filter section title |
| `layout` | 'vertical' \| 'horizontal' | `'vertical'` | Filter layout |
| `showClearButton` | Boolean | `true` | Show clear all button |
| `showApplyButton` | Boolean | `false` | Show apply button |
| `collapsed` | Boolean | `false` | Initial collapsed state |

### Events

| Event | Description |
|-------|-------------|
| `clear` | Emitted when clear all is clicked |
| `apply` | Emitted when apply button is clicked |

### Slots

| Slot | Description |
|------|-------------|
| `header` | Custom header content |
| default | Filter controls |

### Usage

**Basic filters**
```vue
<template>
  <UFilters title="Search & Filter">
    <UFormText
      v-model="filters.search"
      label="Search"
      placeholder="Search..."
    />
    <UFormSelect
      v-model="filters.status"
      label="Status"
      :options="statusOptions"
    />
    <UFormSelect
      v-model="filters.category"
      label="Category"
      :options="categories"
    />
  </UFilters>
</template>
```

**Horizontal layout**
```vue
<template>
  <UFilters layout="horizontal" :show-clear-button="false">
    <UFormText v-model="search" placeholder="Search..." size="sm" />
    <UFormSelect v-model="status" :options="statuses" size="sm" />
    <UFormSelect v-model="type" :options="types" size="sm" />
  </UFilters>
</template>
```

**With apply button**
```vue
<template>
  <UFilters
    title="Advanced Filters"
    show-apply-button
    @clear="resetFilters"
    @apply="applyFilters"
  >
    <UFormText v-model="filters.keyword" label="Keyword" />
    <UFormSelect v-model="filters.category" label="Category" :options="categories" />
    <UFormRadio v-model="filters.sort" label="Sort By" :options="sortOptions" />
  </UFilters>
</template>

<script setup>
const filters = reactive({
  keyword: '',
  category: '',
  sort: 'date'
})

const resetFilters = () => {
  filters.keyword = ''
  filters.category = ''
  filters.sort = 'date'
}

const applyFilters = () => {
  console.log('Applying filters', filters)
}
</script>
```

---

## Complete Example: Data Table with Filters

```vue
<template>
  <div class="p-6">
    <div class="mb-6">
      <h1 class="text-2xl font-bold">Users</h1>
    </div>

    <UTable
      :data="filteredUsers"
      :columns="columns"
      v-model:current-page="currentPage"
      v-model:page-size="pageSize"
      v-model:sort-by="sortBy"
      v-model:sort-order="sortOrder"
      show-filter
      striped
      @row-click="viewUser"
    >
      <template #filters>
        <UFilters
          title="Filter Users"
          layout="horizontal"
          @clear="clearFilters"
        >
          <UFormText
            v-model="filters.search"
            placeholder="Search users..."
            size="sm"
          />
          <UFormSelect
            v-model="filters.role"
            :options="['All', 'Admin', 'User', 'Guest']"
            placeholder="Role"
            size="sm"
          />
          <UFormSelect
            v-model="filters.status"
            :options="['All', 'Active', 'Inactive']"
            placeholder="Status"
            size="sm"
          />
        </UFilters>
      </template>

      <template #cell-name="{ row, value }">
        <div class="flex items-center gap-2">
          <img :src="row.avatar" class="w-8 h-8 rounded-full" />
          <span class="font-medium">{{ value }}</span>
        </div>
      </template>

      <template #cell-status="{ value }">
        <UBadge :variant="value === 'Active' ? 'success' : 'neutral'">
          {{ value }}
        </UBadge>
      </template>

      <template #cell-role="{ value }">
        <UBadge :variant="value === 'Admin' ? 'primary' : 'secondary'">
          {{ value }}
        </UBadge>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex gap-2 justify-end">
          <UButton size="xs" variant="outline" @click.stop="editUser(row)">
            Edit
          </UButton>
          <UButton size="xs" variant="danger" @click.stop="deleteUser(row)">
            Delete
          </UButton>
        </div>
      </template>
    </UTable>
  </div>
</template>

<script setup>
const users = ref([
  {
    id: 1,
    name: 'John Doe',
    email: 'john@example.com',
    role: 'Admin',
    status: 'Active',
    avatar: '/avatars/john.jpg',
    createdAt: '2024-01-15'
  },
  // ... more users
])

const columns = [
  { key: 'name', label: 'Name', sortable: true },
  { key: 'email', label: 'Email', sortable: true },
  { key: 'role', label: 'Role', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
  { key: 'createdAt', label: 'Created', sortable: true },
  { key: 'actions', label: '', align: 'right' }
]

const filters = reactive({
  search: '',
  role: 'All',
  status: 'All'
})

const currentPage = ref(1)
const pageSize = ref(10)
const sortBy = ref('name')
const sortOrder = ref('asc')

const filteredUsers = computed(() => {
  let result = users.value

  if (filters.search) {
    const query = filters.search.toLowerCase()
    result = result.filter(u =>
      u.name.toLowerCase().includes(query) ||
      u.email.toLowerCase().includes(query)
    )
  }

  if (filters.role !== 'All') {
    result = result.filter(u => u.role === filters.role)
  }

  if (filters.status !== 'All') {
    result = result.filter(u => u.status === filters.status)
  }

  return result
})

const clearFilters = () => {
  filters.search = ''
  filters.role = 'All'
  filters.status = 'All'
}

const viewUser = (user) => {
  router.push(`/users/${user.id}`)
}

const editUser = (user) => {
  console.log('Edit user', user)
}

const deleteUser = (user) => {
  if (confirm(`Delete ${user.name}?`)) {
    console.log('Delete user', user)
  }
}
</script>
```

---

## Styling Notes

All components use Tailwind CSS for styling. Customize by:

1. Modifying computed classes in components
2. Adding custom CSS classes when using components
3. Overriding Tailwind configuration
4. Creating styled wrapper components

---

## Best Practices

1. **Performance**: Use `rowKey`/`itemKey` for efficient rendering
2. **Filtering**: Filter data before passing to components
3. **Sorting**: Let components handle sorting or manage externally
4. **Pagination**: Use server-side pagination for large datasets
5. **Responsive**: Use responsive columns for Grid component
6. **Accessibility**: Add aria-labels for custom actions
