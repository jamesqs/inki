# Dashboard Components Documentation

This document provides detailed information about the dashboard visualization components available in the admin panel.

## Table of Contents

1. [UStatTile](#ustattile)
2. [UChartLine](#uchartline)
3. [UChartBar](#uchartbar)
4. [UChartPie](#uchartpie)

---

## UStatTile

A reusable stat tile component for displaying key metrics with icons, trends, and badges.

### Location
`/app/components/U/StatTile.vue`

### Props

| Prop | Type | Default | Required | Description |
|------|------|---------|----------|-------------|
| `icon` | `string` | `'i-lucide-activity'` | No | Lucide icon name to display |
| `value` | `string \| number` | `'0'` | No | Main stat value to display |
| `label` | `string` | `'Stat'` | No | Label describing the stat |
| `badge` | `string` | `undefined` | No | Optional badge text (e.g., "+12%") |
| `subtitle` | `string` | `undefined` | No | Optional subtitle text |
| `trend` | `string` | `undefined` | No | Trend indicator text |
| `variant` | `'blue' \| 'green' \| 'purple' \| 'orange' \| 'red' \| 'neutral'` | `'blue'` | No | Color variant |
| `trendDirection` | `'up' \| 'down' \| 'neutral'` | `'up'` | No | Direction of trend (affects color) |

### Usage Example

```vue
<template>
  <!-- Basic usage -->
  <UStatTile
    icon="i-lucide-building-2"
    :value="156"
    label="Properties"
  />

  <!-- With all options -->
  <UStatTile
    icon="i-lucide-users"
    :value="stats.users"
    label="Active Users"
    badge="+15%"
    :trend="`${stats.onlineUsers} online now`"
    trend-direction="up"
    variant="purple"
  />

  <!-- Showing negative trend -->
  <UStatTile
    icon="i-lucide-trending-down"
    value="42"
    label="Pending Tasks"
    badge="-8%"
    trend="-3 from last week"
    trend-direction="down"
    variant="red"
  />
</template>
```

### Color Variants

| Variant | Icon Background | Icon Color | Use Case |
|---------|----------------|------------|----------|
| `blue` | Light blue | Blue | General metrics, properties |
| `green` | Light green | Green | Positive metrics, growth |
| `purple` | Light purple | Purple | User-related metrics |
| `orange` | Light orange | Orange | Financial, performance |
| `red` | Light red | Red | Alerts, warnings |
| `neutral` | Light gray | Gray | Neutral information |

### Trend Direction Colors

| Direction | Color | Use Case |
|-----------|-------|----------|
| `up` | Green | Positive trends, increases |
| `down` | Red | Negative trends, decreases |
| `neutral` | Gray | Neutral or stable metrics |

---

## UChartLine

A line chart component for displaying time-series data and trends.

### Location
`/app/components/U/Chart/Line.vue`

### Props

| Prop | Type | Default | Required | Description |
|------|------|---------|----------|-------------|
| `title` | `string` | `undefined` | No | Chart title |
| `subtitle` | `string` | `undefined` | No | Chart subtitle |
| `labels` | `string[]` | - | Yes | X-axis labels |
| `datasets` | `Dataset[]` | - | Yes | Array of dataset objects |
| `height` | `string` | `'300px'` | No | Chart height |
| `variant` | `'blue' \| 'green' \| 'purple' \| 'orange' \| 'red' \| 'multi'` | `'blue'` | No | Color variant |

### Dataset Object

```typescript
interface Dataset {
  label: string           // Dataset label
  data: number[]         // Data points
  borderColor?: string   // Line color (optional, uses variant color if not provided)
  backgroundColor?: string // Fill color (optional, uses variant color if not provided)
  fill?: boolean         // Whether to fill area under line (default: true)
  tension?: number       // Line curve tension 0-1 (default: 0.4)
}
```

### Usage Example

```vue
<template>
  <!-- Single dataset -->
  <UChartLine
    title="Properties Over Time"
    subtitle="New listings added each month"
    :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']"
    :datasets="[
      {
        label: 'New Properties',
        data: [18, 24, 28, 22, 31, 33],
        fill: true
      }
    ]"
    variant="blue"
    height="350px"
  />

  <!-- Multiple datasets -->
  <UChartLine
    title="Performance Comparison"
    :labels="months"
    :datasets="[
      {
        label: 'Sales',
        data: [120, 150, 180, 165, 200, 220]
      },
      {
        label: 'Target',
        data: [100, 140, 170, 180, 190, 210]
      }
    ]"
    variant="multi"
  />
</template>
```

---

## UChartBar

A bar chart component for comparing categorical data.

### Location
`/app/components/U/Chart/Bar.vue`

### Props

| Prop | Type | Default | Required | Description |
|------|------|---------|----------|-------------|
| `title` | `string` | `undefined` | No | Chart title |
| `subtitle` | `string` | `undefined` | No | Chart subtitle |
| `labels` | `string[]` | - | Yes | X-axis labels |
| `datasets` | `Dataset[]` | - | Yes | Array of dataset objects |
| `height` | `string` | `'300px'` | No | Chart height |
| `variant` | `'blue' \| 'green' \| 'purple' \| 'orange' \| 'red' \| 'multi'` | `'blue'` | No | Color variant |
| `horizontal` | `boolean` | `false` | No | Display bars horizontally |

### Dataset Object

```typescript
interface Dataset {
  label: string              // Dataset label
  data: number[]            // Data points
  backgroundColor?: string  // Bar color (optional)
  borderColor?: string      // Bar border color (optional)
  borderWidth?: number      // Bar border width (default: 0)
}
```

### Usage Example

```vue
<template>
  <!-- Vertical bar chart -->
  <UChartBar
    title="Monthly Performance"
    subtitle="Comparison across categories"
    :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']"
    :datasets="[
      {
        label: 'Properties',
        data: [18, 24, 28, 22, 31, 33]
      },
      {
        label: 'Companies',
        data: [3, 5, 4, 3, 6, 3]
      },
      {
        label: 'Users',
        data: [12, 15, 18, 14, 16, 14]
      }
    ]"
    variant="multi"
    height="350px"
  />

  <!-- Horizontal bar chart -->
  <UChartBar
    title="Top Performing Categories"
    :labels="['Apartments', 'Houses', 'Commercial', 'Land']"
    :datasets="[
      {
        label: 'Sales',
        data: [45, 38, 28, 32]
      }
    ]"
    variant="green"
    :horizontal="true"
  />
</template>
```

---

## UChartPie

A pie/doughnut chart component for displaying proportional data.

### Location
`/app/components/U/Chart/Pie.vue`

### Props

| Prop | Type | Default | Required | Description |
|------|------|---------|----------|-------------|
| `title` | `string` | `undefined` | No | Chart title |
| `subtitle` | `string` | `undefined` | No | Chart subtitle |
| `labels` | `string[]` | - | Yes | Segment labels |
| `data` | `number[]` | - | Yes | Data values for each segment |
| `height` | `string` | `'300px'` | No | Chart height |
| `variant` | `'doughnut' \| 'pie'` | `'doughnut'` | No | Chart type |

### Usage Example

```vue
<template>
  <!-- Doughnut chart (default) -->
  <UChartPie
    title="Properties by Category"
    subtitle="Distribution across different property types"
    :labels="['Apartments', 'Houses', 'Commercial', 'Land', 'Other']"
    :data="[45, 38, 28, 32, 13]"
    variant="doughnut"
    height="350px"
  />

  <!-- Pie chart (no center hole) -->
  <UChartPie
    title="User Distribution"
    :labels="['Active', 'Inactive', 'Pending']"
    :data="[67, 15, 7]"
    variant="pie"
  />
</template>
```

### Color Palette

The pie/doughnut chart automatically assigns colors from a predefined palette:

1. Blue (`#3B82F6`)
2. Green (`#22C55E`)
3. Purple (`#A855F7`)
4. Orange (`#F97316`)
5. Red (`#EF4444`)
6. Pink (`#EC4899`)
7. Sky (`#0EA5E9`)
8. Lime (`#84CC16`)
9. Yellow (`#EAB308`)
10. Indigo (`#6366F1`)

---

## Complete Dashboard Example

Here's a complete example of a dashboard page using all components:

```vue
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
      <p class="text-gray-600">Overview of your business metrics</p>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <UStatTile
        icon="i-lucide-building-2"
        :value="stats.properties"
        label="Properties"
        badge="+12%"
        :trend="`+${stats.newListings} new this month`"
        trend-direction="up"
        variant="blue"
      />

      <UStatTile
        icon="i-lucide-building"
        :value="stats.companies"
        label="Companies"
        badge="+8%"
        trend="3 new registrations"
        trend-direction="up"
        variant="green"
      />

      <UStatTile
        icon="i-lucide-users"
        :value="stats.users"
        label="Active Users"
        badge="+15%"
        :trend="`${stats.onlineUsers} online now`"
        trend-direction="up"
        variant="purple"
      />

      <UStatTile
        icon="i-lucide-trending-up"
        value="€2.4M"
        label="Total Value"
        badge="+24%"
        trend="+€340k this quarter"
        trend-direction="up"
        variant="orange"
      />
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Line Chart -->
      <UChartLine
        title="Properties Over Time"
        subtitle="New listings added each month"
        :labels="chartData.months"
        :datasets="[
          {
            label: 'New Properties',
            data: chartData.propertiesPerMonth,
            fill: true
          }
        ]"
        variant="blue"
        height="350px"
      />

      <!-- Pie Chart -->
      <UChartPie
        title="Properties by Category"
        subtitle="Distribution across different property types"
        :labels="chartData.categories"
        :data="chartData.categoryValues"
        variant="doughnut"
        height="350px"
      />
    </div>

    <!-- Bar Chart -->
    <div class="grid grid-cols-1 gap-6">
      <UChartBar
        title="Monthly Performance"
        subtitle="Comparison of properties, companies, and users"
        :labels="chartData.months"
        :datasets="[
          {
            label: 'Properties',
            data: chartData.propertiesPerMonth
          },
          {
            label: 'Companies',
            data: chartData.companiesPerMonth
          },
          {
            label: 'Users',
            data: chartData.usersPerMonth
          }
        ]"
        variant="multi"
        height="350px"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
// Stats data
const stats = ref({
  properties: 156,
  newListings: 12,
  companies: 24,
  users: 89,
  onlineUsers: 23
})

// Chart data
const chartData = ref({
  months: ['May', 'June', 'July', 'August', 'September', 'October'],
  propertiesPerMonth: [18, 24, 28, 22, 31, 33],
  companiesPerMonth: [3, 5, 4, 3, 6, 3],
  usersPerMonth: [12, 15, 18, 14, 16, 14],
  categories: ['Apartments', 'Houses', 'Commercial', 'Land', 'Other'],
  categoryValues: [45, 38, 28, 32, 13]
})
</script>
```

---

## Dependencies

All chart components require Chart.js to be installed:

```bash
npm install chart.js
```

The components use the following Chart.js modules:
- **Line Chart**: `LineController`, `LineElement`, `PointElement`, `LinearScale`, `CategoryScale`, `Filler`
- **Bar Chart**: `BarController`, `BarElement`, `LinearScale`, `CategoryScale`
- **Pie Chart**: `PieController`, `ArcElement`

All components also use `Tooltip` and `Legend` plugins.

---

## Styling

All dashboard components follow the established design system:

- **Container**: White background with rounded corners (`rounded-2xl`) and gray border
- **Hover Effects**: Subtle shadow on hover (`hover:shadow-md`)
- **Typography**: Consistent font sizes and weights
- **Spacing**: Uses Tailwind spacing utilities for consistency
- **Colors**: Matches the color palette from stat tiles (blue, green, purple, orange, red)

---

## Best Practices

1. **Data Updates**: Use Vue's reactive `ref()` to ensure charts update when data changes
2. **Performance**: Avoid excessive re-renders by using `watch` with `deep: true` only when necessary
3. **Responsive Design**: Use grid layouts to ensure charts are responsive
4. **Accessibility**: Provide meaningful titles and labels for all charts
5. **Color Usage**: Use consistent color variants across related metrics
6. **Height**: Adjust chart heights based on content complexity and available space

---

## Troubleshooting

### Chart not displaying

1. Ensure Chart.js is installed: `npm install chart.js`
2. Check that canvas element has a parent with defined dimensions
3. Verify data is in correct format (arrays for labels/data)

### Chart not updating when data changes

1. Ensure you're using reactive refs: `const data = ref([])`
2. When updating nested properties, create new objects: `data.value = { ...data.value }`

### Legend overlapping chart

1. Increase chart `height` prop
2. Adjust legend position in component source if needed

---

## Future Enhancements

Potential improvements for future iterations:

- [ ] Add export functionality (PNG, PDF, CSV)
- [ ] Implement real-time data updates via WebSockets
- [ ] Add more chart types (scatter, radar, area)
- [ ] Implement chart click/hover events for interactivity
- [ ] Add animation controls
- [ ] Create a chart builder UI for non-technical users
- [ ] Add dark mode support for charts
- [ ] Implement data caching and optimization
