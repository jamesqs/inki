<template>
  <div class="space-y-4 md:space-y-6 pb-32 md:pb-24">
    <!-- Header -->
    <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex-1">
          <UButton variant="ghost" rounded="full" size="sm" class="mb-4" @click="goBack">
            <Icon name="i-lucide-arrow-left" class="w-4 h-4 mr-2" />
            {{ $t('blog.back_to_blog') }}
          </UButton>
          <h1 class="text-xl md:text-2xl font-bold text-gray-900">{{ $t('blog.create_post') }}</h1>
          <p class="text-sm md:text-base text-gray-600 mt-1">{{ $t('blog.ai_description') }}</p>
        </div>

        <div class="flex items-center gap-2 md:gap-3 self-end md:self-auto">
          <UButton variant="outline" rounded="full" size="sm" class="flex-1 md:flex-none" @click="goBack">
            <span class="hidden sm:inline">{{ $t('common.cancel') }}</span>
            <Icon name="i-lucide-x" class="w-4 h-4 sm:hidden" />
          </UButton>
          <UButton
            :loading="isSavingDraft"
            variant="outline"
            rounded="full"
            size="sm"
            class="hidden sm:flex"
            @click="saveAsDraft"
          >
            Mentés vázlatként
          </UButton>
          <UButton
            :loading="isSubmitting"
            variant="primary"
            rounded="full"
            size="sm"
            class="flex-1 md:flex-none"
            @click="saveBlogPost"
          >
            <span class="hidden sm:inline">Publikálás</span>
            <Icon name="i-lucide-check" class="w-4 h-4 sm:hidden" />
          </UButton>
        </div>
      </div>
    </div>

    <!-- AI Assistant -->
    <div
      v-if="showAIAssistant"
      class="fixed bottom-4 left-4 right-4 md:bottom-5 md:left-1/2 md:right-auto md:-translate-x-1/2 bg-black/40 rounded-2xl md:rounded-4xl border border-black/50 p-3 md:p-4 md:max-w-3xl md:w-full backdrop-blur-sm z-50"
    >
      <div class="flex justify-end mb-1">
        <button
          class="text-gray-400 hover:text-white hover:bg-white/10 rounded-full p-1 transition-colors"
          title="Bezárás"
          @click="showAIAssistant = false"
        >
          <Icon name="i-lucide-x" class="w-4 h-4" />
        </button>
      </div>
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

    <!-- Form -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
      <!-- Main Content -->
      <div class="lg:col-span-2 space-y-4 md:space-y-6">
        <!-- Basic Information -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 md:w-10 md:h-10 bg-purple-50 rounded-xl flex items-center justify-center">
              <Icon name="i-lucide-file-text" class="w-4 h-4 md:w-5 md:h-5 text-purple-600" />
            </div>
            <h3 class="text-base md:text-lg font-semibold text-gray-900">{{ $t('blog.basic_information') }}</h3>
          </div>

          <div class="space-y-4">
            <!-- Title -->
            <UFormText
              v-model="form.title"
              :label="$t('blog.post_title')"
              placeholder="Írj be egy blogbejegyzés címet"
              required
              :error="errors.title"
            />

            <!-- Slug -->
            <UFormText
              v-model="form.slug"
              :label="$t('properties.slug')"
              placeholder="url-barat-slug"
              :hint="$t('blog.slug_hint')"
            />

            <!-- Excerpt -->
            <UFormTextarea
              v-model="form.excerpt"
              :label="$t('blog.excerpt')"
              placeholder="Írj be egy rövid kivonatot"
              rows="3"
              :maxlength="500"
              :hint="$t('blog.excerpt_hint')"
            />
          </div>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
          <div class="flex items-center justify-between mb-4 gap-2">
            <div class="flex items-center gap-2 min-w-0">
              <div class="w-8 h-8 md:w-10 md:h-10 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <Icon name="i-lucide-file-text" class="w-4 h-4 md:w-5 md:h-5 text-blue-600" />
              </div>
              <h3 class="text-base md:text-lg font-semibold text-gray-900 truncate">{{ $t('blog.content') }}</h3>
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
            <label class="block text-sm font-medium text-gray-700">
              {{ $t('blog.content') }} <span class="text-red-500">*</span>
            </label>
            <WysiwygEditor v-model="form.content" :placeholder="$t('blog.write_content_hint')" />
            <p v-if="errors.content" class="text-sm text-red-600 mt-1">{{ errors.content }}</p>
          </div>
        </div>

        <!-- Images -->
        <BlogImageUpload v-model="form.images" :blog-post-id="form.id" />

        <!-- FAQ Section -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
          <div class="flex items-center justify-between mb-4 gap-2">
            <div class="flex items-center gap-2 min-w-0">
              <div
                class="w-8 h-8 md:w-10 md:h-10 bg-purple-50 rounded-xl flex items-center justify-center flex-shrink-0"
              >
                <Icon name="i-lucide-help-circle" class="w-4 h-4 md:w-5 md:h-5 text-purple-600" />
              </div>
              <div class="min-w-0">
                <h3 class="text-base md:text-lg font-semibold text-gray-900 truncate">Gyakran Ismételt Kérdések</h3>
                <p class="text-xs text-gray-500">SEO accordion szekció</p>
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
            <div v-for="(faq, index) in form.faqs" :key="index" class="border border-gray-200 rounded-lg p-4 space-y-3">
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
        <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
          <div class="flex items-center justify-between mb-4 gap-2">
            <div class="flex items-center gap-2 min-w-0">
              <div
                class="w-8 h-8 md:w-10 md:h-10 bg-orange-50 rounded-xl flex items-center justify-center flex-shrink-0"
              >
                <Icon name="i-lucide-search" class="w-4 h-4 md:w-5 md:h-5 text-orange-600" />
              </div>
              <h3 class="text-base md:text-lg font-semibold text-gray-900 truncate">{{ $t('blog.seo_metadata') }}</h3>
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
      <div class="space-y-4 md:space-y-6">
        <!-- Publishing Options -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 md:w-10 md:h-10 bg-green-50 rounded-xl flex items-center justify-center">
              <Icon name="i-lucide-calendar" class="w-4 h-4 md:w-5 md:h-5 text-green-600" />
            </div>
            <h3 class="text-base md:text-lg font-semibold text-gray-900">{{ $t('blog.publishing') }}</h3>
          </div>

          <div class="space-y-4">
            <!-- Published Toggle -->
            <UFormToggle v-model="form.published" :label="$t('blog.published')" />

            <!-- Featured Toggle -->
            <UFormToggle v-model="form.featured" :label="$t('blog.featured')" />

            <!-- Published Date -->
            <UFormText
              v-if="form.published"
              v-model="form.published_at"
              :label="$t('blog.published_date')"
              type="datetime-local"
              placeholder="Válassz publikálási dátumot"
            />
          </div>
        </div>

        <!-- AI Generation History -->
        <div v-if="generationHistory.length > 0" class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 md:w-10 md:h-10 bg-indigo-50 rounded-xl flex items-center justify-center">
              <Icon name="i-lucide-history" class="w-4 h-4 md:w-5 md:h-5 text-indigo-600" />
            </div>
            <h3 class="text-base md:text-lg font-semibold text-gray-900">{{ $t('blog.generation_history') }}</h3>
          </div>
          <div class="space-y-2">
            <div
              v-for="(item, index) in generationHistory"
              :key="index"
              class="text-xs text-gray-500 p-2 bg-gray-50 rounded-lg"
            >
              <div class="font-medium text-gray-900">{{ item.type }}</div>
              <div class="truncate">{{ item.prompt }}</div>
              <div class="text-gray-400">{{ formatDate(item.timestamp) }}</div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 md:w-10 md:h-10 bg-gray-50 rounded-xl flex items-center justify-center">
              <Icon name="i-lucide-zap" class="w-4 h-4 md:w-5 md:h-5 text-gray-600" />
            </div>
            <h3 class="text-base md:text-lg font-semibold text-gray-900">{{ $t('blog.quick_actions') }}</h3>
          </div>
          <div class="space-y-2">
            <UButton variant="outline" rounded="full" size="sm" block :loading="isSavingDraft" @click="saveAsDraft">
              <Icon name="i-lucide-save" class="w-4 h-4 mr-2" />
              {{ $t('blog.save_as_draft') }}
            </UButton>
            <UButton
              variant="ghost"
              rounded="full"
              size="sm"
              block
              :disabled="!form.title || !form.content"
              @click="previewPost"
            >
              <Icon name="i-lucide-eye" class="w-4 h-4 mr-2" />
              {{ $t('blog.preview') }}
            </UButton>
          </div>
        </div>
      </div>
    </div>

    <!-- Preview Modal -->
    <UModal v-model="showPreview" size="lg">
      <div class="p-4 md:p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-base md:text-lg font-semibold">{{ $t('blog.preview') }}</h3>
        </div>
        <div class="prose prose-sm md:prose max-w-none">
          <h1 class="text-gray-900 text-xl md:text-3xl">{{ form.title }}</h1>
          <p v-if="form.excerpt" class="lead text-gray-600 text-base md:text-lg">{{ form.excerpt }}</p>
          <div class="whitespace-pre-wrap text-gray-900 text-sm md:text-base">{{ form.content }}</div>
        </div>
      </div>
    </UModal>
  </div>
