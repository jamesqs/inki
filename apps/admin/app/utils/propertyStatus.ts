import type { EstateStatus } from '~/types/estate'

export const propertyStatusLabels: Record<EstateStatus, string> = {
  draft: 'Piszkozat',
  pending_review: 'Felülvizsgálat alatt',
  pending_admin_review: 'Ellenőrzésre vár',
  approved: 'Közzétéve',
  rejected: 'Elutasítva',
  returned_to_draft: 'Visszaküldve',
  archived: 'Törölt',
}

export const propertyStatusVariants: Record<EstateStatus, 'neutral' | 'warning' | 'success' | 'danger'> = {
  draft: 'neutral',
  pending_review: 'warning',
  pending_admin_review: 'warning',
  approved: 'success',
  rejected: 'danger',
  returned_to_draft: 'danger',
  archived: 'neutral',
}

export const getStatusLabel = (status: EstateStatus): string => {
  return propertyStatusLabels[status] || status
}

export const getStatusVariant = (status: EstateStatus): 'neutral' | 'warning' | 'success' | 'danger' => {
  return propertyStatusVariants[status] || 'neutral'
}
