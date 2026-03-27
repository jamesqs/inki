<script setup lang="ts">
import {
  MapPinIcon,
  HomeIcon,
  Square3Stack3DIcon,
  ArrowsPointingOutIcon,
  TagIcon,
  HeartIcon,
} from '@heroicons/vue/24/outline'
import { useRoute } from '#app'
import { useSeoMeta } from '#unhead/composables'
import { useApi } from '~/composables/useApi'
import type { Attribute } from '~/types'

type AttributeValue = string | number | boolean | string[] | null

interface AttributeDisplayItem {
  attribute: Attribute
  value: AttributeValue
  conditionals: Array<{ attribute: Attribute; value: AttributeValue }>
}

const route = useRoute()
const propertyId = route.params.id
const { fetchProperty, searchProperties } = useApi()
const { user } = useAuth()
const { isEnabled } = useFeatureFlags()
const { getSubcategoryAttributes } = useSubcategories()
const {
  trackPropertyView,
  trackPhoneReveal,
  trackMessageSent,
  trackFavoriteAction,
  trackGalleryInteraction,
  trackMapInteraction,
} = useAnalytics()

// Use favorites composable
const { isFavorite: checkIsFavorite, toggleFavorite: toggleFavoriteState } = useFavorites()

// Fetch property data with error handling
let property = null
try {
  property = await fetchProperty(propertyId)
} catch {
  // Property will be null and the "not found" view will be shown
}

// Load subcategory attributes if subcategory exists
const subcategoryAttributes = ref([])
if (property?.subcategory_id) {
  try {
    subcategoryAttributes.value = await getSubcategoryAttributes(property.subcategory_id)
  } catch {
    // Continue without subcategory attributes
  }
}

// Check if current user is the owner
const isOwner = computed(() => {
  return user.value?.id === property?.user_id
})

// Check if this property is favorited
const isFavorite = computed(() => checkIsFavorite(property?.id))

// Toggle favorite
const toggleFavorite = () => {
  if (property?.id) {
    const wasFavorite = isFavorite.value
    toggleFavoriteState(property.id)

    // Track favorite action
    trackFavoriteAction(property.id, wasFavorite ? 'remove' : 'add', user.value?.id)
  }
}

// Computed properties for data extraction
const propertyImages = computed(() => {
  const photos = property?.photos
  if (photos && photos.length > 0) {
    return photos
      .filter((p) => p.url) // Filter out photos without valid URLs
      .sort((a, b) => a.order - b.order)
      .map((p) => {
        // Ensure absolute URL for social sharing
        const url = p.url
        if (!url.startsWith('http')) {
          return `https://inki.hu${url.startsWith('/') ? url : '/' + url}`
        }
        return url
      })
  }
  return []
})

const youtubeVideoId = computed(() => {
  if (!property?.youtube_url) return null

  const url = property.youtube_url.trim()

  // https://www.youtube.com/watch?v=VIDEO_ID
  const watchMatch = url.match(/[?&]v=([^&]+)/)
  if (watchMatch) {
    return watchMatch[1]
  }

  // https://youtu.be/VIDEO_ID
  const shortMatch = url.match(/youtu\.be\/([^?]+)/)
  if (shortMatch) {
    return shortMatch[1]
  }

  // https://www.youtube.com/shorts/VIDEO_ID
  const shortsMatch = url.match(/youtube\.com\/shorts\/([^?]+)/)
  if (shortsMatch) {
    return shortsMatch[1]
  }

  // https://www.youtube.com/embed/VIDEO_ID
  const embedMatch = url.match(/youtube\.com\/embed\/([^?]+)/)
  if (embedMatch) {
    return embedMatch[1]
  }

  return null
})

const area = computed(() => {
  return property?.custom_attributes?.alapterulet
})

const rooms = computed(() => {
  const attrs = property?.custom_attributes
  if (!attrs) return null

  const wholeRooms = parseInt(attrs['egesz-szobak-szama']) || 0
  const halfRooms = parseInt(attrs['fel-szobak-szama']) || 0

  if (wholeRooms > 0 || halfRooms > 0) {
    if (halfRooms > 0) {
      return `${wholeRooms}+${halfRooms}`
    }
    return wholeRooms
  }
  return null
})

const bathrooms = computed(() => {
  return property?.custom_attributes?.['furdoszobak-szama']
})

const fullAddress = computed(() => {
  const parts = []
  const addressData = property?.address_data
  const displayMode = addressData?.display_mode || 'street'

  // Add city/location name (always shown)
  if (property?.location?.name) {
    parts.push(property.location.name)
  }

  // Add address parts based on display_mode
  if (displayMode === 'exact') {
    // Show: City, Street, House Number
    if (addressData?.street) {
      let streetPart = addressData.street
      if (addressData.house_number) {
        streetPart += ` ${addressData.house_number}.`
      }
      parts.push(streetPart)
    }
  } else if (displayMode === 'street' || displayMode === 'street_only') {
    // Show: City, Street (no house number)
    if (addressData?.street) {
      parts.push(addressData.street)
    }
  }
  // For 'city_only' mode, only show the city (location name)

  return parts.join(', ') || 'Hely nem megadva'
})

const pricePerSqm = computed(() => {
  if (property?.price && area.value) {
    const price = parseFloat(property.price)
    const sqm = parseFloat(area.value)
    if (!isNaN(price) && !isNaN(sqm) && sqm > 0) {
      const perSqm = price / sqm
      return new Intl.NumberFormat('hu-HU').format(Math.round(perSqm)) + ' Ft'
    }
  }
  return null
})

const coordinates = computed(() => {
  return property?.address_data?.coordinates
})

// Filter out null/empty custom attributes and only show subcategory-specific attributes
const filteredAttributes = computed(() => {
  if (!property?.custom_attributes) {
    return {}
  }

  // If there's a subcategory with attributes, filter by those
  if (subcategoryAttributes.value && subcategoryAttributes.value.length > 0) {
    const subcategoryAttributeSlugs = subcategoryAttributes.value.map((attr) => attr.slug)

    const filtered = {}
    for (const [key, value] of Object.entries(property.custom_attributes)) {
      // Only include if value is not empty AND attribute belongs to subcategory
      if (
        value !== null &&
        value !== '' &&
        value !== undefined &&
        value !== 'null' &&
        subcategoryAttributeSlugs.includes(key)
      ) {
        filtered[key] = value
      }
    }
    return filtered
  }

  // If no subcategory attributes, show all non-empty attributes
  const filtered = {}
  for (const [key, value] of Object.entries(property.custom_attributes)) {
    if (value !== null && value !== '' && value !== undefined && value !== 'null') {
      filtered[key] = value
    }
  }
  return filtered
})

// Get ordered attributes list respecting parent-child relationships for conditional fields
const orderedAttributesWithConditionals = computed(() => {
  if (!subcategoryAttributes.value || subcategoryAttributes.value.length === 0) {
    return []
  }

  const result: AttributeDisplayItem[] = []
  const processedIds = new Set<number>()

  // Helper to check if a conditional field should be shown
  const shouldShowConditional = (parentAttr: Attribute, conditionalAttrId: number): boolean => {
    const parentValue = property.custom_attributes?.[parentAttr.slug]
    if (parentValue === null || parentValue === '' || parentValue === undefined || parentValue === 'null') {
      return false
    }

    // Check conditional_fields_true
    if (parentAttr.conditional_fields_true?.includes(conditionalAttrId)) {
      return parentValue === true || parentValue === 'true' || parentValue === 1 || parentValue === '1'
    }

    // Check conditional_fields_false
    if (parentAttr.conditional_fields_false?.includes(conditionalAttrId)) {
      return parentValue === false || parentValue === 'false' || parentValue === 0 || parentValue === '0'
    }

    // Check conditional_fields_map
    if (parentAttr.conditional_fields_map) {
      for (const [mapValue, fieldIds] of Object.entries(parentAttr.conditional_fields_map)) {
        if (fieldIds.includes(conditionalAttrId) && String(parentValue) === String(mapValue)) {
          return true
        }
      }
    }

    return false
  }

  // Helper to get conditional fields for a parent
  const getConditionalFieldsFor = (parentAttr: Attribute): number[] => {
    const conditionalIds = new Set<number>()

    if (parentAttr.conditional_fields_true) {
      parentAttr.conditional_fields_true.forEach((id) => conditionalIds.add(id))
    }
    if (parentAttr.conditional_fields_false) {
      parentAttr.conditional_fields_false.forEach((id) => conditionalIds.add(id))
    }
    if (parentAttr.conditional_fields_map) {
      Object.values(parentAttr.conditional_fields_map).forEach((ids: number[]) => {
        ids.forEach((id) => conditionalIds.add(id))
      })
    }

    return Array.from(conditionalIds)
  }

  // Build a map of conditional field IDs to know which are children
  const conditionalFieldIds = new Set<number>()
  subcategoryAttributes.value.forEach((attr) => {
    getConditionalFieldsFor(attr).forEach((id) => conditionalFieldIds.add(id))
  })

  // Sort attributes by pivot order
  const sortedAttributes = [...subcategoryAttributes.value].sort(
    (a, b) => (a.pivot?.order || 0) - (b.pivot?.order || 0)
  )

  // Process each parent attribute
  sortedAttributes.forEach((attr) => {
    // Skip if already processed (as a conditional field)
    if (processedIds.has(attr.id)) {
      return
    }

    // Skip conditional fields - they'll be added under their parent
    if (conditionalFieldIds.has(attr.id)) {
      return
    }

    const value = property.custom_attributes?.[attr.slug]

    // Only include if value is not empty (also check for string "null")
    if (value !== null && value !== '' && value !== undefined && value !== 'null') {
      const conditionals: Array<{ attribute: Attribute; value: AttributeValue }> = []

      // Add conditional fields that should be shown
      const conditionalIds = getConditionalFieldsFor(attr)
      conditionalIds.forEach((conditionalId) => {
        if (processedIds.has(conditionalId)) {
          return
        }

        const conditionalAttr = subcategoryAttributes.value.find((a) => a.id === conditionalId)
        if (!conditionalAttr) {
          return
        }

        const conditionalValue = property.custom_attributes?.[conditionalAttr.slug]

        // Only show if has value and should be visible based on parent value
        if (
          conditionalValue !== null &&
          conditionalValue !== '' &&
          conditionalValue !== undefined &&
          conditionalValue !== 'null' &&
          shouldShowConditional(attr, conditionalId)
        ) {
          conditionals.push({
            attribute: conditionalAttr,
            value: conditionalValue,
          })
          processedIds.add(conditionalId)
        }
      })

      result.push({
        attribute: attr,
        value: value,
        conditionals: conditionals,
      })
      processedIds.add(attr.id)
    }
  })

  return result
})

