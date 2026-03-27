<template>
  <div class="pb-32 md:pb-24">
    <!-- Loading State -->
    <div v-if="blogStore.loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- Error State -->
    <div
      v-else-if="blogStore.error"
      class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6"
    >
      <div class="flex">
        <Icon name="i-lucide-alert-circle" class="h-5 w-5 text-red-400 mr-3 mt-0.5" />
        <div>
          <h3 class="text-sm font-medium text-red-800 dark:text-red-400">Hiba a blogbejegyzés betöltésekor</h3>
          <p class="text-sm text-red-700 dark:text-red-300 mt-1">{{ blogStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Edit Form -->
    <div v-else-if="blogPost" class="space-y-6">
      <!-- AI Assistant -->
      <div
        class="fixed bottom-4 left-4 right-4 md:bottom-5 md:left-1/2 md:right-auto md:-translate-x-1/2 bg-black/40 rounded-2xl md:rounded-4xl border border-black/50 p-3 md:p-4 md:max-w-3xl md:w-full backdrop-blur-sm z-50"
      >
        <div class="flex flex-col gap-3">
          <!-- Textarea with icon inside -->
          <div class="flex-1 w-full relative">
            <div class="absolute left-3 md:left-4 top-2 md:top-3 pointer-events-none z-10">
              <div class="w-8 h-8 md:w-10 md:h-10 bg-primary text-white rounded-full flex items-center justify-center">
                <Icon name="i-lucide-sparkles" class="w-4 h-4 md:w-5 md:h-5" />
              </div>
            </div>
            <textarea
              ref="aiTextarea"
              v-model="aiPrompt"
              :placeholder="$t('blog.describe_topic')"
              :disabled="isGenerating"
              class="w-full bg-[#3c3c3c] border border-black text-white rounded-xl md:rounded-2xl pl-12 md:pl-16 pr-3 md:pr-4 py-2 md:py-3 text-sm md:text-base resize-none overflow-y-auto focus:outline-none focus:ring-2 focus:ring-primary/50 disabled:opacity-50 min-h-[48px] md:min-h-[56px] max-h-[120px] md:max-h-[200px] placeholder:text-gray-400"
              @input="autoGrowTextarea"
            />
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center gap-2">
            <UButton
              :loading="isGenerating"
              variant="primary"
              rounded="full"
              size="sm"
              class="flex-1 md:flex-none"
              :disabled="!aiPrompt.trim()"
              @click="generateWithAI"
            >
              <span class="text-xs md:text-sm">{{
                isGenerating ? $t('blog.generating') : $t('blog.generate_content')
              }}</span>
            </UButton>

            <UButton
              v-if="originalBlogPost"
              variant="outline"
              rounded="full"
              size="sm"
              class="flex-1 md:flex-none"
              @click="showPreviousVersion = true"
            >
              <Icon name="i-lucide-history" class="w-3 h-3 mr-1" />
              <span class="text-xs md:text-sm hidden sm:inline">{{ $t('blog.previous_version') }}</span>
            </UButton>

            <UFormSelectMenu
              v-model="aiMode"
              :options="aiModeOptions"
              size="sm"
              :show-label="false"
              class="w-32 md:w-40"
            />
          </div>
        </div>
      </div>
      <!-- Header -->
      <div class="bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
          <div>
            <UButton variant="ghost" size="sm" icon="i-lucide-arrow-left" class="mb-4" @click="goBack">
              Vissza a bejegyzéshez
            </UButton>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Blogbejegyzés szerkesztése</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Blogbejegyzés tartalmának és beállításainak módosítása</p>
          </div>

          <div class="flex items-center gap-3">
            <UButton variant="outline" size="sm" @click="cancelEdit"> Mégse </UButton>
            <UButton :loading="isSubmitting" size="sm" @click="saveBlogPost"> Mentés </UButton>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Basic Information -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Alapadatok</h3>

            <div class="space-y-4">
              <!-- Title -->
              <UFormText
                v-model="form.title"
                label="Cím"
                placeholder="Add meg a blogbejegyzés címét"
                required
                :error="errors.title"
              />

              <!-- Slug -->
              <UFormText
                v-model="form.slug"
                label="Slug"
                placeholder="url-barat-slug"
                hint="A cím URL-barát változata"
              />

              <!-- Excerpt -->
              <UFormTextarea
                v-model="form.excerpt"
                label="Kivonat"
                placeholder="Adj meg egy rövid kivonatot"
                rows="3"
                :maxlength="500"
                hint="Rövid leírás (max. 500 karakter)"
              />
            </div>
          </div>

          <!-- Content -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4 gap-2">
              <div class="flex items-center gap-2 min-w-0">
                <div
                  class="w-8 h-8 md:w-10 md:h-10 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0"
                >
                  <Icon name="i-lucide-file-text" class="w-4 h-4 md:w-5 md:h-5 text-blue-600 dark:text-blue-400" />
                </div>
                <h3 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white truncate">
                  {{ $t('blog.content') }}
                </h3>
              </div>
              <div class="flex items-center gap-1 md:gap-2 flex-shrink-0">
                <UButton
                  v-if="form.content"
                  :loading="isImproving"
                  variant="outline"
                  rounded="full"
                  size="xs"
                  class="hidden sm:flex"
                  @click="improveContent"
                >
                  <Icon name="i-lucide-wand-2" class="w-3 h-3 mr-1" />
                  {{ $t('blog.ai_improve') }}
                </UButton>
                <UButton
                  v-if="form.content"
                  :loading="isImproving"
                  variant="outline"
                  rounded="full"
                  size="xs"
                  class="sm:hidden"
                  @click="improveContent"
                >
                  <Icon name="i-lucide-wand-2" class="w-3 h-3" />
                </UButton>
                <UButton v-if="form.content" variant="ghost" rounded="full" size="xs" @click="clearContent">
                  <Icon name="i-lucide-trash-2" class="w-3 h-3" />
                </UButton>
              </div>
            </div>

            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ $t('blog.content') }} <span class="text-red-500">*</span>
              </label>
              <WysiwygEditor v-model="form.content" :placeholder="$t('blog.write_content_hint')" />
              <p v-if="errors.content" class="text-sm text-red-600 mt-1">{{ errors.content }}</p>
            </div>
          </div>

          <!-- Images -->
          <BlogImageUpload v-model="form.images" :blog-post-id="blogPostId" />

          <!-- FAQ Section -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4 gap-2">
              <div class="flex items-center gap-2 min-w-0">
                <div
                  class="w-8 h-8 md:w-10 md:h-10 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0"
                >
                  <Icon
                    name="i-lucide-help-circle"
                    class="w-4 h-4 md:w-5 md:h-5 text-purple-600 dark:text-purple-400"
                  />
                </div>
                <div class="min-w-0">
                  <h3 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white truncate">
                    Gyakran Ismételt Kérdések
                  </h3>
                  <p class="text-xs text-gray-500 dark:text-gray-400">SEO accordion szekció</p>
                </div>
              </div>
              <UButton
                :loading="isGeneratingFAQs"
                variant="outline"
                rounded="full"
                size="xs"
                :disabled="!form.title || !form.content"
                class="flex-shrink-0"
                @click="generateFAQs"
              >
                <Icon name="i-lucide-sparkles" class="w-3 h-3 mr-1" />
                <span class="hidden sm:inline">AI generálás</span>
                <span class="sm:hidden">AI</span>
              </UButton>
            </div>

            <div class="space-y-3">
              <div
                v-for="(faq, index) in form.faqs"
                :key="index"
                class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 space-y-3"
              >
                <div class="flex items-start justify-between gap-2">
                  <span class="text-xs font-medium text-gray-400 mt-1">{{ index + 1 }}.</span>
                  <div class="flex-1 space-y-3">
                    <UFormText v-model="faq.question" label="Kérdés" placeholder="Írd be a kérdést..." />
                    <UFormTextarea v-model="faq.answer" label="Válasz" placeholder="Írd be a választ..." rows="2" />
                  </div>
                  <UButton variant="ghost" size="xs" color="danger" class="mt-1" @click="removeFaq(index)">
                    <Icon name="i-lucide-trash-2" class="w-3 h-3" />
                  </UButton>
                </div>
              </div>

              <UButton variant="outline" size="sm" block @click="addFaq">
                <Icon name="i-lucide-plus" class="w-3 h-3 mr-1" />
                Kérdés hozzáadása
              </UButton>
            </div>
          </div>

          <!-- SEO Metadata -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4 gap-2">
              <div class="flex items-center gap-2 min-w-0">
                <div
                  class="w-8 h-8 md:w-10 md:h-10 bg-orange-50 dark:bg-orange-900/30 rounded-xl flex items-center justify-center flex-shrink-0"
                >
                  <Icon name="i-lucide-search" class="w-4 h-4 md:w-5 md:h-5 text-orange-600 dark:text-orange-400" />
                </div>
                <h3 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white truncate">
                  {{ $t('blog.seo_metadata') }}
                </h3>
              </div>
              <UButton
                :loading="isGeneratingSEO"
                variant="outline"
                rounded="full"
                size="xs"
                :disabled="!form.title || !form.content"
                class="hidden sm:flex flex-shrink-0"
                @click="generateSEO"
              >
                <Icon name="i-lucide-sparkles" class="w-3 h-3 mr-1" />
                {{ $t('blog.ai_generate_seo') }}
              </UButton>
              <UButton
                :loading="isGeneratingSEO"
                variant="outline"
                rounded="full"
                size="xs"
                :disabled="!form.title || !form.content"
                class="sm:hidden flex-shrink-0"
                @click="generateSEO"
              >
                <Icon name="i-lucide-sparkles" class="w-3 h-3" />
              </UButton>
            </div>

            <div class="space-y-4">
              <!-- Meta Title -->
              <UFormText
                v-model="form.meta_title"
                :label="$t('blog.meta_title')"
                placeholder="Írj be SEO címet"
                :maxlength="255"
                :hint="$t('blog.meta_title_hint')"
              />

              <!-- Meta Description -->
              <UFormTextarea
                v-model="form.meta_description"
                :label="$t('blog.meta_description')"
                placeholder="Írj be SEO leírást"
                rows="3"
                :maxlength="500"
                :hint="$t('blog.meta_description_hint')"
              />
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Publishing Options -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Publikálás</h3>

            <div class="space-y-4">
              <!-- Published Toggle -->
              <UFormToggle v-model="form.published" label="Publikált" />

              <!-- Featured Toggle -->
              <UFormToggle v-model="form.featured" label="Kiemelt" />

              <!-- Published Date -->
              <UFormText
                v-if="form.published"
                v-model="form.published_at"
                label="Publikálás dátuma"
                type="datetime-local"
                placeholder="Válaszd ki a publikálás dátumát"
              />
            </div>
          </div>

          <!-- Current Status -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Jelenlegi állapot</h3>

            <div class="space-y-3">
              <div class="flex justify-between">
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Állapot:</span>
                <span :class="blogPost.published ? 'text-green-600' : 'text-yellow-600'">
                  {{ blogPost.published ? 'Publikált' : 'Piszkozat' }}
                </span>
              </div>

              <div class="flex justify-between">
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Kiemelt:</span>
                <span :class="blogPost.featured ? 'text-blue-600' : 'text-gray-400'">
                  {{ blogPost.featured ? 'Igen' : 'Nem' }}
                </span>
              </div>

              <div v-if="blogPost.created_at" class="flex justify-between">
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Létrehozva:</span>
                <span class="text-gray-900 dark:text-white text-sm">{{ formatDate(blogPost.created_at) }}</span>
              </div>

              <div v-if="blogPost.updated_at" class="flex justify-between">
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Módosítva:</span>
                <span class="text-gray-900 dark:text-white text-sm">{{ formatDate(blogPost.updated_at) }}</span>
              </div>
            </div>
          </div>

          <!-- Danger Zone -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-red-200 dark:border-red-800 p-6">
            <h3 class="text-lg font-semibold text-red-900 dark:text-red-400 mb-4">Veszélyes műveletek</h3>

            <UButton color="danger" variant="outline" size="sm" icon="i-lucide-trash-2" block @click="deleteBlogPost">
              Blogbejegyzés törlése
            </UButton>
          </div>
        </div>
      </div>
    </div>

    <!-- Not Found State -->
    <div v-else class="text-center py-12">
      <Icon name="i-lucide-file-x" class="h-12 w-12 text-gray-400 mx-auto mb-4" />
      <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">A blogbejegyzés nem található</h3>
      <p class="text-gray-500 dark:text-gray-400 mb-6">
        A szerkeszteni kívánt blogbejegyzés nem létezik vagy törölve lett.
      </p>
      <UButton variant="outline" @click="goToList"> Vissza a bloglistához </UButton>
    </div>

    <!-- Previous Version Modal -->
    <UModal v-model="showPreviousVersion" size="xl">
      <div class="p-4 md:p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.previous_version') }}</h3>
          <UButton variant="outline" size="sm" @click="restorePreviousVersion">
            <Icon name="i-lucide-undo-2" class="w-4 h-4 mr-2" />
            {{ $t('blog.restore_version') }}
          </UButton>
        </div>
        <div v-if="originalBlogPost" class="space-y-4">
          <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ $t('blog.post_title') }}</h4>
            <p class="text-gray-900 dark:text-white">{{ originalBlogPost.title }}</p>
          </div>
          <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ $t('blog.excerpt') }}</h4>
            <p class="text-gray-900 dark:text-white">{{ originalBlogPost.excerpt || '-' }}</p>
          </div>
          <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ $t('blog.content') }}</h4>
            <!-- eslint-disable-next-line vue/no-v-html -->
            <div
              class="prose prose-sm max-w-none text-gray-900 dark:text-white"
              v-html="originalBlogPost.content"
            ></div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
              <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ $t('blog.meta_title') }}</h4>
              <p class="text-gray-900 dark:text-white text-sm">{{ originalBlogPost.meta_title || '-' }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
              <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
                {{ $t('blog.meta_description') }}
              </h4>
              <p class="text-gray-900 dark:text-white text-sm">{{ originalBlogPost.meta_description || '-' }}</p>
            </div>
          </div>
        </div>
      </div>
    </UModal>

    <!-- AI Generation History Panel -->
    <div
      v-if="generationHistory.length > 0"
      class="fixed top-20 right-4 w-64 bg-white dark:bg-gray-800 rounded-xl border border-slate-200/60 dark:border-gray-700 p-4 shadow-lg z-40 hidden lg:block"
    >
      <div class="flex items-center gap-2 mb-3">
        <div class="w-8 h-8 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
          <Icon name="i-lucide-history" class="w-4 h-4 text-indigo-600 dark:text-indigo-400" />
        </div>
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $t('blog.generation_history') }}</h4>
      </div>
      <div class="space-y-2 max-h-48 overflow-y-auto">
        <div
          v-for="(item, index) in generationHistory"
          :key="index"
          class="text-xs text-gray-500 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg"
        >
          <div class="font-medium text-gray-900 dark:text-white">{{ item.type }}</div>
          <div class="truncate">{{ item.prompt }}</div>
          <div class="text-gray-400">{{ formatHistoryDate(item.timestamp) }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Media, FaqItem } from '~/composables/useBlog';
