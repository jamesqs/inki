<template>
  <UModal v-model="isOpen" :title="template?.name || 'Email sablon'" size="xl" :loading="loading">
    <div v-if="template" class="space-y-6">
      <!-- Description -->
      <div v-if="template.description" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <p class="text-sm text-blue-900">{{ template.description }}</p>
      </div>

      <!-- Available Variables -->
      <div
        v-if="template.variables && template.variables.length > 0"
        class="bg-gray-50 border border-gray-200 rounded-lg p-4"
      >
        <h3 class="text-sm font-semibold text-gray-900 mb-2">Elérhető változók:</h3>
        <div class="flex flex-wrap gap-2">
          <code
            v-for="variable in template.variables"
            :key="variable"
            class="text-xs bg-white border border-gray-300 text-gray-700 px-2 py-1 rounded cursor-pointer hover:bg-gray-100"
            title="Kattints a másoláshoz"
            @click="copyVariable(variable)"
          >
            <span v-text="'{{' + variable + '}}'"></span>
          </code>
        </div>
        <p class="text-xs text-gray-600 mt-2">Kattints egy változóra a vágólapra másoláshoz</p>
      </div>

      <!-- Subject Field -->
      <UFormText v-model="form.subject" label="Tárgy" placeholder="Email tárgy..." :error="errors.subject" />

      <!-- Content Field -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2"> Szöveg </label>
        <ClientOnly>
          <QuillEditor
            v-if="!loading"
            ref="quillEditorRef"
            :key="`quill-${props.templateId}-${loadCounter}`"
            content-type="html"
            theme="snow"
            :toolbar="[
              [{ header: [1, 2, 3, false] }],
              ['bold', 'italic', 'underline', 'strike'],
              [{ list: 'ordered' }, { list: 'bullet' }],
              [{ color: [] }, { background: [] }],
              [{ align: [] }],
              ['link'],
              ['clean'],
            ]"
            style="min-height: 300px"
            @update:content="handleContentUpdate"
            @ready="onQuillReady"
          />
          <template #fallback>
            <div
              class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 text-center"
              style="min-height: 300px; display: flex; align-items: center; justify-content: center"
            >
              Betöltés...
            </div>
          </template>
        </ClientOnly>
        <p v-if="errors.content" class="text-sm text-red-600 mt-1">{{ errors.content }}</p>
        <p class="text-xs text-gray-500 mt-2">
          Tipp: A változókat beillesztheted a szövegbe, és működni fognak az emailben.
        </p>
      </div>

      <!-- Preview and Test Email Buttons -->
      <div class="flex gap-3">
        <UButton variant="outline" :loading="previewLoading" class="flex-1" @click="showPreview">
          <Icon name="i-lucide-eye" class="w-4 h-4 mr-2" />
          Előnézet példa adatokkal
        </UButton>
        <UButton variant="outline" :loading="testEmailLoading" class="flex-1" @click="sendTestEmail">
          <Icon name="i-lucide-send" class="w-4 h-4 mr-2" />
          Teszt email küldése
        </UButton>
      </div>

      <!-- Preview Section -->
      <div v-if="preview" class="border border-gray-300 rounded-lg p-4 space-y-4">
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-2">Előnézet - Tárgy:</h4>
          <p class="text-sm text-gray-700 bg-gray-50 p-2 rounded">{{ preview.subject }}</p>
        </div>
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-2">Előnézet - Szöveg:</h4>
          <!-- eslint-disable-next-line vue/no-v-html -->
          <div class="text-sm text-gray-700 bg-gray-50 p-4 rounded" v-html="preview.content"></div>
        </div>
      </div>

      <!-- Active Status -->
      <div class="flex items-center gap-3">
        <input
          id="is_active"
          v-model="form.is_active"
          type="checkbox"
          class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
        />
        <label for="is_active" class="text-sm font-medium text-gray-700">
          Aktív (csak az aktív sablonok kerülnek kiküldésre)
        </label>
      </div>
    </div>

    <template #footer>
      <div class="flex gap-3 justify-end">
        <UButton variant="outline" @click="close"> Mégse </UButton>
        <UButton variant="primary" :loading="loading" @click="save"> Mentés </UButton>
      </div>
    </template>
  </UModal>
</template>

<script setup lang="ts">
import type { EmailTemplate } from '~/composables/useEmailTemplates';

// Dynamically import Quill to avoid SSR issues
const QuillEditor = defineAsyncComponent(() => import('@vueup/vue-quill').then((module) => module.QuillEditor));

// Import Quill styles only on client
if (import.meta.client) {
  import('@vueup/vue-quill/dist/vue-quill.snow.css');
}

