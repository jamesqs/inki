<template>
  <div>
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
          <h3 class="text-sm font-medium text-red-800 dark:text-red-200">{{ $t('blog.error_loading') }}</h3>
          <p class="text-sm text-red-700 dark:text-red-300 mt-1">{{ blogStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Blog Post Content -->
    <div v-else-if="blogPost" class="space-y-6">
      <!-- Header -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <!-- Back Button -->
            <div class="mb-4">
              <UButton variant="ghost" rounded="full" size="sm" @click="goBack">
                <Icon name="i-lucide-arrow-left" class="w-4 h-4" />
              </UButton>
            </div>

            <!-- Title and Meta -->
            <div class="space-y-3">
              <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ blogPost.title }}</h1>

              <!-- Status Badges -->
              <div class="flex items-center gap-2">
                <UBadge :variant="blogPost.published ? 'success' : 'warning'">
                  {{ blogPost.published ? $t('blog.published') : $t('blog.draft') }}
                </UBadge>

                <UBadge v-if="blogPost.featured" variant="info">
                  <Icon name="i-lucide-star" class="w-3 h-3 mr-1" />
                  {{ $t('blog.featured') }}
                </UBadge>
              </div>

              <!-- Meta Information -->
              <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                <span v-if="blogPost.created_at">
                  {{ $t('blog.created') }}: {{ formatDate(blogPost.created_at) }}
                </span>
                <span v-if="blogPost.updated_at && blogPost.updated_at !== blogPost.created_at">
                  {{ $t('blog.updated') }}: {{ formatDate(blogPost.updated_at) }}
                </span>
                <span v-if="blogPost.published_at && blogPost.published">
                  {{ $t('blog.published') }}: {{ formatDate(blogPost.published_at) }}
                </span>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center gap-2 ml-6">
            <UButton variant="primary" rounded="full" @click="editBlogPost">
              <Icon name="i-lucide-pencil" class="w-4 h-4 mr-2" />
              {{ $t('common.edit') }}
            </UButton>

            <UButton variant="danger" rounded="full" @click="deleteBlogPost">
              <Icon name="i-lucide-trash-2" class="w-4 h-4" />
            </UButton>
          </div>
        </div>
      </div>

      <!-- Images Gallery -->
      <div
        v-if="blogPost.media && blogPost.media.length > 0"
        class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6"
      >
        <div class="flex items-center gap-2 mb-4">
          <div class="w-10 h-10 bg-pink-50 dark:bg-pink-900/30 rounded-xl flex items-center justify-center">
            <Icon name="i-lucide-images" class="w-5 h-5 text-pink-600 dark:text-pink-400" />
          </div>
          <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.images') }}</h2>
          <span class="text-sm text-gray-500 dark:text-gray-400 ml-auto"
            >{{ blogPost.media.length }} {{ $t('blog.image') }}</span
          >
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div
            v-for="(media, index) in blogPost.media"
            :key="media.id"
            class="relative group aspect-square rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-blue-500 transition-colors"
            @click="openImagePreview(index)"
          >
            <img :src="getImageUrl(media)" :alt="media.file_name" class="w-full h-full object-cover" />
            <div
              class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-200 flex items-center justify-center"
            >
              <Icon
                name="i-lucide-maximize-2"
                class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition-opacity"
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Content Sections -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Excerpt -->
          <div
            v-if="blogPost.excerpt"
            class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6"
          >
            <div class="flex items-center gap-2 mb-4">
              <div class="w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                <Icon name="i-lucide-file-text" class="w-5 h-5 text-purple-600 dark:text-purple-400" />
              </div>
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.excerpt') }}</h2>
            </div>
            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ blogPost.excerpt }}</p>
          </div>

          <!-- Main Content -->
          <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                <Icon name="i-lucide-file-text" class="w-5 h-5 text-blue-600 dark:text-blue-400" />
              </div>
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.content') }}</h2>
            </div>
            <!-- eslint-disable-next-line vue/no-v-html -->
            <div class="blog-content" v-html="blogPost.content"></div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Publishing Info -->
          <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                <Icon name="i-lucide-calendar" class="w-5 h-5 text-green-600 dark:text-green-400" />
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.publishing') }}</h3>
            </div>
            <div class="space-y-3">
              <div class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700">
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.status') }}</div>
                <div class="w-2/3">
                  <UBadge :variant="blogPost.published ? 'success' : 'warning'" size="sm">
                    {{ blogPost.published ? $t('blog.published') : $t('blog.draft') }}
                  </UBadge>
                </div>
              </div>

              <div class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700">
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.featured') }}</div>
                <div class="w-2/3">
                  <UBadge :variant="blogPost.featured ? 'info' : 'neutral'" size="sm">
                    {{ blogPost.featured ? $t('blog.yes') : $t('blog.no') }}
                  </UBadge>
                </div>
              </div>

              <div
                v-if="blogPost.published_at"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.published') }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white">{{ formatDate(blogPost.published_at) }}</div>
              </div>
            </div>
          </div>

          <!-- SEO Info -->
          <div
            v-if="blogPost.meta_title || blogPost.meta_description"
            class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6"
          >
            <div class="flex items-center gap-2 mb-4">
              <div class="w-10 h-10 bg-orange-50 dark:bg-orange-900/30 rounded-xl flex items-center justify-center">
                <Icon name="i-lucide-search" class="w-5 h-5 text-orange-600 dark:text-orange-400" />
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.seo_metadata') }}</h3>
            </div>
            <div class="space-y-4">
              <div v-if="blogPost.meta_title" class="py-3 border-b border-gray-100 dark:border-gray-700">
                <label class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.meta_title') }}</label>
                <p class="text-sm text-gray-900 dark:text-white mt-1">{{ blogPost.meta_title }}</p>
              </div>

              <div
                v-if="blogPost.meta_description"
                class="py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <label class="text-sm font-medium text-gray-600 dark:text-gray-400">{{
                  $t('blog.meta_description')
                }}</label>
                <p class="text-sm text-gray-900 dark:text-white mt-1">{{ blogPost.meta_description }}</p>
              </div>
            </div>
          </div>

          <!-- Technical Info -->
          <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-10 h-10 bg-gray-50 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <Icon name="i-lucide-info" class="w-5 h-5 text-gray-600 dark:text-gray-400" />
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.details') }}</h3>
            </div>
            <div class="space-y-3">
              <div v-if="blogPost.slug" class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700">
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.slug') }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-mono break-all">{{ blogPost.slug }}</div>
              </div>

              <div v-if="blogPost.id" class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700">
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.id') }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-mono">{{ blogPost.id }}</div>
              </div>

              <div v-if="blogPost.category" class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700">
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.category') }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white">{{ blogPost.category.name }}</div>
              </div>

              <div
                v-if="blogPost.user"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ $t('blog.author') }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white">{{ blogPost.user.name }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Not Found State -->
    <div v-else class="text-center py-12">
      <Icon name="i-lucide-file-x" class="h-12 w-12 text-gray-400 mx-auto mb-4" />
      <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">{{ $t('blog.not_found') }}</h3>
      <p class="text-gray-500 dark:text-gray-400 mb-6">{{ $t('blog.not_found_description') }}</p>
      <UButton variant="outline" @click="goBack">
        {{ $t('blog.go_back') }}
      </UButton>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Media } from '~/composables/useBlog';
