<template>
  <div v-if="!loading && landingPage" :style="rootStyles">
    <!-- Hero Section -->
    <section class="hero-section relative min-h-screen flex items-center justify-center" :style="heroStyles">
      <div class="container mx-auto px-6 py-20 text-center" :style="{ textAlign: landingPage.hero.alignment }">
        <h1 class="text-5xl md:text-7xl font-bold mb-6" :style="{ color: landingPage.theme.textColor }">
          {{ landingPage.hero.title }}
        </h1>
        <p class="text-xl md:text-2xl mb-12 opacity-90" :style="{ color: landingPage.theme.textColor }">
          {{ landingPage.hero.subtitle }}
        </p>

        <!-- Hero CTAs -->
        <div v-if="heroCTAs.length > 0" class="flex flex-wrap gap-4 justify-center">
          <a
            v-for="(cta, index) in heroCTAs"
            :key="index"
            :href="getCTAUrl(cta)"
            :class="getCTAClasses(cta)"
            :style="getCTAStyles(cta)"
          >
            {{ cta.text }}
          </a>
        </div>
      </div>
    </section>

    <!-- Content Sections -->
    <section
      v-for="section in visibleSections"
      :key="section.id"
      class="py-16 md:py-24"
      :style="{
        backgroundColor: section.backgroundColor || landingPage.theme.backgroundColor,
        color: section.textColor || landingPage.theme.textColor,
      }"
    >
      <div class="container mx-auto px-6">
        <!-- Section Title -->
        <h2 v-if="section.title" class="text-3xl md:text-4xl font-bold mb-8 text-center">
          {{ section.title }}
        </h2>

        <!-- Text Section -->
        <!-- eslint-disable vue/no-v-html -->
        <div
          v-if="section.type === 'text' || section.type === 'features' || section.type === 'testimonials'"
          class="prose prose-lg max-w-4xl mx-auto"
          :style="{ color: section.textColor || landingPage.theme.textColor }"
          v-html="section.content"
        />
        <!-- eslint-enable vue/no-v-html -->

        <!-- Image Section -->
        <div v-else-if="section.type === 'image'" class="max-w-4xl mx-auto">
          <img
            v-if="section.images?.[0]"
            :src="section.images[0]"
            :alt="section.title || 'Image'"
            class="w-full h-auto rounded-xl shadow-lg"
          />
        </div>

        <!-- Gallery Section -->
        <div v-else-if="section.type === 'gallery'" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div
            v-for="(img, imgIndex) in section.images"
            :key="imgIndex"
            class="aspect-square overflow-hidden rounded-lg"
          >
            <img
              :src="img"
              :alt="`Gallery image ${imgIndex + 1}`"
              class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
            />
          </div>
        </div>

        <!-- Custom HTML Section -->
        <!-- eslint-disable-next-line vue/no-v-html -->
        <div v-else-if="section.type === 'custom'" class="max-w-4xl mx-auto" v-html="section.content" />

        <!-- Section CTAs -->
        <div v-if="getSectionCTAs(section.id).length > 0" class="mt-8 flex flex-wrap gap-4 justify-center">
          <a
            v-for="(cta, ctaIndex) in getSectionCTAs(section.id)"
            :key="ctaIndex"
            :href="getCTAUrl(cta)"
            :class="getCTAClasses(cta)"
            :style="getCTAStyles(cta)"
          >
            {{ cta.text }}
          </a>
        </div>
      </div>
    </section>

    <!-- Form Section -->
    <section
      v-if="landingPage.form.enabled"
      class="py-20"
      :style="{ backgroundColor: landingPage.theme.backgroundColor }"
    >
      <div class="container mx-auto px-6 max-w-2xl">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
          <h2 class="text-3xl font-bold mb-4" :style="{ color: landingPage.theme.primaryColor }">
            {{ landingPage.form.title }}
          </h2>
          <p v-if="landingPage.form.description" class="text-gray-600 mb-8">
            {{ landingPage.form.description }}
          </p>

          <form class="space-y-6" @submit.prevent="handleFormSubmit">
            <div v-for="field in landingPage.form.fields" :key="field.name">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                {{ field.label }}
                <span v-if="field.required" class="text-red-500">*</span>
              </label>

              <textarea
                v-if="field.type === 'textarea'"
                :name="field.name"
                :placeholder="field.placeholder"
                :required="field.required"
                rows="4"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-opacity-50"
                :style="{ '--tw-ring-color': landingPage.theme.primaryColor }"
              ></textarea>

              <select
                v-else-if="field.type === 'select'"
                :name="field.name"
                :required="field.required"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-opacity-50"
                :style="{ '--tw-ring-color': landingPage.theme.primaryColor }"
              >
                <option value="">{{ field.placeholder || 'Válasszon...' }}</option>
                <option v-for="option in field.options" :key="option" :value="option">
                  {{ option }}
                </option>
              </select>

              <input
                v-else
                :type="field.type"
                :name="field.name"
                :placeholder="field.placeholder"
                :required="field.required"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-opacity-50"
                :style="{ '--tw-ring-color': landingPage.theme.primaryColor }"
              />
            </div>

            <button
              type="submit"
              class="w-full py-4 px-8 rounded-lg font-semibold text-white text-lg transition-all hover:opacity-90"
              :style="{
                backgroundColor: landingPage.theme.primaryColor,
              }"
            >
              {{ landingPage.form.submitButtonText }}
            </button>
          </form>
        </div>
      </div>
    </section>

    <!-- Footer CTAs -->
    <section v-if="footerCTAs.length > 0" class="py-20" :style="{ backgroundColor: landingPage.theme.primaryColor }">
      <div class="container mx-auto px-6 text-center">
        <div class="flex flex-wrap gap-4 justify-center">
          <a
            v-for="(cta, index) in footerCTAs"
            :key="index"
            :href="getCTAUrl(cta)"
            :class="getCTAClasses(cta)"
            :style="getCTAStyles(cta)"
          >
            {{ cta.text }}
          </a>
        </div>
      </div>
    </section>

    <!-- Preview Banner -->
    <div class="fixed bottom-0 left-0 right-0 bg-black text-white py-3 px-6 flex items-center justify-between z-50">
      <div class="flex items-center gap-2">
        <Icon name="i-lucide-eye" class="w-5 h-5" />
        <span class="font-medium">Előnézet mód</span>
      </div>
      <button class="px-4 py-2 bg-white text-black rounded-lg hover:bg-gray-100 transition" @click="closePreview">
        Bezárás
      </button>
    </div>
  </div>

  <!-- Loading -->
  <div v-else-if="loading" class="flex items-center justify-center min-h-screen">
    <div class="text-center">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
      <p class="text-gray-500">Előnézet betöltése...</p>
    </div>
  </div>

  <!-- Error -->
  <div v-else class="flex items-center justify-center min-h-screen">
    <div class="text-center">
      <Icon name="i-lucide-alert-circle" class="w-12 h-12 text-red-500 mx-auto mb-4" />
      <p class="text-gray-500">Nem sikerült betölteni az előnézetet</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { LandingPage, LandingPageCTA } from '~/types/landing-page';

