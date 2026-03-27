<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $t('blog.title') }}</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $t('blog.description') }}</p>
      </div>
      <button
        class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-sm"
        @click="openCreateModal"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        {{ $t('blog.add_post') }}
      </button>
    </div>

    <!-- Filters Card -->
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Search -->
        <div class="lg:col-span-2">
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">{{
            $t('common.search')
          }}</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </div>
            <input
              v-model="searchTerm"
              type="text"
              :placeholder="$t('blog.search_posts')"
              class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
            />
          </div>
        </div>

        <!-- Status Filter -->
        <UISelect v-model="statusFilter" :label="$t('blog.status')" :options="statusFilterOptions" />

        <!-- Featured Filter -->
        <UISelect v-model="featuredFilter" :label="$t('blog.featured')" :options="featuredFilterOptions" />
      </div>

      <!-- Clear Filters -->
      <div class="mt-4 flex justify-end">
        <button
          class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
          @click="clearFilters"
        >
          {{ $t('common.clear_filters') }}
        </button>
      </div>
    </div>

    <!-- Blog Posts Table -->
    <div
      class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden"
    >
      <!-- Desktop Table -->
      <div class="hidden md:block overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-700/50">
            <tr>
              <th
                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider w-20"
              >
                {{ $t('common.image') }}
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider"
              >
                {{ $t('blog.post_title') }}
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider"
              >
                {{ $t('blog.status') }}
              </th>
              <th
                class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider"
              >
                {{ $t('blog.featured') }}
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider"
              >
                {{ $t('blog.created') }}
              </th>
              <th
                class="px-6 py-4 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider"
              >
                {{ $t('common.actions') }}
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            <tr
              v-for="post in blogStore.blogPosts"
              :key="post.id"
              class="hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition-colors"
              @click="viewBlogPost(post)"
            >
              <!-- Image -->
              <td class="px-6 py-4">
                <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 flex-shrink-0">
                  <img
                    v-if="post.media && post.media.length > 0"
                    :src="getImageUrl(post.media[0])"
                    :alt="post.title"
                    class="w-full h-full object-cover"
                  />
                  <div v-else class="w-full h-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                      />
                    </svg>
                  </div>
                </div>
              </td>

              <!-- Title -->
              <td class="px-6 py-4">
                <p class="font-medium text-gray-900 dark:text-white">{{ post.title }}</p>
              </td>

              <!-- Status -->
              <td class="px-6 py-4">
                <span
                  :class="[
                    'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
                    post.published
                      ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400'
                      : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400',
                  ]"
                >
                  {{ post.published ? $t('blog.published') : $t('blog.draft') }}
                </span>
              </td>

              <!-- Featured -->
              <td class="px-6 py-4 text-center">
                <svg
                  :class="post.featured ? 'text-yellow-500' : 'text-gray-300 dark:text-gray-600'"
                  class="w-5 h-5 mx-auto"
                  :fill="post.featured ? 'currentColor' : 'none'"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                  />
                </svg>
              </td>

              <!-- Created -->
              <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                {{ formatDate(post.created_at) }}
              </td>

              <!-- Actions -->
              <td class="px-6 py-4">
                <div class="flex items-center justify-end gap-2">
                  <button
                    class="p-2 text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                    :title="$t('common.edit')"
                    @click.stop="editBlogPost(post)"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                      />
                    </svg>
                  </button>
                  <button
                    class="p-2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                    :title="$t('common.delete')"
                    @click.stop="deleteBlogPost(post.id)"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="blogStore.blogPosts.length === 0" class="py-16 text-center">
          <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
            />
          </svg>
          <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">{{ $t('blog.no_posts_found') }}</h3>
          <p class="text-gray-500 dark:text-gray-400">{{ $t('common.create_first') }}</p>
        </div>
      </div>

      <!-- Mobile Card View -->
      <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
        <div
          v-for="post in blogStore.blogPosts"
          :key="post.id"
          class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
          @click="viewBlogPost(post)"
        >
          <div class="flex gap-3">
            <!-- Image -->
            <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 flex-shrink-0">
              <img
                v-if="post.media && post.media.length > 0"
                :src="getImageUrl(post.media[0])"
                :alt="post.title"
                class="w-full h-full object-cover"
              />
              <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  />
                </svg>
              </div>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2 mb-2">
                <h3 class="font-medium text-gray-900 dark:text-white text-sm line-clamp-2">{{ post.title }}</h3>
                <svg
                  :class="post.featured ? 'text-yellow-500' : 'text-gray-300 dark:text-gray-600'"
                  class="w-4 h-4 flex-shrink-0"
                  :fill="post.featured ? 'currentColor' : 'none'"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                  />
                </svg>
              </div>

              <div class="flex items-center gap-2 mb-3">
                <span
                  :class="[
                    'inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium',
                    post.published
                      ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400'
                      : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400',
                  ]"
                >
                  {{ post.published ? $t('blog.published') : $t('blog.draft') }}
                </span>
                <span class="text-xs text-gray-500 dark:text-gray-400">
                  {{ formatDate(post.created_at) }}
                </span>
              </div>

              <!-- Actions -->
              <div class="flex gap-2">
                <button
                  class="flex-1 inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors"
                  @click.stop="editBlogPost(post)"
                >
                  <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                    />
                  </svg>
                  {{ $t('common.edit') }}
                </button>
                <button
                  class="p-1.5 text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 rounded-lg transition-colors"
                  @click.stop="deleteBlogPost(post.id)"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State Mobile -->
        <div v-if="blogStore.blogPosts.length === 0" class="py-12 text-center">
          <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
            />
          </svg>
          <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $t('blog.no_posts_found') }}</p>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="blogStore.hasPagination" class="flex items-center justify-between">
      <p class="text-sm text-gray-500 dark:text-gray-400">{{ blogStore.totalItems }} {{ $t('common.entries') }}</p>
      <div class="flex items-center gap-2">
        <button
          :disabled="blogStore.currentPage <= 1"
          class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          @click="handlePageChange(blogStore.currentPage - 1)"
        >
          {{ $t('common.previous') }}
        </button>
        <span class="text-sm text-gray-600 dark:text-gray-400">
          {{ blogStore.currentPage }} / {{ blogStore.totalPages }}
        </span>
        <button
          :disabled="blogStore.currentPage >= blogStore.totalPages"
          class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          @click="handlePageChange(blogStore.currentPage + 1)"
        >
          {{ $t('common.next') }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, watch, onMounted } from 'vue';
