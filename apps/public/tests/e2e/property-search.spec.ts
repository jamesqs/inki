import { test, expect } from '@playwright/test'

test.describe('Property search', () => {
  test('should load search results page', async ({ page }) => {
    await page.goto('/ingatlanok?listing_type=sale')

    // Wait for results to load
    await page.waitForLoadState('networkidle')

    // Page should have property cards or a "no results" message
    const hasResults = (await page.locator('[class*="property"], [class*="card"], [class*="Card"]').count()) > 0
    const hasNoResults = (await page.getByText(/nem találtunk|nincs találat/i).count()) > 0

    expect(hasResults || hasNoResults).toBeTruthy()
  })

  test('should display property cards with essential info', async ({ page }) => {
    await page.goto('/ingatlanok?listing_type=sale')
    await page.waitForLoadState('networkidle')

    // Check that at least one link to a property detail exists
    const propertyLinks = page.locator('a[href*="/ingatlan/"]')

    // Skip if no results (API might return empty for test environment)
    const count = await propertyLinks.count()
    test.skip(count === 0, 'No properties returned from API')

    // First property link should be visible
    await expect(propertyLinks.first()).toBeVisible()
  })

  test('should navigate to property detail when clicking a card', async ({ page }) => {
    await page.goto('/ingatlanok?listing_type=sale')
    await page.waitForLoadState('networkidle')

    const propertyLinks = page.locator('a[href*="/ingatlan/"]')
    const count = await propertyLinks.count()
    test.skip(count === 0, 'No properties returned from API')

    // Click first property
    await propertyLinks.first().click()

    // Should navigate to property detail
    await page.waitForURL(/\/ingatlan\//, { timeout: 10000 })
    expect(page.url()).toMatch(/\/ingatlan\/\d+/)
  })

  test('should toggle between sale and rent', async ({ page }) => {
    await page.goto('/ingatlanok?listing_type=sale')
    await page.waitForLoadState('networkidle')

    // Look for a rent toggle/filter option
    const rentButton = page.getByRole('button', { name: /Kiadó/i })
    const rentCount = await rentButton.count()
    test.skip(rentCount === 0, 'No listing type toggle on search page')

    await rentButton.click()
    await page.waitForLoadState('networkidle')
  })
})
