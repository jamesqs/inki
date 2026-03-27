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
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Új alkategória létrehozása</h3>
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
                  <!-- Parent Category -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Szülő kategória <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select
                        v-model="newSubcategory.category_id"
                        :disabled="!!categoryId"
                        class="w-full appearance-none rounded-lg border bg-white px-4 py-2.5 pr-10 text-gray-900 focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-gray-900 dark:text-white"
                        :class="
                          errors.category_id
                            ? 'border-red-500 focus:ring-red-500/20'
                            : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                        "
                      >
                        <option value="">Válassz kategóriát</option>
                        <option v-for="cat in categoriesStore.categories" :key="cat.id" :value="String(cat.id)">
                          {{ cat.name }}
                        </option>
                      </select>
                      <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="errors.category_id" class="mt-1 text-sm text-red-500">{{ errors.category_id }}</p>
                  </div>

                  <!-- Subcategory Name -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                      Alkategória neve <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="newSubcategory.name"
                      type="text"
                      placeholder="Add meg az alkategória nevét"
                      class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                      :class="
                        errors.name
                          ? 'border-red-500 focus:ring-red-500/20'
                          : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                      "
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
                  </div>

                  <!-- Subcategory Description -->
                  <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Leírás </label>
                    <textarea
                      v-model="newSubcategory.description"
                      rows="3"
                      placeholder="Rövid leírás (opcionális)"
                      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                    ></textarea>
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
                  @click="createSubcategory"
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
interface Props {
  categoryId?: string | number;
}

const props = defineProps<Props>();
const emit = defineEmits(['subcategory-created', 'close']);
const authStore = useAuthStore();
const categoriesStore = useCategoriesStore();
const toast = useToast();

const isModalOpen = ref(false);
const isSubmitting = ref(false);

const newSubcategory = ref({
  category_id: props.categoryId ? String(props.categoryId) : '',
  name: '',
  description: '',
});

const errors = ref({
  category_id: '',
  name: '',
  description: '',
});

// Computed
const categoryId = computed(() => props.categoryId);

// Validation function
const validateForm = () => {
  errors.value = { category_id: '', name: '', description: '' };
  let isValid = true;

  if (!newSubcategory.value.category_id) {
    errors.value.category_id = 'A szülő kategória kötelező';
    isValid = false;
  }

  if (!newSubcategory.value.name || newSubcategory.value.name.trim() === '') {
    errors.value.name = 'Az alkategória neve kötelező';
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
  newSubcategory.value = {
    category_id: props.categoryId ? String(props.categoryId) : '',
    name: '',
    description: '',
  };
  errors.value = { category_id: '', name: '', description: '' };
};

// Create Subcategory function
const createSubcategory = async () => {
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
    // Prepare payload
    const payload: Record<string, string | number> = {
      category_id: parseInt(newSubcategory.value.category_id as string),
      name: newSubcategory.value.name,
    };

    if (newSubcategory.value.description && newSubcategory.value.description.trim()) {
      payload.description = newSubcategory.value.description;
    }

    const response = await fetch(`/api/subcategories`, {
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
        description: errorData.message || 'Nem sikerült létrehozni az alkategóriát',
        color: 'error',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Alkategória létrehozva',
      color: 'success',
    });

    emit('subcategory-created');
    handleClose();
  } catch (error) {
    console.error('Error creating subcategory:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült létrehozni az alkategóriát',
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

// Load categories and open modal when component is mounted
onMounted(async () => {
  await categoriesStore.fetchCategories(true); // Fetch all categories
  isModalOpen.value = true;
});

// Watch for modal close
watch(isModalOpen, (newValue) => {
  if (!newValue) {
    emit('close');
  }
});
</script>
