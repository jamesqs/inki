<template>
  <div class="space-y-6">
    <!-- Header -->
    <UIPageHeader title="Landing Page-ek" subtitle="Kampányoldalak kezelése és szerkesztése">
      <template #actions>
        <UIButton @click="showCreateModal = true">
          <template #icon-left>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </template>
          Új Landing Page
        </UIButton>
      </template>
    </UIPageHeader>

    <!-- Loading state -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="text-center">
        <div class="mx-auto mb-4 h-12 w-12 animate-spin rounded-full border-b-2 border-blue-600"></div>
        <p class="text-gray-500 dark:text-gray-400">Betöltés...</p>
      </div>
    </div>

    <!-- Error state -->
    <div v-else-if="error" class="rounded-lg bg-red-50 p-4 dark:bg-red-900/10">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Hiba történt</h3>
          <div class="mt-2 text-sm text-red-700 dark:text-red-300">
            {{ error }}
          </div>
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <div v-else-if="!landingPages || landingPages.length === 0" class="py-12 text-center">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
        />
      </svg>
      <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Még nincs landing page</h3>
      <p class="mt-1 text-sm text-gray-500">Kezdj el egy új kampányoldalt létrehozni.</p>
      <div class="mt-6">
        <UIButton @click="showCreateModal = true">
          <template #icon-left>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </template>
          Új Landing Page
        </UIButton>
      </div>
    </div>

    <!-- Grid view -->
    <div v-else class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="page in landingPages"
        :key="page.id"
        class="relative rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
      >
        <!-- Status badge -->
        <div class="absolute right-4 top-4">
          <UIBadge :color="getStatusColor(page.status)">
            {{ getStatusLabel(page.status) }}
          </UIBadge>
        </div>

        <!-- Content -->
        <div class="mb-4">
          <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
            {{ page.campaignName }}
          </h3>
          <div class="mb-2 flex items-center text-sm text-gray-500 dark:text-gray-400">
            <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
              />
            </svg>
            <code class="text-xs">{{ page.slug }}</code>
          </div>
          <div class="text-xs text-gray-400 dark:text-gray-500">Frissítve: {{ formatDate(page.updatedAt) }}</div>
        </div>

        <!-- Preview -->
        <div
          class="mb-4 rounded border border-gray-200 p-4 dark:border-gray-700"
          :style="{
            backgroundColor: page.theme?.backgroundColor || '#ffffff',
            color: page.theme?.textColor || '#1f2937',
          }"
        >
          <div class="mb-1 text-xs font-semibold">{{ page.hero?.title || 'Üdvözöljük!' }}</div>
          <div class="text-xs opacity-75">{{ page.hero?.subtitle || '' }}</div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2">
          <UIButton size="sm" variant="outline" @click="navigateTo(`/landing-pages/${page.id}/edit`)">
            <template #icon-left>
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
            </template>
            Szerkesztés
          </UIButton>
          <UIButton size="sm" variant="ghost" @click="previewPage(page)">
            <template #icon-left>
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                />
              </svg>
            </template>
            Előnézet
          </UIButton>
          <div class="relative">
            <button
              class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
              @click="toggleMenu(page.id)"
            >
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
                />
              </svg>
            </button>
            <!-- Dropdown menu -->
            <div
              v-if="openMenuId === page.id"
              class="absolute right-0 top-full z-50 mt-1 w-48 rounded-lg border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800"
            >
              <button
                v-if="page.status === 'draft'"
                class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                @click="
                  handlePublish(page.id);
                  closeMenu();
                "
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Publikálás
              </button>
              <button
                v-else-if="page.status === 'published'"
                class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                @click="
                  handleUnpublish(page.id);
                  closeMenu();
                "
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Visszavonás
              </button>
              <button
                class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                @click="
                  openDuplicateModal(page.id);
                  closeMenu();
                "
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                  />
                </svg>
                Duplikálás
              </button>
              <button
                class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                @click="
                  handleArchive(page.id);
                  closeMenu();
                "
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"
                  />
                </svg>
                Archiválás
              </button>
              <button
                class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                @click="
                  handleDelete(page.id);
                  closeMenu();
                "
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
                Törlés
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create modal -->
    <UIModal v-model="showCreateModal" title="Új Landing Page létrehozása" size="md" show-close close-on-backdrop>
      <div class="space-y-4">
        <UIInput
          v-model="newPage.campaignName"
          label="Kampány neve"
          placeholder="pl. Nyári kampány 2025"
          :error="createErrors.campaignName"
          required
        />

        <UIInput
          v-model="newPage.slug"
          label="URL slug (opcionális)"
          placeholder="Automatikusan generálódik a névből"
          hint="Ha üresen hagyod, automatikusan generálódik a kampány nevéből"
        />
      </div>

      <template #footer>
        <UIButton variant="outline" @click="showCreateModal = false"> Mégse </UIButton>
        <UIButton :loading="creating" @click="handleCreate"> Létrehozás </UIButton>
      </template>
    </UIModal>

    <!-- Duplicate modal -->
    <UIModal v-model="showDuplicateModal" title="Landing Page duplikálása" size="md" show-close close-on-backdrop>
      <UIInput v-model="duplicatePageName" label="Új kampány neve" placeholder="Másolt kampány neve" required />

      <template #footer>
        <UIButton variant="outline" @click="showDuplicateModal = false"> Mégse </UIButton>
        <UIButton :loading="duplicating" @click="handleDuplicate"> Duplikálás </UIButton>
      </template>
    </UIModal>
  </div>
