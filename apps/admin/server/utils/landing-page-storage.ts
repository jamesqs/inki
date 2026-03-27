import { promises as fs } from 'fs'
import path from 'path'
import type { LandingPage, LandingPageCreateInput, LandingPageUpdateInput } from '~/types/landing-page'

const STORAGE_DIR = path.join(process.cwd(), 'data', 'landing-pages')

// Ensure storage directory exists
async function ensureStorageDir() {
  try {
    await fs.access(STORAGE_DIR)
  } catch {
    await fs.mkdir(STORAGE_DIR, { recursive: true })
  }
}

// Generate unique ID
function generateId(): string {
  return `lp_${Date.now()}_${Math.random().toString(36).substring(2, 9)}`
}

// Generate slug from campaign name
function generateSlug(campaignName: string): string {
  return campaignName
    .toLowerCase()
    .replace(/\s+/g, '-')
    .replace(/[^a-z0-9-]/g, '')
    .replace(/-+/g, '-')
    .trim()
}

// Default landing page template
function createDefaultLandingPage(input: LandingPageCreateInput): LandingPage {
  const now = new Date().toISOString()
  const slug = input.slug || generateSlug(input.campaignName)

  return {
    id: generateId(),
    campaignName: input.campaignName,
    slug,
    status: 'draft',
    theme: {
      primaryColor: '#3b82f6',
      secondaryColor: '#1e40af',
      backgroundColor: '#ffffff',
      textColor: '#1f2937',
      accentColor: '#f59e0b',
      fontFamily: 'Inter, system-ui, sans-serif',
    },
    hero: {
      title: 'Üdvözöljük!',
      subtitle: 'Fedezze fel szolgáltatásainkat',
      backgroundType: 'gradient',
      gradientFrom: '#3b82f6',
      gradientTo: '#1e40af',
      alignment: 'center',
    },
    ctas: [
      {
        text: 'Kezdjük el',
        url: '#',
        style: 'primary',
        size: 'lg',
        position: 'hero',
      },
    ],
    sections: [],
    form: {
      enabled: false,
      title: 'Kapcsolatfelvétel',
      fields: [
        { name: 'name', type: 'text', label: 'Név', required: true },
        { name: 'email', type: 'email', label: 'E-mail', required: true },
        { name: 'message', type: 'textarea', label: 'Üzenet', required: false },
      ],
      submitButtonText: 'Küldés',
    },
    meta: {
      title: input.campaignName,
      description: '',
    },
    createdAt: now,
    updatedAt: now,
  }
}

// Get file path for a landing page
function getFilePath(id: string): string {
  return path.join(STORAGE_DIR, `${id}.json`)
}

// List all landing pages
export async function listLandingPages(): Promise<LandingPage[]> {
  await ensureStorageDir()

  try {
    const files = await fs.readdir(STORAGE_DIR)
    const jsonFiles = files.filter((f) => f.endsWith('.json'))

    const pages = await Promise.all(
      jsonFiles.map(async (file) => {
        const content = await fs.readFile(path.join(STORAGE_DIR, file), 'utf-8')
        return JSON.parse(content) as LandingPage
      }),
    )

    // Sort by updatedAt descending
    return pages.sort((a, b) => new Date(b.updatedAt).getTime() - new Date(a.updatedAt).getTime())
  } catch (error) {
    console.error('Error listing landing pages:', error)
    return []
  }
}

// Get a single landing page by ID
export async function getLandingPage(id: string): Promise<LandingPage | null> {
  await ensureStorageDir()

  try {
    const filePath = getFilePath(id)
    const content = await fs.readFile(filePath, 'utf-8')
    return JSON.parse(content) as LandingPage
  } catch {
    return null
  }
}

// Get a landing page by slug
export async function getLandingPageBySlug(slug: string): Promise<LandingPage | null> {
  const pages = await listLandingPages()
  return pages.find((p) => p.slug === slug) || null
}

// Create a new landing page
export async function createLandingPage(input: LandingPageCreateInput): Promise<LandingPage> {
  await ensureStorageDir()

  // Check if slug already exists
  if (input.slug) {
    const existing = await getLandingPageBySlug(input.slug)
    if (existing) {
      throw new Error('A landing page with this slug already exists')
    }
  }

  const landingPage = createDefaultLandingPage(input)
  const filePath = getFilePath(landingPage.id)

  await fs.writeFile(filePath, JSON.stringify(landingPage, null, 2), 'utf-8')

  return landingPage
}

// Update an existing landing page
export async function updateLandingPage(id: string, input: LandingPageUpdateInput): Promise<LandingPage | null> {
  await ensureStorageDir()

  const existing = await getLandingPage(id)
  if (!existing) {
    return null
  }

  // Check slug uniqueness if changing
  if (input.slug && input.slug !== existing.slug) {
    const slugExists = await getLandingPageBySlug(input.slug)
    if (slugExists) {
      throw new Error('A landing page with this slug already exists')
    }
  }

  const updated: LandingPage = {
    ...existing,
    ...input,
    theme: input.theme ? { ...existing.theme, ...input.theme } : existing.theme,
    hero: input.hero ? { ...existing.hero, ...input.hero } : existing.hero,
    form: input.form ? { ...existing.form, ...input.form } : existing.form,
    meta: input.meta ? { ...existing.meta, ...input.meta } : existing.meta,
    updatedAt: new Date().toISOString(),
  }

  // Update publishedAt when status changes to published
  if (input.status === 'published' && existing.status !== 'published') {
    updated.publishedAt = new Date().toISOString()
  }

  const filePath = getFilePath(id)
  await fs.writeFile(filePath, JSON.stringify(updated, null, 2), 'utf-8')

  return updated
}

// Delete a landing page
export async function deleteLandingPage(id: string): Promise<boolean> {
  await ensureStorageDir()

  try {
    const filePath = getFilePath(id)
    await fs.unlink(filePath)
    return true
  } catch {
    return false
  }
}

// Duplicate a landing page
export async function duplicateLandingPage(id: string, newCampaignName: string): Promise<LandingPage | null> {
  const existing = await getLandingPage(id)
  if (!existing) {
    return null
  }

  const now = new Date().toISOString()
  const newSlug = generateSlug(newCampaignName)

  const duplicated: LandingPage = {
    ...existing,
    id: generateId(),
    campaignName: newCampaignName,
    slug: newSlug,
    status: 'draft',
    createdAt: now,
    updatedAt: now,
    publishedAt: undefined,
  }

  const filePath = getFilePath(duplicated.id)
  await fs.writeFile(filePath, JSON.stringify(duplicated, null, 2), 'utf-8')

  return duplicated
}
