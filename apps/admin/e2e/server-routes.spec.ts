import { test, expect } from '@playwright/test'
import { ensureLoggedIn } from './helpers/auth'

/**
 * Comprehensive E2E test for ALL server API routes.
 * Verifies that every Nuxt server route is properly registered and does NOT return 404.
 * We accept any non-404 response (401, 403, 422, 500 are all fine -- it means the route exists).
 */

let authToken: string

test.beforeAll(async ({ browser }) => {
  const page = await browser.newPage()
  await ensureLoggedIn(page)

  // Extract token from localStorage
  authToken = await page.evaluate(() => localStorage.getItem('token') || '')
  expect(authToken).toBeTruthy()
  await page.close()
})

/** Standard JSON headers with auth token */
function apiHeaders() {
  return {
    Authorization: `Bearer ${authToken}`,
    Accept: 'application/json',
    'Content-Type': 'application/json',
  }
}

/** Auth headers without Content-Type (for multipart/form-data) */
function authOnlyHeaders() {
  return {
    Authorization: `Bearer ${authToken}`,
    Accept: 'application/json',
  }
}

// ---------------------------------------------------------------------------
// Auth
// ---------------------------------------------------------------------------
test.describe('Auth', () => {
  test('POST /api/auth/login - login (expect 401/422, not 404)', async ({ request }) => {
    const response = await request.post('/api/auth/login', {
      headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
      data: { email: 'test@test.com', password: 'x' },
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/auth/user - current user', async ({ request }) => {
    const response = await request.get('/api/auth/user', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Estates
// ---------------------------------------------------------------------------
test.describe('Estates', () => {
  test('GET /api/estates - public list', async ({ request }) => {
    const response = await request.get('/api/estates', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/admin - admin list', async ({ request }) => {
    const response = await request.get('/api/estates/admin', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/1 - single estate', async ({ request }) => {
    const response = await request.get('/api/estates/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/pending-review', async ({ request }) => {
    const response = await request.get('/api/estates/pending-review', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/pending', async ({ request }) => {
    const response = await request.get('/api/estates/pending', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/featured', async ({ request }) => {
    const response = await request.get('/api/estates/featured', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/counts', async ({ request }) => {
    const response = await request.get('/api/estates/counts', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/cleanup', async ({ request }) => {
    const response = await request.get('/api/estates/cleanup', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates - create (expect 4xx, not 404)', async ({ request }) => {
    const response = await request.post('/api/estates', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/1/update - form data update', async ({ request }) => {
    const response = await request.post('/api/estates/1/update', {
      headers: authOnlyHeaders(),
      multipart: { name: 'Test' },
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/1/attributes', async ({ request }) => {
    const response = await request.get('/api/estates/1/attributes', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/estates/1/attributes', async ({ request }) => {
    const response = await request.put('/api/estates/1/attributes', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/estates/1/revisions', async ({ request }) => {
    const response = await request.get('/api/estates/1/revisions', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/1/highlights', async ({ request }) => {
    const response = await request.post('/api/estates/1/highlights', {
      headers: apiHeaders(),
      data: { highlight_type_id: 1 },
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/estates/1/highlights/1', async ({ request }) => {
    const response = await request.delete('/api/estates/1/highlights/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/1/admin-review/approve', async ({ request }) => {
    const response = await request.post('/api/estates/1/admin-review/approve', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/1/admin-review/suggestions', async ({ request }) => {
    const response = await request.post('/api/estates/1/admin-review/suggestions', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/1/admin-review/return-to-draft', async ({ request }) => {
    const response = await request.post('/api/estates/1/admin-review/return-to-draft', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/1/return-to-draft', async ({ request }) => {
    const response = await request.post('/api/estates/1/return-to-draft', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/1/flag-photos', async ({ request }) => {
    const response = await request.post('/api/estates/1/flag-photos', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/estates/1/force', async ({ request }) => {
    const response = await request.delete('/api/estates/1/force', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/featured-order', async ({ request }) => {
    const response = await request.post('/api/estates/featured-order', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/estates/bulk-delete', async ({ request }) => {
    const response = await request.post('/api/estates/bulk-delete', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Blog
// ---------------------------------------------------------------------------
test.describe('Blog', () => {
  test('GET /api/blog', async ({ request }) => {
    const response = await request.get('/api/blog', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/blog - create (expect 4xx, not 404)', async ({ request }) => {
    const response = await request.post('/api/blog', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/blog/1', async ({ request }) => {
    const response = await request.get('/api/blog/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/blog/1', async ({ request }) => {
    const response = await request.put('/api/blog/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/blog/1', async ({ request }) => {
    const response = await request.delete('/api/blog/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/blog/1/media', async ({ request }) => {
    const response = await request.post('/api/blog/1/media', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/blog/1/media', async ({ request }) => {
    const response = await request.delete('/api/blog/1/media', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// News
// ---------------------------------------------------------------------------
test.describe('News', () => {
  test('GET /api/news', async ({ request }) => {
    const response = await request.get('/api/news', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/news', async ({ request }) => {
    const response = await request.post('/api/news', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/news/1', async ({ request }) => {
    const response = await request.get('/api/news/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/news/1', async ({ request }) => {
    const response = await request.put('/api/news/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/news/1', async ({ request }) => {
    const response = await request.delete('/api/news/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Categories
// ---------------------------------------------------------------------------
test.describe('Categories', () => {
  test('GET /api/categories', async ({ request }) => {
    const response = await request.get('/api/categories', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/categories', async ({ request }) => {
    const response = await request.post('/api/categories', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/categories/1', async ({ request }) => {
    const response = await request.get('/api/categories/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/categories/1', async ({ request }) => {
    const response = await request.put('/api/categories/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/categories/1', async ({ request }) => {
    const response = await request.delete('/api/categories/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/categories/1/subcategories', async ({ request }) => {
    const response = await request.get('/api/categories/1/subcategories', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/categories/1/attributes', async ({ request }) => {
    const response = await request.get('/api/categories/1/attributes', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Subcategories
// ---------------------------------------------------------------------------
test.describe('Subcategories', () => {
  test('GET /api/subcategories', async ({ request }) => {
    const response = await request.get('/api/subcategories', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/subcategories', async ({ request }) => {
    const response = await request.post('/api/subcategories', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/subcategories/1', async ({ request }) => {
    const response = await request.get('/api/subcategories/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/subcategories/1', async ({ request }) => {
    const response = await request.put('/api/subcategories/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/subcategories/1', async ({ request }) => {
    const response = await request.delete('/api/subcategories/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/subcategories/1/attributes', async ({ request }) => {
    const response = await request.get('/api/subcategories/1/attributes', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/subcategories/1/attributes', async ({ request }) => {
    const response = await request.put('/api/subcategories/1/attributes', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Attributes
// ---------------------------------------------------------------------------
test.describe('Attributes', () => {
  test('GET /api/attributes', async ({ request }) => {
    const response = await request.get('/api/attributes', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/attributes', async ({ request }) => {
    const response = await request.post('/api/attributes', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/attributes/1', async ({ request }) => {
    const response = await request.get('/api/attributes/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/attributes/1', async ({ request }) => {
    const response = await request.put('/api/attributes/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Locations
// ---------------------------------------------------------------------------
test.describe('Locations', () => {
  test('GET /api/locations', async ({ request }) => {
    const response = await request.get('/api/locations', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/locations', async ({ request }) => {
    const response = await request.post('/api/locations', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/locations/1', async ({ request }) => {
    const response = await request.get('/api/locations/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/locations/1', async ({ request }) => {
    const response = await request.put('/api/locations/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Counties
// ---------------------------------------------------------------------------
test.describe('Counties', () => {
  test('GET /api/counties', async ({ request }) => {
    const response = await request.get('/api/counties', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/counties', async ({ request }) => {
    const response = await request.post('/api/counties', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/counties/1', async ({ request }) => {
    const response = await request.put('/api/counties/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Companies
// ---------------------------------------------------------------------------
test.describe('Companies', () => {
  test('GET /api/companies', async ({ request }) => {
    const response = await request.get('/api/companies', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/companies', async ({ request }) => {
    const response = await request.post('/api/companies', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/companies/1', async ({ request }) => {
    const response = await request.get('/api/companies/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/companies/1', async ({ request }) => {
    const response = await request.put('/api/companies/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/companies/1', async ({ request }) => {
    const response = await request.delete('/api/companies/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/companies/1/users', async ({ request }) => {
    const response = await request.get('/api/companies/1/users', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/companies/1/users', async ({ request }) => {
    const response = await request.post('/api/companies/1/users', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/companies/1/users/1', async ({ request }) => {
    const response = await request.delete('/api/companies/1/users/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Users
// ---------------------------------------------------------------------------
test.describe('Users', () => {
  test('GET /api/users', async ({ request }) => {
    const response = await request.get('/api/users', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/users/invite', async ({ request }) => {
    const response = await request.post('/api/users/invite', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/users/1', async ({ request }) => {
    const response = await request.delete('/api/users/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/users/1/estates', async ({ request }) => {
    const response = await request.get('/api/users/1/estates', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Newsletters
// ---------------------------------------------------------------------------
test.describe('Newsletters', () => {
  test('GET /api/newsletters', async ({ request }) => {
    const response = await request.get('/api/newsletters', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/newsletters', async ({ request }) => {
    const response = await request.post('/api/newsletters', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/newsletters/1', async ({ request }) => {
    const response = await request.get('/api/newsletters/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/newsletters/1', async ({ request }) => {
    const response = await request.put('/api/newsletters/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/newsletters/1', async ({ request }) => {
    const response = await request.delete('/api/newsletters/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/newsletters/1/send', async ({ request }) => {
    const response = await request.post('/api/newsletters/1/send', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/newsletters/1/send-test', async ({ request }) => {
    const response = await request.post('/api/newsletters/1/send-test', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/newsletters/1/statistics', async ({ request }) => {
    const response = await request.get('/api/newsletters/1/statistics', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/newsletters/1/recipients', async ({ request }) => {
    const response = await request.get('/api/newsletters/1/recipients', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Email Templates
// ---------------------------------------------------------------------------
test.describe('Email Templates', () => {
  test('GET /api/email-templates', async ({ request }) => {
    const response = await request.get('/api/email-templates', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/email-templates/1', async ({ request }) => {
    const response = await request.get('/api/email-templates/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/email-templates/1', async ({ request }) => {
    const response = await request.put('/api/email-templates/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/email-templates/1/preview', async ({ request }) => {
    const response = await request.get('/api/email-templates/1/preview', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/email-templates/1/send-test', async ({ request }) => {
    const response = await request.post('/api/email-templates/1/send-test', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Highlights
// ---------------------------------------------------------------------------
test.describe('Highlights', () => {
  test('GET /api/highlights/statistics', async ({ request }) => {
    const response = await request.get('/api/highlights/statistics', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/highlights/fooldali-kiemeles/estates - estates by highlight slug', async ({ request }) => {
    const response = await request.get('/api/highlights/fooldali-kiemeles/estates', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/highlights/1/order', async ({ request }) => {
    const response = await request.post('/api/highlights/1/order', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Media
// ---------------------------------------------------------------------------
test.describe('Media', () => {
  test('POST /api/media/upload', async ({ request }) => {
    const response = await request.post('/api/media/upload', {
      headers: authOnlyHeaders(),
      multipart: { file: { name: 'test.txt', mimeType: 'text/plain', buffer: Buffer.from('test') } },
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/media/1', async ({ request }) => {
    const response = await request.delete('/api/media/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Dashboard
// ---------------------------------------------------------------------------
test.describe('Dashboard', () => {
  test('GET /api/dashboard/statistics', async ({ request }) => {
    const response = await request.get('/api/dashboard/statistics', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Homepage
// ---------------------------------------------------------------------------
test.describe('Homepage', () => {
  test('GET /api/homepage/blocks', async ({ request }) => {
    const response = await request.get('/api/homepage/blocks', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/homepage/blocks', async ({ request }) => {
    const response = await request.post('/api/homepage/blocks', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/homepage/block-types', async ({ request }) => {
    const response = await request.get('/api/homepage/block-types', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/homepage/blocks-reset', async ({ request }) => {
    const response = await request.post('/api/homepage/blocks-reset', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Landing Pages
// ---------------------------------------------------------------------------
test.describe('Landing Pages', () => {
  test('GET /api/landing-pages', async ({ request }) => {
    const response = await request.get('/api/landing-pages', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Projects
// ---------------------------------------------------------------------------
test.describe('Projects', () => {
  test('GET /api/projects', async ({ request }) => {
    const response = await request.get('/api/projects', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/projects', async ({ request }) => {
    const response = await request.post('/api/projects', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/projects/1', async ({ request }) => {
    const response = await request.get('/api/projects/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/projects/1', async ({ request }) => {
    const response = await request.put('/api/projects/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/projects/1', async ({ request }) => {
    const response = await request.delete('/api/projects/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/projects/1/image', async ({ request }) => {
    const response = await request.post('/api/projects/1/image', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/projects/1/image/1', async ({ request }) => {
    const response = await request.delete('/api/projects/1/image/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/projects/1/estate', async ({ request }) => {
    const response = await request.post('/api/projects/1/estate', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/projects/1/estate/1', async ({ request }) => {
    const response = await request.delete('/api/projects/1/estate/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/projects/1/estate/1', async ({ request }) => {
    const response = await request.put('/api/projects/1/estate/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Newsletter Automations
// ---------------------------------------------------------------------------
test.describe('Newsletter Automations', () => {
  test('GET /api/newsletter-automations', async ({ request }) => {
    const response = await request.get('/api/newsletter-automations', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/newsletter-automations', async ({ request }) => {
    const response = await request.post('/api/newsletter-automations', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('GET /api/newsletter-automations/trigger-events', async ({ request }) => {
    const response = await request.get('/api/newsletter-automations/trigger-events', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('PUT /api/newsletter-automations/1', async ({ request }) => {
    const response = await request.put('/api/newsletter-automations/1', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/newsletter-automations/1/toggle', async ({ request }) => {
    const response = await request.post('/api/newsletter-automations/1/toggle', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })

  test('DELETE /api/newsletter-automations/1', async ({ request }) => {
    const response = await request.delete('/api/newsletter-automations/1', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })
})

// ---------------------------------------------------------------------------
// Forms
// ---------------------------------------------------------------------------
test.describe('Forms', () => {
  test('GET /api/forms', async ({ request }) => {
    const response = await request.get('/api/forms', { headers: apiHeaders() })
    expect(response.status()).not.toBe(404)
  })

  test('POST /api/forms', async ({ request }) => {
    const response = await request.post('/api/forms', {
      headers: apiHeaders(),
      data: {},
    })
    expect(response.status()).not.toBe(404)
  })
})