definePageMeta({
  layout: false,
});

const route = useRoute();
const { fetchLandingPage } = useLandingPages();

const landingPageId = computed(() => route.params.id as string);
const loading = ref(true);
const landingPage = ref<LandingPage | null>(null);

// Load landing page
const loadLandingPage = async () => {
  loading.value = true;
  try {
    landingPage.value = await fetchLandingPage(landingPageId.value);
  } catch (err) {
    console.error('Failed to load landing page:', err);
  } finally {
    loading.value = false;
  }
};

// Computed styles
const rootStyles = computed(() => {
  if (!landingPage.value) return {};
  return {
    fontFamily: landingPage.value.theme.fontFamily,
    backgroundColor: landingPage.value.theme.backgroundColor,
    color: landingPage.value.theme.textColor,
  };
});

const heroStyles = computed(() => {
  if (!landingPage.value) return {};

  const { hero, theme } = landingPage.value;

  let background = theme.backgroundColor;

  if (hero.backgroundType === 'gradient' && hero.gradientFrom && hero.gradientTo) {
    background = `linear-gradient(135deg, ${hero.gradientFrom}, ${hero.gradientTo})`;
  } else if (hero.backgroundType === 'image' && hero.backgroundImage) {
    background = `url(${hero.backgroundImage})`;
    return {
      background,
      backgroundSize: 'cover',
      backgroundPosition: 'center',
    };
  }

  return { background };
});

