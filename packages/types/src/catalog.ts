export interface Category {
  id: number
  name: string
  slug: string
  description?: string
  group_order?: Record<string, unknown>
  subcategories?: Subcategory[]
  children?: Category[]
  created_at?: string
  updated_at?: string
}

export interface Subcategory {
  id: number
  category_id: number
  name: string
  slug: string
  description?: string
  category?: Category
  created_at?: string
  updated_at?: string
}

export interface AttributePivot {
  value?: string
  group?: string
  order?: number
  is_required?: boolean
  is_searchable?: boolean
}

export interface Attribute {
  id: number
  name: string
  slug: string
  type: 'text' | 'number' | 'select' | 'multiselect' | 'boolean' | 'date'
  unit?: string
  is_required?: boolean
  is_searchable?: boolean
  conditional_parent_id?: number | null
  conditional_on?: Record<string, unknown> | null
  options?: string[]
  pivot?: AttributePivot
  created_at?: string
  updated_at?: string
}

export interface GroupedAttributes {
  grouped: Record<string, Attribute[]>
  ungrouped: Attribute[]
}

export interface Location {
  id: number
  name: string
  zip_code?: string
  county_id?: number
  county?: County
  coordinates?: {
    lat: number
    lng: number
  }
  search_index?: string
  importance?: number
  created_at?: string
  updated_at?: string
}

export interface County {
  id: number
  name: string
  slug?: string
}

export interface District {
  id: number
  name: string
  slug: string
}
