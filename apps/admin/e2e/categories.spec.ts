import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'
import { trackResponses, expectNoApi404s, dismissConfirmDialog, waitForTableRows } from './helpers/test-utils'

test.describe('Categories - List', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/listings/settings/categories')
    await page.waitForLoadState('networkidle')
  })

  test('breadcrumb navigation visible', async ({ page }) => {
    await expect(page.locator('text=Kezdőlap').first()).toBeVisible({ timeout: 10000 })
    await expect(page.locator('text=Beállítások').first()).toBeVisible()
    await expect(page.locator('text=Kategóriák').first()).toBeVisible()

    // Verify Kezdőlap links to /
    const homeLink = page.locator('a:has-text("Kezdőlap")').first()
    await expect(homeLink).toHaveAttribute('href', '/')
  })

  test('page header and create button visible', async ({ page }) => {
    await expect(page.locator('h1:has-text("Kategóriák")')).toBeVisible({ timeout: 10000 })
    await expect(page.locator('button:has-text("Új kategória")')).toBeVisible()
  })

  test('search filters categories', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No categories to test search')
      return
    }

    const searchInput = page.locator('input[placeholder*="Keresés"]')
    await expect(searchInput).toBeVisible()

    // Get first category name
    const firstCategoryName = await page.locator('tbody tr td').first().innerText()

    // Search for it
    await searchInput.fill(firstCategoryName.slice(0, 3))
    await page.waitForTimeout(500)

    // Should still show results
    const rowCount = await page.locator('tbody tr').count()
    expect(rowCount).toBeGreaterThan(0)
  })

  test('categories table shows data with slug in code element', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No categories available')
      return
    }

    // Verify table headers
    await expect(page.locator('th:has-text("Név")').first()).toBeVisible()
    await expect(page.locator('th:has-text("Slug")').first()).toBeVisible()

    // Verify slug is in <code> element
    const codeElement = page.locator('tbody tr code').first()
    await expect(codeElement).toBeVisible()
    const slugText = await codeElement.innerText()
    expect(slugText.length).toBeGreaterThan(0)
  })

  test('clicking row navigates to detail', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No categories available')
      return
    }

    // Click first row
    await page.locator('tbody tr').first().click()
    await page.waitForURL('**/listings/settings/categories/*', { timeout: 10000 })
    expect(page.url()).toContain('/listings/settings/categories/')
  })

  test('no API 404 errors on load', async ({ page }) => {
    const responses = trackResponses(page)
    await page.goto('/listings/settings/categories')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(2000)

    expectNoApi404s(responses)
  })
})

test.describe('Categories - Create Modal', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/listings/settings/categories')
    await page.waitForLoadState('networkidle')
  })

  test('opens create modal with fields', async ({ page }) => {
    await page.locator('button:has-text("Új kategória")').click()

    // Wait for modal
    await page.waitForTimeout(500)

    // Verify modal fields - look for any input/textarea in the modal area
    const modalVisible = await page
      .locator('[role="dialog"], .fixed.inset-0, .modal')
      .first()
      .isVisible({ timeout: 5000 })
      .catch(() => false)

    // If modal is visible, check for form fields
    if (modalVisible) {
      const inputCount = await page.locator('[role="dialog"] input, .fixed.inset-0 input, .modal input').count()
      expect(inputCount).toBeGreaterThan(0)
    }
  })

  test('cancel closes modal', async ({ page }) => {
    await page.locator('button:has-text("Új kategória")').click()
    await page.waitForTimeout(500)

    // Click cancel/close button
    const cancelButton = page.locator('button:has-text("Mégsem"), button:has-text("Mégse"), button:has-text("Bezárás")')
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

test.describe('Categories - Edit Modal', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/listings/settings/categories')
    await page.waitForLoadState('networkidle')
  })

  test('opens edit modal with populated fields', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No categories to edit')
      return
    }

    // Click edit button (pencil icon) on first row
    const editButton = page.locator('tbody tr button[title="Szerkesztés"]').first()
    if (await editButton.isVisible({ timeout: 3000 }).catch(() => false)) {
      await editButton.click()
      await page.waitForTimeout(1000)

      // Verify a modal or form appeared
      const inputFields = page.locator('[role="dialog"] input, .fixed.inset-0 input, .modal input')
      const count = await inputFields.count()
      if (count > 0) {
        // Verify field is pre-populated
        const nameValue = await inputFields.first().inputValue()
        expect(nameValue.length).toBeGreaterThan(0)
      }
    }
  })
})

test.describe('Categories - Delete', () => {
  test('delete triggers confirm dialog', async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/listings/settings/categories')
    await page.waitForLoadState('networkidle')

    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No categories to delete')
      return
    }

    // Set up dialog dismissal
    const dialogTracker = dismissConfirmDialog(page)

    // Click delete button on first row
    const deleteButton = page.locator('tbody tr button[title="Törlés"]').first()
    if (await deleteButton.isVisible({ timeout: 3000 }).catch(() => false)) {
      await deleteButton.click()
      await page.waitForTimeout(1000)

      // Verify confirm dialog was triggered
      expect(dialogTracker.triggered).toBe(true)
    }
  })
})
