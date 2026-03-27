export interface OverviewData {
  period?: {
    new_estates?: number
    new_estates_change?: number
    new_users?: number
    new_users_change?: number
    views?: number
    views_change?: number
    phone_reveals?: number
    messages_sent?: number
  }
}

export interface EstatesData {
  by_status?: Record<string, number>
  by_listing_type?: { sale?: number; rent?: number }
  avg_price?: number
  by_category?: Array<{ id: number; name: string; count: number }>
  price_distribution?: Record<string, number>
  top_viewed?: Array<{
    id: number
    name: string
    views: number
    price: number
    location_name?: string
    photo_url?: string
  }>
}

export interface LocationItem {
  name: string
  count: number
  lng?: number
  lat?: number
  avg_price?: number
  id?: number
}

export interface LocationsData {
  by_county?: LocationItem[]
  by_city?: LocationItem[]
  map_points?: LocationItem[]
  avg_price_by_county?: Array<{ name: string; avg_price: number; count: number }>
  categories?: Array<{ id: number; name: string }>
}

export interface UsersData {
  total?: number
  email_registrations?: number
  google_registrations?: number
  verified?: number
  unverified?: number
  with_companies?: number
  by_role?: Record<string, number>
  top_listers?: Array<{ id: number; name: string; email: string; role: string; estates_count: number }>
}

export interface EngagementData {
  totals?: { views?: number; phone_reveals?: number; messages_sent?: number; favorites?: number }
  conversion_rates?: { view_to_phone?: number; view_to_message?: number; view_to_favorite?: number }
  by_event_type?: Array<{ event_type: string; count: number }>
  hourly_distribution?: Array<{ hour: number; count: number }>
}

export interface RemovalsData {
  by_reason?: Record<string, number>
  avg_days_listed?: number
  min_days_listed?: number
  max_days_listed?: number
  median_days_listed?: number
  price_stats?: {
    price_dropped?: number
    price_increased?: number
    no_change?: number
    avg_price_drop?: number
  }
}

export interface DailyActiveData {
  dates?: string[]
  active_count?: number[]
  daily_added?: number[]
  daily_removed?: number[]
  net_change?: number[]
}

export const useReports = () => {
  const { api } = useApi()
  const toast = useToast()

  const loading = ref(true)
  const period = ref('30days')
  const dateFrom = ref('')
  const dateTo = ref('')
  const overview = ref<OverviewData | null>(null)
  const estates = ref<EstatesData | null>(null)
  const locations = ref<LocationsData | null>(null)
  const users = ref<UsersData | null>(null)
  const engagement = ref<EngagementData | null>(null)
  const removals = ref<RemovalsData | null>(null)
  const dailyActive = ref<DailyActiveData | null>(null)

  // Location filters
  const avgPriceListingType = ref('')
  const avgPriceCategoryId = ref('')

  function buildQuery(extra: Record<string, string> = {}): Record<string, string> {
    const q: Record<string, string> = { period: period.value, ...extra }
    if (period.value === 'custom' && dateFrom.value && dateTo.value) {
      q.date_from = dateFrom.value
      q.date_to = dateTo.value
    }
    return q
  }

  async function loadAllData() {
    if (period.value === 'custom' && (!dateFrom.value || !dateTo.value)) return

    loading.value = true
    try {
      const locationsExtra: Record<string, string> = {}
      if (avgPriceListingType.value) locationsExtra.listing_type = avgPriceListingType.value
      if (avgPriceCategoryId.value) locationsExtra.category_id = String(avgPriceCategoryId.value)

      const [overviewData, estatesData, locationsData, usersData, engagementData, removalsData, dailyActiveData] =
        await Promise.all([
          api<{ data: OverviewData }>('/reports/overview', { query: buildQuery() }),
          api<{ data: EstatesData }>('/reports/estates', { query: buildQuery() }),
          api<{ data: LocationsData }>('/reports/locations', { query: buildQuery(locationsExtra) }),
          api<{ data: UsersData }>('/reports/users', { query: buildQuery() }),
          api<{ data: EngagementData }>('/reports/engagement', { query: buildQuery() }),
          api<{ data: RemovalsData }>('/reports/removals', { query: buildQuery() }),
          api<{ data: DailyActiveData }>('/reports/daily-active', { query: buildQuery() }),
        ])

      overview.value = overviewData.data
      estates.value = estatesData.data
      locations.value = locationsData.data
      users.value = usersData.data
      engagement.value = engagementData.data
      removals.value = removalsData.data
      dailyActive.value = dailyActiveData.data
    } catch (error: unknown) {
      console.error('Error loading reports:', error)
      toast.add({
        title: 'Hiba',
        description: error instanceof Error ? error.message : 'Hiba a riportok betöltése során',
        color: 'error',
      })
    } finally {
      loading.value = false
    }
  }

  async function loadLocationsData() {
    try {
      const extra: Record<string, string> = {}
      if (avgPriceListingType.value) extra.listing_type = avgPriceListingType.value
      if (avgPriceCategoryId.value) extra.category_id = String(avgPriceCategoryId.value)

      const data = await api<{ data: LocationsData }>('/reports/locations', { query: buildQuery(extra) })
      locations.value = data.data
    } catch (error: unknown) {
      console.error('Error loading locations:', error)
    }
  }

  async function exportData(activeTab: string) {
    try {
      const data = await api('/reports/export', {
        query: buildQuery({ type: activeTab }),
      })

      const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' })
      const url = URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = `riport_${activeTab}_${period.value}_${new Date().toISOString().split('T')[0]}.json`
      a.click()
      URL.revokeObjectURL(url)
    } catch (error: unknown) {
      toast.add({
        title: 'Hiba',
        description: error instanceof Error ? error.message : 'Export hiba',
        color: 'error',
      })
    }
  }

  return {
    loading,
    period,
    dateFrom,
    dateTo,
    overview,
    estates,
    locations,
    users,
    engagement,
    removals,
    dailyActive,
    avgPriceListingType,
    avgPriceCategoryId,
    loadAllData,
    loadLocationsData,
    exportData,
  }
}
