interface NotificationItem {
  id: number
  type: string
  title: string
  body: string | null
  data: Record<string, unknown> | null
  read_at: string | null
  created_at: string
  actor: {
    id: number
    first_name: string
    last_name: string
    profile_picture_id: number | null
  } | null
}

const unreadCount = ref(0)
const notifications = ref<NotificationItem[]>([])
const showPanel = ref(false)
const loading = ref(false)
let pollInterval: ReturnType<typeof setInterval> | null = null

export function useNotifications() {
  const { api } = useApi()

  async function fetchUnreadCount() {
    try {
      const res = await api<{ count: number }>('/private/v1/partner/notifications/unread-count')
      unreadCount.value = res.count
    } catch { /* silent */ }
  }

  async function fetchNotifications() {
    loading.value = true
    try {
      const res = await api<{ data: NotificationItem[] }>('/private/v1/partner/notifications')
      notifications.value = res.data
    } catch { /* silent */ }
    finally {
      loading.value = false
    }
  }

  async function markAsRead(id: number) {
    try {
      await api(`/private/v1/partner/notifications/${id}/read`, { method: 'PUT' })
      const n = notifications.value.find(n => n.id === id)
      if (n) n.read_at = new Date().toISOString()
      unreadCount.value = Math.max(0, unreadCount.value - 1)
    } catch { /* silent */ }
  }

  async function markAllRead() {
    try {
      await api('/private/v1/partner/notifications/all/read', { method: 'PUT' })
      notifications.value.forEach(n => { n.read_at = n.read_at || new Date().toISOString() })
      unreadCount.value = 0
    } catch { /* silent */ }
  }

  async function dismiss(id: number) {
    try {
      await api(`/private/v1/partner/notifications/${id}`, { method: 'DELETE' })
      notifications.value = notifications.value.filter(n => n.id !== id)
    } catch { /* silent */ }
  }

  function togglePanel() {
    showPanel.value = !showPanel.value
    if (showPanel.value) fetchNotifications()
  }

  function startPolling() {
    fetchUnreadCount()
    pollInterval = setInterval(fetchUnreadCount, 30000)
  }

  function stopPolling() {
    if (pollInterval) {
      clearInterval(pollInterval)
      pollInterval = null
    }
  }

  return {
    unreadCount,
    notifications,
    showPanel,
    loading,
    fetchUnreadCount,
    fetchNotifications,
    markAsRead,
    markAllRead,
    dismiss,
    togglePanel,
    startPolling,
    stopPolling,
  }
}
