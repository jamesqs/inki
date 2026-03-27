import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'

test.describe('Authentication', () => {
  test.describe('Login page', () => {
    test('login form exists with email, password and submit button', async ({ page }) => {
      await page.goto('/login')
      await page.waitForLoadState('networkidle')

      // Check page heading
      await expect(page.locator('h2:has-text("Bejelentkezés")')).toBeVisible()

      // Check email input
      const emailInput = page.locator('input[type="email"]')
      await expect(emailInput).toBeVisible()

      // Check password input
      const passwordInput = page.locator('input[type="password"]')
      await expect(passwordInput).toBeVisible()

      // Check submit button
      const submitButton = page.locator('button[type="submit"]:has-text("Bejelentkezés")')
      await expect(submitButton).toBeVisible()
    })

    test('shows error with invalid credentials', async ({ page }) => {
      await page.goto('/login')
      await page.waitForLoadState('networkidle')

      // Fill in invalid credentials
      await page.fill('input[type="email"]', 'invalid@example.com')
      await page.fill('input[type="password"]', 'wrongpassword')

      // Submit the form
      await page.click('button[type="submit"]')

      // Wait for the error message to appear
      // The login page shows error in a red container with class bg-red-50
      const errorContainer = page.locator('.bg-red-50, .bg-red-900\\/20')
      await expect(errorContainer).toBeVisible({ timeout: 10000 })

      // Should still be on login page
      expect(page.url()).toContain('/login')
    })

    test('logs in with valid credentials and redirects to dashboard', async ({ page }) => {
      await page.goto('/login')
      await page.waitForLoadState('networkidle')

      // Fill in valid credentials
      await page.fill('input[type="email"]', 'admin@inki.hu')
      await page.fill('input[type="password"]', 'password')

      // Submit the form
      await page.click('button[type="submit"]')

      // Wait for navigation away from login
      await page.waitForURL((url) => !url.pathname.includes('/login'), { timeout: 10000 })

      // Should be on the dashboard (root)
      const currentUrl = new URL(page.url())
      expect(currentUrl.pathname).toBe('/')
    })
  })

  test.describe('Auth redirect', () => {
    test('redirects to /login when accessing protected page without auth', async ({ page }) => {
      // Clear any existing auth state
      await page.goto('/login')
      await page.evaluate(() => {
        localStorage.clear()
        sessionStorage.clear()
      })

      // Try to access a protected page
      await page.goto('/ingatlan')
      await page.waitForLoadState('networkidle')

      // Should be redirected to login
      expect(page.url()).toContain('/login')
    })

    test('redirects to /login for other protected pages without auth', async ({ page }) => {
      // Clear any existing auth state
      await page.goto('/login')
      await page.evaluate(() => {
        localStorage.clear()
        sessionStorage.clear()
      })

      // Try to access a different protected page
      await page.goto('/companies')
      await page.waitForLoadState('networkidle')

      // Should be redirected to login
      expect(page.url()).toContain('/login')
    })
  })

  test.describe('Logout', () => {
    test('logs out and redirects to login page', async ({ page }) => {
      // First, ensure we are logged in
      await ensureLoggedIn(page)

      // Verify we are on the dashboard
      const dashboardUrl = new URL(page.url())
      expect(dashboardUrl.pathname).toBe('/')

      // Open the user menu dropdown in the header
      // The user menu button contains a user avatar circle and a chevron
      const userMenuButton = page.locator('header button:has(.rounded-full)')
      await userMenuButton.click()

      // Click the logout button that says "Kijelentkezés"
      const logoutButton = page.locator('button:has-text("Kijelentkezés")')
      await expect(logoutButton).toBeVisible({ timeout: 5000 })
      await logoutButton.click()

      // Wait for redirect to login page
      await page.waitForURL((url) => url.pathname.includes('/login'), { timeout: 10000 })

      // Should be on the login page
      expect(page.url()).toContain('/login')
    })
  })
})
