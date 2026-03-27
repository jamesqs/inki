# Landing Page Frontend Implementation Prompt

## Overview
Implement a public-facing landing page renderer that displays campaign landing pages created through the admin panel. The landing pages are stored as JSON files and contain configuration for hero sections, CTAs, forms, themes, and metadata.

## Data Structure

The landing page JSON structure follows this TypeScript interface:

```typescript
interface LandingPage {
  id: string
  campaignName: string
  slug: string
  status: 'draft' | 'published' | 'archived'

  theme: {
    primaryColor: string
    secondaryColor: string
    backgroundColor: string
    textColor: string
    accentColor: string
    fontFamily: string
  }

  hero: {
    title: string
    subtitle: string
    backgroundImage?: string
    backgroundType: 'image' | 'gradient' | 'solid'
    gradientFrom?: string
    gradientTo?: string
    alignment: 'left' | 'center' | 'right'
  }

  ctas: Array<{
    text: string
    url: string
    targetingRules?: {
      utmSource?: string
      utmCampaign?: string
      userSegment?: string
      customParam?: string
    }
    style: 'primary' | 'secondary' | 'outline'
    size: 'sm' | 'md' | 'lg'
    position: 'hero' | 'section' | 'footer'
  }>

  sections: Array<{
    id: string
    type: 'text' | 'image' | 'features' | 'testimonials' | 'gallery' | 'custom'
    title?: string
    content?: string
    images?: string[]
    backgroundColor?: string
    textColor?: string
    order: number
    visible: boolean
    customHtml?: string
  }>

  form: {
    enabled: boolean
    title: string
    description?: string
    fields: Array<{
      name: string
      type: 'text' | 'email' | 'phone' | 'textarea' | 'select'
      label: string
      placeholder?: string
      required: boolean
      options?: string[]
    }>
    submitButtonText: string
    webhookUrl?: string
    emailNotification?: string
  }

  meta: {
    title: string
    description: string
    keywords?: string[]
    ogImage?: string
    favicon?: string
    customScripts?: {
      head?: string
      bodyStart?: string
      bodyEnd?: string
    }
  }

  createdAt: string
  updatedAt: string
  publishedAt?: string
}
```

## Requirements

### 1. URL Routing
- Landing pages should be accessible via: `/l/[slug]` or `/landing/[slug]`
- Only show pages with `status === 'published'`
- Return 404 for drafts, archived, or non-existent pages
- Support dynamic routing for any slug

### 2. SEO & Meta Tags
Implement proper SEO meta tags:
- `<title>` from `meta.title`
- Meta description from `meta.description`
- Meta keywords from `meta.keywords`
- Open Graph tags (og:title, og:description, og:image)
- Custom favicon from `meta.favicon`
- Inject custom scripts from `meta.customScripts` (head, bodyStart, bodyEnd)

### 3. Hero Section
Render the hero section with:
- **Title & Subtitle**: Display `hero.title` and `hero.subtitle`
- **Background**:
  - If `backgroundType === 'gradient'`: CSS linear-gradient using `gradientFrom` and `gradientTo`
  - If `backgroundType === 'image'`: Background image from `backgroundImage` URL
  - If `backgroundType === 'solid'`: Use `theme.backgroundColor`
- **Text Alignment**: Apply `hero.alignment` (left, center, right)
- **CTAs**: Display all CTAs where `position === 'hero'`

### 4. CTA Button Rendering
For each CTA button:
- **Text**: `cta.text`
- **URL**: `cta.url`
- **Styling**:
  - `style === 'primary'`: Use `theme.primaryColor` background, white text
  - `style === 'secondary'`: Use `theme.secondaryColor` background, white text
  - `style === 'outline'`: Transparent background, border with `theme.primaryColor`, text in `theme.primaryColor`
- **Size**:
  - `size === 'sm'`: Small padding (e.g., px-6 py-2)
  - `size === 'md'`: Medium padding (e.g., px-8 py-3)
  - `size === 'lg'`: Large padding (e.g., px-10 py-4)
- **Position**: Render in appropriate section based on `position` value