</template>

<script setup lang="ts">
import type { Media } from '~/composables/useBlog';
import { useBlogStore } from '~/composables/useBlog';
import { format } from 'date-fns';
import { slugify } from '~/utils/string';

const router = useRouter();
const blogStore = useBlogStore();

// Form state
const isSubmitting = ref(false);
const isSavingDraft = ref(false);
const errors = ref<Record<string, string>>({});
const showPreview = ref(false);
const showAIAssistant = ref(true);

// AI state
const isGenerating = ref(false);
const isImproving = ref(false);
const isGeneratingSEO = ref(false);
const isGeneratingFAQs = ref(false);
const aiPrompt = ref('');
const aiMode = ref('full');
const aiTextarea = ref<HTMLTextAreaElement | null>(null);

const { t } = useI18n();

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
  id: undefined as number | undefined,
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
  faqs: [] as Array<{ question: string; answer: string }>,
});

// Format date helper
const formatDate = (dateString: string) => {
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
    const newHeight = Math.min(aiTextarea.value.scrollHeight, 200); // max 200px
    aiTextarea.value.style.height = newHeight + 'px';
  }
};

// Reset textarea height when prompt is cleared
watch(aiPrompt, (newVal) => {
  if (!newVal && aiTextarea.value) {
    aiTextarea.value.style.height = 'auto';
  }
});

