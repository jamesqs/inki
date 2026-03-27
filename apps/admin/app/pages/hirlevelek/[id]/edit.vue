<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Hírlevél szerkesztése"
      subtitle="Szerkeszd a hírlevél tartalmát"
      :breadcrumbs="[{ label: 'Hírlevelek', to: '/hirlevelek' }, { label: 'Szerkesztés' }]"
    />

    <!-- Loading State -->
    <UICard v-if="loading" class="py-12 text-center">
      <div class="flex items-center justify-center gap-2 text-gray-500">
        <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span>Betöltés...</span>
      </div>
    </UICard>

    <!-- Form -->
    <UICard v-else-if="newsletter" title="Alapadatok">
      <div class="space-y-4">
        <UIInput
          v-model="form.title"
          label="Cím"
          placeholder="pl. Heti ingatlan ajánlatok"
          :disabled="!canEdit"
          required
        />

        <UIInput
          v-model="form.subject"
          label="Email tárgy"
          placeholder="pl. Heti ajánlatok"
          :disabled="!canEdit"
          required
        />

        <UISelect v-model="form.type" label="Típus" :options="typeOptions" :disabled="!canEdit" />

        <UITextarea
          v-model="form.content"
          label="Tartalom (HTML)"
          placeholder="<html>..."
          :rows="12"
          monospace
          :disabled="!canEdit"
          required
        />

        <!-- Warning for non-editable -->
        <div
          v-if="!canEdit"
          class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-900 dark:bg-yellow-900/20"
        >
          <div class="flex items-center gap-2">
            <svg
              class="h-5 w-5 text-yellow-600 dark:text-yellow-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
              />
            </svg>
            <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
              Ez a hírlevél már el lett küldve, nem szerkeszthető.
            </p>
          </div>
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" to="/hirlevelek"> Vissza </UIButton>
          <UIButton v-if="canEdit" :loading="saving" @click="save"> Mentés </UIButton>
        </div>
      </template>
    </UICard>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const route = useRoute();
const authStore = useAuthStore();
const _config = useRuntimeConfig();

const loading = ref(true);
const saving = ref(false);
interface Newsletter {
  id: number;
  title: string;
  subject: string;
  content: string;
  type: string;
  status: string;
}

const newsletter = ref<Newsletter | null>(null);

const form = ref({
  title: '',
  subject: '',
  content: '',
  type: 'manual',
  status: 'draft',
});

const typeOptions = [
  { value: 'manual', label: 'Egyedi' },
  { value: 'weekly', label: 'Heti összefoglaló' },
  { value: 'monthly', label: 'Havi összefoglaló' },
  { value: 'featured', label: 'Kiemelt ingatlanok' },
  { value: 'new_listings', label: 'Új hirdetések' },
];

const canEdit = computed(() => {
  return newsletter.value?.status === 'draft' || newsletter.value?.status === 'scheduled';
});

async function loadNewsletter() {
  loading.value = true;
  try {
    const id = route.params.id;
    const response = await fetch(`/api/newsletters/${id}`, {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.message || 'Hiba történt');
    }

    newsletter.value = data.data;
    form.value = {
      title: data.data.title,
      subject: data.data.subject,
      content: data.data.content,
      type: data.data.type,
      status: data.data.status,
    };
  } catch (error: unknown) {
    alert('Hiba: ' + (error instanceof Error ? error.message : 'Ismeretlen hiba'));
    await navigateTo('/hirlevelek');
  } finally {
    loading.value = false;
  }
}

async function save() {
  if (!form.value.title || !form.value.subject || !form.value.content) {
    alert('Kérlek töltsd ki az összes kötelező mezőt!');
    return;
  }

  saving.value = true;
  try {
    const id = route.params.id;
    const response = await fetch(`/api/newsletters/${id}`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(form.value),
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.message || 'Hiba történt');
    }

    await navigateTo('/hirlevelek');
  } catch (error: unknown) {
    alert('Hiba: ' + (error instanceof Error ? error.message : 'Ismeretlen hiba'));
  } finally {
    saving.value = false;
  }
}

onMounted(() => {
  loadNewsletter();
});
</script>
