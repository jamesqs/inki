import { useCategories } from './useCategories'
import { useLocations } from './useLocations'
import type { RouteLocationNormalized } from 'vue-router'

// Hungarian to API value mappings
export const LISTING_TYPE_MAP: Record<string, string | null> = {
  elado: 'sale',
  kiado: 'rent',
  osszes: null,
}

export const LISTING_TYPE_REVERSE: Record<string, string> = {
  sale: 'elado',
  rent: 'kiado',
}

export interface SearchFilters {
  listing_type?: string
  category_slug?: string
  subcategory_slug?: string
  location_slugs?: string[] // Multiple locations support
  location_slug?: string // Single location for backward compatibility
  price_min?: string | number
  price_max?: string | number
  area_min?: string | number
  area_max?: string | number
  bedrooms?: string | number
  bathrooms?: string | number
  rooms?: string | number
  is_new_building?: string | boolean
  sort?: string
  page?: number
  // Additional attribute filters (dynamic)
  [key: string]: string | number | boolean | string[] | undefined
}

export const usePropertySearch = () => {
  const { categories, getCategoryBySlug } = useCategories()
  const { locations } = useLocations()

  /**
   * Check if a slug is a valid listing type
   */
  const isListingType = (slug: string): boolean => {
    return slug in LISTING_TYPE_MAP
  }

  /**
   * Check if a slug is a valid category
   */
  const isCategorySlug = (slug: string): boolean => {
    return categories.value.some((c) => c.slug === slug)
  }

  /**
   * Check if a slug is a valid subcategory
   */
  const isSubcategorySlug = (slug: string): boolean => {
    // Check all categories for this subcategory
    for (const category of categories.value) {
      if (category.subcategories?.some((s) => s.slug === slug)) {
        return true
      }
    }
    return false
  }

  /**
   * Check if a slug is a valid location
   */
  const isLocationSlug = (slug: string): boolean => {
    return locations.value.some((l) => l.slug === slug)
  }

  /**
   * Build SEO-friendly URL with + separated segments
   * Example: /ingatlanok/elado+haz+panel+ujepitesu+30-70-milio-ft+50-100-nm+alapterulet-30-115+budapest
   * ALL parameters are in the path with + separator, only sort and page in query
   */
  const buildSearchURL = (filters: SearchFilters) => {
    const segments: string[] = []

    // Add listing type
    if (filters.listing_type) {
      const listingTypeSlug = LISTING_TYPE_REVERSE[filters.listing_type]
      if (listingTypeSlug) {
        segments.push(listingTypeSlug)
      }
    }

    // Add category slug
    if (filters.category_slug) {
      segments.push(filters.category_slug)
    }

    // Add subcategory slug
    if (filters.subcategory_slug) {
      segments.push(filters.subcategory_slug)
    }

    // Add new building flag
    if (filters.is_new_building) {
      segments.push('ujepitesu')
    }

    // Add price range - use ezer-ft for rentals, milio-ft for sales
    if (filters.price_min || filters.price_max) {
      const isRent = filters.listing_type === 'rent'
      const divisor = isRent ? 1000 : 1000000
      const unit = isRent ? 'ezer-ft' : 'milio-ft'
      const minDisplay = filters.price_min ? Math.round(Number(filters.price_min) / divisor) : ''
      const maxDisplay = filters.price_max ? Math.round(Number(filters.price_max) / divisor) : ''
      if (minDisplay && maxDisplay) {
        segments.push(`${minDisplay}-${maxDisplay}-${unit}`)
      } else if (minDisplay) {
        segments.push(`${minDisplay}-${unit}-felett`)
      } else if (maxDisplay) {
        segments.push(`${maxDisplay}-${unit}-alatt`)
      }
    }

    // Add area range (main area filter)
    if (filters.area_min || filters.area_max) {
      const minArea = filters.area_min ? Number(filters.area_min) : ''
      const maxArea = filters.area_max ? Number(filters.area_max) : ''
      if (minArea && maxArea) {
        segments.push(`${minArea}-${maxArea}-nm`)
      } else if (minArea) {
        segments.push(`${minArea}-nm-felett`)
      } else if (maxArea) {
        segments.push(`${maxArea}-nm-alatt`)
      }
    }

    // Add rooms
    if (filters.rooms) {
      segments.push(`${filters.rooms}-szoba`)
    }

    // Known filter keys to exclude from additional attributes
    const knownKeys = new Set([
      'listing_type',
      'category_slug',
      'subcategory_slug',
      'location_slugs',
      'location_slug',
      'price_min',
      'price_max',
      'area_min',
      'area_max',
      'bedrooms',
      'bathrooms',
      'rooms',
      'is_new_building',
      'sort',
      'page',
    ])

    // Add additional attribute filters as path segments
    // Format: attributename-min-max or attributename-value
    for (const [key, value] of Object.entries(filters)) {
      if (!knownKeys.has(key) && value !== undefined && value !== null && value !== '' && value !== false) {
        // Check if this is a _min or _max suffix (range filter)
        if (key.endsWith('_min')) {
          const baseKey = key.replace('_min', '')
          const maxKey = `${baseKey}_max`
          const maxValue = filters[maxKey]

          // Only add if we haven't already processed this pair (check if max exists and process together)
          if (maxValue !== undefined && maxValue !== null && maxValue !== '') {
            // Both min and max: attributename-min-max
            segments.push(`${baseKey}-${value}-${maxValue}`)
          } else {
            // Only min: attributename-min-felett
            segments.push(`${baseKey}-${value}-felett`)
          }
        } else if (key.endsWith('_max')) {
          const baseKey = key.replace('_max', '')
          const minKey = `${baseKey}_min`
          const minValue = filters[minKey]

          // Only add if min doesn't exist (otherwise already processed above)
          if (minValue === undefined || minValue === null || minValue === '') {
            // Only max: attributename-max-alatt
            segments.push(`${baseKey}-${value}-alatt`)
          }
        } else if (Array.isArray(value)) {
          // Array values: attributename-val1-val2-val3
          segments.push(`${key}-${value.join('-')}`)
        } else {
          // Single value: attributename-value
          segments.push(`${key}-${value}`)
        }
      }
    }

    // Add location slugs (can be multiple) - locations should be last
    if (filters.location_slugs && filters.location_slugs.length > 0) {
      segments.push(...filters.location_slugs)
    } else if (filters.location_slug) {
      segments.push(filters.location_slug)
    }

    // Only sort and page go to query params
    const query: Record<string, string> = {}
    if (filters.sort && filters.sort !== 'newest') query.rendezes = filters.sort
    if (filters.page && filters.page > 1) query.oldal = String(filters.page)

    // Build the path with + separator
    const path = segments.length > 0 ? '/ingatlanok/' + segments.join('+') : '/ingatlanok'

    return {
      path,
      query: Object.keys(query).length > 0 ? query : undefined,
    }
  }

  /**
   * Parse SEO-friendly URL with + separated segments
   * Example: /ingatlanok/elado+haz+panel+ujepitesu+30-70-milio-ft+50-100-nm+alapterulet-30-115+budapest
   */
  const parseSearchURL = (route: RouteLocationNormalized): SearchFilters => {
    const filters: SearchFilters = {}

    // Get the search params from the catch-all route
    const searchParams = Array.isArray(route.params.search)
      ? route.params.search
      : [route.params.search].filter(Boolean)

    let plusSeparatedSegment = ''

    if (searchParams[0] === 'ingatlanok' && searchParams[1]) {
      plusSeparatedSegment = searchParams[1]
    } else if (searchParams[0] && searchParams[0] !== 'ingatlanok') {
      plusSeparatedSegment = searchParams[0]
    }

    // Split by + to get individual segments
    const segments = plusSeparatedSegment ? plusSeparatedSegment.split('+').filter(Boolean) : []

    const locationSlugs: string[] = []

    // Parse each segment and identify what it is
    for (const segment of segments) {
      // Check for listing type
      if (isListingType(segment)) {
        const listingType = LISTING_TYPE_MAP[segment]
        if (listingType) {
          filters.listing_type = listingType
        }
      }
      // Check for new building flag
      else if (segment === 'ujepitesu') {
        filters.is_new_building = true
      }
      // Check for price range: "30-70-milio-ft" or "120-150-ezer-ft" etc.
      else if (segment.includes('milio-ft') || segment.includes('ezer-ft')) {
        const isThousand = segment.includes('ezer-ft')
        const multiplier = isThousand ? 1000 : 1000000
        const unit = isThousand ? 'ezer-ft' : 'milio-ft'

        const priceMatch = segment.match(new RegExp(`^(\\d+)-(\\d+)-${unit}$`))
        const priceMinMatch = segment.match(new RegExp(`^(\\d+)-${unit}-felett$`))
        const priceMaxMatch = segment.match(new RegExp(`^(\\d+)-${unit}-alatt$`))

        if (priceMatch) {
          filters.price_min = String(Number(priceMatch[1]) * multiplier)
          filters.price_max = String(Number(priceMatch[2]) * multiplier)
        } else if (priceMinMatch) {
          filters.price_min = String(Number(priceMinMatch[1]) * multiplier)
        } else if (priceMaxMatch) {
          filters.price_max = String(Number(priceMaxMatch[1]) * multiplier)
        }
      }
      // Check for area range: "50-100-nm" or "50-nm-felett" or "100-nm-alatt"
      else if (segment.match(/^\d+-\d+-nm$/) || segment.match(/^\d+-nm-felett$/) || segment.match(/^\d+-nm-alatt$/)) {
        const areaMatch = segment.match(/^(\d+)-(\d+)-nm$/)
        const areaMinMatch = segment.match(/^(\d+)-nm-felett$/)
        const areaMaxMatch = segment.match(/^(\d+)-nm-alatt$/)

        if (areaMatch) {
          filters.area_min = areaMatch[1]
          filters.area_max = areaMatch[2]
        } else if (areaMinMatch) {
          filters.area_min = areaMinMatch[1]
        } else if (areaMaxMatch) {
          filters.area_max = areaMaxMatch[1]
        }
      }
      // Check for rooms: "4-szoba"
      else if (segment.match(/^\d+-szoba$/)) {
        const roomsMatch = segment.match(/^(\d+)-szoba$/)
        if (roomsMatch) {
          filters.rooms = roomsMatch[1]
        }
      }
      // Check for category
      else if (isCategorySlug(segment)) {
        filters.category_slug = segment
      }
      // Check for subcategory
      else if (isSubcategorySlug(segment)) {
        filters.subcategory_slug = segment
      }
      // Check for location
      else if (isLocationSlug(segment)) {
        locationSlugs.push(segment)
      }
      // Check for dynamic attribute filters: "attributename-min-max" or "attributename-value-felett/alatt"
      else if (segment.includes('-')) {
        // Try to parse as range: attributename-min-max
        const rangeMatch = segment.match(/^([a-z-]+)-(\d+)-(\d+)$/)
        const minOnlyMatch = segment.match(/^([a-z-]+)-(\d+)-felett$/)
        const maxOnlyMatch = segment.match(/^([a-z-]+)-(\d+)-alatt$/)
        const singleValueMatch = segment.match(/^([a-z-]+)-(.+)$/)

        if (rangeMatch) {
          // Range: attributename-30-115 -> attributename_min=30, attributename_max=115
          filters[`${rangeMatch[1]}_min`] = rangeMatch[2]
          filters[`${rangeMatch[1]}_max`] = rangeMatch[3]
        } else if (minOnlyMatch) {
          // Min only: attributename-30-felett -> attributename_min=30
          filters[`${minOnlyMatch[1]}_min`] = minOnlyMatch[2]
        } else if (maxOnlyMatch) {
          // Max only: attributename-115-alatt -> attributename_max=115
          filters[`${maxOnlyMatch[1]}_max`] = maxOnlyMatch[2]
        } else if (singleValueMatch && !segment.match(/^\d/)) {
          // Single value: attributename-value (but not starting with number to avoid confusion)
          filters[singleValueMatch[1]] = singleValueMatch[2]
        }
      }
    }

    // Set location(s)
    if (locationSlugs.length > 0) {
      filters.location_slugs = locationSlugs
      filters.location_slug = locationSlugs[0]
    }

    // Only sort and page come from query params
    if (route.query.rendezes) filters.sort = String(route.query.rendezes)
    if (route.query.oldal) filters.page = parseInt(String(route.query.oldal))
    // Backward compatibility
    if (route.query.sort) filters.sort = String(route.query.sort)
    if (route.query.page) filters.page = parseInt(String(route.query.page))

    return filters
  }

  /**
   * Get display label for listing type
   */
  const getListingTypeLabel = (value: string | null | undefined): string => {
    if (!value) return 'Minden ingatlan'
    if (value === 'sale') return 'Eladó'
    if (value === 'rent') return 'Kiadó'
    return 'Minden ingatlan'
  }

  /**
   * Get display label for category
   */
  const getCategoryLabel = (slug: string | undefined): string => {
    if (!slug) return ''
    const category = getCategoryBySlug(slug)
    return category?.name || slug
  }

  /**
   * Get display label for location
   */
  const getLocationLabel = (slug: string | undefined): string => {
    if (!slug) return ''
    const location = locations.value.find((l) => l.slug === slug)
    return location?.name || slug.charAt(0).toUpperCase() + slug.slice(1)
  }

  /**
   * Convert filters to API parameters
   * Handles slug-to-ID conversion for backward compatibility
   */
  const filtersToAPIParams = (filters: SearchFilters): Record<string, string | number | boolean | string[]> => {
    const params: Record<string, string | number | boolean | string[]> = {}

    // Pass slug-based parameters (backend will handle slug lookups)
    if (filters.listing_type) params.listing_type = filters.listing_type
    if (filters.category_slug) params.category_slug = filters.category_slug
    if (filters.subcategory_slug) params.subcategory_slug = filters.subcategory_slug

    // Handle multiple locations
    if (filters.location_slugs && filters.location_slugs.length > 0) {
      params.location_slugs = filters.location_slugs
    } else if (filters.location_slug) {
      params.location_slug = filters.location_slug
    }

    // Other filters
    if (filters.price_min) params.price_min = filters.price_min
    if (filters.price_max) params.price_max = filters.price_max
    if (filters.area_min) params.area_min = filters.area_min
    if (filters.area_max) params.area_max = filters.area_max
    if (filters.bedrooms) params.bedrooms = filters.bedrooms
    if (filters.bathrooms) params.bathrooms = filters.bathrooms
    if (filters.rooms) params.rooms = filters.rooms
    if (filters.is_new_building) params.is_new_building = '1'
    if (filters.sort) params.sort = filters.sort
    if (filters.page) params.page = filters.page

    // Known filter keys to exclude from additional attributes
    const knownKeys = new Set([
      'listing_type',
      'category_slug',
      'subcategory_slug',
      'location_slugs',
      'location_slug',
      'price_min',
      'price_max',
      'area_min',
      'area_max',
      'bedrooms',
      'bathrooms',
      'rooms',
      'is_new_building',
      'sort',
      'page',
    ])

    // Pass additional attribute filters to API
    for (const [key, value] of Object.entries(filters)) {
      if (!knownKeys.has(key) && value !== undefined && value !== null && value !== '') {
        params[key] = value
      }
    }

    return params
  }

  return {
    buildSearchURL,
    parseSearchURL,
    getListingTypeLabel,
    getCategoryLabel,
    getLocationLabel,
    filtersToAPIParams,
    isListingType,
    isCategorySlug,
    isSubcategorySlug,
    isLocationSlug,
  }
}
