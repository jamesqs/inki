/**
 * Analytics Composable
 * Használat: Felhasználói interakciók követése statisztikákhoz
 */

export const useAnalytics = () => {
  const config = useRuntimeConfig()

  /**
   * Track esemény küldése a backend API-hoz
   */
  const trackEvent = async (eventData: {
    event_type: string
    estate_id?: number
    user_id?: number
    metadata?: Record<string, unknown>
  }) => {
    try {
      // Backend API hívás - public endpoint
      await $fetch(`${config.public.apiUrl}/public/v1/analytics/track`, {
        method: 'POST',
        body: eventData,
      })
    } catch {
      // Ne blokkoljuk az alkalmazást ha az analytics nem működik
    }
  }

  /**
   * Ingatlan részletes nézet megnyitása
   */
  const trackPropertyView = async (propertyId: number, userId?: number) => {
    await trackEvent({
      event_type: 'property_view',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        timestamp: new Date().toISOString(),
        referrer: document.referrer || 'direct',
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Ingatlan megjelenés a listában/keresőben
   */
  const trackPropertyImpression = async (
    propertyId: number,
    position: number,
    searchContext?: Record<string, unknown>
  ) => {
    await trackEvent({
      event_type: 'property_impression',
      estate_id: propertyId,
      metadata: {
        position: position,
        timestamp: new Date().toISOString(),
        search_context: searchContext,
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Telefonszám felfedése
   */
  const trackPhoneReveal = async (propertyId: number, userId?: number, ownerId?: number) => {
    await trackEvent({
      event_type: 'phone_reveal',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        timestamp: new Date().toISOString(),
        owner_id: ownerId,
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Kedvencekhez hozzáadás/eltávolítás
   */
  const trackFavoriteAction = async (propertyId: number, action: 'add' | 'remove', userId?: number) => {
    await trackEvent({
      event_type: 'favorite_action',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        action: action,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Üzenet küldés
   */
  const trackMessageSent = async (propertyId: number, senderId?: number, receiverId?: number) => {
    await trackEvent({
      event_type: 'message_sent',
      estate_id: propertyId,
      user_id: senderId,
      metadata: {
        receiver_id: receiverId,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Keresés végrehajtása
   */
  const trackSearch = async (searchParams: Record<string, unknown>, resultsCount: number, userId?: number) => {
    await trackEvent({
      event_type: 'search',
      user_id: userId,
      metadata: {
        search_params: searchParams,
        results_count: resultsCount,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Térkép interakció
   */
  const trackMapInteraction = async (propertyId: number, action: 'open' | 'marker_click' | 'zoom', userId?: number) => {
    await trackEvent({
      event_type: 'map_interaction',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        action: action,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Galéria interakció
   */
  const trackGalleryInteraction = async (
    propertyId: number,
    action: 'open' | 'next' | 'prev' | 'thumbnail_click',
    imageIndex?: number,
    userId?: number
  ) => {
    await trackEvent({
      event_type: 'gallery_interaction',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        action: action,
        image_index: imageIndex,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Megosztás
   */
  const trackShare = async (propertyId: number, platform: string, userId?: number) => {
    await trackEvent({
      event_type: 'share',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        platform: platform,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Kattintás az ingatlankártyán
   */
  const trackPropertyCardClick = async (
    propertyId: number,
    position: number,
    context: 'search' | 'homepage' | 'similar' | 'favorites',
    userId?: number
  ) => {
    await trackEvent({
      event_type: 'property_card_click',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        position: position,
        context: context,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Swipe az ingatlankártyán (kép navigálás)
   */
  const trackPropertyCardSwipe = async (propertyId: number, direction: 'left' | 'right', userId?: number) => {
    await trackEvent({
      event_type: 'property_card_swipe',
      estate_id: propertyId,
      user_id: userId,
      metadata: {
        direction: direction,
        timestamp: new Date().toISOString(),
        device_type: getDeviceType(),
      },
    })
  }

  /**
   * Device típus meghatározása
   */
  const getDeviceType = (): 'mobile' | 'tablet' | 'desktop' => {
    if (import.meta.client) {
      const width = window.innerWidth
      if (width < 768) return 'mobile'
      if (width < 1024) return 'tablet'
      return 'desktop'
    }
    return 'desktop'
  }

  return {
    trackEvent,
    trackPropertyView,
    trackPropertyImpression,
    trackPhoneReveal,
    trackFavoriteAction,
    trackMessageSent,
    trackSearch,
    trackMapInteraction,
    trackGalleryInteraction,
    trackShare,
    trackPropertyCardClick,
    trackPropertyCardSwipe,
  }
}