// Validation function
const validateForm = (isDraft = false) => {
  errors.value = {};
  let isValid = true;

  if (!form.value.title.trim()) {
    errors.value.title = 'Title is required';
    isValid = false;
  } else if (form.value.title.length > 255) {
    errors.value.title = 'Title must be 255 characters or less';
    isValid = false;
  }

  // Content is only required for published posts, not drafts
  if (!isDraft && !form.value.content.trim()) {
    errors.value.content = 'Content is required';
    isValid = false;
  }

  if (form.value.excerpt && form.value.excerpt.length > 500) {
    errors.value.excerpt = 'Excerpt must be 500 characters or less';
    isValid = false;
  }

  return isValid;
};

// AI Functions
const generateWithAI = async () => {
  if (!aiPrompt.value.trim()) return;

  isGenerating.value = true;
  try {
    let response = await $fetch('/api/ai/generate-content', {
      method: 'POST',
      body: {
        prompt: aiPrompt.value,
        mode: aiMode.value,
      },
    });

    // If response is a string containing JSON wrapped in markdown code blocks, extract it
    if (typeof response === 'string') {
      // Remove ```json and ``` markers
      const jsonMatch = response.match(/```json\s*([\s\S]*?)\s*```/) || response.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from markdown block:', e);
        }
      }
    }
    // Also check if response.content is a string with JSON markdown blocks
    else if (response && typeof response.content === 'string') {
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

    // Helper function to safely extract string content from nested structures
    const extractContent = (data: unknown, depth: number = 0): string => {
      // Prevent infinite recursion
      if (depth > 10) return '';

      // If it's already a string, return it
      if (typeof data === 'string') {
        return data;
      }

      // If it's an array, process each item
      if (Array.isArray(data)) {
        return data
          .map((item) => extractContent(item, depth + 1))
          .filter(Boolean)
          .join('\n\n');
      }

      // If it's an object, process it intelligently
      if (typeof data === 'object' && data !== null) {
        const rec = data as Record<string, unknown>;
        let result = '';

        // Check for common text content keys first
        if (rec.text && typeof rec.text === 'string') {
          result += rec.text + '\n\n';
        }
        if (rec.paragraph && typeof rec.paragraph === 'string') {
          result += rec.paragraph + '\n\n';
        }
        if (rec.content && typeof rec.content === 'string') {
          result += rec.content + '\n\n';
        }

        // Process nested structures
        for (const [key, value] of Object.entries(rec)) {
          // Skip already processed keys and meta keys
          if (['text', 'paragraph', 'content', 'title', 'excerpt'].includes(key)) {
            continue;
          }

          // Add headers
          if (key === 'header' && typeof value === 'string') {
            result += `## ${value}\n\n`;
            continue;
          }
          if (key === 'subheader' && typeof value === 'string') {
            result += `### ${value}\n\n`;
            continue;
          }

          // Process nested objects and arrays
          if (typeof value === 'object' && value !== null) {
            // If it's a section with header/content
            if (typeof value === 'object' && 'header' in value) {
              const sectionContent = extractContent(value, depth + 1);
              if (sectionContent) {
                result += sectionContent + '\n\n';
              }
            } else if (Array.isArray(value)) {
              // Process list items
              const listContent = value
                .map((item) => {
                  if (typeof item === 'string') return `- ${item}`;
                  if (typeof item === 'object') {
                    const itemContent = extractContent(item, depth + 1);
                    return itemContent ? itemContent : '';
                  }
                  return '';
                })
                .filter(Boolean)
                .join('\n');
              if (listContent) {
                result += listContent + '\n\n';
              }
            } else {
              // Generic nested object
              const nestedContent = extractContent(value, depth + 1);
              if (nestedContent) {
                result += nestedContent + '\n\n';
              }
            }
          } else if (typeof value === 'string') {
            result += value + '\n\n';
          }
        }

        return result.trim();
      }

      return String(data);
    };

    // Apply generated content based on mode
    if (aiMode.value === 'full') {
      // Update title if provided
      if (response.title && typeof response.title === 'string') {
        form.value.title = response.title;
      }

      // Update excerpt if provided
      if (response.excerpt && typeof response.excerpt === 'string') {
        form.value.excerpt = response.excerpt;
      }

      // Update content - convert structured content to HTML
      if (response.content) {
        if (typeof response.content === 'string') {
          form.value.content = response.content;
        } else if (typeof response.content === 'object') {
          // Helper function to convert markdown formatting to HTML
          const formatMarkdown = (text: string): string => {
            if (!text) return text;

            let result = text;

            // Convert **text** to <strong>text</strong>
            result = result.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

            // Check if text contains markdown list items (- item)
            if (result.includes('\n- ') || result.startsWith('- ')) {
              // Split by newlines to process list items
              const lines = result.split('\n');
              const processed: string[] = [];
              let inList = false;

              for (let i = 0; i < lines.length; i++) {
                const line = lines[i].trim();

                if (line.startsWith('- ')) {
                  // This is a list item
                  if (!inList) {
                    processed.push('<ul>');
                    inList = true;
                  }
                  // Remove the "- " and wrap in <li>
                  processed.push(`<li>${line.substring(2)}</li>`);
                } else {
                  // Not a list item
                  if (inList) {
                    processed.push('</ul>');
                    inList = false;
                  }
                  if (line) {
                    processed.push(line);
                  }
                }
              }

              // Close list if still open
              if (inList) {
                processed.push('</ul>');
              }

              result = processed.join('');
            }

            return result;
          };

          // Convert structured content object to HTML
          const convertToHtml = (obj: Record<string, unknown>, level: number = 2): string => {
            let html = '';

            for (const [_key, value] of Object.entries(obj)) {
              // Handle arrays (like paragraphs: [...])
              if (Array.isArray(value)) {
                for (const item of value) {
                  if (typeof item === 'string') {
                    html += `<p>${formatMarkdown(item)}</p>`;
                  } else if (typeof item === 'object' && item !== null) {
                    const rec = item as Record<string, unknown>;
                    let itemHtml = '';

                    // Handle objects in arrays with full structure
                    if (rec.title && typeof rec.title === 'string') {
                      const headingTag = level > 3 ? 'h3' : `h${level}`;
                      itemHtml += `<${headingTag}>${formatMarkdown(rec.title)}</${headingTag}>`;
                    }
                    if (rec.heading && typeof rec.heading === 'string') {
                      const headingTag = level > 3 ? 'h3' : `h${level}`;
                      itemHtml += `<${headingTag}>${formatMarkdown(rec.heading)}</${headingTag}>`;
                    }
                    if (rec.text && typeof rec.text === 'string') {
                      itemHtml += `<p>${formatMarkdown(rec.text)}</p>`;
                    }
                    if (rec.paragraph && typeof rec.paragraph === 'string') {
                      itemHtml += `<p>${formatMarkdown(rec.paragraph)}</p>`;
                    }
                    if (rec.description && typeof rec.description === 'string') {
                      itemHtml += `<p>${formatMarkdown(rec.description)}</p>`;
                    }

                    // If object has no known fields, try to extract all string values
                    if (!itemHtml) {
                      for (const [key, val] of Object.entries(rec)) {
                        if (typeof val === 'string') {
                          // Use key as heading if it looks like a title
                          if (key.toLowerCase().includes('title') || key.toLowerCase().includes('name')) {
                            itemHtml += `<h3>${formatMarkdown(val)}</h3>`;
                          } else {
                            itemHtml += `<p>${formatMarkdown(val)}</p>`;
                          }
                        }
                      }
                    }

                    html += itemHtml;
                  }
                }
              }
              // Handle objects
              else if (typeof value === 'object' && value !== null) {
                const v = value as Record<string, unknown>;
                // Handle title/heading/header
                if (v.title && typeof v.title === 'string') {
                  const headingTag = level > 3 ? 'h3' : `h${level}`;
                  html += `<${headingTag}>${formatMarkdown(v.title)}</${headingTag}>`;
                } else if (v.heading && typeof v.heading === 'string') {
                  const headingTag = level > 3 ? 'h3' : `h${level}`;
                  html += `<${headingTag}>${formatMarkdown(v.heading)}</${headingTag}>`;
                } else if (v.header && typeof v.header === 'string') {
                  const headingTag = level > 3 ? 'h3' : `h${level}`;
                  html += `<${headingTag}>${formatMarkdown(v.header)}</${headingTag}>`;
                }

                // Handle paragraph
                if (v.paragraph && typeof v.paragraph === 'string') {
                  html += `<p>${formatMarkdown(v.paragraph)}</p>`;
                }

                // Handle text
                if (v.text && typeof v.text === 'string') {
                  html += `<p>${formatMarkdown(v.text)}</p>`;
                }

                // Handle body
                if (v.body && typeof v.body === 'string') {
                  html += `<p>${formatMarkdown(v.body)}</p>`;
                }

                // Handle paragraphs array
                if (v.paragraphs && Array.isArray(v.paragraphs)) {
                  for (const para of v.paragraphs) {
                    if (typeof para === 'string') {
                      html += `<p>${formatMarkdown(para)}</p>`;
                    } else if (typeof para === 'object' && para !== null) {
                      const p = para as Record<string, unknown>;
                      // Handle objects in paragraphs array (e.g., with subheading and text)
                      if (p.subheading && typeof p.subheading === 'string') {
                        html += `<h3>${formatMarkdown(p.subheading)}</h3>`;
                      }
                      if (p.text && typeof p.text === 'string') {
                        html += `<p>${formatMarkdown(p.text)}</p>`;
                      }
                      if (p.paragraph && typeof p.paragraph === 'string') {
                        html += `<p>${formatMarkdown(p.paragraph)}</p>`;
                      }
                    }
                  }
                }

                // Handle list array (often used for bullet points)
                if (v.list && Array.isArray(v.list)) {
                  html += '<ul>';
                  for (const listItem of v.list) {
                    if (typeof listItem === 'string') {
                      html += `<li>${formatMarkdown(listItem)}</li>`;
                    }
                  }
                  html += '</ul>';
                }

                // Handle subsections recursively
                if (v.subsections && typeof v.subsections === 'object' && !Array.isArray(v.subsections)) {
                  html += convertToHtml(v.subsections as Record<string, unknown>, level + 1);
                }
              } else if (typeof value === 'string') {
                html += `<p>${formatMarkdown(value)}</p>`;
              }
            }

            return html;
          };

          const htmlContent = convertToHtml(response.content);
          if (htmlContent) {
            form.value.content = htmlContent;
          } else {
            console.warn('⚠️ convertToHtml returned empty, falling back');
            form.value.content = extractContent(response.content);
          }
        }
      } else {
        console.warn('⚠️ No content in response');
      }
    } else if (aiMode.value === 'outline') {
      // For outline mode, put the outline in the content field
      if (response.outline) {
        form.value.content = extractContent(response.outline);
      } else if (response.content) {
        form.value.content = extractContent(response.content);
      }
    } else if (aiMode.value === 'summary') {
      // For summary mode, update title and excerpt only
      if (response.title && typeof response.title === 'string') {
        form.value.title = response.title;
      }
      if (response.excerpt && typeof response.excerpt === 'string') {
        form.value.excerpt = response.excerpt;
      }
    } else if (aiMode.value === 'ideas') {
      // For ideas mode, put ideas in the content field
      if (response.ideas) {
        form.value.content = extractContent(response.ideas);
      } else if (response.content) {
        form.value.content = extractContent(response.content);
      }
    }

    // Add to history
    generationHistory.value.unshift({
      type: `Generated ${aiMode.value}`,
      prompt: aiPrompt.value,
      timestamp: new Date().toISOString(),
    });

    useToast().add({
      title: 'Success',
      description: 'AI content generated successfully',
      color: 'success',
    });

    // Clear the prompt and reset textarea height
    aiPrompt.value = '';
    if (aiTextarea.value) {
      aiTextarea.value.style.height = 'auto';
    }
  } catch (error) {
    console.error('AI generation error:', error);
    useToast().add({
      title: 'Error',
      description: 'Failed to generate content. Please try again.',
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

    // If response is a string containing JSON wrapped in markdown code blocks, extract it
    if (typeof response === 'string') {
      const jsonMatch = response.match(/```json\s*([\s\S]*?)\s*```/) || response.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from markdown block:', e);
        }
      }
    }
    // Also check if response.content is a string with JSON markdown blocks
    else if (response && typeof response.content === 'string') {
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

    // Extract content properly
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
      title: 'Success',
      description: 'Content improved successfully',
      color: 'success',
    });
  } catch (error) {
    console.error('Content improvement error:', error);
    useToast().add({
      title: 'Error',
      description: 'Failed to improve content. Please try again.',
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

    // If response is a string containing JSON wrapped in markdown code blocks, extract it
    if (typeof response === 'string') {
      const jsonMatch = response.match(/```json\s*([\s\S]*?)\s*```/) || response.match(/```\s*([\s\S]*?)\s*```/);
      if (jsonMatch) {
        try {
          response = JSON.parse(jsonMatch[1]);
        } catch (e) {
          console.error('Failed to parse JSON from markdown block:', e);
        }
      }
    }
    // Also check if response.content is a string with JSON markdown blocks
    else if (response && typeof response.content === 'string') {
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

    // Extract SEO data properly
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
      title: 'Success',
      description: 'SEO metadata generated successfully',
      color: 'success',
    });
  } catch (error) {
    console.error('SEO generation error:', error);
    useToast().add({
      title: 'Error',
      description: 'Failed to generate SEO metadata. Please try again.',
      color: 'error',
    });
  } finally {
    isGeneratingSEO.value = false;
  }
};

