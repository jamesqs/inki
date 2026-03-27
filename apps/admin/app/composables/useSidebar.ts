import { ref, watch } from 'vue'

const isExpanded = ref(true)
const isMobileOpen = ref(false)
const isHovered = ref(false)
const activeSubmenu = ref<string | null>(null)

export function useSidebar() {
  const toggleSidebar = () => {
    isExpanded.value = !isExpanded.value
  }

  const toggleMobileSidebar = () => {
    isMobileOpen.value = !isMobileOpen.value
  }

  const closeMobileSidebar = () => {
    isMobileOpen.value = false
  }

  const setHovered = (value: boolean) => {
    isHovered.value = value
  }

  const toggleSubmenu = (menuId: string) => {
    if (activeSubmenu.value === menuId) {
      activeSubmenu.value = null
    } else {
      activeSubmenu.value = menuId
    }
  }

  const isSubmenuOpen = (menuId: string) => {
    return activeSubmenu.value === menuId
  }

  // Close mobile sidebar on route change
  const route = useRoute()
  watch(
    () => route.path,
    () => {
      closeMobileSidebar()
    },
  )

  return {
    isExpanded,
    isMobileOpen,
    isHovered,
    activeSubmenu,
    toggleSidebar,
    toggleMobileSidebar,
    closeMobileSidebar,
    setHovered,
    toggleSubmenu,
    isSubmenuOpen,
  }
}