import { useBlogStore } from '~/composables/useBlog';
import { useMedia } from '~/composables/useMedia';
import { format } from 'date-fns';

const { t } = useI18n();
const route = useRoute();
const router = useRouter();
const blogStore = useBlogStore();
const { getMediaUrl } = useMedia();

// Get blog post ID from route params
const blogPostId = computed(() => {
  const id = route.params.id;
  return Array.isArray(id) ? parseInt(id[0]) : parseInt(id as string);
});

// Get current blog post
const blogPost = computed(() => blogStore.currentBlogPost);

// Format date helper
const formatDate = (dateString: string) => {
  try {
    return format(new Date(dateString), "MMM dd, yyyy 'at' HH:mm");
  } catch {
    return dateString;
  }
};

// Get image URL
const getImageUrl = (media: Media): string => {
  return getMediaUrl(media);
};

// Open image preview
const openImagePreview = (index: number) => {
  // TODO: Implement image preview modal
  // For now, open in new tab
  if (blogPost.value?.media && blogPost.value.media[index]) {
    window.open(getImageUrl(blogPost.value.media[index]), '_blank');
  }
};

// Actions
const goBack = () => {
  router.push('/cms/blog');
};

const editBlogPost = () => {
  router.push(`/cms/blog/${blogPostId.value}/edit`);
};

const _togglePublished = async () => {
  if (!blogPost.value) return;

  try {
    const newStatus = !blogPost.value.published;
    await blogStore.updateBlogPost(blogPost.value.id!, {
      published: newStatus,
      published_at: newStatus ? new Date().toISOString() : undefined,
    });

    useToast().add({
      title: t('common.success'),
      description: newStatus ? t('blog.published_success') : t('blog.unpublished_success'),
      color: 'success',
    });
  } catch (error) {
    useToast().add({
      title: t('common.error'),
      description: error instanceof Error ? error.message : t('blog.failed_to_delete_post'),
      color: 'error',
    });
  }
};

const _toggleFeatured = async () => {
  if (!blogPost.value) return;

  try {
    const newFeaturedStatus = !blogPost.value.featured;
    await blogStore.updateBlogPost(blogPost.value.id!, { featured: newFeaturedStatus });

    useToast().add({
      title: t('common.success'),
      description: newFeaturedStatus ? t('blog.featured_added') : t('blog.featured_removed'),
      color: 'success',
    });
  } catch (error) {
    useToast().add({
      title: t('common.error'),
      description: error instanceof Error ? error.message : t('blog.failed_to_delete_post'),
      color: 'error',
    });
  }
};

