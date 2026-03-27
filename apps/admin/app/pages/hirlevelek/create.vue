<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Új hírlevél"
      subtitle="Hozz létre egy új hírlevél kampányt"
      :breadcrumbs="[{ label: 'Hírlevelek', to: '/hirlevelek' }, { label: 'Új hírlevél' }]"
    />

    <!-- Form -->
    <UICard title="Alapadatok">
      <div class="space-y-4">
        <UIInput v-model="form.title" label="Cím" placeholder="pl. Heti ingatlan ajánlatok" required />

        <UIInput v-model="form.subject" label="Email tárgy" placeholder="pl. Heti ajánlatok" required />

        <UISelect v-model="form.type" label="Típus" :options="typeOptions" />

        <UITextarea
          v-model="form.content"
          label="Tartalom (HTML)"
          placeholder="<html>..."
          :rows="12"
          monospace
          required
        />
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" to="/hirlevelek"> Mégse </UIButton>
          <UIButton :loading="saving" @click="save"> Mentés </UIButton>
        </div>
      </template>
    </UICard>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const toast = useToast();

const form = ref({
  title: '',
  subject: '',
  content: '',
  type: 'manual',
  status: 'draft',
});

const saving = ref(false);

const typeOptions = [
  { value: 'manual', label: 'Egyedi' },
  { value: 'weekly', label: 'Heti összefoglaló' },
  { value: 'monthly', label: 'Havi összefoglaló' },
  { value: 'featured', label: 'Kiemelt ingatlanok' },
  { value: 'new_listings', label: 'Új hirdetések' },
];

async function save() {
  if (!form.value.title || !form.value.subject || !form.value.content) {
    toast.add({ title: 'Hiba', description: 'Kérlek töltsd ki az összes kötelező mezőt!', color: 'error' });
    return;
  }

  saving.value = true;
  try {
    const { api } = useApi();
    await api('/newsletters', {
      method: 'POST',
      body: form.value,
    });

    toast.add({ title: 'Sikeres', description: 'Hírlevél létrehozva', color: 'success' });
    await navigateTo('/hirlevelek');
  } catch (error: unknown) {
    toast.add({
      title: 'Hiba',
      description: error instanceof Error ? error.message : 'Hírlevél létrehozása sikertelen',
      color: 'error',
    });
  } finally {
    saving.value = false;
  }
}
</script>
