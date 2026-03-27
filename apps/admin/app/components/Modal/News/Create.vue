<template>
  <!-- Modal for creating news articles -->
  <UModal v-model:open="isModalOpen">
    <template #header>
      <PageHeading>
        <template #heading>
          <Heading>Create News Article</Heading>
        </template>
      </PageHeading>
    </template>

    <template #body>
      <div class="space-y-4 flex-col">
        <div class="grid grid-cols-1 gap-4">
          <!-- Title -->
          <UFormField label="Title" name="title">
            <UInput v-model="newNewsArticle.title" placeholder="Enter news article title" />
          </UFormField>

          <!-- Excerpt -->
          <UFormField label="Excerpt" name="excerpt">
            <UTextarea v-model="newNewsArticle.excerpt" placeholder="Enter a brief excerpt" :rows="3" />
          </UFormField>

          <!-- Content -->
          <UFormField label="Content" name="content">
            <UTextarea v-model="newNewsArticle.content" placeholder="Enter news article content" :rows="10" />
          </UFormField>

          <div class="grid grid-cols-2 gap-4">
            <!-- Status -->
            <UFormField label="Status" name="status">
              <USelect v-model="newNewsArticle.status" :options="statusOptions" placeholder="Select status" />
            </UFormField>

            <!-- Priority -->
            <UFormField label="Priority" name="priority">
              <USelect v-model="newNewsArticle.priority" :options="priorityOptions" placeholder="Select priority" />
            </UFormField>
          </div>

          <!-- Author -->
          <UFormField label="Author" name="author">
            <UInput v-model="newNewsArticle.author" placeholder="Enter author name" />
          </UFormField>

          <!-- Published Date (only show if status is published or scheduled) -->
          <UFormField
            v-if="newNewsArticle.status === 'published' || newNewsArticle.status === 'scheduled'"
            label="Published Date"
            name="published_at"
          >
            <UInput v-model="newNewsArticle.published_at" type="datetime-local" placeholder="Select publish date" />
          </UFormField>
        </div>
      </div>
    </template>

    <template #footer>
      <div class="flex justify-end gap-3">
        <UButton color="gray" variant="solid" @click="closeModal(false)"> Cancel </UButton>
        <UButton color="primary" variant="solid" :loading="isSubmitting" @click="createNewsArticle">
          Create News Article
        </UButton>
      </div>
    </template>
  </UModal>
</template>

<script setup lang="ts">
// Modal and form state
import PageHeading from '~/components/PageHeading.vue';

const emit = defineEmits(['news-created', 'close']);

const isModalOpen = ref(false);
const isSubmitting = ref(false);

const newNewsArticle = ref({
  title: '',
  slug: '',
  content: '',
  excerpt: '',
  published: false,
  breaking: false,
  meta_title: '',
  meta_description: '',
  source: '',
  published_at: '',
});

const statusOptions = [
  { label: 'Draft', value: 'draft' },
  { label: 'Published', value: 'published' },
  { label: 'Scheduled', value: 'scheduled' },
];

const priorityOptions = [
  { label: 'Low', value: 'low' },
  { label: 'Normal', value: 'normal' },
  { label: 'High', value: 'high' },
  { label: 'Urgent', value: 'urgent' },
];

// Reset form function
const resetForm = () => {
  newNewsArticle.value = {
    title: '',
    content: '',
    excerpt: '',
    status: 'draft',
    priority: 'normal',
    author: '',
    published_at: '',
  };
};

// Create News Article function
const createNewsArticle = async () => {
  isSubmitting.value = true;
  try {
    // TODO: Replace with actual API call

    // Simulate API call
    await new Promise((resolve) => setTimeout(resolve, 1000));

    // Show success notification
    useToast().add({
      title: 'Success',
      description: `News article "${newNewsArticle.value.title}" created successfully`,
      color: 'success',
    });

    // Emit event to parent to refresh the list
    emit('news-created');

    // Close modal and reset form
    closeModal(true);
  } catch (error) {
    console.error('Error creating news article:', error);
    // Show error notification
    useToast().add({
      title: 'Error',
      description: error instanceof Error ? error.message : 'Failed to create news article',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

// Close modal function
const closeModal = (success: boolean) => {
  isModalOpen.value = false;
  emit('close', success);

  if (!success) {
    resetForm();
  }
};

// Open modal when component is mounted
onMounted(() => {
  isModalOpen.value = true;
});

// Watch for modal close to reset form
watch(isModalOpen, (newValue) => {
  if (!newValue) {
    resetForm();
    emit('close');
  }
});
</script>
