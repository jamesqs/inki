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
              class="relative w-full max-w-2xl rounded-xl bg-white shadow-2xl dark:bg-gray-800"
              @click.stop
            >
              <!-- Header -->
              <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Új cég létrehozása</h3>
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
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                  <!-- Company Name -->
                  <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Cég neve <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCompany.name"
                      type="text"
                      placeholder="Add meg a cég nevét"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.name
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
                  </div>

                  <!-- Email -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Email <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCompany.email"
                      type="email"
                      placeholder="ceg@example.com"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.email
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.email" class="mt-1 text-sm text-red-500">{{ errors.email }}</p>
                  </div>

                  <!-- Phone -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Telefon <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCompany.phone"
                      type="text"
                      placeholder="+36 1 234 5678"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.phone
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.phone" class="mt-1 text-sm text-red-500">{{ errors.phone }}</p>
                  </div>

                  <!-- County -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Megye <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select
                        v-model="newCompany.county"
                        class="w-full appearance-none rounded-lg border bg-white px-4 py-2.5 pr-10 text-gray-900 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white"
                        :class="
                          errors.county
                            ? 'border-red-500 focus:ring-red-500/20'
                            : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                        "
                      >
                        <option value="">Válassz megyét</option>
                        <option v-for="county in uniqueCounties" :key="county.id" :value="county.name">
                          {{ county.name }}
                        </option>
                      </select>
                      <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="errors.county" class="mt-1 text-sm text-red-500">{{ errors.county }}</p>
                  </div>

                  <!-- City -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Város <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCompany.city"
                      type="text"
                      placeholder="Budapest"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.city
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.city" class="mt-1 text-sm text-red-500">{{ errors.city }}</p>
                  </div>

                  <!-- Address -->
                  <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Cím <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCompany.address"
                      type="text"
                      placeholder="Utca, házszám"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.address
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.address" class="mt-1 text-sm text-red-500">{{ errors.address }}</p>
                  </div>

                  <!-- ZIP Code -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Irányítószám <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCompany.zip"
                      type="text"
                      placeholder="1234"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.zip
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.zip" class="mt-1 text-sm text-red-500">{{ errors.zip }}</p>
                  </div>

                  <!-- VAT Number -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Adószám </label>
                    <input
                      v-model="newCompany.vat_number"
                      type="text"
                      placeholder="12345678-1-23"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.vat_number
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.vat_number" class="mt-1 text-sm text-red-500">{{ errors.vat_number }}</p>
                  </div>

                  <!-- Registration Number -->
                  <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Cégjegyzékszám <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newCompany.registration_number"
                      type="text"
                      placeholder="01-23-456789"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.registration_number
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.registration_number" class="mt-1 text-sm text-red-500">
                      {{ errors.registration_number }}
                    </p>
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
                  @click="createCompany"
                >
                  <svg v-if="isSubmitting" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                  </svg>
                  {{ isSubmitting ? 'Létrehozás...' : 'Cég létrehozása' }}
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
const emit = defineEmits(['company-created', 'close']);
const authStore = useAuthStore();
const toast = useToast();
const { counties, fetchCounties } = useCounties();

const uniqueCounties = computed(() => {
  const seen = new Set<string>();
  return counties.value.filter((county) => {
    if (seen.has(county.name)) return false;
    seen.add(county.name);
    return true;
  });
});

const isModalOpen = ref(false);
const isSubmitting = ref(false);

const newCompany = ref({
  name: '',
  address: '',
  phone: '',
  email: '',
  city: '',
  county: '',
  zip: '',
  vat_number: '',
  registration_number: '',
});

const errors = ref({
  name: '',
  address: '',
  phone: '',
  email: '',
  city: '',
  county: '',
  zip: '',
  vat_number: '',
  registration_number: '',
});

// Validation function
const validateForm = () => {
  errors.value = {
    name: '',
    address: '',
    phone: '',
    email: '',
    city: '',
    county: '',
    zip: '',
    vat_number: '',
    registration_number: '',
  };
  let isValid = true;

  if (!newCompany.value.name?.trim()) {
    errors.value.name = 'A cég neve kötelező';
    isValid = false;
  }

  if (!newCompany.value.email?.trim()) {
    errors.value.email = 'Az email kötelező';
    isValid = false;
  }

  if (!newCompany.value.phone?.trim()) {
    errors.value.phone = 'A telefon kötelező';
    isValid = false;
  }

  if (!newCompany.value.city?.trim()) {
    errors.value.city = 'A város kötelező';
    isValid = false;
  }

  if (!newCompany.value.county?.trim()) {
    errors.value.county = 'A megye kötelező';
    isValid = false;
  }

  if (!newCompany.value.address?.trim()) {
    errors.value.address = 'A cím kötelező';
    isValid = false;
  }

  if (!newCompany.value.zip?.trim()) {
    errors.value.zip = 'Az irányítószám kötelező';
    isValid = false;
  }

  if (!newCompany.value.registration_number?.trim()) {
    errors.value.registration_number = 'A cégjegyzékszám kötelező';
    isValid = false;
  }

  return isValid;
};

// Close modal function
const handleClose = () => {
  isModalOpen.value = false;
  resetForm();
  emit('close');
};

// Reset form function
const resetForm = () => {
  newCompany.value = {
    name: '',
    address: '',
    phone: '',
    email: '',
    city: '',
    county: '',
    zip: '',
    vat_number: '',
    registration_number: '',
  };
  errors.value = {
    name: '',
    address: '',
    phone: '',
    email: '',
    city: '',
    county: '',
    zip: '',
    vat_number: '',
    registration_number: '',
  };
};

// Create Company function
const createCompany = async () => {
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
    const response = await fetch(`/api/companies`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(newCompany.value),
    });

    if (!response.ok) {
      const errorData = await response.json();

      // Map server validation errors to form fields
      const serverErrors = errorData.data?.errors || errorData.errors;
      if (serverErrors && typeof serverErrors === 'object') {
        for (const [field, messages] of Object.entries(serverErrors)) {
          if (field in errors.value) {
            (errors.value as Record<string, string>)[field] = Array.isArray(messages) ? messages[0] : String(messages);
          }
        }
        toast.add({
          title: 'Hiba',
          description: 'Kérjük javítsd a megjelölt mezőket',
          color: 'error',
        });
      } else {
        toast.add({
          title: 'Hiba',
          description: errorData.message || 'Nem sikerült létrehozni a céget',
          color: 'error',
        });
      }
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: `"${newCompany.value.name}" cég létrehozva`,
      color: 'success',
    });

    emit('company-created');
    handleClose();
  } catch (error) {
    console.error('Error creating company:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült létrehozni a céget',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

// Open modal when component is mounted
onMounted(async () => {
  isModalOpen.value = true;
  await fetchCounties();
});

// Watch for modal close
watch(isModalOpen, (newValue) => {
  if (!newValue) {
    emit('close');
  }
});
</script>
