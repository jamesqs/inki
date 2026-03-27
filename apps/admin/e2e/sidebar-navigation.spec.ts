import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'

test.describe('Sidebar Navigation', () => {
  test.beforeEach(async ({ page }) => {
    await ensureLoggedIn(page)
  })

  test('sidebar shows logo and branding', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Logo image
    const logo = page.locator('aside img[alt="Inki"]')
    await expect(logo).toBeVisible()

    // Brand text
    const brandText = page.locator('aside:has-text("Inki Admin")')
    await expect(brandText).toBeVisible()
  })

  test('dashboard link navigates to /', async ({ page }) => {
    await page.goto('/users')
    await page.waitForLoadState('networkidle')

    const dashboardLink = page.locator('aside a:has-text("Irányítópult")')
    await dashboardLink.click()

    await page.waitForURL((url) => url.pathname === '/', { timeout: 10000 })
    expect(page.url()).not.toContain('/users')
  })

  test('direct menu links navigate correctly', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Users
    const usersLink = page.locator('aside a:has-text("Felhasználók")')
    await usersLink.click()
    await page.waitForURL('**/users', { timeout: 10000 })
    expect(page.url()).toContain('/users')

    // Companies
    const companiesLink = page.locator('aside a:has-text("Cégek")')
    await companiesLink.click()
    await page.waitForURL('**/companies', { timeout: 10000 })
    expect(page.url()).toContain('/companies')
  })

  test('content menu items navigate correctly', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Blog
    const blogLink = page.locator('aside a:has-text("Blog")')
    await blogLink.click()
    await page.waitForURL('**/cms/blog', { timeout: 10000 })
    expect(page.url()).toContain('/cms/blog')

    // Landing pages
    const landingLink = page.locator('aside a:has-text("Landing oldalak")')
    await landingLink.click()
    await page.waitForURL('**/landing-pages', { timeout: 10000 })
    expect(page.url()).toContain('/landing-pages')
  })

  test('ingatlanok submenu expands and navigates', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Click Ingatlanok submenu button
    const ingatlanButton = page.locator('aside button:has-text("Ingatlanok")')
    await ingatlanButton.click()

    // Verify submenu items appear
    const osszesLink = page.locator('aside a:has-text("Összes")').first()
    await expect(osszesLink).toBeVisible({ timeout: 5000 })

    const ellenorzesreVarLink = page.locator('aside a:has-text("Ellenőrzésre vár")')
    await expect(ellenorzesreVarLink).toBeVisible()

    // Click Összes and verify navigation
    await osszesLink.click()
    await page.waitForURL('**/ingatlan', { timeout: 10000 })
    expect(page.url()).toContain('/ingatlan')
  })

  test('hirlevelek submenu expands and navigates', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Click Hírlevelek submenu button
    const hirlevelekButton = page.locator('aside button:has-text("Hírlevelek")')
    await hirlevelekButton.click()

    // Verify submenu items
    const kampanyokLink = page.locator('aside a:has-text("Kampányok")')
    await expect(kampanyokLink).toBeVisible({ timeout: 5000 })

    const feliratkozokLink = page.locator('aside a:has-text("Feliratkozók")')
    await expect(feliratkozokLink).toBeVisible()

    const automatizaciokLink = page.locator('aside a:has-text("Automatizációk")')
    await expect(automatizaciokLink).toBeVisible()

    const emailSablonokLink = page.locator('aside a:has-text("Email sablonok")')
    await expect(emailSablonokLink).toBeVisible()

    // Navigate
    await kampanyokLink.click()
    await page.waitForURL('**/hirlevelek', { timeout: 10000 })
    expect(page.url()).toContain('/hirlevelek')
  })

  test('settings submenu expands and navigates', async ({ page }) => {
    await page.goto('/')
    await page.waitForLoadState('networkidle')

    // Click Hirdetés adatok submenu button
    const settingsButton = page.locator('aside button:has-text("Hirdetés adatok")')
    await settingsButton.click()

    // Verify submenu items
    const kategoriak = page.locator('aside a:has-text("Kategóriák")')
    await expect(kategoriak).toBeVisible({ timeout: 5000 })

    const alkategoriak = page.locator('aside a:has-text("Alkategóriák")')
    await expect(alkategoriak).toBeVisible()

    const attributumok = page.locator('aside a:has-text("Attribútumok")')
    await expect(attributumok).toBeVisible()

    const megyek = page.locator('aside a:has-text("Megyék")')
    await expect(megyek).toBeVisible()

    const telepulesek = page.locator('aside a:has-text("Települések")')
    await expect(telepulesek).toBeVisible()

    // Navigate to Kategóriák
    await kategoriak.click()
    await page.waitForURL('**/listings/settings/categories', { timeout: 10000 })
    expect(page.url()).toContain('/listings/settings/categories')
  })

  test('active menu item is highlighted', async ({ page }) => {
    await page.goto('/users')
    await page.waitForLoadState('networkidle')

    // The active item should have bg-gray-100 class
    const usersLink = page.locator('aside a:has-text("Felhasználók")')
    await expect(usersLink).toHaveClass(/bg-gray-100/)
  })
})
