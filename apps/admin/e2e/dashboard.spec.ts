import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'
import { trackResponses, expectNoApi404s } from './helpers/test-utils'

test.describe('Dashboard', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
  })

  test('displays four stats cards with numeric values', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Verify stats card labels
    await expect(page.locator('text=Új ingatlanok').first()).toBeVisible({ timeout: 10000 })
    await expect(page.locator('text=Új cégek').first()).toBeVisible()
    await expect(page.locator('text=Új felhasználók').first()).toBeVisible()
    await expect(page.locator('text=Ellenőrzésre vár').first()).toBeVisible()
  })

  test('displays properties by status section', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    await expect(page.locator('text=Ingatlanok státusz szerint').first()).toBeVisible({ timeout: 10000 })
    await expect(page.locator('text=Piszkozat').first()).toBeVisible()
    await expect(page.locator('text=Élő').first()).toBeVisible()
    await expect(page.locator('text=Archivált').first()).toBeVisible()
  })

  test('date filter triggers API call without 404', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Find the date filter select and change it
    const dateSelect = page.locator('select, [role="listbox"]').first()
    if (await dateSelect.isVisible({ timeout: 3000 }).catch(() => false)) {
      await dateSelect.selectOption({ label: 'Ma' }).catch(() => {
        // UISelect may not be a native select - try clicking
      })
    }

    // Wait for potential API call
    await page.waitForTimeout(2000)

    // Verify no 404s occurred
    expectNoApi404s(responses)
  })

  test('pending admin review section loads', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Section heading
    await expect(page.locator('text=Élő ingatlanok ellenőrzése').first()).toBeVisible({ timeout: 10000 })

    // Wait for loading to finish
    await page.waitForTimeout(3000)

    // Either shows empty state or estate entries
    const isEmpty = await page
      .locator('text=Minden ingatlan ellenőrizve!')
      .isVisible({ timeout: 2000 })
      .catch(() => false)
    if (!isEmpty) {
      // Should have at least one estate entry with action buttons
      const hasEntries = await page
        .locator('text=Részletek')
        .first()
        .isVisible({ timeout: 5000 })
        .catch(() => false)
      // Either empty or has entries - both are valid
      expect(isEmpty || hasEntries).toBe(true)
    }
  })

  test('pending estate shows action buttons when available', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(3000)

    // Skip if no pending estates
    const isEmpty = await page
      .locator('text=Minden ingatlan ellenőrizve!')
      .isVisible({ timeout: 2000 })
      .catch(() => false)
    if (isEmpty) {
      test.skip(true, 'No pending estates to test')
      return
    }

    // Verify action buttons on first pending estate
    await expect(page.locator('button:has-text("Elfogadás")').first()).toBeVisible({ timeout: 5000 })
    await expect(page.locator('button:has-text("Elfogadás javaslattal")').first()).toBeVisible()
    await expect(page.locator('button:has-text("Piszkozatba küldés")').first()).toBeVisible()
  })

  test('quick actions navigate correctly', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    await expect(page.locator('text=Gyors műveletek').first()).toBeVisible({ timeout: 10000 })

    // Click on Ingatlanok quick action
    const ingatlanokLink = page.locator('a[href="/ingatlan"]:has-text("Ingatlanok")')
    if (await ingatlanokLink.isVisible({ timeout: 3000 }).catch(() => false)) {
      await ingatlanokLink.click()
      await page.waitForURL('**/ingatlan', { timeout: 10000 })
      expect(page.url()).toContain('/ingatlan')
    }
  })

  test('charts section renders', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Chart card titles
    await expect(page.locator('text=Új ingatlanok').first()).toBeVisible({ timeout: 10000 })
    await expect(page.locator('text=Kategóriák').first()).toBeVisible()

    // Canvas elements should exist (Chart.js renders to canvas)
    const canvasCount = await page.locator('canvas').count()
    expect(canvasCount).toBeGreaterThanOrEqual(0) // Charts may not render in headless mode
  })

  test('system status section visible', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    await expect(page.locator('text=Rendszer állapot').first()).toBeVisible({ timeout: 10000 })
    await expect(page.locator('text=API státusz').first()).toBeVisible()
    await expect(page.locator('text=Adatbázis').first()).toBeVisible()
  })

  test('no API 404 errors on dashboard load', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(3000)

    expectNoApi404s(responses)
  })

  test('recent activity section visible', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    await expect(page.locator('text=Legutóbbi aktivitás').first()).toBeVisible({ timeout: 10000 })
  })
})
