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
      <UIPageHeader
        title="Felhasználó szerkesztése"
        :description="form.name"
        :breadcrumbs="[
          { label: 'Felhasználók', to: '/users' },
          { label: form.name, to: `/users/${userId}` },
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

      <UICard>
        <div class="p-6">
          <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- First Name -->
            <div>
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Keresztnév <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.first_name"
                type="text"
                placeholder="Keresztnév"
                class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                :class="
                  errors.first_name
                    ? 'border-red-500 focus:ring-red-500/20'
                    : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                "
              />
              <p v-if="errors.first_name" class="mt-1 text-sm text-red-500">{{ errors.first_name }}</p>
            </div>

            <!-- Last Name -->
            <div>
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Vezetéknév <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.last_name"
                type="text"
                placeholder="Vezetéknév"
                class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                :class="
                  errors.last_name
                    ? 'border-red-500 focus:ring-red-500/20'
                    : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                "
              />
              <p v-if="errors.last_name" class="mt-1 text-sm text-red-500">{{ errors.last_name }}</p>
            </div>

            <!-- Email -->
            <div class="md:col-span-2">
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Email <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.email"
                type="email"
                placeholder="email@example.com"
                class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                :class="
                  errors.email
                    ? 'border-red-500 focus:ring-red-500/20'
                    : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                "
              />
              <p v-if="errors.email" class="mt-1 text-sm text-red-500">{{ errors.email }}</p>
            </div>

            <!-- Role -->
            <div>
              <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Szerepkör <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <select
                  v-model="form.role"
                  class="w-full appearance-none rounded-lg border bg-white px-4 py-2.5 pr-10 text-gray-900 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white"
                  :class="
                    errors.role
                      ? 'border-red-500 focus:ring-red-500/20'
                      : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                  "
                >
                  <option value="">Válassz szerepkört</option>
                  <option value="admin">Admin</option>
                  <option value="user">Felhasználó</option>
                  <option value="company-user">Céges felhasználó</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                  <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </div>
              </div>
              <p v-if="errors.role" class="mt-1 text-sm text-red-500">{{ errors.role }}</p>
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
              @click="saveUser"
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
definePageMeta({
  layout: 'default',
});

const route = useRoute();
const router = useRouter();
const toast = useToast();

const userId = route.params.id as string;

const isLoading = ref(true);
const isSubmitting = ref(false);
const error = ref<string | null>(null);

const form = ref({
  name: '',
  first_name: '',
  last_name: '',
  email: '',
  role: '',
});

const errors = ref({
  first_name: '',
  last_name: '',
  email: '',
  role: '',
});

const goBack = async () => {
  await router.push(`/users/${userId}`);
};

const validateForm = () => {
  errors.value = { first_name: '', last_name: '', email: '', role: '' };
  let isValid = true;

  if (!form.value.first_name?.trim()) {
    errors.value.first_name = 'A keresztnév kötelező';
    isValid = false;
  }
  if (!form.value.last_name?.trim()) {
    errors.value.last_name = 'A vezetéknév kötelező';
    isValid = false;
  }
  if (!form.value.email?.trim()) {
    errors.value.email = 'Az email kötelező';
    isValid = false;
  }
  if (!form.value.role?.trim()) {
    errors.value.role = 'A szerepkör kötelező';
    isValid = false;
  }

  return isValid;
};

const fetchUser = async () => {
  try {
    const { api } = useApi();
    const data = await api<{
      data: { name: string; first_name: string; last_name: string; email: string; role: string };
    }>(`/users/${userId}`);

    const user = data.data;
    form.value = {
      name: user.name || '',
      first_name: user.first_name || '',
      last_name: user.last_name || '',
      email: user.email || '',
      role: user.role || '',
    };
  } catch (err) {
    error.value = err instanceof Error ? err.message : 'Nem sikerült betölteni a felhasználó adatait';
  } finally {
    isLoading.value = false;
  }
};

const saveUser = async () => {
  if (!validateForm()) return;

  isSubmitting.value = true;

  try {
    const { api } = useApi();
    await api(`/users/${userId}`, {
      method: 'PUT',
      body: {
        first_name: form.value.first_name,
        last_name: form.value.last_name,
        email: form.value.email,
        role: form.value.role,
      },
    });

    toast.add({
      title: 'Sikeres',
      description: 'Felhasználó adatai mentve',
      color: 'success',
    });

    await router.push(`/users/${userId}`);
  } catch (err) {
    toast.add({
      title: 'Hiba',
      description: err instanceof Error ? err.message : 'Nem sikerült menteni',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

onMounted(async () => {
  await fetchUser();
});
</script>
