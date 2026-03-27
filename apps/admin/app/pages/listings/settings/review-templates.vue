<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <nav class="mb-2">
          <ol class="flex items-center gap-2 text-sm">
            <li>
              <NuxtLink to="/" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                Kezdőlap
              </NuxtLink>
            </li>
            <li class="text-gray-400 dark:text-gray-500">/</li>
            <li class="text-gray-500 dark:text-gray-400">Beállítások</li>
            <li class="text-gray-400 dark:text-gray-500">/</li>
            <li class="text-gray-500 dark:text-gray-400">Munkafolyamatok</li>
            <li class="text-gray-400 dark:text-gray-500">/</li>
            <li class="text-blue-600 dark:text-blue-400">Ellenőrzési sablonok</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Ellenőrzési sablonok</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Javaslat és visszaküldés sablonok szerkesztése</p>
      </div>
      <button
        class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
        @click="resetToDefaults"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
          />
        </svg>
        Alapértelmezés visszaállítása
      </button>
    </div>

    <!-- Suggestion Templates -->
    <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700">
        <div>
          <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Javaslat sablonok</h2>
          <p class="text-sm text-gray-500 dark:text-gray-400">
            Ezek a sablonok jelennek meg a "Javaslatok küldése" funkcióban
          </p>
        </div>
        <button
          class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
          @click="openAddModal('suggestion')"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Új sablon
        </button>
      </div>

      <div v-if="suggestionTemplates.length === 0" class="p-8 text-center text-gray-500 dark:text-gray-400">
        Nincsenek javaslat sablonok. Hozz létre egyet!
      </div>

      <div v-else class="divide-y divide-gray-200 dark:divide-gray-700">
        <div v-for="template in suggestionTemplates" :key="template.id" class="flex items-start gap-4 px-5 py-4">
          <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2">
              <span
                class="inline-flex items-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700 dark:bg-blue-900/30 dark:text-blue-400"
              >
                {{ template.label }}
              </span>
            </div>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ template.text }}</p>
          </div>
          <div class="flex flex-shrink-0 gap-2">
            <button
              class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-blue-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-blue-400"
              @click="openEditModal('suggestion', template)"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
            </button>
            <button
              class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-red-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-red-400"
              @click="confirmDelete('suggestion', template)"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

    <!-- Rejection Templates -->
    <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700">
        <div>
          <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Visszaküldés sablonok</h2>
          <p class="text-sm text-gray-500 dark:text-gray-400">
            Ezek a sablonok jelennek meg a "Visszaküldés piszkozatba" funkcióban
          </p>
        </div>
        <button
          class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
          @click="openAddModal('rejection')"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Új sablon
        </button>
      </div>

      <div v-if="rejectionTemplates.length === 0" class="p-8 text-center text-gray-500 dark:text-gray-400">
        Nincsenek visszaküldés sablonok. Hozz létre egyet!
      </div>

      <div v-else class="divide-y divide-gray-200 dark:divide-gray-700">
        <div v-for="template in rejectionTemplates" :key="template.id" class="flex items-start gap-4 px-5 py-4">
          <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2">
              <span
                class="inline-flex items-center rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-400"
              >
                {{ template.label }}
              </span>
            </div>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ template.text }}</p>
          </div>
          <div class="flex flex-shrink-0 gap-2">
            <button
              class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-blue-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-blue-400"
              @click="openEditModal('rejection', template)"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
            </button>
            <button
              class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-red-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-red-400"
              @click="confirmDelete('rejection', template)"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

    <!-- Add/Edit Modal -->
    <UIModal v-model="showModal" :title="modalTitle" size="md" show-close>
      <div class="space-y-4">
        <div class="space-y-2">
          <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Gomb felirat</label>
          <input
            v-model="editingTemplate.label"
            type="text"
            placeholder="pl. Fotók"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
          />
        </div>
        <div class="space-y-2">
          <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Sablon szöveg</label>
          <textarea
            v-model="editingTemplate.text"
            rows="4"
            placeholder="A sablon szövege, ami beíródik a szövegmezőbe..."
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
          />
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" @click="showModal = false"> Mégse </UIButton>
          <UIButton :disabled="!editingTemplate.label || !editingTemplate.text" @click="saveTemplate">
            Mentés
          </UIButton>
        </div>
      </template>
    </UIModal>

    <!-- Delete Confirmation Modal -->
    <UIModal v-model="showDeleteModal" title="Sablon törlése" size="sm" show-close>
      <p class="text-gray-600 dark:text-gray-400">
        Biztosan törölni szeretnéd a <strong>"{{ deletingTemplate?.label }}"</strong> sablont?
      </p>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" @click="showDeleteModal = false"> Mégse </UIButton>
          <UIButton variant="danger" @click="deleteTemplate"> Törlés </UIButton>
        </div>
      </template>
    </UIModal>
  </div>
