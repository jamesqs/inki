export interface Category {
  id: number
  name: string
  slug: string
  description?: string
  parent_id?: number
  children?: Category[]
}

export interface Subcategory {
  id: number
  category_id: number
  name: string
  slug: string
  description?: string
  category?: {
    id: number
    name: string
    slug: string
  }
  created_at?: string
  updated_at?: string
}

export interface AttributePivot {
  subcategory_id: number
  attribute_id: number
  required: boolean
  order: number
  group: string | null
  listing_type?: 'sale' | 'rent' | null
  searchable?: boolean
}

export interface Attribute {
  id: number
  name: string
  slug: string
  type: 'text' | 'number' | 'select' | 'multiselect' | 'boolean' | 'date'
  unit?: string
  options?: string[]
  pivot?: AttributePivot
  conditional_fields_true?: number[]
  conditional_fields_false?: number[]
  conditional_fields_map?: Record<string, number[]>
  is_conditional?: boolean
  created_at?: string
  updated_at?: string
}

export interface GroupedAttributes {
  grouped: Record<string, Attribute[]>
  ungrouped: Attribute[]
  groupOrder: string[]
}

export interface Location {
  id: number
  name: string
  slug: string
  importance: number
  county_id: number
  type: string | null
  created_at: string
  updated_at: string
}

export interface ApiResponse<T> {
  data: T
  message?: string
  status: number
}

// Property status types
export type PropertyStatus = 'draft' | 'pending_review' | 'approved' | 'rejected' | 'archived'

export interface PropertyStatusInfo {
  status: PropertyStatus
  label: string
  color: string
  icon: string
  description: string
}

// Helper function to get status information
export const getPropertyStatusInfo = (status: PropertyStatus): PropertyStatusInfo => {
  const statusMap: Record<PropertyStatus, PropertyStatusInfo> = {
    draft: {
      status: 'draft',
      label: 'Piszkozat',
      color: 'gray',
      icon: 'pencil',
      description: 'A hirdetés még nem teljes vagy nem lett beküldve felülvizsgálatra',
    },
    pending_review: {
      status: 'pending_review',
      label: 'Felülvizsgálat alatt',
      color: 'yellow',
      icon: 'clock',
      description: 'A hirdetés adminisztrátori ellenőrzésre vár',
    },
    approved: {
      status: 'approved',
      label: 'Közzétéve',
      color: 'green',
      icon: 'check',
      description: 'A hirdetés jóváhagyva és látható a weboldalon',
    },
    rejected: {
      status: 'rejected',
      label: 'Elutasítva',
      color: 'red',
      icon: 'x',
      description: 'A hirdetést elutasították, javítás szükséges',
    },
    archived: {
      status: 'archived',
      label: 'Archivált',
      color: 'gray',
      icon: 'archive',
      description: 'A hirdetés archiválva lett és már nem látható',
    },
  }

  return statusMap[status] || statusMap.draft
}
