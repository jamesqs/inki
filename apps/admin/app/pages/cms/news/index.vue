<template>
  <div>
    <!-- Page Header -->
    <PageHeader
      v-model:search-value="searchTerm"
      title="News Articles"
      description="Manage news articles and announcements"
      :primary-action="{ label: 'Add News Article', icon: 'i-lucide-plus' }"
      :show-search="true"
      search-placeholder="Search news articles by title or content..."
      @primary-action="openCreateModal"
    />

    <!-- Data Table -->
    <DataTable
      :data="filteredNewsArticles"
      :columns="tableColumns"
      :loading="isLoading"
      :selectable="true"
      :selected-items="selectedNewsArticles"
      :all-selected="allSelected"
      :selected-count="selectedNewsArticles.length"
      :sort-field="sortField"
      :sort-order="sortOrder"
      :bulk-actions="bulkActions"
      :row-actions="rowActions"
      empty-message="No news articles found"
      @select-all="toggleSelectAll"
      @toggle-select="toggleNewsArticleSelection"
      @sort="handleSort"
      @bulk-action="handleBulkAction"
      @row-action="handleRowAction"
      @row-click="viewNewsArticle"
    >
      <!-- Custom cell templates -->
      <template #cell-status="{ value }">
        <span
          class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
          :class="getStatusClass(value)"
        >
          {{ getStatusLabel(value) }}
        </span>
      </template>

      <template #cell-priority="{ value }">
        <span
          class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
          :class="getPriorityClass(value)"
        >
          {{ getPriorityLabel(value) }}
        </span>
      </template>
    </DataTable>

    <!-- Create News Article Modal -->
    <ModalNewsCreate v-if="showCreateModal" @news-created="onNewsCreated" @close="showCreateModal = false" />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

const router = useRouter();

interface NewsArticle {
  id: number;
  title: string;
  content: string;
  excerpt: string;
  status: 'draft' | 'published' | 'scheduled';
  priority: 'low' | 'normal' | 'high' | 'urgent';
  author: string;
  created_at: string;
  updated_at: string;
  published_at?: string;
}

// State
const newsArticles = ref<NewsArticle[]>([]);
const selectedNewsArticles = ref<NewsArticle[]>([]);
const searchTerm = ref('');
const sortField = ref('title');
const sortOrder = ref<'asc' | 'desc'>('asc');
const showCreateModal = ref(false);
const isLoading = ref(false);

// Mock data for now - replace with real API calls
const mockNewsArticles: NewsArticle[] = [
  {
    id: 1,
    title: 'New Property Regulations 2024',
    content: 'Lorem ipsum dolor sit amet...',
    excerpt: 'Important updates to property regulations coming into effect this year.',
    status: 'published',
    priority: 'high',
    author: 'John Doe',
    created_at: '2024-01-15T10:00:00Z',
    updated_at: '2024-01-15T10:00:00Z',
    published_at: '2024-01-15T10:00:00Z',
  },
  {
    id: 2,
    title: 'Office Expansion Announcement',
    content: 'Lorem ipsum dolor sit amet...',
    excerpt: 'We are excited to announce the opening of our new office location.',
    status: 'draft',
    priority: 'normal',
    author: 'Jane Smith',
    created_at: '2024-01-14T10:00:00Z',
    updated_at: '2024-01-14T10:00:00Z',
  },
  {
    id: 3,
    title: 'System Maintenance Schedule',
    content: 'Lorem ipsum dolor sit amet...',
    excerpt: 'Scheduled maintenance window for our platform services.',
    status: 'scheduled',
    priority: 'urgent',
    author: 'Tech Team',
    created_at: '2024-01-13T10:00:00Z',
    updated_at: '2024-01-13T10:00:00Z',
    published_at: '2024-01-20T02:00:00Z',
  },
];

// Table configuration
const tableColumns = [
  { key: 'title', label: 'Title', sortable: true, width: 'w-64' },
  { key: 'status', label: 'Status', sortable: true, width: 'w-24' },
  { key: 'priority', label: 'Priority', sortable: true, width: 'w-24' },
  { key: 'author', label: 'Author', sortable: true, width: 'w-32' },
  { key: 'created_at', label: 'Created', sortable: true, type: 'date', width: 'w-32' },
];