### 5. Dynamic CTA Targeting
Implement smart URL targeting based on `targetingRules`:
- Parse URL query parameters (utm_source, utm_campaign, etc.)
- If `targetingRules.utmSource` is set, only show CTA if URL has matching `?utm_source=value`
- If `targetingRules.utmCampaign` is set, only show CTA if URL has matching `?utm_campaign=value`
- If `targetingRules.userSegment` is set, check user segment (cookie, local storage, or session)
- If `targetingRules.customParam` is set, parse as `key=value` and check URL param
- If no targeting rules, always show the CTA
- This allows different CTAs to appear for different traffic sources

**Example**:
```javascript
// URL: /l/summer-campaign?utm_source=google&utm_campaign=summer2025
// CTA with targetingRules: { utmSource: 'google', utmCampaign: 'summer2025' } -> SHOW
// CTA with targetingRules: { utmSource: 'facebook' } -> HIDE
// CTA with no targetingRules -> SHOW
```

### 6. Lead Capture Form
If `form.enabled === true`:
- Render a form section with `form.title` and optional `form.description`
- Generate form fields from `form.fields` array
- Each field should have proper input type, label, placeholder, and required validation
- Submit button with text from `form.submitButtonText`
- On form submission:
  - Validate required fields
  - If `webhookUrl` exists, POST form data as JSON to the webhook
  - If `emailNotification` exists, send email notification (backend implementation)
  - Show success message or redirect
  - Handle errors gracefully

**Form submission payload**:
```json
{
  "landingPageId": "lp_123",
  "slug": "summer-campaign",
  "timestamp": "2025-01-18T12:00:00Z",
  "formData": {
    "name": "John Doe",
    "email": "john@example.com",
    "message": "I'm interested"
  },
  "metadata": {
    "utm_source": "google",
    "utm_campaign": "summer2025",
    "referrer": "https://google.com",
    "userAgent": "Mozilla/5.0..."
  }
}
```

### 7. Custom Sections
Render `sections` array in order (`order` field):
- Only render sections where `visible === true`
- For each section type:
  - **text**: Render title and content
  - **image**: Display images from `images` array
  - **features**: Grid layout of features
  - **testimonials**: Customer testimonials
  - **gallery**: Image gallery
  - **custom**: Inject `customHtml` (sanitize for security!)
- Apply `backgroundColor` and `textColor` per section

### 8. Theme Application
Apply theme colors globally:
- Set CSS variables or inline styles for:
  - `--primary-color`: `theme.primaryColor`
  - `--secondary-color`: `theme.secondaryColor`
  - `--background-color`: `theme.backgroundColor`
  - `--text-color`: `theme.textColor`
  - `--accent-color`: `theme.accentColor`
- Set `font-family` to `theme.fontFamily`

### 9. Responsive Design
- Mobile-first approach
- Hero section should be full viewport height on desktop
- Forms should be centered and max-width on large screens
- CTAs should stack vertically on mobile
- Images should be responsive

### 10. Performance & Loading
- Lazy load images
- Optimize font loading
- Minimize JavaScript bundle size
- Use SSR/SSG for SEO benefits
- Cache landing page data

### 11. Analytics & Tracking
- Track page views
- Track CTA clicks with attributes (position, text, url)
- Track form submissions
- Support custom analytics scripts from `meta.customScripts`

## API Endpoints to Use

### Get Landing Page by Slug
```
GET /api/landing-pages/slug/[slug]
```

**Response**:
```json
{
  "success": true,
  "data": {
    "id": "lp_123",
    "campaignName": "Summer Campaign 2025",
    "slug": "summer-campaign",
    "status": "published",
    ...
  }
}
```

**Error (404)**:
```json
{
  "success": false,
  "statusCode": 404,
  "statusMessage": "Landing page not found"
}
```

## Implementation Checklist