interface Props {
  templateId: number | null;
  show: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{
  close: [];
  'template-updated': [];
}>();

const { t } = useI18n();
const templatesStore = useEmailTemplatesStore();

// State
const isOpen = ref(false);
const loading = ref(false);
const previewLoading = ref(false);
const testEmailLoading = ref(false);
const template = ref<EmailTemplate | null>(null);
const preview = ref<{ subject: string; content: string } | null>(null);
interface QuillInstance {
  clipboard: { dangerouslyPasteHTML: (html: string) => void };
}

const quillEditorRef = ref<unknown>(null);
const quillInstance = ref<QuillInstance | null>(null);
const loadCounter = ref(0);

const form = ref({
  subject: '',
  content: '',
  is_active: true,
});

const errors = ref({
  subject: '',
  content: '',
});

// Watch props
watch(
  () => props.show,
  (value) => {
    isOpen.value = value;
    if (value && props.templateId) {
      loadTemplate();
    }
  },
);

watch(isOpen, (value) => {
  if (!value) {
    emit('close');
    preview.value = null;
  }
});

// Methods
const handleContentUpdate = (value: string) => {
  form.value.content = value;
};

const onQuillReady = (quill: QuillInstance) => {
  quillInstance.value = quill;

  // Set content if we have it
  if (form.value.content && quill) {
    nextTick(() => {
      try {
        quill.clipboard.dangerouslyPasteHTML(form.value.content);
      } catch (err) {
        console.error('Error setting Quill content:', err);
      }
    });
  }
};

const loadTemplate = async () => {
  if (!props.templateId) return;

  loading.value = true;

  try {
    template.value = await templatesStore.getTemplate(props.templateId);

    // Populate form
    form.value.subject = template.value.subject;
    form.value.content = template.value.content || '';
    form.value.is_active = template.value.is_active;

    // Increment counter to force Quill re-render
    loadCounter.value++;

    // If Quill is already initialized, set content directly
    await nextTick();
    if (quillInstance.value && form.value.content) {
      try {
        quillInstance.value.clipboard.dangerouslyPasteHTML(form.value.content);
      } catch (err) {
        console.error('Error setting content in loadTemplate:', err);
      }
    }
  } catch (err) {
    console.error('Error loading template:', err);
    useToast().add({
      title: t('common.error'),
      description: 'Hiba a sablon betöltése során',
      color: 'error',
    });
  } finally {
    loading.value = false;
  }
};

const copyVariable = async (variable: string) => {
  const textToCopy = `{{${variable}}}`;
  try {
    await navigator.clipboard.writeText(textToCopy);
    useToast().add({
      title: 'Másolva',
      description: `${textToCopy} a vágólapra másolva`,
      color: 'success',
    });
  } catch (err) {
    console.error('Failed to copy:', err);
  }
};

const showPreview = async () => {
  if (!props.templateId) return;

  previewLoading.value = true;
  try {
    // First save current changes, then preview
    await save(true);
    preview.value = await templatesStore.previewTemplate(props.templateId);
  } catch (err) {
    console.error('Error loading preview:', err);
    useToast().add({
      title: t('common.error'),
      description: 'Hiba az előnézet betöltése során',
      color: 'error',
    });
  } finally {
    previewLoading.value = false;
  }
};

const sendTestEmail = async () => {
  if (!props.templateId) return;

  // Prompt for email address
  const email = prompt('Add meg az email címet ahova a teszt emailt küldjük:', 'james.szj@gmail.com');
  if (!email) return;

  // Validate email format
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    useToast().add({
      title: 'Érvénytelen email',
      description: 'Kérlek adj meg egy érvényes email címet',
      color: 'error',
    });
    return;
  }

  testEmailLoading.value = true;
  try {
    // First save current changes
    await save(true);

    // Send test email
    const result = await templatesStore.sendTestEmail(props.templateId, email);

    useToast().add({
      title: 'Siker',
      description: result.message || `Teszt email elküldve a ${email} címre!`,
      color: 'success',
    });
  } catch (err) {
    console.error('Error sending test email:', err);
    useToast().add({
      title: t('common.error'),
      description: 'Hiba a teszt email küldése során',
      color: 'error',
    });
  } finally {
    testEmailLoading.value = false;
  }
};

const validate = () => {
  errors.value = {
    subject: '',
    content: '',
  };

  let isValid = true;

  if (!form.value.subject.trim()) {
    errors.value.subject = 'A tárgy megadása kötelező';
    isValid = false;
  }

  if (!form.value.content.trim()) {
    errors.value.content = 'A szöveg megadása kötelező';
    isValid = false;
  }

  return isValid;
};

const save = async (silent = false) => {
  if (!validate() || !props.templateId) return;

  loading.value = true;
  try {
    await templatesStore.updateTemplate(props.templateId, form.value);

    if (!silent) {
      useToast().add({
        title: t('common.success'),
        description: 'Email sablon sikeresen frissítve!',
        color: 'success',
      });

      emit('template-updated');
      close();
    }
  } catch (err) {
    console.error('Error saving template:', err);
    useToast().add({
      title: t('common.error'),
      description: err instanceof Error ? err.message : 'Hiba a sablon mentése során',
      color: 'error',
    });
  } finally {
    loading.value = false;
  }
};

const close = () => {
  isOpen.value = false;
};

// Initialize
onMounted(async () => {
  isOpen.value = props.show;
  if (props.show && props.templateId) {
    await loadTemplate();
  }
});

// Watch for template changes
watch(
  () => props.templateId,
  async (newId) => {
    if (newId) {
      await loadTemplate();
    }
  },
);
</script>