import { useBlogStore } from '~/composables/useBlog';
import { format } from 'date-fns';
import { slugify } from '~/utils/string';

const route = useRoute();
const router = useRouter();
const blogStore = useBlogStore();
const { t } = useI18n();

// Get blog post ID from route params
const blogPostId = computed(() => {
  const id = route.params.id;
  return Array.isArray(id) ? parseInt(id[0]) : parseInt(id as string);
});

// Get current blog post
const blogPost = computed(() => blogStore.currentBlogPost);

// Original blog post for previous version feature
const originalBlogPost = ref<{
  title: string;
  slug: string;
  content: string;
  excerpt: string;
  meta_title: string;
  meta_description: string;
} | null>(null);

// Form state
const isSubmitting = ref(false);
const errors = ref<Record<string, string>>({});
const showPreviousVersion = ref(false);

// AI state
const isGenerating = ref(false);
const isImproving = ref(false);
const isGeneratingSEO = ref(false);
const isGeneratingFAQs = ref(false);
const aiPrompt = ref('');
const aiMode = ref('full');
const aiTextarea = ref<HTMLTextAreaElement | null>(null);

const aiModeOptions = computed(() => [
  { label: t('blog.full_content'), value: 'full' },
  { label: t('blog.outline_only'), value: 'outline' },
  { label: t('blog.title_excerpt'), value: 'summary' },
  { label: t('blog.ideas_only'), value: 'ideas' },
]);

