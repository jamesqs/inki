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
              class="relative w-full max-w-md rounded-xl bg-white shadow-2xl dark:bg-gray-800"
              @click.stop
            >
              <!-- Header -->
              <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Új megye létrehozása</h3>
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
              <div class="px-6 py-4">
                <div class="space-y-4">
                  <!-- County Name -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Megye neve <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCounty.name"
                      type="text"
                      placeholder="Add meg a megye nevét"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.name
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
                  </div>

                  <!-- Country Code -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Országkód <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCounty.country_code"
                      type="text"
                      placeholder="pl. HU"
                      maxlength="2"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 uppercase placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.country_code
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.country_code" class="mt-1 text-sm text-red-500">{{ errors.country_code }}</p>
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
                  @click="createCounty"
                >
                  <svg v-if="isSubmitting" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                  </svg>
                  {{ isSubmitting ? 'Létrehozás...' : 'Létrehozás' }}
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
const emit = defineEmits(['county-created', 'close']);
const authStore = useAuthStore();
const toast = useToast();

const isModalOpen = ref(true);
const isSubmitting = ref(false);

const newCounty = ref({
  name: '',
  country_code: 'HU',
});

const errors = ref({
  name: '',
  country_code: '',
});

// Validation function
const validateForm = () => {
  errors.value = { name: '', country_code: '' };
  let isValid = true;

  if (!newCounty.value.name || newCounty.value.name.trim() === '') {
    errors.value.name = 'A megye neve kötelező';
    isValid = false;
  }

  if (!newCounty.value.country_code || newCounty.value.country_code.trim() === '') {
    errors.value.country_code = 'Az országkód kötelező';
    isValid = false;
  }

  return isValid;
};

// Close modal function
const handleClose = () => {
  isModalOpen.value = false;
  emit('close');
};

// Create County function
const createCounty = async () => {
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
      name: newCounty.value.name,
      country_code: newCounty.value.country_code.toUpperCase(),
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
      toast.add({
        title: 'Hiba',
        description: errorData.message || 'Nem sikerült létrehozni a megyét',
        color: 'error',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Megye létrehozva',
      color: 'success',
    });

    emit('county-created');
    handleClose();
  } catch (error) {
    console.error('Error creating county:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült létrehozni a megyét',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};
</script>
