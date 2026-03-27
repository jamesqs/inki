<template>
  <div class="space-y-4">
    <UFormText
      v-model="form.name"
      label="Location Name"
      placeholder="Enter location name"
      required
      :error="errors.name"
    />

    <UFormSelectMenu
      v-model="form.county_id"
      label="County"
      :options="countyOptions"
      placeholder="Select a county"
      :error="errors.county_id"
    />

    <UFormSelectMenu
      v-model="form.importance"
      label="Importance"
      :options="importanceOptions"
      placeholder="Select importance level"
      required
      :error="errors.importance"
      hint="Used for prioritizing locations in search results"
    />

    <div class="flex justify-end gap-3 pt-4">
      <UButton variant="outline" @click="$emit('cancel')"> Cancel </UButton>
      <UButton variant="primary" :loading="isSubmitting" @click="handleSubmit"> Create Location </UButton>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useCounties } from '~/composables/useCounties';

const emit = defineEmits(['location-created', 'cancel']);

const authStore = useAuthStore();
const { counties, fetchCounties } = useCounties();

const isSubmitting = ref(false);

const form = ref({
  name: '',
  county_id: '',
  importance: '',
});

const errors = ref({
  name: '',
  county_id: '',
  importance: '',
});

const countyOptions = computed(() => {
  if (!counties.value || counties.value.length === 0) {
    return [];
  }
  return counties.value.map((county) => ({
    label: county.name,
    value: String(county.id),
  }));
});

const importanceOptions = [
  { label: 'Minimal (0-39)', value: '20' },
  { label: 'Low (40-59)', value: '50' },
  { label: 'Medium (60-79)', value: '70' },
  { label: 'High (80-100)', value: '90' },
];

const validateForm = () => {
  errors.value = {
    name: '',
    county_id: '',
    importance: '',
  };

  let isValid = true;

  if (!form.value.name || form.value.name.trim() === '') {
    errors.value.name = 'Location name is required';
    isValid = false;
  }

  if (!form.value.importance || form.value.importance.trim() === '') {
    errors.value.importance = 'Importance level is required';
    isValid = false;
  }

  return isValid;
};

const handleSubmit = async () => {
  if (!validateForm()) {
    return;
  }

  isSubmitting.value = true;
  try {
    const token = authStore.token;
    if (!token) throw new Error('Authentication token not found');

    const payload = {
      name: form.value.name,
      county_id: form.value.county_id ? parseInt(form.value.county_id) : null,
      importance: parseInt(form.value.importance),
    };

    const response = await fetch(`/api/locations`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || 'Failed to create location');
    }

    useToast().add({
      title: 'Success',
      description: 'Location created successfully',
      color: 'success',
    });

    // Reset form
    form.value = {
      name: '',
      county_id: '',
      importance: '',
    };

    emit('location-created');
  } catch (error) {
    console.error('Error creating location:', error);
    useToast().add({
      title: 'Error',
      description: error instanceof Error ? error.message : 'Failed to create location',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

// Fetch counties on mount
onMounted(async () => {
  await fetchCounties();
});
</script>
