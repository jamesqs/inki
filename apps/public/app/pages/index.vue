<template>
  <div>
    <!-- Search bar always at top -->
    <HomepageBlocksSearchBar />

    <!-- Render blocks dynamically based on API response -->
    <component :is="getBlockComponent(block.type)" v-for="block in blocks" :key="block.id" :settings="block.settings" />
  </div>
</template>

<script setup lang="ts">
import { useHomepageBlocks } from '~/composables/useHomepageBlocks'
import { getBlockComponent } from '~/utils/blockMapper'
import type { Block } from '~/composables/useHomepageBlocks'

const { isEnabled } = useFeatureFlags()

// SEO Meta Tags
useSeoMeta({
  title: 'Inki.hu - Ingatlanok eladása és kiadása Magyarországon',
  description:
    'A megbízható partnered az ingatlan piacon. Találd meg álmaid otthonát vagy hirdesd meg ingatlanod gyorsan és ingyen. Lakások, házak eladása és kiadása.',
  ogTitle: 'Inki.hu - Ingatlanok eladása és kiadása Magyarországon',
  ogDescription:
    'A megbízható partnered az ingatlan piacon. Találd meg álmaid otthonát vagy hirdesd meg ingatlanod gyorsan és ingyen.',
  ogImage: 'https://inki.hu/og-image.jpg',
  ogUrl: 'https://inki.hu',
  ogType: 'website',
  twitterCard: 'summary_large_image',
  twitterTitle: 'Inki.hu - Ingatlanok eladása és kiadása',
  twitterDescription:
    'A megbízható partnered az ingatlan piacon. Találd meg álmaid otthonát vagy hirdesd meg ingatlanod gyorsan és ingyen.',
  twitterImage: 'https://inki.hu/og-image.jpg',
})

// JSON-LD Structured Data
useHead({
  script: [
    {
      type: 'application/ld+json',
      innerHTML: JSON.stringify({
        '@context': 'https://schema.org',
        '@graph': [
          {
            '@type': 'Organization',
            '@id': 'https://inki.hu/#organization',
            name: 'Inki.hu',
            url: 'https://inki.hu',
            logo: {
              '@type': 'ImageObject',
              url: 'https://inki.hu/favicon.png',
            },
            sameAs: [
              'https://www.facebook.com/profile.php?id=61582258022879',
              'https://www.instagram.com/inki.hu/',
              'https://www.tiktok.com/@inki.hu',
            ],
            contactPoint: {
              '@type': 'ContactPoint',
              email: 'info@inki.hu',
              contactType: 'customer service',
              availableLanguage: ['Hungarian'],
            },
          },
          {
            '@type': 'WebSite',
            '@id': 'https://inki.hu/#website',
            url: 'https://inki.hu',
            name: 'Inki.hu',
            description: 'Ingatlanok eladása és kiadása Magyarországon',
            publisher: { '@id': 'https://inki.hu/#organization' },
            potentialAction: {
              '@type': 'SearchAction',
              target: {
                '@type': 'EntryPoint',
                urlTemplate: 'https://inki.hu/ingatlanok?q={search_term_string}',
              },
              'query-input': 'required name=search_term_string',
            },
          },
          {
            '@type': 'RealEstateAgent',
            '@id': 'https://inki.hu/#business',
            name: 'Inki.hu',
            url: 'https://inki.hu',
            description: 'Ingyenes ingatlanhirdetési platform Magyarországon. Eladó és kiadó lakások, házak.',
            address: {
              '@type': 'PostalAddress',
              streetAddress: 'Citrom utca 2-6',
              addressLocality: 'Pécs',
              postalCode: '7621',
              addressCountry: 'HU',
            },
            geo: {
              '@type': 'GeoCoordinates',
              latitude: 46.0727,
              longitude: 18.2323,
            },
            areaServed: {
              '@type': 'Country',
              name: 'Hungary',
            },
            priceRange: 'Ingyenes',
          },
        ],
      }),
    },
  ],
})

// Load homepage blocks from API
const { loadBlocks } = useHomepageBlocks()
const { blocks: apiBlocks } = await loadBlocks()

// Default blocks configuration (fallback when API returns empty or fails)
// Note: SearchBar is always rendered directly in the template, not as a block
const defaultBlocks: Block[] = [
  {
    id: 'hero-default',
    type: 'hero-search',
    order: 0,
    visible: true,
    settings: {
      title: 'Álmaid otthona egy kattintásra',
      subtitle:
        'Akár egy meleg családi otthont, akár egy modern lakást keresel, mi segítünk megtalálni álmaid ingatlanát.',
    },
  },
  {
    id: 'featured-default',
    type: 'featured-properties',
    order: 1,
    visible: true,
    settings: {
      count: 6,
      type: 'homepage',
    },
  },
  {
    id: 'blog-default',
    type: 'latest-blog',
    order: 2,
    visible: true,
    settings: {
      count: 3,
    },
  },
]

// Map block types to their required feature flags
const blockFlagMap: Record<string, string> = {
  'latest-blog': 'blog_section',
  newsletter: 'newsletter_signup',
}

// Use API blocks if available, otherwise use default blocks
const blocks = computed(() => {
  const source =
    apiBlocks && apiBlocks.length > 0
      ? apiBlocks.filter((block) => block.visible).sort((a, b) => a.order - b.order)
      : defaultBlocks

  // Filter out blocks whose feature flag is disabled
  return source.filter((block) => {
    const flag = blockFlagMap[block.type]
    return !flag || isEnabled(flag)
  })
})
</script>

<style scoped></style>