// Actions
const goBack = () => {
  const hasContent = form.value.title || form.value.content || form.value.excerpt;

  if (hasContent) {
    const confirmed = confirm('You have unsaved changes. Are you sure you want to leave?');
    if (!confirmed) return;
  }

  router.push('/cms/blog');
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
    const response = await $fetch<{ faqs: Array<{ question: string; answer: string }> }>('/api/ai/generate-faqs', {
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
  const confirmed = confirm('Are you sure you want to clear all content?');
  if (confirmed) {
    form.value.content = '';
  }
};

const previewPost = () => {
  showPreview.value = true;
};

const saveAsDraft = async () => {
  isSavingDraft.value = true;
  form.value.published = false;
  await saveBlogPost(true);
  isSavingDraft.value = false;
};

const saveBlogPost = async (isDraft = false) => {
  if (!validateForm(isDraft)) {
    useToast().add({
      title: 'Validation Error',
      description: 'Please fix the form errors before saving',
      color: 'error',
    });
    return;
  }

  isSubmitting.value = true;
  try {
    // Get current user from auth store
    const authStore = useAuthStore();
    const currentUserId = authStore.user?.id || 1;

    // Prepare data for API - exclude images (sent as media_ids instead)
    const { images, id: _id, ...formData } = form.value;
    const blogPostData: Record<string, unknown> = {
      ...formData,
      user_id: currentUserId,
      category_id: null,
    };

    // If published date is not set but post is published, use current timestamp
    if (blogPostData.published && !blogPostData.published_at) {
      blogPostData.published_at = new Date().toISOString();
    }

    // Convert datetime-local to ISO string
    if (blogPostData.published_at) {
      blogPostData.published_at = new Date(blogPostData.published_at).toISOString();
    }

    // Add media_ids array for attaching images during creation
    if (images && images.length > 0) {
      blogPostData.media_ids = images.map((img) => img.id);
    }

    // Remove empty optional fields
    if (!blogPostData.slug) delete blogPostData.slug;
    if (!blogPostData.excerpt) delete blogPostData.excerpt;
    if (!blogPostData.meta_title) delete blogPostData.meta_title;
    if (!blogPostData.meta_description) delete blogPostData.meta_description;
    if (!blogPostData.published_at) delete blogPostData.published_at;

    await blogStore.createBlogPost(blogPostData);

    useToast().add({
      title: 'Success',
      description: `Blog post "${form.value.title}" created successfully`,
      color: 'success',
    });

    // Navigate to the blog list
    await router.push('/cms/blog');
  } catch (error: unknown) {
    console.error('Error creating blog post:', error);

    // Handle API validation errors
    const fetchError = error as { data?: { errors?: Record<string, string> }; message?: string };
    if (fetchError.data && fetchError.data.errors) {
      errors.value = fetchError.data.errors;
      useToast().add({
        title: 'Validation Error',
        description: 'Please check the form for errors',
        color: 'error',
      });
    } else {
      useToast().add({
        title: 'Error',
        description:
          (error instanceof Error ? error.message : undefined) || fetchError.message || 'Failed to create blog post',
        color: 'error',
      });
    }
  } finally {
    isSubmitting.value = false;
  }
};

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
  title: 'Create New Blog Post - Blog',
});
</script>

<style scoped>
.prose {
  color: inherit;
}

.prose h1 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.prose .lead {
  font-size: 1.25rem;
  margin-bottom: 1.5rem;
}

.prose p {
  margin-bottom: 1rem;
  line-height: 1.7;
}
</style>
