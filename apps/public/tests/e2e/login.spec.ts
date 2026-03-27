import { test, expect } from '@playwright/test'

test.describe('Login page', () => {
  test('should display login form', async ({ page }) => {
    await page.goto('/login')

    // Form elements visible
    await expect(page.getByLabel('E-mail cím')).toBeVisible()
    await expect(page.getByLabel('Jelszó')).toBeVisible()
    await expect(page.getByRole('button', { name: /Bejelentkezés/i })).toBeVisible()
  })

  test('should have forgot password and register links', async ({ page }) => {
    await page.goto('/login')

    await expect(page.getByRole('link', { name: /Elfelejtett jelszó/i })).toBeVisible()
    await expect(page.getByRole('link', { name: /Regisztrálj most/i })).toBeVisible()
  })

  test('should show Google login button', async ({ page }) => {
    await page.goto('/login')

    await expect(page.getByRole('button', { name: /Google/i })).toBeVisible()
  })

  test('should show error for invalid credentials', async ({ page }) => {
    await page.goto('/login')

    await page.getByLabel('E-mail cím').fill('invalid@example.com')
    await page.getByLabel('Jelszó').fill('wrongpassword')
    await page.getByRole('button', { name: /Bejelentkezés/i }).click()

    // Error message should appear
    await expect(page.locator('[class*="error"], [class*="Error"]').first()).toBeVisible({ timeout: 10000 })
  })

  test('should login successfully with valid credentials', async ({ page, context }) => {
    const email = process.env.TEST_USER_EMAIL
    const password = process.env.TEST_USER_PASSWORD

    test.skip(!email || !password, 'TEST_USER_EMAIL and TEST_USER_PASSWORD required')

    await page.goto('/login')

    await page.getByLabel('E-mail cím').fill(email!)
    await page.getByLabel('Jelszó').fill(password!)
    await page.getByRole('button', { name: /Bejelentkezés/i }).click()

    // Should redirect to dashboard
    await page.waitForURL(/dashboard/, { timeout: 15000 })

    // Auth cookies should be set
    const cookies = await context.cookies()
    const authToken = cookies.find((c) => c.name === 'auth_token')
    expect(authToken).toBeDefined()
    expect(authToken!.value).toBeTruthy()
  })
})
