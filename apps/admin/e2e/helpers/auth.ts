import type { Page } from '@playwright/test'

/**
 * Login via the API and set auth state in localStorage
 */
export async function login(page: Page) {
  // Navigate to login page
  await page.goto('/login')

  // Fill in credentials - using admin test account
  await page.fill('input[type="email"], input[placeholder*="email" i]', 'admin@inki.hu')
  await page.fill('input[type="password"]', 'password')

  // Submit login form
  await page.click('button[type="submit"], button:has-text("Bejelentkezés")')

  // Wait for navigation away from login page
  await page.waitForURL((url) => !url.pathname.includes('/login'), { timeout: 10000 })
}

/**
 * Ensure we're logged in, login if needed
 */
export async function ensureLoggedIn(page: Page) {
  await page.goto('/')
  const url = page.url()
  if (url.includes('/login')) {
    await login(page)
  }
}