</template>

<script setup lang="ts">
import type { LandingPage } from '~/types/landing-page';

definePageMeta({
  layout: 'default',
});

const {
  fetchLandingPages,
  createLandingPage,
  deleteLandingPage,
  duplicateLandingPage,
  publishLandingPage,
  unpublishLandingPage,
  archiveLandingPage,
} = useLandingPages();
const toast = useToast();

const landingPages = ref<LandingPage[]>([]);
const loading = ref(false);
const error = ref<string | null>(null);

const showCreateModal = ref(false);
const showDuplicateModal = ref(false);
const creating = ref(false);
const duplicating = ref(false);
const pageToDuplicate = ref<string | null>(null);
const duplicatePageName = ref('');
const openMenuId = ref<string | null>(null);

const newPage = reactive({
  campaignName: '',
  slug: '',
});

const createErrors = reactive({
  campaignName: '',
});

// Menu handling
const toggleMenu = (id: string) => {
  openMenuId.value = openMenuId.value === id ? null : id;
};

const closeMenu = () => {
  openMenuId.value = null;
};

// Close menu on outside click
onMounted(() => {
  document.addEventListener('click', (e) => {
    const target = e.target as HTMLElement;
    if (!target.closest('.relative')) {
      closeMenu();
    }
  });
});

// Fetch landing pages
const loadLandingPages = async () => {
  loading.value = true;
  error.value = null;
  try {
    landingPages.value = await fetchLandingPages();
  } catch (err: unknown) {
    error.value = err instanceof Error ? err.message : 'Hiba történt a landing page-ek betöltése során';
  } finally {
    loading.value = false;
  }
};

// Create landing page
const handleCreate = async () => {
  // Validation
  createErrors.campaignName = '';
  if (!newPage.campaignName.trim()) {
    createErrors.campaignName = 'A kampány neve kötelező';
    return;
  }

  creating.value = true;
  try {
    const created = await createLandingPage({
      campaignName: newPage.campaignName,
      slug: newPage.slug || undefined,
    });

    toast.add({
      title: 'Sikeres létrehozás',
      description: 'A landing page sikeresen létrejött',
      color: 'success',
    });

    showCreateModal.value = false;
    newPage.campaignName = '';
    newPage.slug = '';

    // Navigate to edit page
    await navigateTo(`/landing-pages/${created.id}/edit`);
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült létrehozni a landing page-t';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  } finally {
    creating.value = false;
  }
};

// Delete landing page
const handleDelete = async (id: string) => {
  if (!confirm('Biztosan törölni szeretnéd ezt a landing page-t?')) {
    return;
  }

  try {
    await deleteLandingPage(id);
    toast.add({
      title: 'Sikeres törlés',
      description: 'A landing page törölve lett',
      color: 'success',
    });
    await loadLandingPages();
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült törölni a landing page-t';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  }
};

// Duplicate landing page
const openDuplicateModal = (id: string) => {
  pageToDuplicate.value = id;
  duplicatePageName.value = '';
  showDuplicateModal.value = true;
};

const handleDuplicate = async () => {
  if (!pageToDuplicate.value || !duplicatePageName.value.trim()) {
    return;
  }

  duplicating.value = true;
  try {
    const duplicated = await duplicateLandingPage(pageToDuplicate.value, duplicatePageName.value);
    toast.add({
      title: 'Sikeres duplikálás',
      description: 'A landing page duplikálva lett',
      color: 'success',
    });
    showDuplicateModal.value = false;
    await loadLandingPages();
    await navigateTo(`/landing-pages/${duplicated.id}/edit`);
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült duplikálni a landing page-t';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  } finally {
    duplicating.value = false;
  }
};

// Status actions
const handlePublish = async (id: string) => {
  try {
    await publishLandingPage(id);
    toast.add({
      title: 'Publikálva',
      description: 'A landing page publikálva lett',
      color: 'success',
    });
    await loadLandingPages();
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült publikálni';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  }
};

const handleUnpublish = async (id: string) => {
  try {
    await unpublishLandingPage(id);
    toast.add({
      title: 'Visszavonva',
      description: 'A landing page piszkozatba helyezve',
      color: 'success',
    });
    await loadLandingPages();
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült visszavonni';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  }
};

const handleArchive = async (id: string) => {
  try {
    await archiveLandingPage(id);
    toast.add({
      title: 'Archiválva',
      description: 'A landing page archiválva lett',
      color: 'success',
    });
    await loadLandingPages();
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : 'Nem sikerült archiválni';
    toast.add({
      title: 'Hiba',
      description: message,
      color: 'error',
    });
  }
};

// Preview
const previewPage = (page: LandingPage) => {
  window.open(`/landing-pages/${page.id}/preview`, '_blank');
};

// Utilities
const getStatusColor = (status: string): 'success' | 'warning' | 'gray' => {
  switch (status) {
    case 'published':
      return 'success';
    case 'draft':
      return 'warning';
    case 'archived':
      return 'gray';
    default:
      return 'gray';
  }
};

const getStatusLabel = (status: string) => {
  switch (status) {
    case 'published':
      return 'Publikált';
    case 'draft':
      return 'Piszkozat';
    case 'archived':
      return 'Archivált';
    default:
      return status;
  }
};

const formatDate = (dateString: string) => {
  const date = new Date(dateString);
  return new Intl.DateTimeFormat('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(date);
};

// Load on mount
onMounted(() => {
  loadLandingPages();
});
</script>
