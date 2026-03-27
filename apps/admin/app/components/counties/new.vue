<template>
  <div class="space-y-4">
    <UFormText v-model="form.name" label="County Name" placeholder="Enter county name" required :error="errors.name" />

    <UFormText v-model="form.code" label="County Code" placeholder="Enter county code" required :error="errors.code" />

    <UFormSelect
      v-model="form.country_code"
      label="Country"
      :options="countryOptions"
      placeholder="Select a country"
      required
      :error="errors.country_code"
    />

    <div class="flex justify-end gap-3 pt-4">
      <UButton variant="outline" @click="$emit('cancel')"> Cancel </UButton>
      <UButton variant="primary" :loading="isSubmitting" @click="handleSubmit"> Create County </UButton>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useCountries } from '~/composables/useCountries';

const emit = defineEmits(['county-created', 'cancel']);

const authStore = useAuthStore();
const { countries } = useCountries();

const isSubmitting = ref(false);

const form = ref({
  name: '',
  code: '',
  country_code: '',
});

const errors = ref({
  name: '',
  code: '',
  country_code: '',
});

const countryOptions = computed(() =>
  countries.value.map((country) => ({
    label: `${country.emoji} ${country.name}`,
    value: country.code,
  })),
);

const validateForm = () => {
  errors.value = {
    name: '',
    code: '',
    country_code: '',
  };

  let isValid = true;

  if (!form.value.name || form.value.name.trim() === '') {
    errors.value.name = 'County name is required';
    isValid = false;
  }

  if (!form.value.code || form.value.code.trim() === '') {
    errors.value.code = 'County code is required';
    isValid = false;
  }

  if (!form.value.country_code || form.value.country_code.trim() === '') {
    errors.value.country_code = 'Country is required';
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
      code: form.value.code,
      country_code: form.value.country_code,
    };

    const response = await fetch(`/api/counties`, {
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
      throw new Error(errorData.message || 'Failed to create county');
    }

    useToast().add({
      title: 'Success',
      description: 'County created successfully',
      color: 'success',
    });

    // Reset form
    form.value = {
      name: '',
      code: '',
      country_code: '',
    };

    emit('county-created');
  } catch (error) {
    console.error('Error creating county:', error);
    useToast().add({
      title: 'Error',
      description: error instanceof Error ? error.message : 'Failed to create county',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};
</script>
