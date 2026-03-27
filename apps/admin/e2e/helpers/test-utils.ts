import { type Page, expect } from '@playwright/test'

/**
 * Track all API responses for debugging and assertions.
 * Reusable pattern from estate-edit.spec.ts.
 */
export function trackResponses(page: Page) {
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

/**
 * Assert that no tracked responses returned 404.
 */
export function expectNoApi404s(responses: { url: string; status: number; method: string }[]) {
  const notFound = responses.filter((r) => r.status === 404)
  expect(notFound, `API 404 errors:\n${JSON.stringify(notFound, null, 2)}`).toHaveLength(0)
}

/**
 * Set up page to automatically accept browser confirm() dialogs.
 * Returns a tracker to verify dialogs were triggered.
 */
export function acceptConfirmDialog(page: Page) {
  const tracker = { triggered: false, message: '' }
  page.on('dialog', async (dialog) => {
    tracker.triggered = true
    tracker.message = dialog.message()
    await dialog.accept()
  })
  return tracker
}

/**
 * Set up page to automatically dismiss browser confirm() dialogs.
 * Returns a tracker to verify dialogs were triggered.
 */
export function dismissConfirmDialog(page: Page) {
  const tracker = { triggered: false, message: '' }
  page.on('dialog', async (dialog) => {
    tracker.triggered = true
    tracker.message = dialog.message()
    await dialog.dismiss()
  })
  return tracker
}

/**
 * Wait for table body to have at least one row.
 * Returns true if rows found, false if timeout.
 */
export async function waitForTableRows(page: Page, timeout = 10000): Promise<boolean> {
  try {
    await page.locator('tbody tr').first().waitFor({ state: 'visible', timeout })
    return true
  } catch {
    return false
  }
}