const generationHistory = ref<
  Array<{
    type: string;
    prompt: string;
    timestamp: string;
  }>
>([]);

// Form data
const form = ref({
  title: '',
  slug: '',
  content: '',
  excerpt: '',
  published: false,
  featured: false,
  meta_title: '',
  meta_description: '',
  published_at: '',
  images: [] as Media[],
  faqs: [] as FaqItem[],
});

// Initialize form with blog post data
const initializeForm = () => {
  if (blogPost.value) {
    // Save original version for comparison and AI context
    if (!originalBlogPost.value) {
      originalBlogPost.value = {
        title: blogPost.value.title || '',
        slug: blogPost.value.slug || '',
        content: blogPost.value.content || '',
        excerpt: blogPost.value.excerpt || '',
        meta_title: blogPost.value.meta_title || '',
        meta_description: blogPost.value.meta_description || '',
      };
    }

    form.value = {
      title: blogPost.value.title || '',
      slug: blogPost.value.slug || '',
      content: blogPost.value.content || '',
      excerpt: blogPost.value.excerpt || '',
      published: blogPost.value.published || false,
      featured: blogPost.value.featured || false,
      meta_title: blogPost.value.meta_title || '',
      meta_description: blogPost.value.meta_description || '',
      published_at: blogPost.value.published_at ? new Date(blogPost.value.published_at).toISOString().slice(0, 16) : '',
      images: blogPost.value.media || [],
      faqs: blogPost.value.faqs || [],
    };
  }
};

