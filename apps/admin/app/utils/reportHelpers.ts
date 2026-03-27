// Formatting helpers
export function formatNumber(num: number): string {
  if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M'
  if (num >= 1000) return (num / 1000).toFixed(1) + 'K'
  return num.toString()
}

export function formatPrice(price: number): string {
  if (!price) return '-'
  const millions = price / 1000000
  return millions.toFixed(1) + 'M Ft'
}

export function formatChange(change: number | undefined): string {
  if (change === undefined) return ''
  const prefix = change > 0 ? '+' : ''
  return `${prefix}${change}%`
}

export function getChangeClass(change: number | undefined): string {
  if (!change) return 'text-gray-500 dark:text-gray-400'
  return change > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'
}

export function getPercentage(value: number, max: number): number {
  return max > 0 ? (value / max) * 100 : 0
}

// Label maps
const statusLabels: Record<string, string> = {
  draft: 'Piszkozat',
  pending_review: 'Várakozik',
  pending_admin_review: 'Ellenőrzésre vár',
  approved: 'Ellenőrzött',
  rejected: 'Elutasított',
  archived: 'Archivált',
}

const roleLabels: Record<string, string> = {
  user: 'Felhasználó',
  admin: 'Admin',
  'company-user': 'Céges felhasználó',
}

const eventTypeLabels: Record<string, string> = {
  property_view: 'Megtekintés',
  phone_reveal: 'Telefon megtekintés',
  message_sent: 'Üzenet küldés',
  favorite_action: 'Kedvenc művelet',
  search: 'Keresés',
}

const removalReasonLabels: Record<string, string> = {
  sold: 'Eladva',
  rented: 'Kiadva',
  no_longer_available: 'Nem elérhető',
  changed_mind: 'Meggondolta',
  other: 'Egyéb',
}

export function getReportStatusLabel(status: string): string {
  return statusLabels[status] || status
}

export function getRoleLabel(role: string): string {
  return roleLabels[role] || role
}

export function getEventTypeLabel(type: string): string {
  return eventTypeLabels[type] || type
}

export function getRemovalReasonLabel(reason: string): string {
  return removalReasonLabels[reason] || reason
}

// Generic color class helper - replaces 15+ individual color functions
const palettes = {
  category: ['blue', 'emerald', 'violet', 'amber', 'rose', 'cyan', 'fuchsia', 'lime'],
  location: ['emerald', 'blue', 'violet', 'amber', 'rose', 'teal', 'indigo', 'cyan'],
  role: ['violet', 'blue', 'emerald', 'amber'],
  event: ['pink', 'emerald', 'violet', 'amber', 'blue', 'cyan'],
} as const

type PaletteName = keyof typeof palettes

export function getColorClasses(idx: number, palette: PaletteName) {
  const colors = palettes[palette]
  const color = colors[idx % colors.length]
  return {
    bg: `bg-${color}-50 dark:bg-${color}-900/20`,
    text: `text-${color}-600 dark:text-${color}-400`,
    label: `text-${color}-700 dark:text-${color}-300`,
    sub: `text-${color}-500 dark:text-${color}-400`,
    circle: `bg-${color}-500`,
    dot: `bg-${color}-500`,
    bar: `bg-gradient-to-r from-${color}-400 to-${color}-500`,
  }
}

// Status bar colors
export function getStatusBarColor(status: string): string {
  const colors: Record<string, string> = {
    draft: 'bg-gray-400',
    pending_review: 'bg-amber-500',
    pending_admin_review: 'bg-orange-500',
    approved: 'bg-emerald-500',
    rejected: 'bg-red-500',
    archived: 'bg-slate-500',
  }
  return colors[status] || 'bg-blue-500'
}

// Removal reason colors
export function getRemovalReasonDotClass(reason: string): string {
  const colors: Record<string, string> = {
    sold: 'bg-emerald-500',
    rented: 'bg-blue-500',
    no_longer_available: 'bg-amber-500',
    changed_mind: 'bg-violet-500',
    other: 'bg-gray-500',
  }
  return colors[reason] || 'bg-gray-500'
}

export function getRemovalReasonBarClass(reason: string): string {
  const colors: Record<string, string> = {
    sold: 'bg-gradient-to-r from-emerald-400 to-emerald-500',
    rented: 'bg-gradient-to-r from-blue-400 to-blue-500',
    no_longer_available: 'bg-gradient-to-r from-amber-400 to-amber-500',
    changed_mind: 'bg-gradient-to-r from-violet-400 to-violet-500',
    other: 'bg-gradient-to-r from-gray-400 to-gray-500',
  }
  return colors[reason] || 'bg-gradient-to-r from-gray-400 to-gray-500'
}

// Hourly bar colors
export function getHourBarColor(idx: number): string {
  if (idx < 6) return 'bg-gradient-to-t from-slate-400 to-slate-300'
  if (idx < 12) return 'bg-gradient-to-t from-indigo-500 to-indigo-400'
  if (idx < 18) return 'bg-gradient-to-t from-pink-500 to-rose-400'
  return 'bg-gradient-to-t from-violet-500 to-purple-400'
}
