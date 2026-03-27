<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-200"
      leave-active-class="transition-opacity duration-200"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0"
    >
      <div v-if="isModalOpen" class="fixed inset-0 z-[9999] overflow-y-auto">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="handleClose"></div>

        <!-- Modal -->
        <div class="flex min-h-full items-center justify-center p-4">
          <Transition
            enter-active-class="transition-all duration-200"
            leave-active-class="transition-all duration-200"
            enter-from-class="opacity-0 scale-95"
            leave-to-class="opacity-0 scale-95"
          >
            <div
              v-if="isModalOpen"
              class="relative w-full max-w-lg rounded-xl bg-white shadow-2xl dark:bg-gray-800"
              @click.stop
            >
              <!-- Header -->
              <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Városrész szerkesztése</h3>
                <button
                  class="rounded-lg p-1 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                  @click="handleClose"
                >
                  <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <!-- Body -->
              <div class="max-h-[70vh] overflow-y-auto px-6 py-4">
                <div class="space-y-4">
                  <!-- Name -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Városrész neve <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="form.name"
                      type="text"
                      placeholder="Add meg a városrész nevét"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.name
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
                  </div>

                  <!-- Location -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Település <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select
                        v-model="form.location_id"
                        class="w-full appearance-none rounded-lg border bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white"
                        :class="
                          errors.location_id
                            ? 'border-red-500 focus:ring-red-500/20'
                            : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                        "
                      >
                        <option :value="null" disabled>Válassz települést</option>
                        <option v-for="loc in locations" :key="loc.id" :value="loc.id">
                          {{ loc.name }}
                        </option>
                      </select>
                      <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="errors.location_id" class="mt-1 text-sm text-red-500">{{ errors.location_id }}</p>
                  </div>

                  <!-- Importance -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Fontosság </label>
                    <input
                      v-model.number="form.importance"
                      type="number"
                      min="0"
                      placeholder="pl. 100"
                      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                    />
                  </div>

                  <!-- Coordinates -->
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Szélesség (lat)
                      </label>
                      <input
                        v-model.number="form.lat"
                        type="number"
                        step="0.000001"
                        placeholder="pl. 47.4979"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      />
                    </div>
                    <div>
                      <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Hosszúság (lng)
                      </label>
                      <input
                        v-model.number="form.lng"
                        type="number"
                        step="0.000001"
                        placeholder="pl. 19.0402"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      />
                    </div>
                  </div>
                </div>
              </div>

              <!-- Footer -->
              <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <button
                  class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                  @click="handleClose"
                >
                  Mégse
                </button>
                <button
                  :disabled="isSubmitting"
                  class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                  @click="updateDistrict"
                >
                  <svg v-if="isSubmitting" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                  </svg>
                  {{ isSubmitting ? 'Mentés...' : 'Mentés' }}
                </button>
              </div>
            </div>
          </Transition>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import type { District } from '~/composables/useDistricts';

interface LocationOption {
  id: number;
  name: string;
}

const props = defineProps<{
  district: District;
}>();

const emit = defineEmits(['district-updated', 'close']);
const authStore = useAuthStore();
const toast = useToast();

const isModalOpen = ref(true);
const isSubmitting = ref(false);
const locations = ref<LocationOption[]>([]);

const form = ref({
  name: props.district.name,
  location_id: props.district.location_id || ((props.district.location?.id ?? null) as number | null),
  importance: props.district.importance || 0,
  lat: props.district.lat ?? (null as number | null),
  lng: props.district.lng ?? (null as number | null),
});

const errors = ref({
  name: '',
  location_id: '',
});

const fetchLocations = async () => {
  try {
    const response = await fetch('/api/locations?raw');
    if (response.ok) {
      const data = await response.json();
      locations.value = data.data || data || [];
    }
  } catch (err) {
    console.error('Error fetching locations:', err);
  }
};

const validateForm = () => {
  errors.value = { name: '', location_id: '' };
  let isValid = true;

  if (!form.value.name || form.value.name.trim() === '') {
    errors.value.name = 'A városrész neve kötelező';
    isValid = false;
  }

  if (!form.value.location_id) {
    errors.value.location_id = 'A település kiválasztása kötelező';
    isValid = false;
  }

  return isValid;
};

const handleClose = () => {
  isModalOpen.value = false;
  emit('close');
};

const updateDistrict = async () => {
  if (!validateForm()) return;

  const token = authStore.token;
  if (!token) {
    toast.add({
      title: 'Hiba',
      description: 'Nincs authentikációs token',
      color: 'error',
    });
    return;
  }

  isSubmitting.value = true;

  try {
    const payload = {
      name: form.value.name,
      location_id: form.value.location_id,
      importance: form.value.importance || 0,
      lat: form.value.lat,
      lng: form.value.lng,
    };

    const response = await fetch(`/api/districts/${props.district.id}`, {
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
      toast.add({
        title: 'Hiba',
        description: errorData.message || 'Nem sikerült frissíteni a városrészt',
        color: 'error',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Városrész frissítve',
      color: 'success',
    });

    emit('district-updated');
    handleClose();
  } catch (error) {
    console.error('Error updating district:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült frissíteni a városrészt',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

onMounted(() => {
  fetchLocations();
});
</script>