</template>

<script setup lang="ts">
import type { ReviewTemplate } from '~/composables/useReviewTemplates';

definePageMeta({
  layout: 'default',
  title: 'Ellenőrzési sablonok',
});

const toast = useToast();
const {
  suggestionTemplates,
  rejectionTemplates,
  loadTemplates,
  addSuggestionTemplate,
  addRejectionTemplate,
  updateSuggestionTemplate,
  updateRejectionTemplate,
  deleteSuggestionTemplate,
  deleteRejectionTemplate,
  resetToDefaults: _doResetToDefaults,
} = useReviewTemplates();

// Modal state
const showModal = ref(false);
const showDeleteModal = ref(false);
const modalMode = ref<'add' | 'edit'>('add');
const templateType = ref<'suggestion' | 'rejection'>('suggestion');
const editingTemplate = ref<{ id?: string; label: string; text: string }>({ label: '', text: '' });
const deletingTemplate = ref<ReviewTemplate | null>(null);

const modalTitle = computed(() => {
  const typeLabel = templateType.value === 'suggestion' ? 'javaslat' : 'visszaküldés';
  return modalMode.value === 'add'
    ? `Új ${typeLabel} sablon`
    : `${typeLabel.charAt(0).toUpperCase() + typeLabel.slice(1)} sablon szerkesztése`;
});

// Load templates on mount
onMounted(() => {
  loadTemplates();
});

const openAddModal = (type: 'suggestion' | 'rejection') => {
  templateType.value = type;
  modalMode.value = 'add';
  editingTemplate.value = { label: '', text: '' };
  showModal.value = true;
};

const openEditModal = (type: 'suggestion' | 'rejection', template: ReviewTemplate) => {
  templateType.value = type;
  modalMode.value = 'edit';
  editingTemplate.value = { id: template.id, label: template.label, text: template.text };
  showModal.value = true;
};

const confirmDelete = (type: 'suggestion' | 'rejection', template: ReviewTemplate) => {
  templateType.value = type;
  deletingTemplate.value = template;
  showDeleteModal.value = true;
};

const saveTemplate = () => {
  if (!editingTemplate.value.label || !editingTemplate.value.text) return;

  if (modalMode.value === 'add') {
    if (templateType.value === 'suggestion') {
      addSuggestionTemplate({ label: editingTemplate.value.label, text: editingTemplate.value.text });
    } else {
      addRejectionTemplate({ label: editingTemplate.value.label, text: editingTemplate.value.text });
    }
    toast.add({ title: 'Sablon létrehozva', color: 'success' });
  } else {
    if (templateType.value === 'suggestion') {
      updateSuggestionTemplate(editingTemplate.value.id!, {
        label: editingTemplate.value.label,
        text: editingTemplate.value.text,
      });
    } else {
      updateRejectionTemplate(editingTemplate.value.id!, {
        label: editingTemplate.value.label,
        text: editingTemplate.value.text,
      });
    }
    toast.add({ title: 'Sablon frissítve', color: 'success' });
  }

  showModal.value = false;
};

const deleteTemplate = () => {
  if (!deletingTemplate.value) return;

  if (templateType.value === 'suggestion') {
    deleteSuggestionTemplate(deletingTemplate.value.id);
  } else {
    deleteRejectionTemplate(deletingTemplate.value.id);
  }

  toast.add({ title: 'Sablon törölve', color: 'success' });
  showDeleteModal.value = false;
  deletingTemplate.value = null;
};

const resetToDefaults = async () => {
  await _doResetToDefaults();
  toast.add({ title: 'Alapértelmezések visszaállítva', color: 'success' });
};
</script>
