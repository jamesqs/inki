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
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Település szerkesztése</h3>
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
                  <!-- Location Name -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Település neve <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="locationForm.name"
                      type="text"
                      placeholder="Add meg a település nevét"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.name
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
                  </div>

                  <!-- County -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Megye </label>
                    <div class="relative">
                      <select
                        v-model="locationForm.county_id"
                        class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                      >
                        <option :value="null">Nincs megye</option>
                        <option v-for="county in counties" :key="county.id" :value="county.id">
                          {{ county.name }}
                        </option>
                      </select>
                      <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                  </div>

                  <!-- Type -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Típus </label>
                    <div class="relative">
                      <select
                        v-model="locationForm.type"
                        class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                      >
                        <option value="">Nincs típus</option>
                        <option value="capital">Főváros</option>
                        <option value="city">Város</option>
                        <option value="town">Nagyközség</option>
                        <option value="village">Község</option>
                        <option value="district">Kerület</option>
                      </select>
                      <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                  </div>

                  <!-- Importance -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Fontosság </label>
                    <input
                      v-model.number="locationForm.importance"
                      type="number"
                      min="0"
                      placeholder="pl. 100"
                      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                    />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                      Magasabb szám = fontosabb település (keresési rangsorolásnál)
                    </p>
                  </div>

                  <!-- Coordinates -->
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Szélesség (lat)
                      </label>
                      <input
                        v-model.number="locationForm.lat"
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
                        v-model.number="locationForm.lng"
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
                  @click="updateLocation"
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
interface Location {
  id: number | string;
  name: string;
  slug?: string;
  importance?: number;
  county_id?: number | null;
  county?: {
    id: number;
    name: string;
  };
  type?: string;
  lat?: number | null;
  lng?: number | null;
}

interface County {
  id: number;
  name: string;
}

interface Props {
  location: Location;
}

const props = defineProps<Props>();
const emit = defineEmits(['location-updated', 'close']);
const authStore = useAuthStore();
const toast = useToast();

const isModalOpen = ref(true);
const isSubmitting = ref(false);
const counties = ref<County[]>([]);

const locationForm = ref({
  name: props.location.name,
  county_id: props.location.county_id || props.location.county?.id || null,
  type: props.location.type || '',
  importance: props.location.importance || 0,
  lat: props.location.lat || null,
  lng: props.location.lng || null,
});

const errors = ref({
  name: '',
});

// Fetch counties for dropdown
const fetchCounties = async () => {
  try {
    const response = await fetch(`/api/counties?raw`);
    if (response.ok) {
      const data = await response.json();
      counties.value = data.data || data || [];
    }
  } catch (err) {
    console.error('Error fetching counties:', err);
  }
};

// Validation function
const validateForm = () => {
  errors.value = { name: '' };
  let isValid = true;

  if (!locationForm.value.name || locationForm.value.name.trim() === '') {
    errors.value.name = 'A település neve kötelező';
    isValid = false;
  }

  return isValid;
};

// Close modal function
const handleClose = () => {
  isModalOpen.value = false;
  emit('close');
};

// Update Location function
const updateLocation = async () => {
  if (!validateForm()) {
    return;
  }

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
      name: locationForm.value.name,
      county_id: locationForm.value.county_id,
      type: locationForm.value.type || null,
      importance: locationForm.value.importance || 0,
      lat: locationForm.value.lat,
      lng: locationForm.value.lng,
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
      toast.add({
        title: 'Hiba',
        description: errorData.message || 'Nem sikerült frissíteni a települést',
        color: 'error',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Település frissítve',
      color: 'success',
    });

    emit('location-updated');
    handleClose();
  } catch (error) {
    console.error('Error updating location:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült frissíteni a települést',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

// Fetch counties on mount
onMounted(() => {
  fetchCounties();
});
</script>
