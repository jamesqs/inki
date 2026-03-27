interface PriceStatsResponse {
  available: boolean
  level?: 'location' | 'county' | 'national'
  currency?: string
  stats?: {
    min: number
    max: number
    avg: number
    median: number
    count: number
    p25: number
    p75: number
  }
  message?: string
}

export function usePriceStats() {
  const { api } = useApi()

  const priceStats = ref<PriceStatsResponse | null>(null)
  const loadingStats = ref(false)

  let debounceTimer: ReturnType<typeof setTimeout>

  async function fetchPriceStats(params: {
    location_id: number
    category_id: number
    listing_type: string
    subcategory_id?: number | null
    currency?: string
  }) {
    clearTimeout(debounceTimer)
    debounceTimer = setTimeout(async () => {
      loadingStats.value = true
      try {
        const query: Record<string, string | number> = {
          location_id: params.location_id,
          category_id: params.category_id,
          listing_type: params.listing_type,
          currency: params.currency || 'HUF',
        }
        if (params.subcategory_id) {
          query.subcategory_id = params.subcategory_id
        }
        const res = await api<PriceStatsResponse>('/private/v1/partner/estate/price-stats', { query })
        priceStats.value = res
      } catch {
        priceStats.value = null
      } finally {
        loadingStats.value = false
      }
    }, 500)
  }

  function getPriceRating(price: number, stats: PriceStatsResponse['stats']): {
    label: string
    color: string
    bgColor: string
    description: string
  } {
    if (!stats || !price) {
      return { label: '', color: '', bgColor: '', description: '' }
    }

    const ratio = price / stats.median

    if (ratio < 0.7) {
      return {
        label: 'Nagyon alacsony',
        color: 'text-red-700',
        bgColor: 'bg-red-100',
        description: 'Az ár jóval a piaci átlag alatt van. Gyanúsan olcsónak tűnhet.',
      }
    }
    if (ratio < 0.85) {
      return {
        label: 'Átlag alatti',
        color: 'text-amber-700',
        bgColor: 'bg-amber-100',
        description: 'Versenyképes ár, gyors eladást eredményezhet.',
      }
    }
    if (ratio <= 1.1) {
      return {
        label: 'Piaci ár',
        color: 'text-emerald-700',
        bgColor: 'bg-emerald-100',
        description: 'Az ár a piaci átlagnak megfelelő.',
      }
    }
    if (ratio <= 1.3) {
      return {
        label: 'Átlag feletti',
        color: 'text-amber-700',
        bgColor: 'bg-amber-100',
        description: 'Az ár az átlag felett van. Hosszabb eladási idő várható.',
      }
    }
    return {
      label: 'Nagyon magas',
      color: 'text-red-700',
      bgColor: 'bg-red-100',
      description: 'Az ár jóval a piaci átlag felett van.',
    }
  }

  function formatHufPrice(price: number): string {
    if (price >= 1_000_000_000) {
      return `${(price / 1_000_000_000).toFixed(1)} Mrd`
    }
    if (price >= 1_000_000) {
      return `${(price / 1_000_000).toFixed(1)} M`
    }
    return price.toLocaleString('hu-HU')
  }

  return {
    priceStats,
    loadingStats,
    fetchPriceStats,
    getPriceRating,
    formatHufPrice,
  }
}
