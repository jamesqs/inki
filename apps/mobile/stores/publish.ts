import { create } from 'zustand'
import { persist, createJSONStorage } from 'zustand/middleware'
import { zustandStorage } from '@/lib/storage'

export type PublishListingType = 'sale' | 'rent'

export interface PublishFormState {
  listingType: PublishListingType
  categoryId: number | null
  subcategoryId: number | null
  name: string
  description: string
  price: number | null
  area: number | null
  rooms: number | null
  address: string
  locationId: number | null
  photos: string[]
  currentStep: number
}

interface PublishActions {
  setField: <K extends keyof PublishFormState>(key: K, value: PublishFormState[K]) => void
  nextStep: () => void
  prevStep: () => void
  reset: () => void
  setPhotos: (photos: string[]) => void
  removePhoto: (index: number) => void
  reorderPhotos: (fromIndex: number, toIndex: number) => void
}

type PublishStore = PublishFormState & PublishActions

const defaultState: PublishFormState = {
  listingType: 'sale',
  categoryId: null,
  subcategoryId: null,
  name: '',
  description: '',
  price: null,
  area: null,
  rooms: null,
  address: '',
  locationId: null,
  photos: [],
  currentStep: 0,
}

export const usePublishStore = create<PublishStore>()(
  persist(
    (set) => ({
      ...defaultState,

      setField: (key, value) =>
        set({ [key]: value }),

      nextStep: () =>
        set((state) => ({ currentStep: state.currentStep + 1 })),

      prevStep: () =>
        set((state) => ({ currentStep: Math.max(0, state.currentStep - 1) })),

      reset: () =>
        set({ ...defaultState }),

      setPhotos: (photos) =>
        set({ photos }),

      removePhoto: (index) =>
        set((state) => ({
          photos: state.photos.filter((_, i) => i !== index),
        })),

      reorderPhotos: (fromIndex, toIndex) =>
        set((state) => {
          const photos = [...state.photos]
          const [moved] = photos.splice(fromIndex, 1)
          photos.splice(toIndex, 0, moved)
          return { photos }
        }),
    }),
    {
      name: 'publish-storage',
      storage: createJSONStorage(() => zustandStorage),
      partialize: (state) => ({
        listingType: state.listingType,
        categoryId: state.categoryId,
        subcategoryId: state.subcategoryId,
        name: state.name,
        description: state.description,
        price: state.price,
        area: state.area,
        rooms: state.rooms,
        address: state.address,
        locationId: state.locationId,
        photos: state.photos,
        currentStep: state.currentStep,
      }),
    }
  )
)