// Format date helper
const formatDate = (dateString: string) => {
  try {
    return format(new Date(dateString), "MMM dd, yyyy 'at' HH:mm");
  } catch {
    return dateString;
  }
};

// Format history date helper
const formatHistoryDate = (dateString: string) => {
  try {
    return format(new Date(dateString), 'HH:mm');
  } catch {
    return dateString;
  }
};

// Auto-grow textarea
const autoGrowTextarea = () => {
  if (aiTextarea.value) {
    aiTextarea.value.style.height = 'auto';
    const newHeight = Math.min(aiTextarea.value.scrollHeight, 200);
    aiTextarea.value.style.height = newHeight + 'px';
  }
};

// Reset textarea height when prompt is cleared
watch(aiPrompt, (newVal) => {
  if (!newVal && aiTextarea.value) {
    aiTextarea.value.style.height = 'auto';
  }
});

// AI Functions
const generateWithAI = async () => {
  if (!aiPrompt.value.trim()) return;

  isGenerating.value = true;
  try {
    // Include original version context in the prompt
    const contextPrompt = originalBlogPost.value
      ? `${aiPrompt.value}\n\nKorábbi verzió kontextusa:\nCím: ${originalBlogPost.value.title}\nKivonat: ${originalBlogPost.value.excerpt || 'nincs'}\nTartalom kezdete: ${originalBlogPost.value.content?.slice(0, 500) || 'nincs'}...`
      : aiPrompt.value;

    let response = await $fetch('/api/ai/generate-content', {
      method: 'POST',
      body: {
        prompt: contextPrompt,
        mode: aiMode.value,
      },
    });

    // Parse response if wrapped in markdown code blocks
    if (typeof response === 'string') {
      const jsonMatch = response.match(/```json\s*([\s\S]*?)\s*```/) || response.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from markdown block:', e);
        }
      }
    } else if (response && typeof response.content === 'string') {
      const jsonMatch =
        response.content.match(/```json\s*([\s\S]*?)\s*```/) || response.content.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from response.content:', e);
        }
      }
    }

    // Apply generated content based on mode
    if (aiMode.value === 'full') {
      if (response.title && typeof response.title === 'string') {
        form.value.title = response.title;
      }
      if (response.excerpt && typeof response.excerpt === 'string') {
        form.value.excerpt = response.excerpt;
      }
      if (response.content) {
        if (typeof response.content === 'string') {
          form.value.content = response.content;
        }
      }
    } else if (aiMode.value === 'summary') {
      if (response.title && typeof response.title === 'string') {
        form.value.title = response.title;
      }
      if (response.excerpt && typeof response.excerpt === 'string') {
        form.value.excerpt = response.excerpt;
      }
    } else if (response.content) {
      form.value.content = typeof response.content === 'string' ? response.content : JSON.stringify(response.content);
    }

    // Add to history
    generationHistory.value.unshift({
      type: `Generated ${aiMode.value}`,
      prompt: aiPrompt.value,
      timestamp: new Date().toISOString(),
    });

    useToast().add({
      title: t('common.success'),
      description: t('blog.ai_content_generated'),
      color: 'success',
    });

    aiPrompt.value = '';
    if (aiTextarea.value) {
      aiTextarea.value.style.height = 'auto';
    }
  } catch (error) {
    console.error('AI generation error:', error);
    useToast().add({
      title: t('common.error'),
      description: t('blog.ai_generation_failed'),
      color: 'error',
    });
  } finally {
    isGenerating.value = false;
  }
};

