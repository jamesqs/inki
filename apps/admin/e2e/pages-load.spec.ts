import { test, expect, type Page, type Response } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'

/**
 * All application pages to test.
 * Each entry has a human-readable name and the URL path.
 */
const pages = [
  // Dashboard
  { name: 'Dashboard', path: '/' },

  // Estates
  { name: 'Estates - List', path: '/ingatlan' },
  { name: 'Estates - Review', path: '/ingatlan/felulvizsgalat' },
  { name: 'Estates - Featured', path: '/ingatlan/kiemelt' },
  { name: 'Estates - Highlight Types', path: '/ingatlan/kiemelesi-tipusok' },
  { name: 'Estates - Cleaning', path: '/ingatlan/takaritas' },
  { name: 'Estates - Create', path: '/ingatlan/create' },

  // Companies
  { name: 'Companies', path: '/companies' },

  // Users
  { name: 'Users', path: '/users' },

  // Blog
  { name: 'Blog - List', path: '/cms/blog' },
  { name: 'Blog - Create', path: '/cms/blog/create' },

  // News
  { name: 'News', path: '/cms/news' },

  // Newsletters
  { name: 'Newsletters - List', path: '/hirlevelek' },
  { name: 'Newsletters - Create', path: '/hirlevelek/create' },
  { name: 'Newsletters - Subscribers', path: '/hirlevelek/feliratkozok' },
  { name: 'Newsletters - Automations', path: '/hirlevelek/automatizaciok' },

  // Email Templates
  { name: 'Email Templates', path: '/email-sablonok' },

  // Landing Pages
  { name: 'Landing Pages', path: '/landing-pages' },

  // Listings Settings
  { name: 'Listings - Categories', path: '/listings/settings/categories' },
  { name: 'Listings - Subcategories', path: '/listings/settings/subcategories' },
  { name: 'Listings - Attributes', path: '/listings/settings/attributes' },
  { name: 'Listings - Locations', path: '/listings/settings/locations' },
  { name: 'Listings - Counties', path: '/listings/settings/counties' },
  { name: 'Listings - Review Templates', path: '/listings/settings/review-templates' },

  // Homepage Editor
  { name: 'Homepage Editor', path: '/nyitolap-szerkeszto' },

  // Reports
  { name: 'Reports', path: '/riportok' },

  // Projects
  { name: 'Projects', path: '/projektek' },
] as const

/**
 * Sets up response tracking on the page to capture 404 API responses.
 * Returns an array that accumulates 404 responses throughout the test.
 */
function trackApiErrors(page: Page): { url: string; status: number }[] {
  const notFoundResponses: { url: string; status: number }[] = []

  page.on('response', (response: Response) => {
    const url = response.url()
    // Only track API calls (not static assets, images, etc.)
    const isApiCall = url.includes('/api/') || url.includes('/api.')
    if (isApiCall && response.status() === 404) {
      notFoundResponses.push({ url, status: response.status() })
    }
  })

  return notFoundResponses
}

/**
 * Checks if the page displays a visible error state.
 */
async function hasVisibleError(page: Page): Promise<string | null> {
  // Check for common Hungarian error messages and English fallbacks
  const errorSelectors = [
    'text="Hiba történt"',
    'text="Error"',
    'text="404"',
    'text="Az oldal nem található"',
    'text="Page not found"',
    'text="Szerverhiba"',
    'text="500"',
  ]

  for (const selector of errorSelectors) {
    const element = page.locator(selector).first()
    const visible = await element.isVisible({ timeout: 1000 }).catch(() => false)
    if (visible) {
      const text = await element.textContent().catch(() => selector)
      return text || selector
    }
  }

  return null
}

/**
 * Checks that the page has meaningful content (not a blank page).
 */
async function hasContent(page: Page): Promise<boolean> {
  // Check that body has some text content beyond just whitespace
  const bodyText = await page
    .locator('body')
    .innerText()
    .catch(() => '')
  const trimmed = bodyText.trim()

  // A page with at least some visible text is considered to have content
  return trimmed.length > 10
}

test.describe('All pages load without errors', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
  })

  for (const { name, path } of pages) {
    test(`${name} (${path}) loads correctly`, async ({ page }) => {
      // Start tracking API 404 responses
      const notFoundResponses = trackApiErrors(page)

      // Navigate to the page
      await page.goto(path)
      await page.waitForLoadState('networkidle')

      // 1. Check no 404 API responses occurred
      expect(
        notFoundResponses,
        `API 404 errors on ${path}: ${JSON.stringify(notFoundResponses.map((r) => r.url))}`,
      ).toHaveLength(0)

      // 2. Check no visible error state on the page
      const errorText = await hasVisibleError(page)
      expect(errorText, `Error state visible on ${path}: "${errorText}"`).toBeNull()

      // 3. Check page has content (not blank)
      const pageHasContent = await hasContent(page)
      expect(pageHasContent, `Page ${path} appears to be blank or empty`).toBe(true)

      // 4. Verify we were not redirected to login (auth still valid)
      expect(page.url(), `Redirected to login from ${path} - auth may have expired`).not.toContain('/login')
    })
  }
})
