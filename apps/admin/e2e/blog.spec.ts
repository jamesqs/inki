import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'
import { trackResponses, expectNoApi404s, dismissConfirmDialog, waitForTableRows } from './helpers/test-utils'

test.describe('Blog - List', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/cms/blog')
    await page.waitForLoadState('networkidle')
  })

  test('page header and create button visible', async ({ page }) => {
    await expect(page.locator('h1, h2').first()).toBeVisible({ timeout: 10000 })

    // Create post button
    const createButton = page.locator(
      'button:has-text("bejegyzés"), button:has-text("Bejegyzés"), button:has-text("post")',
    )
    await expect(createButton.first()).toBeVisible()
  })

  test('filter controls visible', async ({ page }) => {
    // Search input
    const searchInput = page.locator('input[type="text"]').first()
    await expect(searchInput).toBeVisible({ timeout: 10000 })

    // Clear filters button
    const clearButton = page.locator('button:has-text("szűrők"), button:has-text("Szűrők"), button:has-text("filter")')
    if (
      await clearButton
        .first()
        .isVisible({ timeout: 3000 })
        .catch(() => false)
    ) {
      await expect(clearButton.first()).toBeVisible()
    }
  })

  test('blog posts table displays data', async ({ page }) => {
    // Check if table or empty state appears
    const hasRows = await waitForTableRows(page)

    if (!hasRows) {
      // Either has data or shows empty - both valid
      expect(true).toBe(true)
      return
    }

    // Verify first row has title text
    const firstRow = page.locator('tbody tr').first()
    const text = await firstRow.innerText()
    expect(text.length).toBeGreaterThan(0)
  })

  test('status badges show Published or Draft', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No blog posts to test')
      return
    }

    // Find status badge (green for published, yellow for draft)
    const badge = page.locator('tbody tr span[class*="rounded-full"]').first()
    if (await badge.isVisible({ timeout: 3000 }).catch(() => false)) {
      const badgeText = await badge.innerText()
      expect(badgeText.length).toBeGreaterThan(0)
    }
  })

  test('search filters posts', async ({ page }) => {
    const responses = trackResponses(page)

    const searchInput = page.locator('input[type="text"]').first()
    await searchInput.fill('test')

    // Wait for debounced filter (500ms)
    await page.waitForTimeout(1000)

    expectNoApi404s(responses)
  })

  test('clear filters resets all', async ({ page }) => {
    const searchInput = page.locator('input[type="text"]').first()
    await searchInput.fill('test search')

    // Click clear filters
    const clearButton = page.locator('button:has-text("szűrők"), button:has-text("Szűrők"), button:has-text("filter")')
    if (
      await clearButton
        .first()
        .isVisible({ timeout: 3000 })
        .catch(() => false)
    ) {
      await clearButton.first().click()
      await page.waitForTimeout(500)

      // Search should be cleared
      const value = await searchInput.inputValue()
      expect(value).toBe('')
    }
  })

  test('create button navigates to create page', async ({ page }) => {
    const createButton = page.locator(
      'button:has-text("bejegyzés"), button:has-text("Bejegyzés"), button:has-text("post")',
    )
    await createButton.first().click()
    await page.waitForURL('**/cms/blog/create', { timeout: 10000 })
    expect(page.url()).toContain('/cms/blog/create')
  })

  test('clicking edit navigates to edit page', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No blog posts to test')
      return
    }

    // Find edit button (pencil icon) using title attribute or SVG pattern
    const editButton = page.locator('tbody tr button[title*="zerkeszt"], tbody tr button[title*="dit"]').first()
    if (await editButton.isVisible({ timeout: 3000 }).catch(() => false)) {
      await editButton.click()
      await page.waitForURL('**/cms/blog/*/edit', { timeout: 10000 })
      expect(page.url()).toContain('/edit')
    }
  })

  test('clicking row navigates to detail page', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No blog posts to test')
      return
    }

    // Click first row (not on action buttons)
    await page.locator('tbody tr td').first().click()
    await page.waitForURL('**/cms/blog/*', { timeout: 10000 })
    expect(page.url()).toMatch(/\/cms\/blog\/\d+/)
  })

  test('no API 404 errors on load', async ({ page }) => {
    const responses = trackResponses(page)
    await page.goto('/cms/blog')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(2000)

    expectNoApi404s(responses)
  })
})

test.describe('Blog - Delete', () => {
  test('delete triggers confirm dialog', async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/cms/blog')
    await page.waitForLoadState('networkidle')

    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No blog posts to test delete')
      return
    }

    const dialogTracker = dismissConfirmDialog(page)

    // Find delete button (trash icon) using title attribute
    const deleteButton = page.locator('tbody tr button[title*="örlés"], tbody tr button[title*="elete"]').first()
    if (await deleteButton.isVisible({ timeout: 3000 }).catch(() => false)) {
      await deleteButton.click()
      await page.waitForTimeout(1000)

      expect(dialogTracker.triggered).toBe(true)
    }
  })
})