const improveContent = async () => {
  isImproving.value = true;
  try {
    let response = await $fetch('/api/ai/improve-content', {
      method: 'POST',
      body: {
        content: form.value.content,
        title: form.value.title,
      },
    });

    // Parse response if wrapped in markdown code blocks
    if (typeof response === 'string') {
      const jsonMatch = response.match(/```json\s*([\s\S]*?)\s*```/) || response.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from markdown block:', e);
        }
      }
    } else if (response && typeof response.content === 'string') {
      const jsonMatch =
        response.content.match(/```json\s*([\s\S]*?)\s*```/) || response.content.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from response.content:', e);
        }
      }
    }

    if (response.content && typeof response.content === 'string') {
      form.value.content = response.content;
    } else if (typeof response === 'string') {
      form.value.content = response;
    }

    generationHistory.value.unshift({
      type: 'Content Improved',
      prompt: 'AI content improvement',
      timestamp: new Date().toISOString(),
    });

    useToast().add({
      title: t('common.success'),
      description: t('blog.content_improved'),
      color: 'success',
    });
  } catch (error) {
    console.error('Content improvement error:', error);
    useToast().add({
      title: t('common.error'),
      description: t('blog.ai_improvement_failed'),
      color: 'error',
    });
  } finally {
    isImproving.value = false;
  }
};