// Visible sections (sorted by order, only visible ones)
const visibleSections = computed(() => {
  if (!landingPage.value?.sections) return [];
  return landingPage.value.sections.filter((s) => s.visible).sort((a, b) => a.order - b.order);
});

// CTAs by position
const heroCTAs = computed(() => {
  if (!landingPage.value) return [];
  return landingPage.value.ctas.filter((cta) => cta.position === 'hero');
});

const footerCTAs = computed(() => {
  if (!landingPage.value) return [];
  return landingPage.value.ctas.filter((cta) => cta.position === 'footer');
});

// Section CTAs (for future use - can link CTAs to specific sections)
const getSectionCTAs = (_sectionId: string) => {
  if (!landingPage.value) return [];
  return landingPage.value.ctas.filter((cta) => cta.position === 'section');
};

// CTA utilities
const getCTAUrl = (cta: LandingPageCTA) => {
  // In a real implementation, this would handle targeting rules
  // based on URL parameters, user segments, etc.
  return cta.url;
};

const getCTAClasses = (cta: LandingPageCTA) => {
  const classes = ['inline-block', 'font-semibold', 'transition-all', 'hover:opacity-90'];

  // Size
  if (cta.size === 'sm') {
    classes.push('px-6', 'py-2', 'text-sm');
  } else if (cta.size === 'lg') {
    classes.push('px-10', 'py-4', 'text-lg');
  } else {
    classes.push('px-8', 'py-3', 'text-base');
  }

  // Style
  if (cta.style === 'outline') {
    classes.push('border-2', 'rounded-lg');
  } else {
    classes.push('rounded-lg');
  }

  return classes;
};

const getCTAStyles = (cta: LandingPageCTA) => {
  if (!landingPage.value) return {};

  const { theme } = landingPage.value;
  const styles: Record<string, string> = {};

  if (cta.style === 'primary') {
    styles.backgroundColor = theme.primaryColor;
    styles.color = '#ffffff';
  } else if (cta.style === 'secondary') {
    styles.backgroundColor = theme.secondaryColor;
    styles.color = '#ffffff';
  } else if (cta.style === 'outline') {
    styles.borderColor = theme.primaryColor;
    styles.color = theme.primaryColor;
    styles.backgroundColor = 'transparent';
  }

  return styles;
};

// Form submission
const handleFormSubmit = (event: Event) => {
  event.preventDefault();
  alert('Ez egy előnézet. A form submission nem aktív.');
};

// Close preview
const closePreview = () => {
  window.close();
};

// Load on mount
onMounted(() => {
  loadLandingPage();
});
</script>

<style scoped>
.hero-section {
  position: relative;
}

.hero-section::before {
  content: '';
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.1);
  pointer-events: none;
}
</style>

<style>
/* Content section prose styles */
.prose h1 {
  font-size: 2.25rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.prose h2 {
  font-size: 1.875rem;
  font-weight: 700;
  margin-bottom: 0.75rem;
}

.prose h3 {
  font-size: 1.5rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.prose p {
  margin-bottom: 1rem;
  line-height: 1.75;
}

.prose ul,
.prose ol {
  margin-bottom: 1rem;
  padding-left: 1.5rem;
}

.prose ul {
  list-style-type: disc;
}

.prose ol {
  list-style-type: decimal;
}

.prose li {
  margin-bottom: 0.25rem;
}

.prose blockquote {
  border-left: 4px solid currentColor;
  padding-left: 1rem;
  font-style: italic;
  opacity: 0.8;
  margin: 1rem 0;
}

.prose pre {
  background-color: #1f2937;
  color: #f3f4f6;
  border-radius: 0.5rem;
  padding: 1rem;
  margin: 1rem 0;
  overflow-x: auto;
}

.prose code {
  background-color: rgba(0, 0, 0, 0.1);
  padding: 0.125rem 0.375rem;
  border-radius: 0.25rem;
  font-size: 0.875rem;
}

.prose pre code {
  background-color: transparent;
  padding: 0;
}

.prose img {
  max-width: 100%;
  height: auto;
  border-radius: 0.5rem;
  margin: 1rem 0;
}

.prose a {
  color: inherit;
  text-decoration: underline;
}

.prose a:hover {
  opacity: 0.8;
}

.prose hr {
  border: 0;
  border-top: 1px solid currentColor;
  opacity: 0.2;
  margin: 2rem 0;
}
</style>