import { format } from 'date-fns';
import { type BlogPost, type Media, useBlogStore } from '~/composables/useBlog';
import { useMedia } from '~/composables/useMedia';

const { t } = useI18n();
const router = useRouter();
const blogStore = useBlogStore();
const { getMediaUrl } = useMedia();

// State
const searchTerm = ref('');
const _sortBy = ref('title');
const _sortOrder = ref<'asc' | 'desc'>('asc');

// Filters
const statusFilter = ref('');
const featuredFilter = ref('');

const statusFilterOptions = computed(() => [
  { label: t('blog.all_statuses'), value: '' },
  { label: t('blog.published'), value: 'true' },
  { label: t('blog.draft'), value: 'false' },
]);

const featuredFilterOptions = computed(() => [
  { label: t('blog.all_posts'), value: '' },
  { label: t('blog.featured'), value: 'true' },
  { label: t('blog.not_featured'), value: 'false' },
]);

// Methods
const formatDate = (dateString?: string) => {
  if (!dateString) return '-';
  try {
    return format(new Date(dateString), 'MMM dd, yyyy');
  } catch {
    return '-';
  }
};

const getImageUrl = (media: Media): string => {
  return getMediaUrl(media);
};

const deleteBlogPost = async (id?: number) => {
  if (!id) return;

  if (!confirm(t('blog.confirm_delete'))) {
    return;
  }

  try {
    await blogStore.deleteBlogPost(id);
    useToast().add({
      title: t('common.success'),
      description: t('blog.post_deleted_successfully'),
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

const editBlogPost = (blogPost: BlogPost) => {
  router.push(`/cms/blog/${blogPost.id}/edit`);
};

const viewBlogPost = (blogPost: BlogPost) => {
  router.push(`/cms/blog/${blogPost.id}`);
};

const openCreateModal = () => {
  router.push('/cms/blog/create');
};

const handlePageChange = (page: number) => {
  blogStore.goToPage(page);
};

const applyFilters = () => {
  const filters: { published?: boolean; featured?: boolean; title?: string } = {};

  if (statusFilter.value) {
    filters.published = statusFilter.value === 'true';
  }

  if (featuredFilter.value) {
    filters.featured = featuredFilter.value === 'true';
  }

  if (searchTerm.value) {
    filters.title = searchTerm.value;
  }

  blogStore.fetchBlogPosts(1, filters);
};

const clearFilters = () => {
  statusFilter.value = '';
  featuredFilter.value = '';
  searchTerm.value = '';
  blogStore.fetchBlogPosts();
};

// Watch filters for real-time filtering
watch(
  [searchTerm, statusFilter, featuredFilter],
  useDebounceFn(() => {
    applyFilters();
  }, 500),
);

// Initialize
onMounted(() => {
  blogStore.fetchBlogPosts();
});
</script>
