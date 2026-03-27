import { create } from 'zustand'

export type ListingType = 'sale' | 'rent'
export type SortOption = 'newest' | 'price_asc' | 'price_desc' | 'area_asc' | 'area_desc'
export type ViewMode = 'list' | 'map'

export interface SearchFilters {
  listing_type: ListingType
  category_slug?: string
  subcategory_slug?: string
  location_slugs?: string[]
  price_min?: number
  price_max?: number
  area_min?: number
  area_max?: number
  rooms_min?: number
  rooms_max?: number
  is_new_building?: boolean
  attributes?: Record<string, any>
  sort: SortOption
  page: number
}

interface SearchState {
  filters: SearchFilters
  viewMode: ViewMode
  setFilter: <K extends keyof SearchFilters>(key: K, value: SearchFilters[K]) => void
  setFilters: (filters: Partial<SearchFilters>) => void
  resetFilters: () => void
  setViewMode: (mode: ViewMode) => void
  nextPage: () => void
  setPage: (page: number) => void
}

const defaultFilters: SearchFilters = {
  listing_type: 'sale',
  sort: 'newest',
  page: 1,
}

export const useSearchStore = create<SearchState>()((set) => ({
  filters: { ...defaultFilters },
  viewMode: 'list',

  setFilter: (key, value) =>
    set((state) => ({
      filters: { ...state.filters, [key]: value, page: key === 'page' ? (value as number) : 1 },
    })),

  setFilters: (newFilters) =>
    set((state) => ({
      filters: { ...state.filters, ...newFilters, page: 1 },
    })),

  resetFilters: () =>
    set({ filters: { ...defaultFilters } }),

  setViewMode: (mode) => set({ viewMode: mode }),

  nextPage: () =>
    set((state) => ({
      filters: { ...state.filters, page: state.filters.page + 1 },
    })),

  setPage: (page) =>
    set((state) => ({
      filters: { ...state.filters, page },
    })),
}))