const deleteBlogPost = async () => {
  if (!blogPost.value) return;

  const confirmed = confirm(t('blog.confirm_delete'));

  if (confirmed) {
    try {
      await blogStore.deleteBlogPost(blogPost.value.id!);

      useToast().add({
        title: t('common.success'),
        description: t('blog.post_deleted_successfully'),
        color: 'success',
      });

      await router.push('/cms/blog');
    } catch (error) {
      useToast().add({
        title: t('common.error'),
        description: error instanceof Error ? error.message : t('blog.failed_to_delete_post'),
        color: 'error',
      });
    }
  }
};

// Fetch blog post on mount
onMounted(async () => {
  if (blogPostId.value) {
    await blogStore.fetchBlogPost(blogPostId.value);
  }
});

// Watch for route changes
watch(
  () => route.params.id,
  async (newId) => {
    if (newId) {
      const id = Array.isArray(newId) ? parseInt(newId[0]) : parseInt(newId as string);
      await blogStore.fetchBlogPost(id);
    }
  },
);

// Set page title
useHead({
  title: computed(() => (blogPost.value ? `${blogPost.value.title} - Blog` : 'Blog Post - Blog')),
});
</script>

<style scoped>
.blog-content {
  color: rgb(55 65 81);
  line-height: 1.75;
}

.dark .blog-content,
:global(.dark) .blog-content {
  color: rgb(243 244 246);
}

.blog-content :deep(h1) {
  font-size: 1.875rem;
  font-weight: 700;
  margin-bottom: 1rem;
  margin-top: 1.5rem;
  color: rgb(17 24 39);
}

:global(.dark) .blog-content :deep(h1) {
  color: rgb(255 255 255);
}

.blog-content :deep(h2) {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 0.75rem;
  margin-top: 1.25rem;
  color: rgb(17 24 39);
}

:global(.dark) .blog-content :deep(h2) {
  color: rgb(255 255 255);
}

.blog-content :deep(h3) {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  margin-top: 1rem;
  color: rgb(17 24 39);
}

:global(.dark) .blog-content :deep(h3) {
  color: rgb(255 255 255);
}

.blog-content :deep(p) {
  margin-bottom: 1rem;
}

.blog-content :deep(ul) {
  list-style-type: disc;
  margin-left: 1.5rem;
  margin-bottom: 1rem;
}

.blog-content :deep(ol) {
  list-style-type: decimal;
  margin-left: 1.5rem;
  margin-bottom: 1rem;
}

.blog-content :deep(li) {
  margin-bottom: 0.25rem;
}

.blog-content :deep(blockquote) {
  border-left: 4px solid rgb(209 213 219);
  padding-left: 1rem;
  font-style: italic;
  margin: 1rem 0;
  color: rgb(107 114 128);
}

:global(.dark) .blog-content :deep(blockquote) {
  border-left-color: rgb(75 85 99);
  color: rgb(156 163 175);
}

.blog-content :deep(code) {
  background-color: rgb(243 244 246);
  padding: 0.125rem 0.25rem;
  border-radius: 0.25rem;
  font-size: 0.875rem;
  font-family: monospace;
  color: rgb(220 38 38);
}

:global(.dark) .blog-content :deep(code) {
  background-color: rgb(55 65 81);
  color: rgb(248 113 113);
}

.blog-content :deep(pre) {
  background-color: rgb(17 24 39);
  color: rgb(243 244 246);
  padding: 1rem;
  border-radius: 0.5rem;
  overflow-x: auto;
  margin-bottom: 1rem;
}

.blog-content :deep(pre code) {
  background-color: transparent;
  padding: 0;
  color: rgb(243 244 246);
}

.blog-content :deep(a) {
  color: rgb(37 99 235);
  text-decoration: underline;
}

.blog-content :deep(a:hover) {
  color: rgb(29 78 216);
}

:global(.dark) .blog-content :deep(a) {
  color: rgb(96 165 250);
}

:global(.dark) .blog-content :deep(a:hover) {
  color: rgb(147 197 253);
}

.blog-content :deep(hr) {
  margin: 1.5rem 0;
  border-top: 1px solid rgb(209 213 219);
}

:global(.dark) .blog-content :deep(hr) {
  border-top-color: rgb(75 85 99);
}

.blog-content :deep(strong) {
  font-weight: 700;
  color: rgb(17 24 39);
}

:global(.dark) .blog-content :deep(strong) {
  color: rgb(255 255 255);
}

.blog-content :deep(em) {
  font-style: italic;
}

.blog-content :deep(s) {
  text-decoration: line-through;
}
</style>