const generateSEO = async () => {
  isGeneratingSEO.value = true;
  try {
    let response = await $fetch('/api/ai/generate-seo', {
      method: 'POST',
      body: {
        title: form.value.title,
        content: form.value.content,
      },
    });

    // Parse response if wrapped in markdown code blocks
    if (typeof response === 'string') {
      const jsonMatch = response.match(/```json\s*([\s\S]*?)\s*```/) || response.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from markdown block:', e);
        }
      }
    } else if (response && typeof response.content === 'string') {
      const jsonMatch =
        response.content.match(/```json\s*([\s\S]*?)\s*```/) || response.content.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from response.content:', e);
        }
      }
    }

    if (response.meta_title && typeof response.meta_title === 'string') {
      form.value.meta_title = response.meta_title;
    }
    if (response.meta_description && typeof response.meta_description === 'string') {
      form.value.meta_description = response.meta_description;
    }

    generationHistory.value.unshift({
      type: 'SEO Generated',
      prompt: `SEO for: ${form.value.title}`,
      timestamp: new Date().toISOString(),
    });

    useToast().add({
      title: t('common.success'),
      description: t('blog.seo_generated'),
      color: 'success',
    });
  } catch (error) {
    console.error('SEO generation error:', error);
    useToast().add({
      title: t('common.error'),
      description: t('blog.ai_seo_failed'),
      color: 'error',
    });
  } finally {
    isGeneratingSEO.value = false;
  }
};

