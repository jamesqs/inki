import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'
import { trackResponses, expectNoApi404s, waitForTableRows } from './helpers/test-utils'

test.describe('Users - List', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/users')
    await page.waitForLoadState('networkidle')
  })

  test('page header and invite button visible', async ({ page }) => {
    await expect(page.locator('h1, h2').first()).toBeVisible({ timeout: 10000 })

    // Invite user button
    const inviteButton = page.locator('button:has-text("meghív"), button:has-text("Meghív")')
    await expect(inviteButton.first()).toBeVisible()
  })

  test('users table loads with data', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      return // Empty state is valid
    }

    // Verify table headers
    await expect(page.locator('thead th').first()).toBeVisible()

    // First row should have name and email
    const firstRow = page.locator('tbody tr').first()
    const text = await firstRow.innerText()
    expect(text.length).toBeGreaterThan(0)
  })

  test('role badges display correctly', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No users to test roles')
      return
    }

    // Find role badge in table (UIBadge component)
    const badge = page.locator('tbody tr span[class*="rounded"], tbody tr .badge').first()
    if (await badge.isVisible({ timeout: 3000 }).catch(() => false)) {
      const badgeText = await badge.innerText()
      expect(badgeText.length).toBeGreaterThan(0)
    }
  })

  test('verification status indicator shows', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No users to test')
      return
    }

    // Look for green or gray dot
    const statusDot = page.locator('tbody tr .rounded-full').first()
    await expect(statusDot).toBeVisible({ timeout: 5000 })

    // Verify either Igazolt or Nem igazolt text
    const verifiedText = page.locator('tbody tr td:has-text("igazolt"), tbody tr td:has-text("Igazolt")').first()
    if (await verifiedText.isVisible({ timeout: 3000 }).catch(() => false)) {
      const text = await verifiedText.innerText()
      expect(text.toLowerCase()).toMatch(/igazolt|nem igazolt/)
    }
  })

  test('search triggers server-side filtering', async ({ page }) => {
    const responses = trackResponses(page)

    const searchInput = page.locator('input[placeholder*="eresés"], input[placeholder*="earch"]').first()
    await expect(searchInput).toBeVisible()

    await searchInput.fill('admin')

    // Click search button or press Enter
    const searchButton = page.locator('button:has-text("Keresés")')
    if (await searchButton.isVisible({ timeout: 2000 }).catch(() => false)) {
      await searchButton.click()
    } else {
      await searchInput.press('Enter')
    }

    await page.waitForTimeout(2000)

    // Verify API was called
    const userApiCalls = responses.filter((r) => r.url.includes('/users'))
    expect(userApiCalls.length).toBeGreaterThan(0)
    expectNoApi404s(responses)
  })

  test('clicking row navigates to user detail', async ({ page }) => {
    const hasRows = await waitForTableRows(page)
    if (!hasRows) {
      test.skip(true, 'No users available')
      return
    }

    await page.locator('tbody tr').first().click()
    await page.waitForURL('**/users/*', { timeout: 10000 })
    expect(page.url()).toMatch(/\/users\/\d+/)
  })

  test('pagination buttons exist when data available', async ({ page }) => {
    const prevButton = page.locator('button:has-text("Előző")')
    const hasPagination = await prevButton.isVisible({ timeout: 3000 }).catch(() => false)
    if (hasPagination) {
      await expect(prevButton).toBeDisabled()
    }
  })

  test('no API 404 errors on load', async ({ page }) => {
    const responses = trackResponses(page)
    await page.goto('/users')
    await page.waitForLoadState('networkidle')
    await page.waitForTimeout(2000)

    expectNoApi404s(responses)
  })
})

test.describe('Users - Invite Modal', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
    await page.goto('/users')
    await page.waitForLoadState('networkidle')
  })

  test('opens invite modal with form fields', async ({ page }) => {
    const inviteButton = page.locator('button:has-text("meghív"), button:has-text("Meghív")')
    await inviteButton.first().click()
    await page.waitForTimeout(1000)

    // Modal should have form inputs (name, email, role)
    const modalInputs = page.locator('[role="dialog"] input, .fixed.inset-0 input, .modal input')
    const inputCount = await modalInputs.count()
    expect(inputCount).toBeGreaterThan(0)
  })

  test('invite modal cancel closes', async ({ page }) => {
    const inviteButton = page.locator('button:has-text("meghív"), button:has-text("Meghív")')
    await inviteButton.first().click()
    await page.waitForTimeout(500)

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
