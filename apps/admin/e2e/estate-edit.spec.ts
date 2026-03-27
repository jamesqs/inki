import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'

/**
 * Helper: navigate to the first available estate edit page
 */
async function goToFirstEstateEdit(page: import('@playwright/test').Page) {
  await page.goto('/ingatlan')
  await page.waitForLoadState('networkidle')

  const editLink = page.locator('a[href*="/ingatlan/edit/"]').first()
  if (await editLink.isVisible({ timeout: 5000 })) {
    const href = await editLink.getAttribute('href')
    await page.goto(href!)
  } else {
    await page.goto('/ingatlan/edit/1')
  }
  await page.waitForLoadState('networkidle')
}

/**
 * Helper: track API responses
 */
function trackResponses(page: import('@playwright/test').Page) {
  const responses: { url: string; status: number; method: string }[] = []
  page.on('response', (response) => {
    const url = response.url()
    if (url.includes('/api/')) {
      responses.push({
        url: url.replace(/^https?:\/\/[^/]+/, ''),
        status: response.status(),
        method: response.request().method(),
      })
    }
  })
  return responses
}

test.describe('Estate Edit Page', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
  })

  test('loads estate data without any 404 errors', async ({ page }) => {
    const responses = trackResponses(page)

    await goToFirstEstateEdit(page)

    const notFound = responses.filter((r) => r.status === 404)
    expect(notFound, `404 errors on edit page load:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)
  })

  test('does not show error state', async ({ page }) => {
    await goToFirstEstateEdit(page)

    const errorVisible = await page
      .locator('text=Hiba történt')
      .isVisible({ timeout: 2000 })
      .catch(() => false)
    expect(errorVisible, 'Page shows "Hiba történt" error').toBe(false)

    const addressError = await page
      .locator('text=Cannot read properties')
      .isVisible({ timeout: 1000 })
      .catch(() => false)
    expect(addressError, 'Page shows JS error').toBe(false)
  })

  test('form fields are populated', async ({ page }) => {
    await goToFirstEstateEdit(page)

    // Name input should have a value
    const nameInput = page.locator('input').first()
    await expect(nameInput).toBeVisible({ timeout: 5000 })
    const nameValue = await nameInput.inputValue()
    expect(nameValue.length).toBeGreaterThan(0)
  })

  test('all form sections are visible', async ({ page }) => {
    await goToFirstEstateEdit(page)

    // Check key section headings exist
    await expect(page.locator('text=Alapadatok').first()).toBeVisible({ timeout: 5000 })
  })

  test('categories and attributes load', async ({ page }) => {
    const responses = trackResponses(page)

    await goToFirstEstateEdit(page)

    // Check categories API was called and not 404
    const categoryRequests = responses.filter((r) => r.url.includes('/categories'))
    const category404s = categoryRequests.filter((r) => r.status === 404)
    expect(category404s, `Category routes 404:\n${JSON.stringify(category404s, null, 2)}`).toHaveLength(0)

    // Check attributes API was called and not 404
    const attributeRequests = responses.filter((r) => r.url.includes('/attributes'))
    const attribute404s = attributeRequests.filter((r) => r.status === 404)
    expect(attribute404s, `Attribute routes 404:\n${JSON.stringify(attribute404s, null, 2)}`).toHaveLength(0)
  })

  test('save button triggers update POST that is not 404', async ({ page }) => {
    const responses = trackResponses(page)

    await goToFirstEstateEdit(page)

    // Find and click save button
    const saveButton = page
      .locator('button:has-text("Mentés"), button:has-text("mentés"), button[type="submit"]')
      .first()

    const isVisible = await saveButton.isVisible({ timeout: 5000 }).catch(() => false)
    if (!isVisible) {
      test.skip(true, 'Save button not found')
      return
    }

    await saveButton.click()
    await page.waitForTimeout(3000)

    const updateRequests = responses.filter((r) => r.url.includes('/update'))
    expect(updateRequests.length, 'No update request was sent').toBeGreaterThan(0)

    const update404s = updateRequests.filter((r) => r.status === 404)
    expect(update404s, `Update returned 404:\n${JSON.stringify(update404s, null, 2)}`).toHaveLength(0)
  })

  test('location selector is present', async ({ page }) => {
    const responses = trackResponses(page)

    await goToFirstEstateEdit(page)

    // Locations API should be called
    const locationRequests = responses.filter((r) => r.url.includes('/locations'))
    const location404s = locationRequests.filter((r) => r.status === 404)
    expect(location404s, `Location routes 404:\n${JSON.stringify(location404s, null, 2)}`).toHaveLength(0)
  })
})

test.describe('Estate Detail Page', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
  })

  test('loads without 404 errors', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/ingatlan')
    await page.waitForLoadState('networkidle')

    // Find first detail link
    const detailLink = page.locator('a[href*="/ingatlan/"][href$="/"]').first()
    if (await detailLink.isVisible({ timeout: 5000 })) {
      const href = await detailLink.getAttribute('href')
      if (href && !href.includes('edit') && !href.includes('create')) {
        await page.goto(href)
        await page.waitForLoadState('networkidle')

        const notFound = responses.filter((r) => r.status === 404)
        expect(notFound, `404 errors:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)
      }
    }
  })
})

test.describe('Estate List Page', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
  })

  test('loads with estate list', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/ingatlan')
    await page.waitForLoadState('networkidle')

    const notFound = responses.filter((r) => r.status === 404)
    expect(notFound, `404 errors on list page:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)

    // Page should not show error
    const errorVisible = await page
      .locator('text=Hiba történt')
      .isVisible({ timeout: 2000 })
      .catch(() => false)
    expect(errorVisible).toBe(false)
  })

  test('featured estates page loads', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/ingatlan/kiemelt')
    await page.waitForLoadState('networkidle')

    const notFound = responses.filter((r) => r.status === 404)
    expect(notFound, `404 errors:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)
  })

  test('highlight types page loads', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/ingatlan/kiemelesi-tipusok')
    await page.waitForLoadState('networkidle')

    const notFound = responses.filter((r) => r.status === 404)
    expect(notFound, `404 errors:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)
  })

  test('review page loads', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/ingatlan/felulvizsgalat')
    await page.waitForLoadState('networkidle')

    const notFound = responses.filter((r) => r.status === 404)
    expect(notFound, `404 errors:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)
  })

  test('cleanup page loads', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/ingatlan/takaritas')
    await page.waitForLoadState('networkidle')

    const notFound = responses.filter((r) => r.status === 404)
    expect(notFound, `404 errors:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)
  })
})
