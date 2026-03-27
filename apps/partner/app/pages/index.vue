<script setup lang="ts">
interface ExpiringBoost {
  id: number
  estate_name: string
  estate_id: number
  thumbnail: string | null
  daily_bid: number
  ends_at: string
}

interface ViewsPerEstate {
  estate_id: number
  name: string
  views: number
}

interface DashboardData {
  estates: { total: number; approved: number; draft: number; pending_review: number }
  analytics: {
    views_30d: number
    phone_reveals_30d: number
    messages_30d: number
    favorites_30d: number
    views_total: number
    phone_reveals_total: number
  }
  daily_views: Record<string, number>
  active_boosts: number
  credit_balance: number
  top_estates: { estate_id: number; name: string; slug: string; views: number }[]
  views_per_estate: ViewsPerEstate[]
  expiring_boosts: ExpiringBoost[]
  credit_shortfall: number
  total_daily_bid: number
  limits: {
    members: { used: number; max: number }
    my_estates: { used: number; max: number }
  }
}

const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string
const { api } = useApi()
const auth = useAuthStore()

const data = ref<DashboardData | null>(null)
const loading = ref(true)

async function loadDashboard() {
  loading.value = true
  try {
    data.value = await api<DashboardData>('/private/v1/partner/dashboard')
  } catch (e) {
    console.error('Dashboard load failed:', e)
  } finally {
    loading.value = false
  }
}

// Chart data
const chartDays = computed(() => {
  if (!data.value?.daily_views) return []
  const days: { date: string; label: string; count: number }[] = []
  for (let i = 13; i >= 0; i--) {
    const d = new Date()
    d.setDate(d.getDate() - i)
    const dateStr = d.toISOString().split('T')[0]!
    const label = d.toLocaleDateString('hu-HU', { month: 'short', day: 'numeric' })
    days.push({ date: dateStr, label, count: data.value.daily_views[dateStr] ?? 0 })
  }
  return days
})

const maxViews = computed(() => Math.max(...chartDays.value.map(d => d.count), 1))

// Pie chart data
const pieColors = [
  '#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6',
  '#ec4899', '#14b8a6', '#f97316', '#6366f1', '#84cc16',
]

const totalPieViews = computed(() => {
  if (!data.value?.views_per_estate) return 0
  return data.value.views_per_estate.reduce((sum, e) => sum + e.views, 0)
})

const pieSlices = computed(() => {
  if (!data.value?.views_per_estate?.length || totalPieViews.value === 0) return []
  let cumulative = 0
  return data.value.views_per_estate.map((e, i) => {
    const pct = e.views / totalPieViews.value
    const startAngle = cumulative * 360
    cumulative += pct
    const endAngle = cumulative * 360
    return {
      ...e,
      color: pieColors[i % pieColors.length],
      pct,
      startAngle,
      endAngle,
    }
  })
})

function describeArc(cx: number, cy: number, r: number, startAngle: number, endAngle: number): string {
  const rad = (a: number) => (a - 90) * Math.PI / 180
  const start = { x: cx + r * Math.cos(rad(endAngle)), y: cy + r * Math.sin(rad(endAngle)) }
  const end = { x: cx + r * Math.cos(rad(startAngle)), y: cy + r * Math.sin(rad(startAngle)) }
  const largeArc = endAngle - startAngle > 180 ? 1 : 0
  return `M ${cx} ${cy} L ${start.x} ${start.y} A ${r} ${r} 0 ${largeArc} 0 ${end.x} ${end.y} Z`
}

// Boost warnings
const hasBoostWarning = computed(() => {
  if (!data.value) return false
  return (data.value.expiring_boosts?.length > 0) || (data.value.credit_shortfall > 0)
})

onMounted(loadDashboard)
</script>

