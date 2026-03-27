<template>
  <div class="space-y-6">
    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center p-12">
      <svg class="w-8 h-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
        ></path>
      </svg>
    </div>

    <!-- Error State -->
    <UICard v-else-if="error">
      <div class="flex items-center gap-3 p-6">
        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <div>
          <h3 class="text-lg font-semibold text-red-900 dark:text-red-300">Hiba</h3>
          <p class="text-red-700 dark:text-red-400 mt-1">{{ error }}</p>
        </div>
      </div>
    </UICard>

    <!-- Edit Form -->
    <template v-else>
      <!-- Header -->
      <UIPageHeader
        title="Cég szerkesztése"
        :description="company.name"
        :breadcrumbs="[
          { label: 'Cégek', to: '/companies' },
          { label: company.name, to: `/companies/${companyId}` },
          { label: 'Szerkesztés' },
        ]"
      >
        <template #actions>
          <UIButton variant="outline" @click="goBack">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Vissza
          </UIButton>
        </template>
      </UIPageHeader>

      <!-- Form Card -->
      <UICard>
        <div class="p-6">
          <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Company Name -->
            <div class="md:col-span-2">
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Cég neve <span class="text-red-500">*</span>
              </label>
              <input
                v-model="company.name"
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
                v-model="company.email"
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
                v-model="company.phone"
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
                  v-model="company.county"
                  class="w-full appearance-none rounded-lg border bg-white px-4 py-2.5 pr-10 text-gray-900 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white"
                  :class="
                    errors.county
                      ? 'border-red-500 focus:ring-red-500/20'
                      : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                  "
                >
                  <option value="">Válassz megyét</option>
                  <option v-for="county in counties" :key="county.id" :value="county.name">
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
                v-model="company.city"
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
                v-model="company.address"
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
                v-model="company.zip"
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

            <!-- Website -->
            <div>
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Weboldal </label>
              <input
                v-model="company.website"
                type="url"
                placeholder="https://example.com"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
              />
            </div>

            <!-- VAT Number -->
            <div>
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Adószám </label>
              <input
                v-model="company.vat_number"
                type="text"
                placeholder="12345678-1-23"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
              />
            </div>

            <!-- Registration Number -->
            <div>
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Cégjegyzékszám <span class="text-red-500">*</span>
              </label>
              <input
                v-model="company.registration_number"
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

            <!-- Description -->
            <div class="md:col-span-2">
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Leírás </label>
              <textarea
                v-model="company.description"
                rows="4"
                placeholder="Cég leírása..."
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
              ></textarea>
            </div>
          </div>

          <!-- Actions -->
          <div class="mt-6 flex items-center justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
            <button
              class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
              @click="goBack"
            >
              Mégse
            </button>
            <button
              :disabled="isSubmitting"
              class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
              @click="saveCompany"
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
      </UICard>
    </template>
  </div>
</template>

<script setup lang="ts">
const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const toast = useToast();
const { counties, fetchCounties } = useCounties();

const companyId = route.params.id;

const isLoading = ref(true);
const isSubmitting = ref(false);
const error = ref<string | null>(null);

const company = ref({
  name: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  county: '',
  zip: '',
  website: '',
  vat_number: '',
  registration_number: '',
  description: '',
});

const errors = ref({
  name: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  county: '',
  zip: '',
  registration_number: '',
});

// Go back to company detail
const goBack = async () => {
  await router.push(`/companies/${companyId}`);
};

// Validation
const validateForm = () => {
  errors.value = {
    name: '',
    email: '',
    phone: '',
    address: '',
    city: '',
    county: '',
    zip: '',
    registration_number: '',
  };
  let isValid = true;

  if (!company.value.name?.trim()) {
    errors.value.name = 'A cég neve kötelező';
    isValid = false;
  }

  if (!company.value.email?.trim()) {
    errors.value.email = 'Az email kötelező';
    isValid = false;
  }

  if (!company.value.phone?.trim()) {
    errors.value.phone = 'A telefon kötelező';
    isValid = false;
  }

  if (!company.value.city?.trim()) {
    errors.value.city = 'A város kötelező';
    isValid = false;
  }

  if (!company.value.county?.trim()) {
    errors.value.county = 'A megye kötelező';
    isValid = false;
  }

  if (!company.value.address?.trim()) {
    errors.value.address = 'A cím kötelező';
    isValid = false;
  }

  if (!company.value.zip?.trim()) {
    errors.value.zip = 'Az irányítószám kötelező';
    isValid = false;
  }

  if (!company.value.registration_number?.trim()) {
    errors.value.registration_number = 'A cégjegyzékszám kötelező';
    isValid = false;
  }

  return isValid;
};

// Fetch company data
const fetchCompany = async () => {
  const token = authStore.token;
  if (!token) {
    error.value = 'Nincs authentikációs token';
    isLoading.value = false;
    return;
  }

  try {
    const response = await fetch(`/api/companies/${companyId}`, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      error.value = 'Nem sikerült betölteni a cég adatait';
      return;
    }

    const data = await response.json();
    company.value = {
      name: data.data.name || '',
      email: data.data.email || '',
      phone: data.data.phone || '',
      address: data.data.address || '',
      city: data.data.city || '',
      county: data.data.county || '',
      zip: data.data.zip || '',
      website: data.data.website || '',
      vat_number: data.data.vat_number || '',
      registration_number: data.data.registration_number || '',
      description: data.data.description || '',
    };
  } catch (err) {
    console.error('Error fetching company:', err);
    error.value = 'Hálózati hiba történt';
  } finally {
    isLoading.value = false;
  }
};

// Save company
const saveCompany = async () => {
  if (!validateForm()) {
    return;
  }

  const token = authStore.token;
  if (!token) {
    toast.add({
      title: 'Hiba',
      description: 'Nincs authentikációs token',
      color: 'danger',
    });
    return;
  }

  isSubmitting.value = true;

  try {
    const response = await fetch(`/api/companies/${companyId}`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(company.value),
    });

    if (!response.ok) {
      const errorData = await response.json();
      toast.add({
        title: 'Hiba',
        description: errorData.message || 'Nem sikerült menteni a cég adatait',
        color: 'danger',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Cég adatai mentve',
      color: 'success',
    });

    await router.push(`/companies/${companyId}`);
  } catch (err) {
    console.error('Error saving company:', err);
    toast.add({
      title: 'Hiba',
      description: 'Hálózati hiba történt',
      color: 'danger',
    });
  } finally {
    isSubmitting.value = false;
  }
};

onMounted(async () => {
  await fetchCounties();
  await fetchCompany();
});
</script>
