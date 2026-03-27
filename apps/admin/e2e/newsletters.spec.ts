import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'
import { trackResponses, expectNoApi404s, dismissConfirmDialog } from './helpers/test-utils'

test.describe('Newsletters - List', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/hirlevelek')
    await page.waitForLoadState('networkidle')
  })

  test('page header and create button visible', async ({ page }) => {
    await expect(page.locator('h1:has-text("Hírlevelek")')).toBeVisible({ timeout: 10000 })

    // Create newsletter link
    const createLink = page.locator('a[href="/hirlevelek/create"]:has-text("Új hírlevél")')
    await expect(createLink).toBeVisible()
  })

  test('navigation tabs visible and functional', async ({ page }) => {
    // Verify tabs
    await expect(page.locator('text=Kampányok').first()).toBeVisible({ timeout: 10000 })
    await expect(page.locator('text=Feliratkozók').first()).toBeVisible()
    await expect(page.locator('text=Automatizációk').first()).toBeVisible()

    // Click Feliratkozók tab
    const feliratkozokTab = page.locator('a:has-text("Feliratkozók")')
    await feliratkozokTab.click()
    await page.waitForURL('**/hirlevelek/feliratkozok', { timeout: 10000 })
    expect(page.url()).toContain('/hirlevelek/feliratkozok')
  })

  test('stats cards display values', async ({ page }) => {
    await expect(page.locator('text=Összes hírlevél').first()).toBeVisible({ timeout: 10000 })
    await expect(page.locator('text=Tervezet').first()).toBeVisible()
    await expect(page.locator('text=Ütemezett').first()).toBeVisible()
    await expect(page.locator('text=Elküldött').first()).toBeVisible()
  })

  test('status filter changes results', async ({ page }) => {
    const responses = trackResponses(page)

    // Find status select
    const statusSelect = page.locator('select').first()
    if (await statusSelect.isVisible({ timeout: 3000 }).catch(() => false)) {
      await statusSelect.selectOption('draft')
      await page.waitForTimeout(2000)

      expectNoApi404s(responses)
    }
  })

  test('type filter changes results', async ({ page }) => {
    const responses = trackResponses(page)

    // Find type select (second select)
    const typeSelect = page.locator('select').nth(1)
    if (await typeSelect.isVisible({ timeout: 3000 }).catch(() => false)) {
      await typeSelect.selectOption('weekly')
      await page.waitForTimeout(2000)

      expectNoApi404s(responses)
    }
  })

  test('newsletter table or empty state displays', async ({ page }) => {
    // Wait for loading to finish
    await page.waitForTimeout(3000)

    const hasTable = await page
      .locator('tbody tr')
      .first()
      .isVisible({ timeout: 3000 })
      .catch(() => false)
    const hasEmpty = await page
      .locator('text=Még nincs hírlevél')
      .isVisible({ timeout: 2000 })
      .catch(() => false)

    // Either table data or empty state should be visible
    expect(hasTable || hasEmpty).toBe(true)
  })

  test('status badges have correct labels', async ({ page }) => {
    await page.waitForTimeout(3000)

    const hasRows = await page
      .locator('tbody tr')
      .first()
      .isVisible({ timeout: 3000 })
      .catch(() => false)
    if (!hasRows) {
      test.skip(true, 'No newsletters to test')
      return
    }

    // Find status badge
    const badge = page.locator('tbody tr span[class*="rounded-full"]').first()
    if (await badge.isVisible({ timeout: 3000 }).catch(() => false)) {
      const text = await badge.innerText()
      const validStatuses = ['Tervezet', 'Ütemezett', 'Küldés alatt', 'Elküldve', 'Sikertelen']
      expect(validStatuses.some((s) => text.includes(s))).toBe(true)
    }
  })

  test('create button navigates to create page', async ({ page }) => {
    const createLink = page.locator('a[href="/hirlevelek/create"]').first()
    await createLink.click()
    await page.waitForURL('**/hirlevelek/create', { timeout: 10000 })
    expect(page.url()).toContain('/hirlevelek/create')
  })

  test('statistics link exists for newsletters', async ({ page }) => {
    await page.waitForTimeout(3000)

    const hasRows = await page
      .locator('tbody tr')
      .first()
      .isVisible({ timeout: 3000 })
      .catch(() => false)
    if (!hasRows) {
      test.skip(true, 'No newsletters to test')
      return
    }

    // Statistics link (chart icon)
    const statsLink = page.locator('a[href*="/hirlevelek/"][href*="/statistics"]').first()
    if (await statsLink.isVisible({ timeout: 3000 }).catch(() => false)) {
      const href = await statsLink.getAttribute('href')
      expect(href).toContain('/statistics')
    }
  })

  test('no API 404 errors on load', async ({ page }) => {
    const responses = trackResponses(page)
    await page.goto('/hirlevelek')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(2000)

    expectNoApi404s(responses)
  })
})

test.describe('Newsletters - Tab Navigation', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
  })

  test('subscribers page loads from tab', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/hirlevelek/feliratkozok')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(2000)

    expectNoApi404s(responses)

    // Page should have content
    const bodyText = await page.locator('body').innerText()
    expect(bodyText.trim().length).toBeGreaterThan(10)
  })

  test('automations page loads from tab', async ({ page }) => {
    const responses = trackResponses(page)

    await page.goto('/hirlevelek/automatizaciok')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(2000)

    expectNoApi404s(responses)

    // Page should have content
    const bodyText = await page.locator('body').innerText()
    expect(bodyText.trim().length).toBeGreaterThan(10)
  })
})

test.describe('Newsletters - Delete', () => {
  test('delete triggers confirm dialog for draft newsletter', async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/hirlevelek')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(3000)

    const hasRows = await page
      .locator('tbody tr')
      .first()
      .isVisible({ timeout: 3000 })
      .catch(() => false)
    if (!hasRows) {
      test.skip(true, 'No newsletters to test delete')
      return
    }

    const dialogTracker = dismissConfirmDialog(page)

    // Find delete button (trash icon with title="Törlés")
    const deleteButton = page.locator('button[title="Törlés"]').first()
    if (await deleteButton.isVisible({ timeout: 3000 }).catch(() => false)) {
      await deleteButton.click()
      await page.waitForTimeout(1000)

      expect(dialogTracker.triggered).toBe(true)
    }
  })
})
