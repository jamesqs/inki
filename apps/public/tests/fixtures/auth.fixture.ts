import { test as base, type Page, type BrowserContext } from '@playwright/test'

interface AuthFixtures {
  authenticatedPage: Page
}

/**
 * Auth fixture - creates a pre-authenticated page by logging in via API
 * and setting cookies matching the useAuth.ts pattern:
 * - auth_token: Bearer token string
 * - auth_user: JSON-stringified User object
 */
export const test = base.extend<AuthFixtures>({
  authenticatedPage: async ({ browser }, use) => {
    const email = process.env.TEST_USER_EMAIL
    const password = process.env.TEST_USER_PASSWORD
    const apiUrl = process.env.NUXT_PUBLIC_API_URL || 'http://inki.api.test/api'

    if (!email || !password) {
      throw new Error('TEST_USER_EMAIL and TEST_USER_PASSWORD environment variables are required for auth tests')
    }

    // Create a fresh context
    const context: BrowserContext = await browser.newContext()
    const page = await context.newPage()

    // Login via API
    const response = await page.request.post(`${apiUrl}/login`, {
      data: { email, password },
    })

    if (!response.ok()) {
      throw new Error(`Login API failed with status ${response.status()}`)
    }

    const data = await response.json()
    const baseURL = process.env.PLAYWRIGHT_BASE_URL || 'http://localhost:3000'
    const domain = new URL(baseURL).hostname

    // Set cookies matching useAuth.ts pattern
    await context.addCookies([
      {
        name: 'auth_token',
        value: data.token,
        domain,
        path: '/',
        sameSite: 'Lax',
      },
      {
        name: 'auth_user',
        value: encodeURIComponent(JSON.stringify(data.user)),
        domain,
        path: '/',
        sameSite: 'Lax',
      },
    ])

    await use(page)

    await context.close()
  },
})

export { expect } from '@playwright/test'