// Format attribute value (handle arrays, objects, etc.)
const formatAttributeValue = (value: AttributeValue): string => {
  if (value === null || value === undefined || value === '') {
    return '-'
  }

  // Handle arrays
  if (Array.isArray(value)) {
    return value.join(', ')
  }

  // Handle objects (should not happen, but just in case)
  if (typeof value === 'object') {
    return JSON.stringify(value)
  }

  // Handle booleans
  if (typeof value === 'boolean') {
    return value ? '✓' : '✗'
  }

  // Handle string boolean values
  if (value === 'true' || value === '1' || value === 1) {
    return '✓'
  }
  if (value === 'false' || value === '0' || value === 0) {
    return '✗'
  }

  return String(value)
}

const hasCustomAttributes = computed(() => {
  // Use orderedAttributesWithConditionals if subcategory attributes are loaded
  if (subcategoryAttributes.value && subcategoryAttributes.value.length > 0) {
    return orderedAttributesWithConditionals.value.length > 0
  }
  // Fallback to filteredAttributes for backward compatibility
  return Object.keys(filteredAttributes.value).length > 0
})

// Dynamic grid columns based on available stats
const statsGridCols = computed(() => {
  const count = [area.value, rooms.value, bathrooms.value, property?.category, property?.subcategory].filter(
    Boolean
  ).length
  return `grid-cols-${Math.min(count, 5)}`
})

// Attribute name formatting - use database names when available
const formatAttributeName = (key) => {
  // First try to find the attribute in the subcategory attributes
  const attribute = subcategoryAttributes.value.find((attr) => attr.slug === key)
  if (attribute?.name) {
    return attribute.name
  }

  // Fallback to hardcoded names for backward compatibility
  const names = {
    futes: 'Fűtés',
    tipus: 'Típus',
    kilatas: 'Kilátás',
    komfort: 'Komfort',
    parkolas: 'Parkolás',
    'epites-eve': 'Építés éve',
    szigeteles: 'Szigetelés',
    alapterulet: 'Alapterület',
    'erkely-terasz': 'Erkély/Terasz',
    kertkapcsolat: 'Kertkapcsolat',
    legkondicionalo: 'Légkondicionáló',
    'fel-szobak-szama': 'Fél szobák száma',
    'furdoszobak-szama': 'Fürdőszobák száma',
    'ingatlan-allapota': 'Ingatlan állapota',
    akadalymentesitett: 'Akadálymentesített',
    'egesz-szobak-szama': 'Szobák száma',
    'telek-alapterulete': 'Telek alapterülete',
    'energetikai-tanusitvany': 'Energetikai tanúsítvány',
    'napelem-teljesitmenye-kwh': 'Napelem teljesítménye (kWh)',
  }
  return names[key] || key.replace(/-/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase())
}

// Share data
const shareUrl = computed(() => {
  if (typeof window !== 'undefined') {
    return window.location.href
  }
  // Fallback for SSR: construct the URL from propertyId
  return `https://inki.hu/ingatlan/${propertyId}`
})

const shareDescription = computed(() => {
  return property?.description || `${property?.name} - ${fullAddress.value}. ${property?.formatted_price}`
})

// Enhanced SEO with comprehensive meta tags and structured data
if (property) {
  // Build enhanced description with key features
  const seoFeatures = []
  if (area.value) seoFeatures.push(`${area.value} m²`)
  if (rooms.value) seoFeatures.push(`${rooms.value} szoba`)
  if (bathrooms.value) seoFeatures.push(`${bathrooms.value} fürdőszoba`)
  const featuresText = seoFeatures.length > 0 ? ` • ${seoFeatures.join(' • ')}` : ''

  const enhancedDescription = property.description
    ? `${property.description.substring(0, 150)}${property.description.length > 150 ? '...' : ''}`
    : `${property.listing_type === 'sale' ? 'Eladó' : 'Kiadó'} ${property.name} ${fullAddress.value} címen. ${property.formatted_price}${featuresText}`

  // Get canonical URL
  const canonicalUrl =
    typeof window !== 'undefined'
      ? window.location.origin + window.location.pathname
      : `https://inki.hu/ingatlan/${property.id}`

  // Prepare multiple OG images (up to 4 for best social sharing)
  const ogImages = propertyImages.value.slice(0, 4).map((img) => ({
    url: img,
    width: 1200,
    height: 630,
    alt: `${property.name} - ${fullAddress.value}`,
  }))

  // Comprehensive Open Graph and Twitter meta tags
  useSeoMeta({
    // Basic meta tags
    title: `${property.listing_type === 'sale' ? 'Eladó' : 'Kiadó'} ${property.name} - ${property.formatted_price} | Inki`,
    description: enhancedDescription,
    keywords: `${property.name}, ${property.category?.name || ''}, ${property.subcategory?.name || ''}, ${property.location?.name || ''}, ${property.listing_type === 'sale' ? 'eladó ingatlan' : 'kiadó ingatlan'}, lakás, ingatlan`,

    // Open Graph meta tags
    ogTitle: `${property.listing_type === 'sale' ? 'Eladó' : 'Kiadó'} ${property.name}`,
    ogDescription: enhancedDescription,
    ogType: 'website',
    ogUrl: canonicalUrl,
    ogSiteName: 'Inki - Ingatlan Kereső',
    ogLocale: 'hu_HU',

    // OG Images - use first image or array
    ogImage: propertyImages.value?.[0] || 'https://inki.hu/og-default.jpg',
    ogImageWidth: '1200',
    ogImageHeight: '630',
    ogImageAlt: `${property.name} - ${fullAddress.value}`,
    ogImageType: 'image/jpeg',
    ogImageSecureUrl: propertyImages.value?.[0] || 'https://inki.hu/og-default.jpg',

    // Property-specific OG tags
    'og:price:amount': property.price,
    'og:price:currency': 'HUF',

    // Twitter Card tags
    twitterCard: 'summary_large_image',
    twitterSite: '@InkiHu',
    twitterCreator: '@InkiHu',
    twitterTitle: `${property.listing_type === 'sale' ? 'Eladó' : 'Kiadó'} ${property.name}`,
    twitterDescription: enhancedDescription,
    twitterImage: propertyImages.value?.[0],
    twitterImageAlt: `${property.name} - ${fullAddress.value}`,

    // Additional meta tags
    robots: 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
    googlebot: 'index, follow',
    canonical: canonicalUrl,

    // Article tags
    articlePublishedTime: property.created_at,
    articleModifiedTime: property.updated_at || property.created_at,
    articleAuthor: property.user?.name,
    articleTag: [
      property.category?.name,
      property.subcategory?.name,
      property.location?.name,
      property.listing_type === 'sale' ? 'Eladó' : 'Kiadó',
    ]
      .filter(Boolean)
      .join(', '),
  })

  // JSON-LD Structured Data for Real Estate
  const structuredData = {
    '@context': 'https://schema.org',
    '@type': property.listing_type === 'sale' ? 'RealEstateListing' : 'RentAction',
    name: property.name,
    description: property.description || enhancedDescription,
    url: canonicalUrl,
    image: propertyImages.value || [],

    // Price information
    offers: {
      '@type': 'Offer',
      price: property.price,
      priceCurrency: 'HUF',
      availability: 'https://schema.org/InStock',
      url: canonicalUrl,
      seller: {
        '@type': 'Person',
        name: property.user?.name || 'Inki Felhasználó',
        telephone: property.user?.phone,
        email: property.user?.email,
      },
    },

    // Property details
    ...(property.listing_type === 'sale'
      ? {
          '@type': 'SingleFamilyResidence',
          name: property.name,
          description: property.description || enhancedDescription,
          address: {
            '@type': 'PostalAddress',
            streetAddress: property.address || property.address_data?.street,
            addressLocality: property.location?.name,
            postalCode: property.zip || property.address_data?.zip,
            addressCountry: 'HU',
          },
          geo: coordinates.value
            ? {
                '@type': 'GeoCoordinates',
                latitude: coordinates.value[0],
                longitude: coordinates.value[1],
              }
            : undefined,

          // Property features
          numberOfRooms: rooms.value,
          numberOfBathroomsTotal: bathrooms.value,
          floorSize: area.value
            ? {
                '@type': 'QuantitativeValue',
                value: area.value,
                unitCode: 'MTK',
              }
            : undefined,

          // Listing details
          datePosted: property.created_at,
          ...(property.updated_at && { dateModified: property.updated_at }),

          // Images
          ...(propertyImages.value.length > 0 && {
            image: propertyImages.value,
            photo: propertyImages.value.map((url) => ({
              '@type': 'ImageObject',
              url: url,
              width: 1200,
              height: 630,
            })),
          }),

          // Video if available
          ...(youtubeVideoId.value && {
            video: {
              '@type': 'VideoObject',
              name: `${property.name} - Videó bemutató`,
              description: `Videó bemutató: ${property.name}`,
              thumbnailUrl: `https://img.youtube.com/vi/${youtubeVideoId.value}/maxresdefault.jpg`,
              embedUrl: `https://www.youtube.com/embed/${youtubeVideoId.value}`,
              uploadDate: property.created_at,
            },
          }),
        }
      : {}),
  }

  // Add the structured data to the page head
  useHead({
    script: [
      {
        type: 'application/ld+json',
        innerHTML: JSON.stringify(structuredData),
      },
    ],
    link: [
      {
        rel: 'canonical',
        href: canonicalUrl,
      },
    ],
    meta: [
      // Multiple OG images for better social sharing (Facebook, LinkedIn, etc.)
      ...ogImages.map((img, _index) => ({
        property: 'og:image',
        content: img.url,
      })),
      ...ogImages.map((img, _index) => ({
        property: 'og:image:width',
        content: img.width.toString(),
      })),
      ...ogImages.map((img, _index) => ({
        property: 'og:image:height',
        content: img.height.toString(),
      })),
      ...ogImages.map((img, _index) => ({
        property: 'og:image:alt',
        content: img.alt,
      })),
      // Additional structured meta tags
      {
        property: 'og:price:amount',
        content: property.price?.toString() || '',
      },
      {
        property: 'og:price:currency',
        content: 'HUF',
      },
      // Real estate specific tags
      ...(area.value
        ? [
            {
              property: 'property:area',
              content: area.value.toString(),
            },
          ]
        : []),
      ...(rooms.value
        ? [
            {
              property: 'property:rooms',
              content: rooms.value.toString(),
            },
          ]
        : []),
      ...(bathrooms.value
        ? [
            {
              property: 'property:bathrooms',
              content: bathrooms.value.toString(),
            },
          ]
        : []),
      {
        property: 'property:type',
        content: property.category?.name || 'Ingatlan',
      },
      {
        property: 'property:listing_type',
        content: property.listing_type,
      },
      // WhatsApp specific optimization
      {
        property: 'og:image:type',
        content: 'image/jpeg',
      },
      // Twitter multiple images (Twitter only shows 1st, but good to have)
      ...propertyImages.value.slice(0, 4).map((img) => ({
        name: 'twitter:image',
        content: img,
      })),
      // Mobile app meta tags
      {
        name: 'apple-mobile-web-app-capable',
        content: 'yes',
      },
      {
        name: 'apple-mobile-web-app-status-bar-style',
        content: 'black-translucent',
      },
      {
        name: 'format-detection',
        content: 'telephone=no',
      },
      // Telegram specific (uses og: tags but these help)
      {
        name: 'telegram:card',
        content: 'summary_large_image',
      },
    ],
  })
}