const bulkActions = [
  { key: 'delete', label: 'Delete', icon: 'i-lucide-trash-2', color: 'error' },
  { key: 'publish', label: 'Publish', icon: 'i-lucide-send' },
  { key: 'export', label: 'Export', icon: 'i-lucide-download' },
];

const rowActions = [
  { key: 'view', label: 'View', icon: 'i-lucide-eye' },
  { key: 'edit', label: 'Edit', icon: 'i-lucide-pencil' },
  { key: 'delete', label: 'Delete', icon: 'i-lucide-trash-2' },
];

// Computed properties
const filteredNewsArticles = computed(() => {
  let articles = newsArticles.value;

  // Apply search filter
  if (searchTerm.value) {
    const term = searchTerm.value.toLowerCase();
    articles = articles.filter(
      (article: NewsArticle) =>
        article.title.toLowerCase().includes(term) ||
        article.content.toLowerCase().includes(term) ||
        article.excerpt.toLowerCase().includes(term),
    );
  }

  // Apply sorting
  articles = [...articles].sort((a, b) => {
    const aValue = a[sortField.value as keyof NewsArticle];
    const bValue = b[sortField.value as keyof NewsArticle];

    let comparison = 0;
    if (aValue < bValue) comparison = -1;
    if (aValue > bValue) comparison = 1;

    return sortOrder.value === 'asc' ? comparison : -comparison;
  });

  return articles;
});

const allSelected = computed(() => {
  return (
    selectedNewsArticles.value.length === filteredNewsArticles.value.length && filteredNewsArticles.value.length > 0
  );
});

// Methods
const toggleSelectAll = (selected: boolean) => {
  selectedNewsArticles.value = selected ? [...filteredNewsArticles.value] : [];
};

const toggleNewsArticleSelection = (newsArticle: NewsArticle) => {
  const index = selectedNewsArticles.value.findIndex((a) => a.id === newsArticle.id);
  if (index > -1) {
    selectedNewsArticles.value.splice(index, 1);
  } else {
    selectedNewsArticles.value.push(newsArticle);
  }
};

const handleSort = (field: string) => {
  if (sortField.value === field) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortField.value = field;
    sortOrder.value = 'asc';
  }
};

const handleBulkAction = (_action: string) => {
  selectedNewsArticles.value = [];
};

const handleRowAction = (action: string, newsArticle: NewsArticle) => {
  switch (action) {
    case 'view':
      viewNewsArticle(newsArticle);
      break;
    case 'edit':
      router.push(`/cms/news/${newsArticle.id}/edit`);
      break;
    case 'delete':
      break;
  }
};

const viewNewsArticle = (newsArticle: NewsArticle) => {
  router.push(`/cms/news/${newsArticle.id}`);
};

const openCreateModal = () => {
  showCreateModal.value = true;
};

const onNewsCreated = () => {
  showCreateModal.value = false;
  // Refresh the list - replace with real API call
  newsArticles.value = [...mockNewsArticles];
};

const getStatusClass = (status: string) => {
  switch (status) {
    case 'published':
      return 'bg-green-100 text-green-800';
    case 'draft':
      return 'bg-yellow-100 text-yellow-800';
    case 'scheduled':
      return 'bg-blue-100 text-blue-800';
    default:
      return 'bg-gray-100 text-gray-800';
  }
};

const getStatusLabel = (status: string) => {
  switch (status) {
    case 'published':
      return 'Published';
    case 'draft':
      return 'Draft';
    case 'scheduled':
      return 'Scheduled';
    default:
      return 'Unknown';
  }
};

const getPriorityClass = (priority: string) => {
  switch (priority) {
    case 'urgent':
      return 'bg-red-100 text-red-800';
    case 'high':
      return 'bg-orange-100 text-orange-800';
    case 'normal':
      return 'bg-blue-100 text-blue-800';
    case 'low':
      return 'bg-gray-100 text-gray-800';
    default:
      return 'bg-gray-100 text-gray-800';
  }
};

const getPriorityLabel = (priority: string) => {
  switch (priority) {
    case 'urgent':
      return 'Urgent';
    case 'high':
      return 'High';
    case 'normal':
      return 'Normal';
    case 'low':
      return 'Low';
    default:
      return 'Unknown';
  }
};

// Initialize
onMounted(() => {
  isLoading.value = true;
  // Replace with real API call
  newsArticles.value = mockNewsArticles;
  isLoading.value = false;
});
</script>
