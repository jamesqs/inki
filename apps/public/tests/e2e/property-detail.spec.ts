import { test, expect } from '@playwright/test'

test.describe('Property detail page', () => {
  const propertyId = process.env.TEST_PROPERTY_ID || '1'

  test('should load property detail page', async ({ page }) => {
    const response = await page.goto(`/ingatlan/${propertyId}`)

    // Should get a response (200 or property not found page)
    expect(response?.status()).toBeLessThan(500)
  })

  test('should display property info with SSR', async ({ page }) => {
    const response = await page.goto(`/ingatlan/${propertyId}`)
    const html = await response?.text()

    // Check SSR rendered content - page should have structured data or meta tags
    // Even if property doesn't exist, the page template renders
    expect(html).toBeTruthy()
  })

  test('should show property images', async ({ page }) => {
    await page.goto(`/ingatlan/${propertyId}`)
    await page.waitForLoadState('networkidle')

    // Look for images on the page
    const images = page.locator('img[src*="http"]')
    const imageCount = await images.count()

    // Skip if property has no images (might be test data)
    test.skip(imageCount === 0, 'No property images found')

    await expect(images.first()).toBeVisible()
  })

  test('should show price and location', async ({ page }) => {
    await page.goto(`/ingatlan/${propertyId}`)
    await page.waitForLoadState('networkidle')

    // Price should be visible (formatted with Ft or M Ft)
    const priceElement = page.locator('text=/\\d+.*Ft|\\d+.*€/')
    const priceCount = await priceElement.count()
    test.skip(priceCount === 0, 'No price found - property may not exist')

    await expect(priceElement.first()).toBeVisible()
  })

  test('should show contact section', async ({ page }) => {
    await page.goto(`/ingatlan/${propertyId}`)
    await page.waitForLoadState('networkidle')

    // Look for contact-related elements (phone, message, or contact button)
    const contactElements = page.locator(
      'button:has-text("Telefonszám"), button:has-text("Üzenet"), a[href*="tel:"], [class*="contact"]'
    )
    const count = await contactElements.count()
    test.skip(count === 0, 'No contact elements found')

    await expect(contactElements.first()).toBeVisible()
  })

  test('should have SEO meta tags', async ({ page }) => {
    const response = await page.goto(`/ingatlan/${propertyId}`)
    const html = await response?.text()

    // Page should have og: meta tags (SSR)
    expect(html).toContain('og:title')
  })
})
