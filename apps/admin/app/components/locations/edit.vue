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
      <UButton variant="primary" :loading="isSubmitting" @click="handleSubmit"> Update Location </UButton>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useCounties } from '~/composables/useCounties';

interface Location {
  id: number;
  name: string;
  county_id?: number | null;
  importance: number;
}

interface Props {
  location: Location;
}

const props = defineProps<Props>();
const emit = defineEmits(['location-updated', 'cancel']);

const authStore = useAuthStore();
const { counties, fetchCounties } = useCounties();

const isSubmitting = ref(false);

const form = ref({
  name: props.location.name,
  county_id: props.location.county_id ? String(props.location.county_id) : '',
  importance: String(props.location.importance),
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

    const response = await fetch(`/api/locations/${props.location.id}`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || 'Failed to update location');
    }

    useToast().add({
      title: 'Success',
      description: 'Location updated successfully',
      color: 'success',
    });

    emit('location-updated');
  } catch (error) {
    console.error('Error updating location:', error);
    useToast().add({
      title: 'Error',
      description: error instanceof Error ? error.message : 'Failed to update location',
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
