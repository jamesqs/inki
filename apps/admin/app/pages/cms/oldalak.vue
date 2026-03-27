<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Statikus oldalak</h1>
      <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
        A publikus weboldal jogi és tartalmi oldalainak szerkesztése
      </p>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- Edit Mode -->
    <div v-else-if="editingPage" class="space-y-6">
      <!-- Back & Save Header -->
      <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <div class="flex items-center justify-between">
          <div>
            <UButton variant="ghost" size="sm" icon="i-lucide-arrow-left" class="mb-2" @click="cancelEdit">
              Vissza a listához
            </UButton>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ editingPage.title }} szerkesztése</h2>
          </div>
          <div class="flex items-center gap-3">
            <UButton variant="outline" size="sm" @click="cancelEdit">Mégse</UButton>
            <UButton :loading="saving" size="sm" @click="savePage">Mentés</UButton>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Title -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Alapadatok</h3>
            <div class="space-y-4">
              <UFormText
                v-model="form.title"
                label="Oldal címe"
                placeholder="pl. Általános Szerződési Feltételek"
                required
              />
              <UFormText v-model="form.effective_date" label="Hatályos dátum" type="date" placeholder="2025-12-01" />
            </div>
          </div>

          <!-- Content Editor -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tartalom</h3>
            <div class="static-page-editor">
              <WysiwygEditor v-model="form.content" placeholder="Írd ide az oldal tartalmát..." />
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- SEO -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">SEO</h3>
            <div class="space-y-4">
              <UFormText v-model="form.meta_title" label="Meta cím" placeholder="SEO cím" :maxlength="255" />
              <UFormTextarea
                v-model="form.meta_description"
                label="Meta leírás"
                placeholder="SEO leírás"
                rows="3"
                :maxlength="500"
              />
            </div>
          </div>

          <!-- Info -->
          <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Információ</h3>
            <div class="space-y-3 text-sm">
              <div class="flex justify-between">
                <span class="text-gray-500">Slug:</span>
                <span class="font-mono text-gray-900 dark:text-white">{{ editingPage.slug }}</span>
              </div>
              <div v-if="editingPage.updated_at" class="flex justify-between">
                <span class="text-gray-500">Módosítva:</span>
                <span class="text-gray-900 dark:text-white">{{ formatDate(editingPage.updated_at) }}</span>
              </div>
              <div class="pt-2">
                <a
                  :href="publicUrl(editingPage.slug)"
                  target="_blank"
                  class="text-blue-600 hover:text-blue-800 text-sm flex items-center gap-1"
                >
                  <Icon name="i-lucide-external-link" class="w-4 h-4" />
                  Megtekintés a publikus oldalon
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Page List -->
    <div v-else>
      <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
          <div
            v-for="page in pages"
            :key="page.slug"
            class="flex items-center justify-between p-5 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors cursor-pointer"
            @click="editPage(page.slug)"
          >
            <div>
              <h3 class="font-semibold text-gray-900 dark:text-white">{{ page.title }}</h3>
              <p class="text-sm text-gray-500 mt-0.5">
                <span class="font-mono">/{{ page.slug }}</span>
                <span v-if="page.effective_date" class="ml-3"> Hatályos: {{ page.effective_date }} </span>
              </p>
            </div>
            <div class="flex items-center gap-3">
              <span v-if="page.updated_at" class="text-xs text-gray-400">
                {{ formatDate(page.updated_at) }}
              </span>
              <UButton variant="outline" size="xs" icon="i-lucide-pencil" @click.stop="editPage(page.slug)">
                Szerkesztés
              </UButton>
            </div>
          </div>

          <div v-if="pages.length === 0" class="p-8 text-center text-gray-500">Nincsenek statikus oldalak.</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { format } from 'date-fns';

interface StaticPage {
  id: number;
  slug: string;
  title: string;
  content: string;
  meta_title: string | null;
  meta_description: string | null;
  effective_date: string | null;
  updated_at: string | null;
}

const { api } = useApi();
const config = useRuntimeConfig();

const loading = ref(true);
const saving = ref(false);
const pages = ref<StaticPage[]>([]);
const editingPage = ref<StaticPage | null>(null);

const form = ref({
  title: '',
  content: '',
  meta_title: '',
  meta_description: '',
  effective_date: '',
});

const fetchPages = async () => {
  loading.value = true;
  try {
    const data = await api<StaticPage[]>('/static-pages');
    pages.value = data;
  } catch (err) {
    console.error('Error fetching static pages:', err);
    useToast().add({ title: 'Hiba', description: 'Nem sikerült betölteni az oldalakat', color: 'error' });
  } finally {
    loading.value = false;
  }
};

const editPage = async (slug: string) => {
  loading.value = true;
  try {
    const data = await api<StaticPage>(`/static-pages/${slug}`);
    editingPage.value = data;
    form.value = {
      title: data.title || '',
      content: data.content || '',
      meta_title: data.meta_title || '',
      meta_description: data.meta_description || '',
      effective_date: data.effective_date ? data.effective_date.slice(0, 10) : '',
    };
  } catch (err) {
    console.error('Error fetching page:', err);
    useToast().add({ title: 'Hiba', description: 'Nem sikerült betölteni az oldalt', color: 'error' });
  } finally {
    loading.value = false;
  }
};

const savePage = async () => {
  if (!editingPage.value) return;

  if (!form.value.title.trim() || !form.value.content.trim()) {
    useToast().add({ title: 'Hiba', description: 'A cím és tartalom megadása kötelező', color: 'error' });
    return;
  }

  saving.value = true;
  try {
    const data = await api<StaticPage>(`/static-pages/${editingPage.value.slug}`, {
      method: 'PUT',
      body: {
        title: form.value.title,
        content: form.value.content,
        meta_title: form.value.meta_title || null,
        meta_description: form.value.meta_description || null,
        effective_date: form.value.effective_date || null,
      },
    });
    editingPage.value = data;
    useToast().add({ title: 'Sikeres', description: 'Az oldal sikeresen mentve', color: 'success' });
  } catch (err) {
    console.error('Error saving page:', err);
    useToast().add({ title: 'Hiba', description: 'Nem sikerült menteni az oldalt', color: 'error' });
  } finally {
    saving.value = false;
  }
};

const cancelEdit = () => {
  editingPage.value = null;
};

const publicUrl = (slug: string) => {
  const baseUrl = config.public?.frontendUrl || 'https://inki.hu';
  return `${baseUrl}/${slug}`;
};

const formatDate = (dateString: string) => {
  try {
    return format(new Date(dateString), 'yyyy.MM.dd HH:mm');
  } catch {
    return dateString;
  }
};

onMounted(async () => {
  await fetchPages();
});

useHead({
  title: 'Statikus oldalak - CMS',
});
</script>

<style scoped>
.static-page-editor :deep(.editor-content) {
  min-height: 500px;
  max-height: none;
}
</style>