<template>
  <div>
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Üdv, {{ auth.user?.name }}! Itt a partneri áttekintésed.
        </p>
      </div>
    </div>

    <div v-if="loading" class="mt-8 text-center text-sm text-gray-400">Betöltés...</div>

    <template v-else-if="data">
      <!-- Boost expiry warning -->
      <div v-if="hasBoostWarning" class="mt-6">
        <!-- Credit shortfall banner -->
        <div v-if="data.credit_shortfall > 0" class="mb-4 flex items-center justify-between rounded-xl border border-red-200 bg-gradient-to-r from-red-50 to-orange-50 px-5 py-4 dark:border-red-800 dark:from-red-900/20 dark:to-orange-900/20">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/40">
              <svg class="h-5 w-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
              </svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-red-800 dark:text-red-300">Kredit hiány!</p>
              <p class="text-xs text-red-600 dark:text-red-400">
                Holnap {{ data.total_daily_bid }} kredit kell, de csak {{ data.credit_balance }} van.
                <span class="font-bold">{{ data.credit_shortfall }} kredit hiányzik.</span>
              </p>
            </div>
          </div>
          <NuxtLink to="/credits" class="shrink-0 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-700">
            Feltöltés
          </NuxtLink>
        </div>

        <!-- Expiring boosts cards -->
        <div v-if="data.expiring_boosts?.length">
          <div class="mb-3 flex items-center gap-2">
            <svg class="h-5 w-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Holnap lejáró kiemelések</h3>
          </div>
          <div class="grid gap-3" :class="data.expiring_boosts.length > 1 ? 'sm:grid-cols-2 lg:grid-cols-3' : ''">
            <NuxtLink
              v-for="boost in data.expiring_boosts"
              :key="boost.id"
              :to="`/estates/${boost.estate_id}`"
              class="group overflow-hidden rounded-xl border border-amber-200 bg-white transition-all hover:border-amber-400 hover:shadow-lg hover:shadow-amber-500/10 dark:border-amber-800 dark:bg-gray-800 dark:hover:border-amber-600"
            >
              <!-- Thumbnail -->
              <div class="relative h-32 w-full overflow-hidden bg-amber-50 dark:bg-amber-900/20">
                <img
                  v-if="boost.thumbnail"
                  :src="boost.thumbnail.startsWith('http') ? boost.thumbnail : storageBaseUrl + boost.thumbnail"
                  :alt="boost.estate_name"
                  class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                />
                <div v-else class="flex h-full w-full items-center justify-center">
                  <svg class="h-10 w-10 text-amber-300 dark:text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <!-- Badge -->
                <div class="absolute top-2 right-2 rounded-full bg-amber-500 px-2.5 py-1 text-[11px] font-bold text-white shadow-sm">
                  {{ boost.daily_bid }} kredit/nap
                </div>
              </div>
              <!-- Info -->
              <div class="p-3">
                <p class="text-sm font-medium text-gray-900 group-hover:text-amber-700 dark:text-gray-100 dark:group-hover:text-amber-400">{{ boost.estate_name }}</p>
                <p class="mt-1 text-xs text-amber-600 dark:text-amber-500">Lejár: holnap</p>
              </div>
            </NuxtLink>
          </div>
        </div>
      </div>

      <!-- Stat cards -->
      <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <NuxtLink to="/estates" class="rounded-xl border border-gray-200 bg-white p-5 transition hover:border-emerald-300 dark:border-gray-700 dark:bg-gray-800 dark:hover:border-emerald-600">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Aktív ingatlanok</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ data.estates.approved }}</p>
          <p class="mt-1 text-xs text-gray-400">{{ data.estates.total }} összesen</p>
        </NuxtLink>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Megtekintések (30 nap)</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ data.analytics.views_30d }}</p>
          <p class="mt-1 text-xs text-gray-400">{{ data.analytics.views_total }} összesen</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Telefonszám felfedés</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ data.analytics.phone_reveals_30d }}</p>
          <p class="mt-1 text-xs text-gray-400">utolsó 30 nap</p>
        </div>

        <NuxtLink to="/credits" class="rounded-xl border border-gray-200 bg-white p-5 transition hover:border-emerald-300 dark:border-gray-700 dark:bg-gray-800 dark:hover:border-emerald-600">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Kredit egyenleg</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ data.credit_balance }}</p>
          <p class="mt-1 text-xs text-gray-400">{{ data.active_boosts }} aktív kiemelés</p>
        </NuxtLink>
      </div>

      <!-- Second row -->
      <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Üzenetek</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ data.analytics.messages_30d }}</p>
          <p class="mt-1 text-xs text-gray-400">utolsó 30 nap</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Kedvencekhez adva</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ data.analytics.favorites_30d }}</p>
          <p class="mt-1 text-xs text-gray-400">utolsó 30 nap</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Piszkozatok</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ data.estates.draft }}</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Elbírálás alatt</p>
          <p class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ data.estates.pending_review }}</p>
        </div>
      </div>

      <!-- Usage limits -->
      <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Hirdetéseim</p>
            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ data.limits.my_estates.used }}/{{ data.limits.my_estates.max }}</p>
          </div>
          <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
            <div
              class="h-full rounded-full transition-all"
              :class="data.limits.my_estates.used >= data.limits.my_estates.max ? 'bg-red-500' : data.limits.my_estates.used >= data.limits.my_estates.max * 0.8 ? 'bg-amber-500' : 'bg-emerald-500'"
              :style="{ width: Math.min(100, data.limits.my_estates.used / data.limits.my_estates.max * 100) + '%' }"
            />
          </div>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Iroda tagok</p>
            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ data.limits.members.used }}/{{ data.limits.members.max }}</p>
          </div>
          <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
            <div
              class="h-full rounded-full transition-all"
              :class="data.limits.members.used >= data.limits.members.max ? 'bg-red-500' : data.limits.members.used >= data.limits.members.max * 0.8 ? 'bg-amber-500' : 'bg-emerald-500'"
              :style="{ width: Math.min(100, data.limits.members.used / data.limits.members.max * 100) + '%' }"
            />
          </div>
        </div>
      </div>

      <!-- Charts row: bar chart + pie chart -->
      <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <!-- Views bar chart -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
          <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Megtekintések (14 nap)</h2>
          <div class="mt-4 flex h-40 items-end gap-1">
            <div
              v-for="day in chartDays"
              :key="day.date"
              class="group relative flex flex-1 flex-col items-center"
            >
              <div
                class="w-full rounded-t bg-emerald-500 transition-all group-hover:bg-emerald-400"
                :style="{ height: (day.count / maxViews * 100) + '%', minHeight: day.count > 0 ? '4px' : '1px' }"
              />
              <div class="absolute -top-6 hidden rounded bg-gray-900 px-1.5 py-0.5 text-[10px] text-white group-hover:block dark:bg-gray-600">
                {{ day.count }}
              </div>
            </div>
          </div>
          <div class="mt-1 flex gap-1">
            <div v-for="(day, i) in chartDays" :key="day.date" class="flex-1 text-center text-[9px] text-gray-400">
              {{ i % 2 === 0 ? day.label : '' }}
            </div>
          </div>
        </div>

        <!-- Views pie chart -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
          <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Megtekintések megoszlása (30 nap)</h2>
          <div v-if="pieSlices.length" class="mt-4 flex items-center gap-6">
            <!-- SVG Pie -->
            <div class="shrink-0">
              <svg width="160" height="160" viewBox="0 0 160 160">
                <template v-if="pieSlices.length === 1">
                  <circle cx="80" cy="80" r="70" :fill="pieSlices[0]!.color" />
                </template>
                <template v-else>
                  <path
                    v-for="(slice, i) in pieSlices"
                    :key="i"
                    :d="describeArc(80, 80, 70, slice.startAngle, slice.endAngle)"
                    :fill="slice.color"
                    class="transition-opacity hover:opacity-80"
                  />
                </template>
                <!-- Center circle for donut -->
                <circle cx="80" cy="80" r="40" class="fill-white dark:fill-gray-800" />
                <text x="80" y="76" text-anchor="middle" class="fill-gray-900 text-lg font-bold dark:fill-white" font-size="18">{{ totalPieViews }}</text>
                <text x="80" y="94" text-anchor="middle" class="fill-gray-400" font-size="10">összesen</text>
              </svg>
            </div>
            <!-- Legend -->
            <div class="min-w-0 flex-1 space-y-1.5">
              <div
                v-for="(slice, i) in pieSlices"
                :key="i"
                class="flex items-center gap-2 text-sm"
              >
                <span class="h-3 w-3 shrink-0 rounded-full" :style="{ backgroundColor: slice.color }" />
                <span class="min-w-0 flex-1 truncate text-gray-700 dark:text-gray-300">{{ slice.name }}</span>
                <span class="shrink-0 font-medium text-gray-900 dark:text-gray-100">{{ slice.views }}</span>
                <span class="shrink-0 text-xs text-gray-400">{{ Math.round(slice.pct * 100) }}%</span>
              </div>
            </div>
          </div>
          <div v-else class="mt-4 py-8 text-center text-sm text-gray-400">
            Nincs megtekintés adat
          </div>
        </div>
      </div>

      <!-- Top estates -->
      <div v-if="data.top_estates.length" class="mt-6 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Legnézettebb ingatlanok (30 nap)</h2>
        <div class="mt-3 space-y-2">
          <NuxtLink
            v-for="(estate, i) in data.top_estates"
            :key="estate.estate_id"
            :to="`/estates/${estate.estate_id}`"
            class="flex items-center justify-between rounded-lg p-2 transition hover:bg-gray-50 dark:hover:bg-gray-700/50"
          >
            <div class="flex items-center gap-3">
              <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gray-100 text-xs font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                {{ i + 1 }}
              </span>
              <span class="text-sm text-gray-900 dark:text-gray-100">{{ estate.name }}</span>
            </div>
            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ estate.views }} megtekintés</span>
          </NuxtLink>
        </div>
      </div>
    </template>
  </div>
</template>