// FAQ Functions
const addFaq = () => {
  form.value.faqs.push({ question: '', answer: '' });
};

const removeFaq = (index: number) => {
  form.value.faqs.splice(index, 1);
};

const generateFAQs = async () => {
  isGeneratingFAQs.value = true;
  try {
    const response = await $fetch<{ faqs: FaqItem[] }>('/api/ai/generate-faqs', {
      method: 'POST',
      body: {
        title: form.value.title,
        content: form.value.content,
      },
    });

    if (response.faqs && Array.isArray(response.faqs)) {
      form.value.faqs = response.faqs;
    }

    generationHistory.value.unshift({
      type: 'FAQ Generated',
      prompt: `FAQ for: ${form.value.title}`,
      timestamp: new Date().toISOString(),
    });

    useToast().add({
      title: 'Sikeres',
      description: 'GYIK kérdések sikeresen generálva',
      color: 'success',
    });
  } catch (error) {
    console.error('FAQ generation error:', error);
    useToast().add({
      title: t('common.error'),
      description: 'Nem sikerült a GYIK generálása',
      color: 'error',
    });
  } finally {
    isGeneratingFAQs.value = false;
  }
};

const clearContent = () => {
  const confirmed = confirm(t('blog.confirm_clear_content'));
  if (confirmed) {
    form.value.content = '';
  }
};

const restorePreviousVersion = () => {
  if (originalBlogPost.value) {
    form.value.title = originalBlogPost.value.title;
    form.value.slug = originalBlogPost.value.slug;
    form.value.content = originalBlogPost.value.content;
    form.value.excerpt = originalBlogPost.value.excerpt;
    form.value.meta_title = originalBlogPost.value.meta_title;
    form.value.meta_description = originalBlogPost.value.meta_description;
    showPreviousVersion.value = false;

    useToast().add({
      title: t('common.success'),
      description: t('blog.version_restored'),
      color: 'success',
    });
  }
};

// Validation function
const validateForm = () => {
  errors.value = {};
  let isValid = true;

  if (!form.value.title.trim()) {
    errors.value.title = 'A cím megadása kötelező';
    isValid = false;
  } else if (form.value.title.length > 255) {
    errors.value.title = 'A cím legfeljebb 255 karakter lehet';
    isValid = false;
  }

  if (!form.value.content.trim()) {
    errors.value.content = 'A tartalom megadása kötelező';
    isValid = false;
  }

  if (form.value.excerpt && form.value.excerpt.length > 500) {
    errors.value.excerpt = 'A kivonat legfeljebb 500 karakter lehet';
    isValid = false;
  }

  return isValid;
};

// Actions
const goBack = () => {
  router.push(`/cms/blog/${blogPostId.value}`);
};

const goToList = () => {
  router.push('/cms/blog');
};

const cancelEdit = () => {
  const hasChanges = JSON.stringify(form.value) !== JSON.stringify(getOriginalFormData());

  if (hasChanges) {
    const confirmed = confirm('Mentetlen módosításaid vannak. Biztosan elveted a változtatásokat?');
    if (!confirmed) return;
  }

  goBack();
};

const getOriginalFormData = () => {
  if (!blogPost.value) return {};

  return {
    title: blogPost.value.title || '',
    slug: blogPost.value.slug || '',
    content: blogPost.value.content || '',
    excerpt: blogPost.value.excerpt || '',
    published: blogPost.value.published || false,
    featured: blogPost.value.featured || false,
    meta_title: blogPost.value.meta_title || '',
    meta_description: blogPost.value.meta_description || '',
    published_at: blogPost.value.published_at ? new Date(blogPost.value.published_at).toISOString().slice(0, 16) : '',
  };
};

