export const API_BASE_URL = process.env.EXPO_PUBLIC_API_URL || 'https://inki.api.test/api'

export const PUBLIC_API = `${API_BASE_URL}/public/v1` as const
export const PRIVATE_API = `${API_BASE_URL}/private/v1` as const

export const Endpoints = {
  // Auth
  login: `${API_BASE_URL}/login`,
  register: `${API_BASE_URL}/register`,
  logout: `${API_BASE_URL}/logout`,
  user: `${API_BASE_URL}/user`,
  authGoogle: `${API_BASE_URL}/auth/google`,
  authFacebook: `${API_BASE_URL}/auth/facebook`,
  forgotPassword: `${API_BASE_URL}/forgot-password`,
  resetPassword: `${API_BASE_URL}/reset-password`,

  // Public
  estates: `${PUBLIC_API}/estate`,
  estatesFeatured: `${PUBLIC_API}/estate/featured`,
  estatesHeatmap: `${PUBLIC_API}/estate/heatmap`,
  estate: (id: number | string) => `${PUBLIC_API}/estate/${id}`,
  categories: `${PUBLIC_API}/category`,
  categoryAttributes: (id: number | string) => `${PUBLIC_API}/category/${id}/attributes`,
  categorySubcategories: (id: number | string) => `${PUBLIC_API}/category/${id}/subcategories`,
  subcategories: `${PUBLIC_API}/subcategory`,
  locationSearch: `${PUBLIC_API}/location/search`,
  locations: `${PUBLIC_API}/location`,
  blog: `${PUBLIC_API}/blog`,
  blogPost: (id: number | string) => `${PUBLIC_API}/blog/${id}`,
  news: `${PUBLIC_API}/news`,
  seller: (id: number | string) => `${PUBLIC_API}/seller/${id}`,
  homepageBlocks: `${PUBLIC_API}/homepage/blocks`,
  featureFlags: `${PUBLIC_API}/feature-flags`,
  statisticsPricing: `${PUBLIC_API}/statistics/pricing-analysis`,
  statisticsMarketTrends: `${PUBLIC_API}/statistics/market-trends`,

  // Private - User
  userEstates: `${PRIVATE_API}/user/estate`,
  userMyEstates: `${PRIVATE_API}/user/estate/my`,
  userEstate: (id: number | string) => `${PRIVATE_API}/user/estate/${id}`,
  userEstatePhotos: (estateId: number | string) => `${PRIVATE_API}/user/estate/${estateId}/photos`,
  userEstateSubmit: (estateId: number | string) => `${PRIVATE_API}/user/estate/${estateId}/submit`,
  userFavorites: `${PRIVATE_API}/user/favorites`,
  userFavoriteCheck: (estateId: number | string) => `${PRIVATE_API}/user/favorites/check/${estateId}`,
  userSavedSearches: `${PRIVATE_API}/user/saved-searches`,
  userMessages: `${PRIVATE_API}/user/messages`,
  userConversations: `${PRIVATE_API}/user/messages/conversations`,
  userUnreadCount: `${PRIVATE_API}/user/messages/unread-count`,
  userSendMessage: `${PRIVATE_API}/user/messages/send`,
  userProfile: `${API_BASE_URL}/user/profile`,
  userProfilePicture: `${API_BASE_URL}/user/profile-picture`,
  userDeviceToken: `${PRIVATE_API}/user/device-token`,
} as const
