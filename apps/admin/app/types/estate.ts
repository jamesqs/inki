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
  email: string
}

export interface FeaturedBy {
  id: number
  name: string
}

export interface EstateLocation {
  id: number
  name: string
}

export interface EstateCategory {
  id: number
  name: string
}

export interface EstateSubcategory {
  id: number
  name: string
  slug: string
}

export interface EstateAttribute {
  id: number
  name: string
  slug: string
  type: string
  required: boolean
  options?: string[] | Record<string, string>
  pivot?: {
    value: string | number | boolean | null
    attribute_id: number
    estate_id: number
  }
}

export interface EstateSubcategoryWithAttributes extends EstateSubcategory {
  attributes?: EstateAttribute[]
}

export interface Estate {
  id: number
  name: string
  slug: string
  description: string
  price: string
  location_id: number
  category_id: number
  subcategory_id?: number
  status?: EstateStatus
  user?: EstateUser
  location?: EstateLocation
  category?: EstateCategory
  subcategory?: EstateSubcategoryWithAttributes
  attributes?: EstateAttribute[]
  custom_attributes?: Record<string, unknown> // NEW: From updated backend API
  attribute_data?: Record<string, unknown>
  photos?: Array<{
    id: number
    url: string
    thumbnail?: string
  }>
  image?: string
  zip_code?: string
  address?: string
  house_number?: string
  latitude?: number
  longitude?: number
  show_address_on_map?: boolean
  show_exact_address?: boolean
  created_at: string | null
  updated_at: string | null
  deleted_at: string | null
  submitted_at?: string | null
  rejection_reason?: string | null
  is_featured?: boolean
  featured_from?: string | null
  featured_until?: string | null
  featured_order?: number
  featured_at?: string | null
  featured_by?: FeaturedBy
  admin_reviewed_at?: string | null
  admin_reviewed_by?: number | null
  admin_reviewer_name?: string | null
  admin_review_status?: string | null
  admin_review_notes?: string | null
}

export interface EstateApiResponse {
  data: Estate[]
  links: {
    first: string
    last: string
    prev: string | null
    next: string | null
  }
  meta: {
    current_page: number
    from: number
    last_page: number
    links: {
      url: string | null
      label: string
      page: number | null
      active: boolean
    }[]
    path: string
    per_page: number
    to: number
    total: number
  }
}
