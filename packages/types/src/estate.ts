import type { Category, Subcategory, Attribute, Location } from './catalog'

export type EstateStatus =
  | 'draft'
  | 'pending_review'
  | 'pending_admin_review'
  | 'approved'
  | 'rejected'
  | 'returned_to_draft'
  | 'archived'

export interface EstateUser {
  id: number
  name: string
  first_name?: string
  last_name?: string
  email: string
  phone?: string
  show_phone?: boolean
  profile_picture?: {
    id: number
    url: string
  } | null
}

export interface FeaturedBy {
  id: number
  name: string
}

export interface EstateLocation {
  id: number
  name: string
  county_id?: number
  county?: {
    id: number
    name: string
  }
  coordinates?: {
    lat: number
    lng: number
  }
}

export interface EstateCategory {
  id: number
  name: string
  slug: string
}

export interface EstateSubcategory {
  id: number
  name: string
  slug: string
  category_id: number
}

export interface EstateAttribute {
  id: number
  name: string
  slug: string
  type: string
  unit?: string
  value?: string | number | boolean | string[]
  pivot?: {
    value?: string
    group?: string
    order?: number
  }
  options?: string[]
}

export interface Estate {
  id: number
  user_id: number
  name: string
  slug: string
  description?: string
  price?: number
  price_type?: 'fixed' | 'auction'
  currency: string
  listing_type: 'sale' | 'rent'
  status: EstateStatus
  is_new_building?: boolean
  published?: boolean
  accepted?: boolean
  sold?: boolean
  address?: string
  zip?: string
  address_data?: Record<string, unknown>
  photos?: string[]
  flagged_photos?: string[]
  views?: number
  floor_plan_data?: Record<string, unknown>
  youtube_url?: string
  is_featured?: boolean
  featured_from?: string
  featured_until?: string
  featured_order?: number
  featured_by?: FeaturedBy
  featured_at?: string
  ai_meta?: Record<string, unknown>
  admin_review_status?: string
  admin_review_notes?: string
  admin_reviewed_at?: string
  admin_reviewed_by?: number
  removal_reason?: string
  submitted_at?: string
  reviewed_at?: string
  reviewed_by?: number
  rejection_reason?: string
  custom_attributes?: Record<string, unknown>
  published_at?: string
  created_at: string
  updated_at: string
  deleted_at?: string

  // Relations
  user?: EstateUser
  category?: EstateCategory
  subcategory?: EstateSubcategory
  location?: EstateLocation
  district?: { id: number; name: string; slug: string }
  reviewer?: EstateUser
  highlights?: Array<{ id: number; type: string; label: string }>
  attributes?: EstateAttribute[]
}

export interface PropertyStatusInfo {
  label: string
  color: string
  bgColor: string
  textColor: string
}