const saveBlogPost = async () => {
  if (!validateForm()) {
    useToast().add({
      title: 'Validációs hiba',
      description: 'Kérjük, javítsd a hibákat mentés előtt',
      color: 'error',
    });
    return;
  }

  if (!blogPost.value) return;

  isSubmitting.value = true;
  try {
    // Prepare data for API
    const updateData = { ...form.value };

    // If published date is not set but post is published, use current timestamp
    if (updateData.published && !updateData.published_at) {
      updateData.published_at = new Date().toISOString();
    }

    // Convert datetime-local to ISO string
    if (updateData.published_at) {
      updateData.published_at = new Date(updateData.published_at).toISOString();
    }

    // Add media_ids array for updating images
    if (form.value.images && form.value.images.length > 0) {
      updateData.media_ids = form.value.images.map((img) => img.id);
    } else {
      // If no images, send empty array to remove all images
      updateData.media_ids = [];
    }

    // Remove empty optional fields
    if (!updateData.slug) delete updateData.slug;
    if (!updateData.excerpt) delete updateData.excerpt;
    if (!updateData.meta_title) delete updateData.meta_title;
    if (!updateData.meta_description) delete updateData.meta_description;
    if (!updateData.published_at) delete updateData.published_at;

    await blogStore.updateBlogPost(blogPost.value.id!, updateData);

    useToast().add({
      title: 'Sikeres',
      description: 'A blogbejegyzés sikeresen frissítve',
      color: 'success',
    });

    // Go back to detail view
    goBack();
  } catch (error: unknown) {
    console.error('Error updating blog post:', error);

    // Handle API validation errors
    const fetchError = error as { data?: { errors?: Record<string, string> }; message?: string };
    if (fetchError.data && fetchError.data.errors) {
      errors.value = fetchError.data.errors;
      useToast().add({
        title: 'Validációs hiba',
        description: 'Kérjük, ellenőrizd az űrlap hibáit',
        color: 'error',
      });
    } else {
      useToast().add({
        title: 'Hiba',
        description:
          (error instanceof Error ? error.message : undefined) ||
          fetchError.message ||
          'Nem sikerült frissíteni a blogbejegyzést',
        color: 'error',
      });
    }
  } finally {
    isSubmitting.value = false;
  }
};

const deleteBlogPost = async () => {
  if (!blogPost.value) return;

  const confirmed = confirm(
    `Biztosan törölni szeretnéd a "${blogPost.value.title}" bejegyzést? Ez a művelet nem vonható vissza.`,
  );

  if (confirmed) {
    try {
      await blogStore.deleteBlogPost(blogPost.value.id!);

      useToast().add({
        title: 'Sikeres',
        description: 'A blogbejegyzés sikeresen törölve',
        color: 'success',
      });

      await router.push('/cms/blog');
    } catch (error) {
      useToast().add({
        title: 'Hiba',
        description: error instanceof Error ? error.message : 'Nem sikerült törölni a blogbejegyzést',
        color: 'error',
      });
    }
  }
};

// Fetch blog post on mount
onMounted(async () => {
  if (blogPostId.value) {
    await blogStore.fetchBlogPost(blogPostId.value);
    initializeForm();
  }
});

// Watch for blog post changes to update form
watch(
  blogPost,
  () => {
    if (blogPost.value) {
      initializeForm();
    }
  },
  { immediate: true },
);

// Auto-generate slug from title (only if slug is empty or matches previous slug)
const previousSlug = ref('');
watch(
  () => form.value.title,
  (newTitle, _oldTitle) => {
    // Only auto-generate if slug is empty OR slug matches the previous auto-generated value
    const shouldAutoGenerate = !form.value.slug || form.value.slug === previousSlug.value;

    if (shouldAutoGenerate && newTitle) {
      // Use the slugify utility function for consistent slug generation
      const newSlug = slugify(newTitle);
      form.value.slug = newSlug;
      previousSlug.value = newSlug;
    }
  },
);

// Set page title
useHead({
  title: computed(() =>
    blogPost.value ? `Szerkesztés: ${blogPost.value.title} - Blog` : 'Blogbejegyzés szerkesztése - Blog',
  ),
});
</script>