// Reactive data
const contactMessage = ref(
  `Üdvözlöm! Érdeklődöm a "${property?.name}" ingatlan iránt, amelynek ára ${property?.formatted_price}. Kérem, osszon meg velem további információkat!`
)
const _selectedImageIndex = ref(0)
const galleryRef = ref(null)
const showPhoneInfo = ref(false)

// Fetch similar properties (prioritize subcategory, fallback to category)
const similarPropertiesResponse = await searchProperties({
  subcategory_id: property?.subcategory_id,
  category_id: property?.subcategory_id ? undefined : property?.category_id,
  limit: 6,
})
const similarProperties = similarPropertiesResponse.data?.filter((p) => p.id !== parseInt(propertyId)) || []

// Methods
const formatDate = (date) => {
  return new Date(date).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

const _getFullAddress = () => {
  if (!property?.address_data) return ''
  const parts = []
  if (property.address_data.street) parts.push(property.address_data.street)
  if (property.location?.name) parts.push(property.location.name)
  return parts.join(', ')
}

const sendingMessage = ref(false)
const messageSuccess = ref(false)
const messageError = ref('')

// Turnstile bot protection
const { token: turnstileToken, render: renderTurnstile, reset: resetTurnstile } = useTurnstile('send-message')
const turnstileContainer = ref<HTMLElement | null>(null)

const initTurnstile = () => {
  if (turnstileContainer.value) {
    renderTurnstile(turnstileContainer.value)
  }
}

const sendMessage = async () => {
  if (!contactMessage.value.trim()) return

  // Check if user is authenticated
  const { isAuthenticated } = useAuth()
  if (!isAuthenticated.value) {
    // Redirect to login
    navigateTo('/login?redirect=' + encodeURIComponent(route.fullPath))
    return
  }

  sendingMessage.value = true
  messageError.value = ''
  messageSuccess.value = false

  try {
    const response = await $fetch('/api/messages/send', {
      method: 'POST',
      body: {
        estate_id: property.id,
        receiver_id: property.user_id,
        message: contactMessage.value,
        cf_turnstile_token: turnstileToken.value || undefined,
      },
    })

    if (response.success) {
      messageSuccess.value = true
      contactMessage.value = ''
      resetTurnstile()

      // Track message sent
      trackMessageSent(property.id, user.value?.id, property.user_id)

      // Show success message for 3 seconds
      setTimeout(() => {
        messageSuccess.value = false
      }, 3000)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    messageError.value = fetchError.data?.message || 'Nem sikerült elküldeni az üzenetet. Kérjük, próbálja újra.'
    resetTurnstile()
  } finally {
    sendingMessage.value = false
  }
}

const _addToWishlist = () => {
  alert('Hozzáadva a kedvencekhez!')
  // TODO: Implement wishlist functionality
}

const _shareProperty = async () => {
  if (navigator.share) {
    await navigator.share({
      title: property.name,
      text: `Nézd meg ezt az ingatlant: ${property.name}`,
      url: window.location.href,
    })
  } else {
    await navigator.clipboard.writeText(window.location.href)
    alert('Az ingatlan linkje a vágólapra másolva!')
  }
}

// Copy to clipboard for the share button
const copied = ref(false)
const copyToClipboard = async () => {
  try {
    await navigator.clipboard.writeText(shareUrl.value)
    copied.value = true
    setTimeout(() => {
      copied.value = false
    }, 2000)
  } catch {
    // Failed to copy to clipboard
  }
}

const _handleImageError = (_event: Event) => {
  // Image failed to load
}

const _handleImageLoad = (_event: Event) => {
  // Image loaded successfully
}

const openGalleryAtIndex = (index) => {
  if (galleryRef.value) {
    galleryRef.value.openGallery(index)

    // Track gallery interaction
    if (property?.id) {
      trackGalleryInteraction(property.id, 'thumbnail_click', index, user.value?.id)
    }
  }
}

const togglePhoneInfo = () => {
  // Only track when revealing the phone, not when hiding
  if (!showPhoneInfo.value && property?.id) {
    trackPhoneReveal(property.id, user.value?.id, property.user_id)
  }
  showPhoneInfo.value = !showPhoneInfo.value
}

const scrollToMessage = () => {
  showPhoneInfo.value = false
  // Scroll to message form
  const messageForm = document.querySelector('form[class*="space-y-4"]') || document.querySelector('.owner-info-box')
  if (messageForm) {
    messageForm.scrollIntoView({ behavior: 'smooth', block: 'center' })
  }
}

// Social share popup functions
const openSharePopup = (url: string, name: string = 'share') => {
  const width = 600
  const height = 400
  const left = (window.innerWidth - width) / 2 + window.screenX
  const top = (window.innerHeight - height) / 2 + window.screenY
  window.open(
    url,
    name,
    `width=${width},height=${height},left=${left},top=${top},toolbar=no,menubar=no,location=no,status=no`
  )
}

const shareToFacebook = () => {
  const url = encodeURIComponent(shareUrl.value)
  openSharePopup(`https://www.facebook.com/sharer/sharer.php?u=${url}`, 'facebook')
}

const shareToMessenger = () => {
  const url = encodeURIComponent(shareUrl.value)
  // Check if mobile device
  const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
  if (isMobile) {
    // Try native Messenger app on mobile
    window.location.href = `fb-messenger://share/?link=${url}`
  } else {
    // Desktop: use Messenger share URL
    openSharePopup(`https://www.messenger.com/t/?link=${url}`, 'messenger')
  }
}

const shareToWhatsApp = () => {
  const text = encodeURIComponent(`${property?.name} - ${shareDescription.value}\n${shareUrl.value}`)
  openSharePopup(`https://wa.me/?text=${text}`, 'whatsapp')
}

const shareToViber = () => {
  const text = encodeURIComponent(`${property?.name} - ${shareDescription.value} ${shareUrl.value}`)
  // Viber uses native app link - can't use popup
  window.location.href = `viber://forward?text=${text}`
}

const handleGalleryInteraction = ({ action, imageIndex }) => {
  if (property?.id) {
    trackGalleryInteraction(property.id, action, imageIndex, user.value?.id)
  }
}

const handleMapInteraction = ({ action }) => {
  if (property?.id) {
    trackMapInteraction(property.id, action, user.value?.id)
  }
}

// Owner panel state
const ownerStats = ref({
  total_views: 0,
  total_phone_reveals: 0,
  total_messages: 0,
  total_favorites: 0,
  views_last_7_days: 0,
})
const loadingOwnerStats = ref(false)

const sellerNotifications = ref({
  seller_statistics: true,
  seller_listing_alerts: true,
  seller_price_suggestions: true,
  seller_reminders: true,
})
const loadingNotifications = ref(false)
const notificationsSaved = ref(false)

const showDeleteModal = ref(false)
const deleting = ref(false)

// Fetch owner stats
const fetchOwnerStats = async () => {
  if (!isOwner.value || !property?.id) return

  loadingOwnerStats.value = true
  try {
    const config = useRuntimeConfig()
    const { token } = useAuth()
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${property.id}/analytics`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })
    if (response.success && response.analytics) {
      ownerStats.value = response.analytics
    }
  } catch {
    // Failed to fetch owner stats
  } finally {
    loadingOwnerStats.value = false
  }
}

// Fetch seller notifications
const fetchSellerNotifications = async () => {
  if (!isOwner.value) return

  loadingNotifications.value = true
  try {
    const response = await $fetch('/api/newsletter-preferences')
    if (response.success && response.data) {
      sellerNotifications.value = {
        seller_statistics: response.data.seller_statistics ?? true,
        seller_listing_alerts: response.data.seller_listing_alerts ?? true,
        seller_price_suggestions: response.data.seller_price_suggestions ?? true,
        seller_reminders: response.data.seller_reminders ?? true,
      }
    }
  } catch {
    // Failed to fetch notifications
  } finally {
    loadingNotifications.value = false
  }
}

// Update seller notifications
const updateSellerNotifications = async () => {
  try {
    const response = await $fetch('/api/newsletter-preferences', {
      method: 'PUT',
      body: sellerNotifications.value,
    })
    if (response.success) {
      notificationsSaved.value = true
      setTimeout(() => (notificationsSaved.value = false), 2000)
    }
  } catch {
    // Failed to update notifications
  }
}

// Delete property
const deleteProperty = async () => {
  if (!property?.id) return

  deleting.value = true
  try {
    const config = useRuntimeConfig()
    const { token } = useAuth()
    await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${property.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })
    navigateTo('/dashboard/properties')
  } catch {
    alert('Nem sikerült törölni a hirdetést')
  } finally {
    deleting.value = false
    showDeleteModal.value = false
  }
}

// Owner's other properties
const ownerOtherProperties = ref([])
const loadingOwnerProperties = ref(false)

const fetchOwnerOtherProperties = async () => {
  if (!isOwner.value || !user.value?.id) return

  loadingOwnerProperties.value = true
  try {
    const config = useRuntimeConfig()
    const { token } = useAuth()
    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/my`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })
    if (response.success && response.estates) {
      // Filter out the current property
      ownerOtherProperties.value = response.estates.filter((p) => p.id !== parseInt(propertyId))
    }
  } catch {
    // Failed to fetch owner properties
  } finally {
    loadingOwnerProperties.value = false
  }
}

