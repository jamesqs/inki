export interface LandingPageTheme {
  primaryColor: string
  secondaryColor: string
  backgroundColor: string
  textColor: string
  accentColor: string
  fontFamily: string
}

export interface LandingPageHero {
  title: string
  subtitle: string
  backgroundImage?: string
  backgroundType: 'image' | 'gradient' | 'solid'
  gradientFrom?: string
  gradientTo?: string
  alignment: 'left' | 'center' | 'right'
}

export interface LandingPageCTA {
  text: string
  url: string
  targetingRules?: {
    utmSource?: string
    utmCampaign?: string
    userSegment?: string
    customParam?: string
  }
  style: 'primary' | 'secondary' | 'outline'
  size: 'sm' | 'md' | 'lg'
  position: 'hero' | 'section' | 'footer'
}

export interface LandingPageForm {
  enabled: boolean
  title: string
  description?: string
  fields: Array<{
    name: string
    type: 'text' | 'email' | 'phone' | 'textarea' | 'select'
    label: string
    placeholder?: string
    required: boolean
    options?: string[] // for select type
  }>
  submitButtonText: string
  webhookUrl?: string
  emailNotification?: string
}

export interface LandingPageSection {
  id: string
  type: 'text' | 'image' | 'features' | 'testimonials' | 'gallery' | 'custom'
  title?: string
  content?: string
  images?: string[]
  backgroundColor?: string
  textColor?: string
  order: number
  visible: boolean
  customHtml?: string
}

export interface LandingPageMeta {
  title: string
  description: string
  keywords?: string[]
  ogImage?: string
  favicon?: string
  customScripts?: {
    head?: string
    bodyStart?: string
    bodyEnd?: string
  }
}

export interface LandingPage {
  id: string
  campaignName: string
  slug: string
  status: 'draft' | 'published' | 'archived'
  theme: LandingPageTheme
  hero: LandingPageHero
  ctas: LandingPageCTA[]
  sections: LandingPageSection[]
  form: LandingPageForm
  meta: LandingPageMeta
  createdAt: string
  updatedAt: string
  publishedAt?: string
}

export interface LandingPageCreateInput {
  campaignName: string
  slug?: string
}

export interface LandingPageUpdateInput {
  campaignName?: string
  slug?: string
  status?: 'draft' | 'published' | 'archived'
  theme?: Partial<LandingPageTheme>
  hero?: Partial<LandingPageHero>
  ctas?: LandingPageCTA[]
  sections?: LandingPageSection[]
  form?: Partial<LandingPageForm>
  meta?: Partial<LandingPageMeta>
}