- [ ] Create dynamic route: `/l/[slug]` or `/pages/l/[slug].vue`
- [ ] Fetch landing page data from API by slug
- [ ] Implement SEO meta tags (title, description, OG tags)
- [ ] Render hero section with dynamic background
- [ ] Render CTAs with proper styling and positioning
- [ ] Implement CTA targeting logic based on URL parameters
- [ ] Render lead capture form if enabled
- [ ] Handle form submission (validation, webhook, email)
- [ ] Render custom sections in order
- [ ] Apply theme colors and fonts globally
- [ ] Ensure responsive design for mobile/tablet/desktop
- [ ] Add analytics tracking for views, clicks, submissions
- [ ] Inject custom scripts (head, body)
- [ ] Optimize for performance (lazy loading, caching)
- [ ] Handle error states (404, loading, etc.)

## Example Implementation Snippet (Vue 3)

```vue
<template>
  <div v-if="landingPage" :style="rootStyles">
    <Head>
      <Title>{{ landingPage.meta.title }}</Title>
      <Meta name="description" :content="landingPage.meta.description" />
      <Meta property="og:title" :content="landingPage.meta.title" />
      <Meta property="og:description" :content="landingPage.meta.description" />
      <Meta property="og:image" :content="landingPage.meta.ogImage" />
    </Head>

    <!-- Hero -->
    <section class="hero" :style="heroStyles">
      <div class="container" :style="{ textAlign: landingPage.hero.alignment }">
        <h1>{{ landingPage.hero.title }}</h1>
        <p>{{ landingPage.hero.subtitle }}</p>

        <div class="cta-buttons">
          <a
            v-for="cta in visibleHeroCTAs"
            :key="cta.text"
            :href="cta.url"
            :class="getCtaClasses(cta)"
            :style="getCtaStyles(cta)"
            @click="trackCTAClick(cta)"
          >
            {{ cta.text }}
          </a>
        </div>
      </div>
    </section>

    <!-- Form -->
    <section v-if="landingPage.form.enabled" class="form-section">
      <form @submit.prevent="handleSubmit">
        <h2>{{ landingPage.form.title }}</h2>
        <p v-if="landingPage.form.description">{{ landingPage.form.description }}</p>

        <div v-for="field in landingPage.form.fields" :key="field.name">
          <label>{{ field.label }}</label>
          <input
            v-if="field.type !== 'textarea'"
            :type="field.type"
            :name="field.name"
            :placeholder="field.placeholder"
            :required="field.required"
          />
          <textarea
            v-else
            :name="field.name"
            :placeholder="field.placeholder"
            :required="field.required"
          ></textarea>
        </div>

        <button type="submit">{{ landingPage.form.submitButtonText }}</button>
      </form>
    </section>
  </div>
</template>

<script setup>
const route = useRoute()
const slug = route.params.slug

// Fetch landing page
const { data: landingPage } = await useFetch(`/api/landing-pages/slug/${slug}`)

// Check targeting rules
const visibleHeroCTAs = computed(() => {
  return landingPage.value.ctas
    .filter(cta => cta.position === 'hero')
    .filter(cta => shouldShowCTA(cta))
})

function shouldShowCTA(cta) {
  if (!cta.targetingRules) return true

  const params = new URLSearchParams(window.location.search)

  if (cta.targetingRules.utmSource && params.get('utm_source') !== cta.targetingRules.utmSource) {
    return false
  }

  if (cta.targetingRules.utmCampaign && params.get('utm_campaign') !== cta.targetingRules.utmCampaign) {
    return false
  }

  return true
}

// Form submission
async function handleSubmit(event) {
  const formData = new FormData(event.target)
  const data = Object.fromEntries(formData.entries())

  const payload = {
    landingPageId: landingPage.value.id,
    slug: landingPage.value.slug,
    timestamp: new Date().toISOString(),
    formData: data,
    metadata: {
      utm_source: new URLSearchParams(window.location.search).get('utm_source'),
      utm_campaign: new URLSearchParams(window.location.search).get('utm_campaign'),
      referrer: document.referrer,
      userAgent: navigator.userAgent
    }
  }

  if (landingPage.value.form.webhookUrl) {
    await fetch(landingPage.value.form.webhookUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
  }

  alert('Form submitted successfully!')
}
</script>
```

## Notes
- Sanitize all user-generated content (especially `customHtml` in sections)
- Implement rate limiting on form submissions
- Add CAPTCHA for spam prevention
- Consider A/B testing capabilities for future iterations
- Log all interactions for analytics and optimization