// Fetch owner data on mount
onMounted(() => {
  if (property?.id) {
    trackPropertyView(property.id, user.value?.id)

    // Fetch owner-specific data
    if (isOwner.value) {
      fetchOwnerStats()
      fetchSellerNotifications()
      fetchOwnerOtherProperties()
    }
  }
})
</script>

<template>
  <!-- Show skeleton while property is null -->
  <PropertyDetailSkeleton v-if="!property" />

  <!-- Show content when property is loaded -->
  <div v-else :class="['w-full', isOwner ? 'pb-20 xl:pb-0' : '']">
    <!-- Breadcrumb -->
    <Breadcrumb
      :items="[
        { label: 'Kezdőlap', to: '/', icon: HomeIcon },
        {
          label: property.listing_type === 'sale' ? 'Eladó ingatlanok' : 'Kiadó ingatlanok',
          to: `/ingatlanok/${property.listing_type === 'sale' ? 'elado' : 'kiado'}`,
        },
        {
          label: property.category?.name || 'Kategória',
          to: `/ingatlanok/${property.listing_type === 'sale' ? 'elado' : 'kiado'}+${property.category?.slug || ''}`,
        },
        { label: property.name },
      ]"
    />

    <!-- Main Layout with Optional Owner Panel -->
    <div class="flex gap-6">
      <!-- Floating Owner Panel (only visible for owners on desktop) -->
      <div v-if="isOwner" class="hidden xl:block w-72 flex-shrink-0">
        <div class="sticky top-4 space-y-4">
          <!-- Owner Badge -->
          <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-4 shadow-lg">
            <div class="flex items-center gap-3 text-white mb-4">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                />
              </svg>
              <span class="font-semibold">Ez a te hirdetésed</span>
            </div>
            <div class="space-y-2">
              <NuxtLink
                v-if="property.status !== 'pending_review'"
                :to="`/dashboard/properties/${propertyId}/edit`"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white text-blue-600 rounded-xl font-semibold hover:bg-blue-50 transition-all shadow-md"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
                Szerkesztés
              </NuxtLink>
              <NuxtLink
                to="/property/sell"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white/20 text-white rounded-xl font-semibold hover:bg-white/30 transition-all"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Új hirdetés
              </NuxtLink>
              <button
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-500 text-white rounded-xl font-semibold hover:bg-red-600 transition-all shadow-md"
                @click="showDeleteModal = true"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
                Törlés
              </button>
            </div>
          </div>

          <!-- Statistics -->
          <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                />
              </svg>
              Statisztikák
            </h3>
            <div v-if="loadingOwnerStats" class="flex justify-center py-2">
              <svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
            </div>
            <div v-else class="grid grid-cols-2 gap-3 text-center">
              <div class="bg-blue-50 rounded-xl p-3">
                <div class="text-xl font-bold text-blue-600">{{ ownerStats.total_views || 0 }}</div>
                <div class="text-xs text-gray-500">Megtekintés</div>
              </div>
              <div class="bg-green-50 rounded-xl p-3">
                <div class="text-xl font-bold text-green-600">{{ ownerStats.total_phone_reveals || 0 }}</div>
                <div class="text-xs text-gray-500">Telefon</div>
              </div>
              <div class="bg-purple-50 rounded-xl p-3">
                <div class="text-xl font-bold text-purple-600">{{ ownerStats.total_messages || 0 }}</div>
                <div class="text-xs text-gray-500">Üzenet</div>
              </div>
              <div class="bg-pink-50 rounded-xl p-3">
                <div class="text-xl font-bold text-pink-600">{{ ownerStats.total_favorites || 0 }}</div>
                <div class="text-xs text-gray-500">Kedvenc</div>
              </div>
            </div>
          </div>

          <!-- Share Section -->
          <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"
                />
              </svg>
              Megosztás
            </h3>
            <div class="flex flex-wrap items-center gap-2">
              <button
                class="inline-flex items-center justify-center w-9 h-9 min-w-9 rounded-full bg-[#1877F2] hover:bg-[#0d65d9] text-white shadow-sm transition-all hover:scale-110"
                title="Megosztás Facebookon"
                @click="shareToFacebook"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                  />
                </svg>
              </button>
              <button
                class="inline-flex items-center justify-center w-9 h-9 min-w-9 rounded-full bg-[#0084FF] hover:bg-[#0073E6] text-white shadow-sm transition-all hover:scale-110"
                title="Küldés Messengeren"
                @click="shareToMessenger"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M12 0C5.373 0 0 4.974 0 11.111c0 3.498 1.744 6.614 4.469 8.654V24l4.088-2.242c1.092.301 2.246.464 3.443.464 6.627 0 12-4.974 12-11.111S18.627 0 12 0zm1.191 14.963l-3.055-3.26-5.963 3.26L10.732 8l3.131 3.259L19.752 8l-6.561 6.963z"
                  />
                </svg>
              </button>
              <button
                class="inline-flex items-center justify-center w-9 h-9 min-w-9 rounded-full bg-[#25D366] hover:bg-[#1da851] text-white shadow-sm transition-all hover:scale-110"
                title="Küldés WhatsAppon"
                @click="shareToWhatsApp"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
                  />
                </svg>
              </button>
              <button
                class="inline-flex items-center justify-center w-9 h-9 min-w-9 rounded-full bg-[#7360F2] hover:bg-[#5F4DD9] text-white shadow-sm transition-all hover:scale-110"
                title="Küldés Viberen"
                @click="shareToViber"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M11.4 0C9.473.028 5.333.344 3.02 2.467 1.302 4.187.627 6.74.536 9.896c-.09 3.156-.198 9.074 5.564 10.68h.006l-.006 2.457s-.038.996.616 1.198c.798.248 1.266-.51 2.028-1.327.416-.449.996-1.107 1.43-1.613 3.943.331 6.97-.425 7.317-.537.8-.26 5.323-.84 6.06-6.851.763-6.203-.37-10.127-2.416-11.89l-.004-.004C19.528.896 15.467.026 11.4 0zm.317 1.768c3.534.017 6.968.656 8.404 1.98 1.684 1.449 2.596 4.866 1.942 10.14-.618 5.03-4.264 5.392-4.91 5.598-.286.09-2.876.736-6.146.537 0 0-2.44 2.937-3.2 3.706-.119.124-.26.166-.354.144-.131-.032-.166-.19-.166-.414l.017-4.026c-4.856-1.373-4.576-6.32-4.5-8.935.076-2.616.602-4.773 2.045-6.192 1.93-1.775 5.554-2.528 6.868-2.538zm.004 2.384c-.106 0-.212.07-.209.21.008.28.016.556.034.829.005.105.125.18.227.165.282-.04.5-.064.804-.064.09 0 .19.007.285.009.112.003.198-.09.19-.2a19.077 19.077 0 00-.058-.759c-.01-.1-.09-.185-.196-.185a6.19 6.19 0 00-.768-.012c-.11.003-.218.007-.31.007zm.105 2.203c-.106.003-.193.09-.193.197l.01 7.439c0 .12.098.21.215.197a7.26 7.26 0 00.906-.15c.098-.023.167-.115.16-.216-.03-.464-.05-.939-.047-1.391.003-.28.014-.557.025-.834l.032-.828c.006-.157.016-.314.025-.472.016-.245.055-.49.09-.732a2.5 2.5 0 01.077-.361c.053-.184.143-.373.267-.515.17-.193.356-.27.556-.27.143 0 .337.07.448.164.178.153.274.36.326.614.055.27.078.544.087.82.018.45.014.901.017 1.353.005.576-.004 1.15.019 1.726.004.12.105.212.224.197a7.082 7.082 0 00.827-.14.197.197 0 00.164-.21c-.035-.698-.038-1.395-.048-2.093-.007-.481-.009-.962-.055-1.44a3.907 3.907 0 00-.195-.895 1.449 1.449 0 00-.472-.64 1.607 1.607 0 00-.934-.322c-.01 0-.02 0-.03.001a1.747 1.747 0 00-1.095.455 2.3 2.3 0 00-.364.424l-.009-.476c-.002-.11-.091-.201-.203-.198a9.21 9.21 0 00-.816.02zm5.057.019a.175.175 0 00-.134.052.175.175 0 00-.05.135l.123 6.52c-.22.16-.446.276-.67.35-.21.068-.432.116-.65.15-.11.016-.188.114-.17.224.063.42.118.846.177 1.268.014.106.11.18.213.167.366-.045.733-.127 1.088-.27.352-.14.692-.346.988-.631.068-.065.104-.159.1-.252l-.012-7.484a.205.205 0 00-.209-.23 7.869 7.869 0 00-.794.001zm-7.777.075c-.108 0-.21.07-.207.176.017.477.04.951.068 1.428.01.158.024.315.041.472.02.184.047.365.066.547.043.38.115.766.252 1.123.15.389.383.74.694.997.358.294.777.428 1.217.428.134 0 .27-.012.406-.036l.056-.01.059-.007c.097-.011.202-.055.232-.167.054-.198.05-.425.034-.627a.17.17 0 00-.18-.156c-.109.007-.217.025-.327.025a.945.945 0 01-.568-.168.902.902 0 01-.272-.355 2.158 2.158 0 01-.154-.542 9.528 9.528 0 01-.082-.665c-.017-.185-.03-.37-.038-.556l.848-.06c.114-.01.2-.1.197-.214a9.62 9.62 0 00-.048-.777c-.011-.106-.113-.188-.22-.176l-.857.066a18.82 18.82 0 00-.034-.636c-.008-.1-.09-.18-.193-.18l-.806-.017c-.037 0-.09.003-.133.006zm8.55 1.034c-.113 0-.207.083-.22.194a4.39 4.39 0 00-.023.487c0 .248.008.496.009.743.002.45-.012.897.008 1.346.028.6.162 1.26.7 1.662.3.225.658.314 1.03.314.085 0 .171-.005.257-.014.34-.039.678-.155.972-.386.05-.04.081-.1.081-.165l-.01-.813c0-.11-.114-.19-.22-.154-.236.082-.51.168-.82.15a.527.527 0 01-.394-.175.79.79 0 01-.155-.352 2.488 2.488 0 01-.05-.551c-.006-.25-.006-.5 0-.751.006-.356.034-.713.064-1.068a.216.216 0 00-.212-.234c-.078 0-.58-.012-1.016-.016z"
                  />
                </svg>
              </button>
              <button
                class="inline-flex items-center justify-center w-9 h-9 min-w-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 transition-all hover:scale-110"
                title="Link másolása"
                @click="copyToClipboard"
              >
                <svg v-if="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"
                  />
                </svg>
                <svg v-else class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Email Notifications -->
          <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl border border-amber-200 p-5">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                />
              </svg>
              Értesítések
              <span v-if="notificationsSaved" class="ml-auto text-xs text-green-600 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Mentve
              </span>
            </h3>
            <div class="space-y-2">
              <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input
                  v-model="sellerNotifications.seller_statistics"
                  type="checkbox"
                  class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                  @change="updateSellerNotifications"
                />
                <span class="text-gray-700">Statisztikák</span>
              </label>
              <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input
                  v-model="sellerNotifications.seller_listing_alerts"
                  type="checkbox"
                  class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                  @change="updateSellerNotifications"
                />
                <span class="text-gray-700">Figyelő</span>
              </label>
              <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input
                  v-model="sellerNotifications.seller_price_suggestions"
                  type="checkbox"
                  class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                  @change="updateSellerNotifications"
                />
                <span class="text-gray-700">Árfigyelő</span>
              </label>
              <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input
                  v-model="sellerNotifications.seller_reminders"
                  type="checkbox"
                  class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                  @change="updateSellerNotifications"
                />
                <span class="text-gray-700">Emlékeztetők</span>
              </label>
            </div>
          </div>

          <!-- Dashboard Link -->
          <NuxtLink
            to="/dashboard/properties"
            class="block w-full text-center px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-colors"
          >
            Összes hirdetésem
          </NuxtLink>
        </div>
      </div>

      <!-- Mobile Owner Bar (visible on mobile/tablet) -->
      <div
        v-if="isOwner"
        class="xl:hidden fixed bottom-0 left-0 right-0 bg-gradient-to-r from-blue-600 to-indigo-600 p-3 shadow-lg z-40 safe-area-inset-bottom"
      >
        <div class="flex items-center justify-center gap-3 flex-wrap">
          <NuxtLink
            v-if="property.status !== 'pending_review'"
            :to="`/dashboard/properties/${propertyId}/edit`"
            class="inline-flex items-center gap-2 px-4 py-2 bg-white text-blue-600 rounded-xl font-semibold text-sm"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
              />
            </svg>
            Szerkesztés
          </NuxtLink>
          <NuxtLink
            to="/dashboard/properties"
            class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 text-white rounded-xl font-semibold text-sm"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 10h16M4 14h16M4 18h16"
              />
            </svg>
            Hirdetéseim
          </NuxtLink>
          <!-- Share buttons -->
          <button
            class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#1877F2] hover:bg-[#0d65d9] text-white shadow-sm transition-all"
            title="Megosztás Facebookon"
            @click="shareToFacebook"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <path
                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
              />
            </svg>
          </button>
          <button
            class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#25D366] hover:bg-[#1da851] text-white shadow-sm transition-all"
            title="Küldés WhatsAppon"
            @click="shareToWhatsApp"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
              />
            </svg>
          </button>
          <button
            class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/20 hover:bg-white/30 text-white shadow-sm transition-all"
            :title="copied ? 'Másolva!' : 'Link másolása'"
            @click="copyToClipboard"
          >
            <svg v-if="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"
              />
            </svg>
            <svg v-else class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </button>
          <button
            class="inline-flex items-center gap-2 px-4 py-2 bg-red-500 text-white rounded-xl font-semibold text-sm"
            @click="showDeleteModal = true"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
              />
            </svg>
            Törlés
          </button>
        </div>
      </div>

      <!-- Main Content Area -->
      <div class="flex-1 min-w-0">
        <div class="grid grid-cols-12 gap-6">
          <div class="col-span-12 lg:col-span-5">
            <div>
              <!-- Property Details -->
              <div class="">
                <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
                  <!-- Main Content -->
                  <div class="lg:col-span-1 space-y-8">
                    <!-- Property Header -->
                    <div>
                      <div class="flex items-start flex-col justify-between mb-4">
                        <div class="flex items-start justify-between w-full mb-2">
                          <h1 class="text-3xl font-bold text-gray-900 flex-1">{{ property.name }}</h1>

                          <!-- Favorite Button (only for non-owners) -->
                          <button
                            v-if="!isOwner && isEnabled('favorites')"
                            class="flex-shrink-0 ml-4 w-12 h-12 rounded-full bg-white border-2 border-gray-200 hover:border-pink-300 hover:bg-pink-50 flex items-center justify-center transition-all hover:scale-110 shadow-md"
                            :title="isFavorite ? 'Eltávolítás a kedvencekből' : 'Hozzáadás a kedvencekhez'"
                            @click="toggleFavorite"
                          >
                            <HeartIcon
                              :class="[
                                'w-6 h-6 transition-colors',
                                isFavorite ? 'text-pink-500 fill-current' : 'text-gray-400',
                              ]"
                            />
                          </button>
                        </div>

                        <div class="text-left">
                          <p class="text-3xl font-bold text-primary">{{ property.formatted_price }}</p>
                          <p v-if="pricePerSqm" class="text-gray-600">{{ pricePerSqm }} / m²</p>
                        </div>
                      </div>

                      <p class="text-gray-600 flex items-center mb-8 pt-3">
                        <MapPinIcon class="w-5 h-5 mr-1" />
                        {{ fullAddress }}
                      </p>

                      <!-- Pending Review Banner (for owner only) -->
                      <div
                        v-if="isOwner && property.status === 'pending_review'"
                        class="mb-6 bg-yellow-50 border-2 border-yellow-200 rounded-2xl p-6"
                      >
                        <div class="flex items-start gap-4">
                          <div
                            class="flex-shrink-0 w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center"
                          >
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                              />
                            </svg>
                          </div>
                          <div class="flex-1">
                            <h3 class="text-lg font-bold text-yellow-900 mb-2">Hirdetés felülvizsgálat alatt</h3>
                            <p class="text-sm text-yellow-800 mb-3">
                              Ez a hirdetés jelenleg adminisztrátori ellenőrzésre vár. Amint jóváhagyásra kerül,
                              értesítünk e-mailben.
                            </p>
                            <div class="flex items-center gap-2 text-xs text-yellow-700">
                              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                              </svg>
                              <span>Ez az előnézet csak neked látható. Mások még nem láthatják a hirdetést.</span>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Gallery on Mobile/Tablet (below property name) -->
                      <div v-if="isEnabled('image_gallery')" class="block xl:hidden mb-8">
                        <PropertyGallery
                          ref="galleryRefMobile"
                          :images="propertyImages"
                          :title="property.name"
                          :property-id="property.id"
                          @gallery-interaction="handleGalleryInteraction"
                        />

                        <!-- YouTube Video on Mobile/Tablet -->
                        <div
                          v-if="youtubeVideoId"
                          class="mt-6 bg-white rounded-3xl overflow-hidden shadow-lg border-2 border-gray-100"
                        >
                          <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                              <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                  d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"
                                />
                              </svg>
                              Videó bemutató
                            </h3>
                            <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden">
                              <iframe
                                :src="`https://www.youtube.com/embed/${youtubeVideoId}`"
                                frameborder="0"
                                allow="
                                  accelerometer;
                                  autoplay;
                                  clipboard-write;
                                  encrypted-media;
                                  gyroscope;
                                  picture-in-picture;
                                  web-share;
                                "
                                allowfullscreen
                                class="w-full h-full"
                              />
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Property Stats -->
                      <div class="grid gap-1 lg:gap-3 p-4 lg:p-6 bg-primary rounded-3xl" :class="statsGridCols">
                        <div v-if="area" class="text-center">
                          <ArrowsPointingOutIcon class="w-6 h-6 mx-auto mb-2 text-white" />
                          <p class="text-lg md:text-2xl font-bold text-white">{{ area }}</p>
                          <p class="text-sm text-white/70">m²</p>
                        </div>
                        <div v-if="rooms" class="text-center">
                          <HomeIcon class="w-6 h-6 mx-auto mb-2 text-white" />
                          <p class="text-lg md:text-2xl font-bold text-white">{{ rooms }}</p>
                          <p class="text-sm text-white/70">Szoba</p>
                        </div>
                        <div v-if="bathrooms" class="text-center">
                          <Square3Stack3DIcon class="w-6 h-6 mx-auto mb-2 text-white" />
                          <p class="text-lg md:text-2xl font-bold text-white">{{ bathrooms }}</p>
                          <p class="text-sm text-white/70">Fürdőszoba</p>
                        </div>
                        <div v-if="property.category" class="text-center">
                          <TagIcon class="w-6 h-6 mx-auto mb-2 text-white" />
                          <p class="text-lg md:text-2xl font-bold text-white capitalize">
                            {{ property.category.name }}
                          </p>
                          <p class="text-sm text-white/70">Kategória</p>
                        </div>
                        <div v-if="property.subcategory" class="text-center">
                          <TagIcon class="w-6 h-6 mx-auto mb-2 text-white" />
                          <p class="text-lg md:text-2xl font-bold text-white capitalize">
                            {{ property.subcategory.name }}
                          </p>
                          <p class="text-sm text-white/70">Alkategória</p>
                        </div>
                      </div>
                    </div>

                    <!-- Description -->
                    <div v-if="property.description">
                      <h2 class="text-2xl font-bold mb-4">Leírás</h2>
                      <div class="prose max-w-none">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                          {{ property.description }}
                        </p>
                      </div>
                    </div>

                    <!-- Custom Attributes -->
                    <div v-if="hasCustomAttributes">
                      <h2 class="text-2xl font-bold mb-4">Ingatlan részletei</h2>

                      <!-- Use new ordered attributes if subcategory attributes are loaded -->
                      <div
                        v-if="subcategoryAttributes && subcategoryAttributes.length > 0"
                        class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm"
                      >
                        <div
                          v-for="item in orderedAttributesWithConditionals"
                          :key="item.attribute.id"
                          class="p-4 bg-gray-50 rounded-lg border border-gray-200"
                        >
                          <!-- Parent attribute -->
                          <div class="flex justify-between mb-0">
                            <span class="font-medium text-gray-700">{{ item.attribute.name }}</span>
                            <span
                              class="text-gray-900"
                              :class="{
                                'text-green-600 font-bold text-lg': formatAttributeValue(item.value) === '✓',
                                'text-red-500': formatAttributeValue(item.value) === '✗',
                              }"
                              >{{ formatAttributeValue(item.value) }}</span
                            >
                          </div>

                          <!-- Conditional fields (nested inside parent) -->
                          <div
                            v-if="item.conditionals.length > 0"
                            class="mt-3 space-y-2 pl-4 border-l-2 border-blue-300"
                          >
                            <div
                              v-for="conditional in item.conditionals"
                              :key="conditional.attribute.id"
                              class="flex justify-between text-sm"
                            >
                              <span class="font-medium text-gray-600">{{ conditional.attribute.name }}</span>
                              <span
                                class="text-gray-800"
                                :class="{
                                  'text-green-600 font-bold text-base': formatAttributeValue(conditional.value) === '✓',
                                  'text-red-500': formatAttributeValue(conditional.value) === '✗',
                                }"
                                >{{ formatAttributeValue(conditional.value) }}</span
                              >
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Fallback to old display for backward compatibility -->
                      <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div
                          v-for="(value, key) in filteredAttributes"
                          :key="key"
                          class="flex justify-between p-4 bg-gray-50 rounded-lg border border-gray-200"
                        >
                          <span class="font-medium text-gray-700">{{ formatAttributeName(key) }}</span>
                          <span
                            class="text-gray-900"
                            :class="{
                              'text-green-600 font-bold text-lg': formatAttributeValue(value) === '✓',
                              'text-red-500': formatAttributeValue(value) === '✗',
                            }"
                            >{{ formatAttributeValue(value) }}</span
                          >
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Sidebar -->
                  <div class="lg:col-span-1">
                    <div class="space-y-6">
                      <!-- ==================== VISITOR VIEW ==================== -->
                      <template v-if="!isOwner">
                        <!-- Seller Info Card -->
                        <div v-if="property.user" class="bg-white rounded-3xl border-2 border-gray-100 p-6">
                          <h3 class="text-xl font-bold mb-6">Eladó adatai</h3>

                          <!-- Seller Profile -->
                          <NuxtLink
                            :to="`/seller/${property.user.id}`"
                            class="flex items-center mb-6 pb-6 border-b border-gray-100 group cursor-pointer"
                          >
                            <div
                              class="w-16 h-16 rounded-full overflow-hidden bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mr-4 shadow-lg group-hover:scale-105 transition-transform"
                            >
                              <img
                                v-if="property.user.profile_picture?.url"
                                :src="property.user.profile_picture.url"
                                :alt="property.user.name"
                                class="w-full h-full object-cover"
                              />
                              <span v-else class="text-2xl font-bold text-white">{{
                                property.user.name?.charAt(0).toUpperCase() || 'U'
                              }}</span>
                            </div>
                            <div class="flex-1">
                              <h4 class="font-bold text-lg text-gray-900 group-hover:text-primary transition-colors">
                                {{ property.user.name }}
                              </h4>
                              <p class="text-sm text-gray-500">Magánszemély</p>
                              <div class="flex items-center mt-2 gap-2">
                                <div class="flex items-center">
                                  <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                    <path
                                      d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"
                                    />
                                  </svg>
                                  <span class="text-sm text-gray-600 ml-1">Aktív tag</span>
                                </div>
                                <div class="flex items-center gap-2 ml-auto" @click.stop.prevent>
                                  <button
                                    v-if="property.user.phone"
                                    class="w-9 h-9 rounded-full bg-green-100 hover:bg-green-200 flex items-center justify-center transition-colors"
                                    title="Telefonszám"
                                    @click.stop.prevent="togglePhoneInfo"
                                  >
                                    <svg
                                      class="w-5 h-5 text-green-600"
                                      fill="none"
                                      stroke="currentColor"
                                      viewBox="0 0 24 24"
                                    >
                                      <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                      />
                                    </svg>
                                  </button>
                                  <button
                                    class="w-9 h-9 rounded-full bg-blue-100 hover:bg-blue-200 flex items-center justify-center transition-colors"
                                    title="Üzenet küldése"
                                    @click.stop.prevent="scrollToMessage"
                                  >
                                    <svg
                                      class="w-5 h-5 text-blue-600"
                                      fill="none"
                                      stroke="currentColor"
                                      viewBox="0 0 24 24"
                                    >
                                      <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                                      />
                                    </svg>
                                  </button>
                                </div>
                              </div>
                            </div>
                          </NuxtLink>

                          <!-- Contact Information (collapsible) -->
                          <transition
                            enter-active-class="transition-all duration-300 ease-out"
                            enter-from-class="opacity-0 max-h-0"
                            enter-to-class="opacity-100 max-h-96"
                            leave-active-class="transition-all duration-300 ease-in"
                            leave-from-class="opacity-100 max-h-96"
                            leave-to-class="opacity-0 max-h-0"
                          >
                            <div v-if="property.user.phone && showPhoneInfo" class="mb-6 overflow-hidden">
                              <div
                                class="flex items-center p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200 shadow-sm"
                              >
                                <div
                                  class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center mr-4 shadow-md"
                                >
                                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                    />
                                  </svg>
                                </div>
                                <div class="flex-1">
                                  <p class="text-xs text-gray-600 mb-1 font-medium">Telefonszám</p>
                                  <p class="text-lg font-bold text-gray-900">{{ property.user.phone }}</p>
                                </div>
                                <a
                                  :href="`tel:${property.user.phone}`"
                                  class="px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all hover:scale-105 shadow-md font-bold text-sm flex items-center gap-2"
                                  @click.stop
                                >
                                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                    />
                                  </svg>
                                  Hívás
                                </a>
                              </div>
                            </div>
                          </transition>

                          <!-- Message Form -->
                          <form v-if="isEnabled('contact_form')" class="space-y-4" @submit.prevent="sendMessage">
                            <div
                              v-if="messageSuccess"
                              class="bg-green-50 border-2 border-green-200 rounded-xl p-4 flex items-center gap-3"
                            >
                              <svg
                                class="w-6 h-6 text-green-600 flex-shrink-0"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                              >
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                              </svg>
                              <div>
                                <p class="font-medium text-green-900">Üzenet elküldve!</p>
                                <p class="text-sm text-green-700">A tulajdonos hamarosan válaszolni fog.</p>
                              </div>
                            </div>
                            <div
                              v-if="messageError"
                              class="bg-red-50 border-2 border-red-200 rounded-xl p-4 flex items-center gap-3"
                            >
                              <svg
                                class="w-6 h-6 text-red-600 flex-shrink-0"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                              >
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                              </svg>
                              <p class="text-sm text-red-700">{{ messageError }}</p>
                            </div>
                            <div>
                              <label class="block text-sm font-medium text-gray-700 mb-2">Üzenet küldése</label>
                              <textarea
                                v-model="contactMessage"
                                rows="4"
                                :disabled="sendingMessage"
                                class="w-full border-2 border-gray-200 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors disabled:bg-gray-100 disabled:cursor-not-allowed"
                                placeholder="Érdeklődöm az ingatlan iránt..."
                              />
                            </div>
                            <div ref="turnstileContainer" class="mb-3" @vue:mounted="initTurnstile" />
                            <button
                              type="submit"
                              :disabled="sendingMessage || !contactMessage.trim()"
                              class="w-full bg-gray-900 text-white py-3 rounded-xl hover:bg-gray-800 transition-colors font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                            >
                              <svg
                                v-if="sendingMessage"
                                class="animate-spin h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                              >
                                <circle
                                  class="opacity-25"
                                  cx="12"
                                  cy="12"
                                  r="10"
                                  stroke="currentColor"
                                  stroke-width="4"
                                />
                                <path
                                  class="opacity-75"
                                  fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                              </svg>
                              <span>{{ sendingMessage ? 'Küldés...' : 'Üzenet küldése' }}</span>
                            </button>
                          </form>

                          <div class="mt-6 pt-6 border-t border-gray-100">
                            <div class="flex items-center text-sm text-gray-500">
                              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                />
                              </svg>
                              Az adatait bizalmasan kezeljük
                            </div>
                          </div>
                        </div>

                        <!-- Property Status -->
                        <div class="bg-white rounded-lg shadow-lg p-6">
                          <h3 class="text-lg font-semibold mb-3">Ingatlan státusza</h3>
                          <div class="space-y-3">
                            <div v-if="property.listing_type" class="flex justify-between">
                              <span class="text-gray-600">Típus</span>
                              <span class="font-medium capitalize text-blue-600">{{
                                property.listing_type === 'sale' ? 'Eladó' : 'Kiadó'
                              }}</span>
                            </div>
                            <div v-if="property.status" class="flex justify-between">
                              <span class="text-gray-600">Státusz</span>
                              <span class="font-medium capitalize text-green-600">{{ property.status }}</span>
                            </div>
                            <div v-if="property.created_at" class="flex justify-between">
                              <span class="text-gray-600">Feladva</span>
                              <span class="font-medium">{{ formatDate(property.created_at) }}</span>
                            </div>
                            <div class="flex justify-between">
                              <span class="text-gray-600">Hirdetés azonosító</span>
                              <span class="font-medium">#{{ String(property.id).padStart(6, '0') }}</span>
                            </div>
                          </div>
                        </div>

                        <!-- Quick Actions (Share) -->
                        <div class="bg-white rounded-3xl border-2 border-gray-100 p-6">
                          <h3 class="text-xl font-bold mb-4">Megosztás</h3>
                          <div class="flex flex-row flex-wrap items-center gap-2">
                            <SocialShare
                              v-if="isEnabled('facebook_share')"
                              network="facebook"
                              :url="shareUrl"
                              :title="property.name"
                              :label="false"
                              :icon="true"
                              styled
                              class="!bg-[#1877F2] hover:!bg-[#0d65d9] !w-10 !h-10 !min-w-10 !rounded-full !shadow-md !transition-all hover:!scale-110 !justify-center !p-0"
                            />
                            <SocialShare
                              network="messenger"
                              :url="shareUrl"
                              :title="property.name"
                              :label="false"
                              :icon="true"
                              styled
                              class="!bg-[#0084FF] hover:!bg-[#0073E6] !w-10 !h-10 !min-w-10 !rounded-full !shadow-md !transition-all hover:!scale-110 !justify-center !p-0"
                            />
                            <a
                              href="https://www.instagram.com/"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="inline-flex items-center justify-center w-10 h-10 min-w-10 rounded-full bg-gradient-to-br from-purple-600 via-pink-600 to-orange-500 hover:from-purple-700 hover:via-pink-700 hover:to-orange-600 text-white shadow-md transition-all hover:scale-110"
                            >
                              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                  d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                />
                              </svg>
                            </a>
                            <SocialShare
                              network="linkedin"
                              :url="shareUrl"
                              :title="property.name"
                              :label="false"
                              :icon="true"
                              styled
                              class="!bg-[#0077B5] hover:!bg-[#006399] !w-10 !h-10 !min-w-10 !rounded-full !shadow-md !transition-all hover:!scale-110 !justify-center !p-0"
                            />
                            <SocialShare
                              network="whatsapp"
                              :url="shareUrl"
                              :title="`${property.name} - ${shareDescription}`"
                              :label="false"
                              :icon="true"
                              styled
                              class="!bg-[#25D366] hover:!bg-[#1da851] !w-10 !h-10 !min-w-10 !rounded-full !shadow-md !transition-all hover:!scale-110 !justify-center !p-0"
                            />
                            <SocialShare
                              network="viber"
                              :url="shareUrl"
                              :title="`${property.name} - ${shareDescription}`"
                              :label="false"
                              :icon="true"
                              styled
                              class="!bg-[#7360F2] hover:!bg-[#5F4DD9] !w-10 !h-10 !min-w-10 !rounded-full !shadow-md !transition-all hover:!scale-110 !justify-center !p-0"
                            />
                            <SocialShare
                              network="email"
                              :url="shareUrl"
                              :title="property.name"
                              :label="false"
                              :icon="true"
                              styled
                              class="!bg-gray-600 hover:!bg-gray-700 !w-10 !h-10 !min-w-10 !rounded-full !shadow-md !transition-all hover:!scale-110 !justify-center !p-0"
                            />
                            <button
                              class="inline-flex items-center justify-center w-10 h-10 min-w-10 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 transition-all hover:scale-110 shadow-md relative"
                              :title="copied ? 'Másolva!' : 'Link másolása'"
                              @click="copyToClipboard"
                            >
                              <svg v-if="!copied" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"
                                />
                              </svg>
                              <svg
                                v-else
                                class="w-5 h-5 text-green-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                              >
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7"
                                />
                              </svg>
                            </button>
                          </div>
                        </div>
                      </template>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Delete Confirmation Modal -->
          <Teleport to="body">
            <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center">
              <div class="fixed inset-0 bg-black/50" @click="showDeleteModal = false" />
              <div class="relative bg-white rounded-3xl p-8 max-w-md w-full mx-4 shadow-2xl">
                <div class="text-center">
                  <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                      />
                    </svg>
                  </div>
                  <h3 class="text-xl font-bold text-gray-900 mb-2">Hirdetés törlése</h3>
                  <p class="text-gray-600 mb-6">
                    Biztosan törölni szeretnéd ezt a hirdetést? Ez a művelet nem vonható vissza.
                  </p>
                  <div class="flex gap-3">
                    <button
                      class="flex-1 px-4 py-3 border-2 border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-medium"
                      @click="showDeleteModal = false"
                    >
                      Mégse
                    </button>
                    <button
                      :disabled="deleting"
                      class="flex-1 px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors font-bold flex items-center justify-center gap-2 disabled:opacity-50"
                      @click="deleteProperty"
                    >
                      <svg v-if="deleting" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path
                          class="opacity-75"
                          fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        />
                      </svg>
                      {{ deleting ? 'Törlés...' : 'Törlés' }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </Teleport>

          <div class="col-span-12 lg:col-span-7">
            <!-- Hero Section with Image Gallery -->
            <div class="relative">
              <!-- Image Gallery View (Desktop only) -->
              <div v-if="isEnabled('image_gallery')" class="hidden xl:block">
                <PropertyGallery
                  ref="galleryRef"
                  :images="propertyImages"
                  :title="property.name"
                  :property-id="property.id"
                  class=""
                  @gallery-interaction="handleGalleryInteraction"
                />

                <!-- Floor Plan Viewer - for drawn floor plans -->
                <FloorPlanViewer
                  v-if="property.floor_plan_data?.mode === 'draw'"
                  :floor-plan-data="property.floor_plan_data"
                  :title="property.name"
                />

                <!-- Floor Plan Image - for uploaded floor plan images -->
                <div v-else-if="property.floor_plan_data?.url" class="mt-6">
                  <InkiBox class="overflow-hidden">
                    <div class="p-6">
                      <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                          />
                        </svg>
                        Alaprajz
                      </h3>
                      <div class="bg-gray-50 rounded-2xl overflow-hidden">
                        <img
                          :src="property.floor_plan_data.url"
                          :alt="`${property.name} alaprajz`"
                          class="w-full h-auto"
                        />
                      </div>
                    </div>
                  </InkiBox>
                </div>

                <!-- YouTube Video (after photos and floor plan) -->
                <div
                  v-if="youtubeVideoId"
                  class="mt-6 bg-white rounded-3xl overflow-hidden shadow-lg border-2 border-gray-100"
                >
                  <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                      <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                        <path
                          d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"
                        />
                      </svg>
                      Videó bemutató
                    </h3>
                    <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden">
                      <iframe
                        :src="`https://www.youtube.com/embed/${youtubeVideoId}`"
                        frameborder="0"
                        allow="
                          accelerometer;
                          autoplay;
                          clipboard-write;
                          encrypted-media;
                          gyroscope;
                          picture-in-picture;
                          web-share;
                        "
                        allowfullscreen
                        class="w-full h-full"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Thumbnail Grid -->
            <div v-if="propertyImages.length > 1" class="mt-4">
              <div class="grid grid-cols-4 gap-4">
                <div
                  v-for="(image, index) in propertyImages.slice(1)"
                  :key="index"
                  :class="[
                    'relative bg-gray-200 rounded-3xl overflow-hidden cursor-pointer transition-all hover:scale-[1.02] hover:shadow-lg',
                    index === 0 ? 'col-span-2 row-span-2 aspect-square' : 'aspect-square',
                  ]"
                  @click="openGalleryAtIndex(index + 1)"
                >
                  <img
                    :src="image"
                    :alt="`${property.name} - Kép ${index + 2}`"
                    class="w-full h-full object-cover"
                    loading="lazy"
                  />

                  <!-- Watermark -->
                  <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-25 rotate-[-15deg]">
                      <LogoNewWide :class="index === 0 ? 'h-10 w-auto' : 'h-6 w-auto'" />
                    </div>
                  </div>

                  <!-- Show remaining images count on last visible thumbnail -->
                  <div
                    v-if="index === 7 && propertyImages.length > 9"
                    class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center"
                  >
                    <span class="text-white text-2xl font-bold"> +{{ propertyImages.length - 9 }} </span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Property Map (shown when location or address available) -->
            <div
              v-if="isEnabled('map_on_detail_page') && (property?.location?.name || property?.address_data?.street)"
              class="mt-6 bg-white rounded-3xl border-2 border-gray-100 overflow-hidden"
            >
              <div class="p-6">
                <h3 class="text-xl font-bold mb-4">Elhelyezkedés</h3>
              </div>
              <div class="h-96 w-full">
                <ClientOnly>
                  <AddressMapPreview
                    :location-name="property.location?.name || ''"
                    :address="property.address_data?.street || property.address || ''"
                    :zip="property.address_data?.zip || ''"
                    :house-number="property.address_data?.house_number || ''"
                    :display-mode="property.address_data?.display_mode || 'street'"
                    :initial-coordinates="property.address_data?.coordinates"
                    :read-only="true"
                    :property-id="property.id"
                    class="w-full h-full"
                    @map-interaction="handleMapInteraction"
                  />
                </ClientOnly>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Owner's Other Properties -->
    <div v-if="isOwner && ownerOtherProperties.length" class="mt-16">
      <div class="flex items-center mb-6">
        <LogoArrow class="h-6 mr-5 rotate-270" />
        <h2 class="text-3xl urbanist font-black">További hirdetéseid</h2>
        <span class="ml-3 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium"
          >{{ ownerOtherProperties.length }} db</span
        >
      </div>

      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kép</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                  Ingatlan
                </th>
                <th
                  class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider hidden sm:table-cell"
                >
                  Ár
                </th>
                <th
                  class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider hidden md:table-cell"
                >
                  Státusz
                </th>
                <th
                  class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider hidden lg:table-cell"
                >
                  Megtekintések
                </th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                  Műveletek
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="prop in ownerOtherProperties" :key="prop.id" class="hover:bg-gray-50 transition-colors">
                <!-- Image -->
                <td class="px-4 py-3">
                  <NuxtLink :to="`/ingatlan/${prop.id}`" class="block">
                    <div class="w-16 h-12 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                      <img
                        v-if="prop.photos?.[0]?.url"
                        :src="prop.photos[0].url"
                        :alt="prop.name"
                        class="w-full h-full object-cover"
                      />
                      <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                          />
                        </svg>
                      </div>
                    </div>
                  </NuxtLink>
                </td>
                <!-- Property Info -->
                <td class="px-4 py-3">
                  <NuxtLink :to="`/ingatlan/${prop.id}`" class="block group">
                    <div class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-1">
                      {{ prop.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }} {{ prop.name }}
                    </div>
                    <div class="text-sm text-gray-500 line-clamp-1">{{ prop.location?.name }}</div>
                    <div class="sm:hidden text-sm font-semibold text-blue-600 mt-1">{{ prop.formatted_price }}</div>
                  </NuxtLink>
                </td>
                <!-- Price -->
                <td class="px-4 py-3 hidden sm:table-cell">
                  <span class="font-semibold text-gray-900">{{ prop.formatted_price }}</span>
                </td>
                <!-- Status -->
                <td class="px-4 py-3 hidden md:table-cell">
                  <span
                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                    :class="{
                      'bg-green-100 text-green-800': prop.status === 'active',
                      'bg-yellow-100 text-yellow-800': prop.status === 'pending_review',
                      'bg-gray-100 text-gray-800': prop.status === 'inactive' || prop.status === 'draft',
                    }"
                  >
                    {{
                      prop.status === 'active'
                        ? 'Aktív'
                        : prop.status === 'pending_review'
                          ? 'Ellenőrzés alatt'
                          : prop.status === 'inactive'
                            ? 'Inaktív'
                            : 'Piszkozat'
                    }}
                  </span>
                </td>
                <!-- Views -->
                <td class="px-4 py-3 hidden lg:table-cell">
                  <div class="flex items-center gap-1 text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                      />
                    </svg>
                    <span>{{ prop.analytics?.total_views || 0 }}</span>
                  </div>
                </td>
                <!-- Actions -->
                <td class="px-4 py-3 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <NuxtLink
                      :to="`/ingatlan/${prop.id}`"
                      class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                      title="Megtekintés"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                        />
                      </svg>
                    </NuxtLink>
                    <NuxtLink
                      v-if="prop.status !== 'pending_review'"
                      :to="`/dashboard/properties/${prop.id}/edit`"
                      class="p-2 text-gray-500 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                      title="Szerkesztés"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                        />
                      </svg>
                    </NuxtLink>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Link to all properties -->
      <div class="mt-4 text-center">
        <NuxtLink
          to="/dashboard/properties"
          class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-medium"
        >
          Összes hirdetésem kezelése
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>
      </div>
    </div>

    <!-- Loading state for owner properties -->
    <div v-else-if="isOwner && loadingOwnerProperties" class="mt-16">
      <div class="flex items-center mb-6">
        <div class="h-6 w-6 mr-5 bg-gray-200 rounded animate-pulse" />
        <div class="h-8 w-48 bg-gray-200 rounded animate-pulse" />
      </div>
      <div class="bg-white rounded-2xl border border-gray-200 p-8">
        <div class="flex justify-center">
          <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
          </svg>
        </div>
      </div>
    </div>

    <!-- Similar Properties -->
    <div v-if="similarProperties.length" class="mt-16">
      <div class="flex">
        <LogoArrow class="h-6 mr-5 mt-2 rotate-270" />
        <h2 class="text-3xl urbanist font-black mb-4">Hasonló ingatlanok</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <PropertyCard
          v-for="(similar, index) in similarProperties.slice(0, 4)"
          :key="similar.id"
          :property="similar"
          :position="index"
          context="similar"
        />
      </div>
    </div>
  </div>
</template>
