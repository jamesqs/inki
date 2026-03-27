// composables/useModules.ts
import { computed } from 'vue'
import { useAuthStore } from '~/stores/auth'

export interface Module {
  module_id: number
  moduleName: string
  moduleDescription: string | null
  moduleSite: string
  created_by: number
  created_at: string
  updated_at: string
  formRows: number
  formExpandable: number
  lineId: number
  deleted_at: null
  cloneSource: null
  printing: null
  printingOrientation: null
  updated_by: number | null
  layout: string
  autoGenerate: string
  prefill: string
  moduleType: string
}

export interface LocationModule {
  type_id: number
  module_id: number
  created_by: number
  created_at: string
  updated_at: string
  deleted_at: null
  module: Module
}

export function useModules() {
  const authStore = useAuthStore()

  const locationModules = computed<LocationModule[]>(() => {
    if (!authStore.isLoggedIn || !authStore.user?.data?.location?.location_module) {
      return []
    }

    return authStore.user.data.location.location_module
  })

  const modules = computed(() => {
    return locationModules.value.map((lm) => lm.module)
  })

  return {
    locationModules,
    modules,
  }
}
