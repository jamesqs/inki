import type { Component } from 'vue'

// Import all block components
import SearchBar from '~/components/Homepage/Blocks/SearchBar.vue'
import HeroSearch from '~/components/Homepage/Blocks/HeroSearch.vue'
import FeaturedProperties from '~/components/Homepage/Blocks/FeaturedProperties.vue'
import LatestBlog from '~/components/Homepage/Blocks/LatestBlog.vue'
import StatsCounter from '~/components/Homepage/Blocks/StatsCounter.vue'
import CategoriesGrid from '~/components/Homepage/Blocks/CategoriesGrid.vue'
import HowItWorks from '~/components/Homepage/Blocks/HowItWorks.vue'
import CtaBanner from '~/components/Homepage/Blocks/CtaBanner.vue'
import Testimonials from '~/components/Homepage/Blocks/Testimonials.vue'
import LocationHighlights from '~/components/Homepage/Blocks/LocationHighlights.vue'
import Newsletter from '~/components/Homepage/Blocks/Newsletter.vue'
import TrustBadges from '~/components/Homepage/Blocks/TrustBadges.vue'

// Map block types to components
const blockComponentMap: Record<string, Component> = {
  'search-bar': SearchBar,
  'hero-search': HeroSearch,
  'featured-properties': FeaturedProperties,
  'latest-blog': LatestBlog,
  'stats-counter': StatsCounter,
  'categories-grid': CategoriesGrid,
  'how-it-works': HowItWorks,
  'cta-banner': CtaBanner,
  testimonials: Testimonials,
  'location-highlights': LocationHighlights,
  newsletter: Newsletter,
  'trust-badges': TrustBadges,
}

/**
 * Get the Vue component for a given block type
 * @param blockType - The block type string (e.g., 'hero-search')
 * @returns The corresponding Vue component or null if not found
 */
export const getBlockComponent = (blockType: string): Component | null => {
  return blockComponentMap[blockType] || null
}

/**
 * Check if a block type is valid
 * @param blockType - The block type string to validate
 * @returns true if the block type exists, false otherwise
 */
export const isValidBlockType = (blockType: string): boolean => {
  return blockType in blockComponentMap
}

/**
 * Get all available block types
 * @returns Array of available block type strings
 */
export const getAvailableBlockTypes = (): string[] => {
  return Object.keys(blockComponentMap)
}
