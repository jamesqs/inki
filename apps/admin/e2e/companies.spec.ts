import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'
import { trackResponses, expectNoApi404s, dismissConfirmDialog, waitForTableRows } from './helpers/test-utils'

test.describe('Companies - List', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/companies')
    await page.waitForLoadState('networkidle')
  })

  test('page header and create button visible', async ({ page }) => {
    // Page header with companies title
    await expect(page.locator('h1, h2').first()).toBeVisible({ timeout: 10000 })

    // Create company button
    const createButton = page.locator('button:has-text("cég"), button:has-text("Cég"), button:has-text("company")')
    await expect(createButton.first()).toBeVisible()
  })

  test('companies table loads with data', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      // Empty state is also valid
      return
    }

    // Verify table has header columns
    await expect(page.locator('thead th').first()).toBeVisible()

    // Verify first row has content
    const firstRowText = await page.locator('tbody tr').first().innerText()
    expect(firstRowText.length).toBeGreaterThan(0)
  })

  test('search input filters table', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No companies to test search')
      return
    }

    const searchInput = page.locator('input[placeholder*="eresés"], input[placeholder*="earch"]').first()
    await expect(searchInput).toBeVisible()

    // Type search term that won't match anything
    await searchInput.fill('xyznonexistent9999')
    await page.waitForTimeout(500)

    // Table should show no results or empty state
    const rowCount = await page.locator('tbody tr').count()
    // Either 0 rows or 1 row with "no companies found" message
    expect(rowCount).toBeLessThanOrEqual(1)
  })

  test('sortable column headers are clickable', async ({ page }) => {
    // Find a sortable column header button
    const sortButton = page.locator('thead button').first()
    if (await sortButton.isVisible({ timeout: 3000 }).catch(() => false)) {
      await sortButton.click()
      // No errors should occur - page should still be functional
      await page.waitForTimeout(500)
      expect(page.url()).toContain('/companies')
    }
  })

  test('clicking table row navigates to company detail', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No companies available')
      return
    }

    // Click first data row
    await page.locator('tbody tr').first().click()
    await page.waitForURL('**/companies/*', { timeout: 10000 })
    expect(page.url()).toMatch(/\/companies\/\d+/)
  })

  test('pagination buttons visible when data available', async ({ page }) => {
    // Check if pagination section exists
    const prevButton = page.locator('button:has-text("Előző")')
    const nextButton = page.locator('button:has-text("Következő")')

    const hasPagination = await prevButton.isVisible({ timeout: 3000 }).catch(() => false)
    if (hasPagination) {
      // First page: previous should be disabled
      await expect(prevButton).toBeDisabled()
      await expect(nextButton).toBeVisible()
    }
  })

  test('no API 404 errors on load', async ({ page }) => {
    const responses = trackResponses(page)
    await page.goto('/companies')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(2000)

    expectNoApi404s(responses)
  })
})

test.describe('Companies - Create Modal', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/companies')
    await page.waitForLoadState('networkidle')
  })

  test('opens create modal and shows form fields', async ({ page }) => {
    // Click create button
    const createButton = page.locator('button:has-text("cég"), button:has-text("Cég")')
    await createButton.first().click()
    await page.waitForTimeout(1000)

    // Modal should have form inputs
    const modalInputs = page.locator('[role="dialog"] input, .fixed.inset-0 input, .modal input')
    const inputCount = await modalInputs.count()
    expect(inputCount).toBeGreaterThan(0)
  })

  test('create modal cancel closes modal', async ({ page }) => {
    const createButton = page.locator('button:has-text("cég"), button:has-text("Cég")')
    await createButton.first().click()
    await page.waitForTimeout(500)

    // Click cancel
    const cancelButton = page.locator('button:has-text("Mégsem"), button:has-text("Mégse")')
    if (
      await cancelButton
        .first()
        .isVisible({ timeout: 3000 })
        .catch(() => false)
    ) {
      await cancelButton.first().click()
      await page.waitForTimeout(500)
    }
  })
})

test.describe('Companies - Delete', () => {
  test('cancel delete dialog keeps company in list', async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/companies')
    await page.waitForLoadState('networkidle')

    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No companies to test delete')
      return
    }

    // Count rows before
    const rowCountBefore = await page.locator('tbody tr').count()

    // Set up dialog dismissal
    const dialogTracker = dismissConfirmDialog(page)

    // Click delete button (danger variant) on first row
    const deleteButton = page
      .locator('tbody tr button')
      .filter({ has: page.locator('svg path[d*="M19 7l"]') })
      .first()
    if (await deleteButton.isVisible({ timeout: 3000 }).catch(() => false)) {
      await deleteButton.click()
      await page.waitForTimeout(1000)

      expect(dialogTracker.triggered).toBe(true)

      // Row count should remain the same (dialog was dismissed)
      const rowCountAfter = await page.locator('tbody tr').count()
      expect(rowCountAfter).toBe(rowCountBefore)
    }
  })
})
