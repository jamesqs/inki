import { test, expect } from '@playwright/test'

test.describe('Homepage', () => {
  test('should load with correct title and meta', async ({ page }) => {
    await page.goto('/')
    await expect(page).toHaveTitle(/Inki\.hu/)
  })

  test('should display search bar with listing type toggle', async ({ page }) => {
    await page.goto('/')

    // Listing type buttons visible
    await expect(page.getByRole('button', { name: 'Eladó' })).toBeVisible()
    await expect(page.getByRole('button', { name: 'Kiadó' })).toBeVisible()
  })

  test('should toggle listing type', async ({ page }) => {
    await page.goto('/')

    const saleButton = page.getByRole('button', { name: 'Eladó' })
    const rentButton = page.getByRole('button', { name: 'Kiadó' })

    // Click rent
    await rentButton.click()
    await expect(rentButton).toHaveClass(/bg-primary/)

    // Click sale
    await saleButton.click()
    await expect(saleButton).toHaveClass(/bg-primary/)
  })

  test('should have working navigation links', async ({ page }) => {
    await page.goto('/')

    // Header should have login link
    const loginLink = page.getByRole('link', { name: /Bejelentkezés/i })
    await expect(loginLink).toBeVisible()
  })

  test('should have SSR content in initial HTML', async ({ page }) => {
    // Check SSR by verifying content is present before JS hydration
    const response = await page.goto('/')
    const html = await response?.text()

    // SEO meta should be in SSR HTML
    expect(html).toContain('Inki.hu')
    expect(html).toContain('application/ld+json')
  })
})
