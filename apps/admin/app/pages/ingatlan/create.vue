<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      :title="$t('properties.create_new')"
      :description="$t('properties.description')"
      :breadcrumbs="[{ label: 'Ingatlanok', to: '/ingatlan' }, { label: $t('properties.create_new') }]"
    />

    <!-- Category Selection Step -->
    <UICard v-if="!selectedCategory">
      <template #header>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/50 rounded-lg flex items-center justify-center">
            <span class="text-blue-600 dark:text-blue-400 font-bold text-sm">1</span>
          </div>
          <div>
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
              {{ $t('properties.select_property_category') }}
            </h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $t('properties.choose_category') }}</p>
          </div>
        </div>
      </template>

      <div v-if="categoriesLoading" class="flex justify-center py-8">
        <svg class="w-8 h-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
      </div>

      <div v-else-if="categories.length === 0" class="text-center py-8">
        <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
            />
          </svg>
        </div>
        <p class="text-gray-600 dark:text-gray-400">{{ $t('properties.no_categories_available') }}</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div
          v-for="category in categories"
          :key="category.id"
          class="group p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl cursor-pointer hover:border-blue-500 dark:hover:border-blue-500 hover:shadow-md transition-all"
          @click="selectCategory(category)"
        >
          <div class="flex items-center space-x-3">
            <div
              class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center group-hover:bg-blue-100 dark:group-hover:bg-blue-900/50 transition-colors"
            >
              <svg
                class="w-6 h-6 text-blue-600 dark:text-blue-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                />
              </svg>
            </div>
            <div class="flex-1">
              <h3
                class="font-semibold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"
              >
                {{ category.name }}
              </h3>
              <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                {{ category.description || $t('properties.no_description') }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </UICard>

    <!-- Property Form -->
    <UICard v-else>
      <template #header>
        <div class="flex items-center justify-between w-full">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
              <span class="text-green-600 dark:text-green-400 font-bold text-sm">2</span>
            </div>
            <div>
              <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                {{ $t('properties.property_details') }}
              </h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ $t('properties.category') }}: {{ selectedCategory.name }}
              </p>
            </div>
          </div>
          <UIButton variant="outline" size="sm" @click="changeCategory">
            <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
              />
            </svg>
            {{ $t('properties.change_category') }}
          </UIButton>
        </div>
      </template>

      <form class="space-y-6" @submit.prevent="submitForm">
        <!-- Tabs -->
        <UTabs :items="tabItems" class="w-full">
          <!-- Generic Data Tab -->
          <template #generic-data>
            <PropertyGenericDataTab
              :form="form"
              :category-attributes="categoryAttributes"
              :errors="errors"
              @update:form="form = $event"
              @location-selected="handleLocationSelected"
            />
          </template>

          <!-- Images Tab -->
          <template #images>
            <PropertyImagesTab
              v-model="form.photos"
              @upload="handlePhotoUpload"
              @reorder="handlePhotoReorder"
              @edit="handlePhotoEdit"
              @delete="handlePhotoDelete"
            />
          </template>

          <!-- Floor Plan Tab -->
          <template #floor-plan>
            <div class="space-y-4">
              <FloorPlanEditor v-model="form.floor_plan" @change="handleFloorPlanChange" />
            </div>
          </template>

          <!-- Map Tab -->
          <template #map>
            <ClientOnly>
              <PropertyMapTab :form="form" @update:coordinates="handleCoordinatesUpdate" />
            </ClientOnly>
          </template>
        </UTabs>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
          <UIButton variant="outline" @click="$router.push('/ingatlan')">
            {{ $t('common.cancel') }}
          </UIButton>
          <UIButton type="submit" variant="primary" :loading="isSubmitting" :disabled="!isFormValid">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ $t('properties.create_new') }}
          </UIButton>
        </div>
      </form>
    </UICard>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '~/stores/auth';
import { slugify } from '~/utils/string';

definePageMeta({
  layout: 'default',
});

const { t } = useI18n();
const router = useRouter();
const toast = useToast();
const authStore = useAuthStore();

interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
}

interface CategoryAttribute {
  id: number;
  name: string;
  type: 'string' | 'number' | 'boolean' | 'select' | 'multiple' | 'checkbox';
  is_required: boolean;
  options?: string[];
  pivot?: {
    required: boolean;
    order: number;
    group: string | null;
  };
  conditional_fields_true?: number[] | null;
  conditional_fields_false?: number[] | null;
  conditional_fields_map?: Record<string, number[]> | null;
}

interface PropertyForm {
  name: string;
  slug: string;
  description: string;
  price: string;
  location_id: number | null;
  category_id: number | null;
  zip_code: string;
  address: string;
  house_number: string;
  latitude: number | null;
  longitude: number | null;
  show_address_on_map: boolean;
  show_exact_address: boolean;
  attributes: Record<string, string | number | boolean | string[]>;
  photos: File[];
  floor_plan: string | File | null;
}

// State
const categories = ref<Category[]>([]);
const categoriesLoading = ref(true);
const selectedCategory = ref<Category | null>(null);
const categoryAttributes = ref<CategoryAttribute[]>([]);
const isSubmitting = ref(false);
const errors = ref<Record<string, string>>({});

const form = ref<PropertyForm>({
  name: '',
  slug: '',
  description: '',
  price: '',
  location_id: null,
  category_id: null,
  zip_code: '',
  address: '',
  house_number: '',
  latitude: null,
  longitude: null,
  show_address_on_map: false,
  show_exact_address: false,
  attributes: {},
  photos: [],
  floor_plan: null,
});

// Tab items
const tabItems = computed(() => [
  {
    label: t('properties.tabs.generic_data'),
    icon: 'i-lucide-file-text',
    slot: 'generic-data',
    description: t('properties.tabs.generic_data_desc'),
  },
  {
    label: t('properties.tabs.images'),
    icon: 'i-lucide-images',
    slot: 'images',
    description: t('properties.tabs.images_desc'),
  },
  {
    label: t('properties.tabs.floor_plan'),
    icon: 'i-lucide-layout',
    slot: 'floor-plan',
    description: t('properties.tabs.floor_plan_desc'),
  },
  {
    label: 'Map',
    icon: 'i-lucide-map',
    slot: 'map',
    description: 'Set the exact location on the map',
  },
]);

// Computed

const isFormValid = computed(() => {
  return form.value.name && form.value.price && form.value.location_id && selectedCategory.value;
});

// Watch for name changes to auto-generate slug
watch(
  () => form.value.name,
  (newName) => {
    if (newName) {
      form.value.slug = slugify(newName);
    }
  },
);

// Methods
const fetchCategories = async () => {
  try {
    categoriesLoading.value = true;
    const response = await fetch(`/api/categories?raw`);
    if (!response.ok) throw new Error('Failed to fetch categories');
    const data = await response.json();
    categories.value = data.data || [];
  } catch (error) {
    console.error('Error fetching categories:', error);
    toast.add({
      title: t('common.error'),
      color: 'error',
    });
  } finally {
    categoriesLoading.value = false;
  }
};

const handleLocationSelected = (location: { id: number; name: string } | null) => {
  if (location) {
    form.value.location_id = location.id;
    // Clear location error when a location is selected
    if (errors.value.location_id) {
      delete errors.value.location_id;
    }
  }
};

const fetchCategoryAttributes = async (categoryId: number) => {
  try {
    const response = await fetch(`/api/categories/${categoryId}/attributes`);
    if (!response.ok) throw new Error('Failed to fetch category attributes');
    const data = await response.json();
    categoryAttributes.value = (data.data || []).sort(
      (a: CategoryAttribute, b: CategoryAttribute) => (a.pivot?.order || 0) - (b.pivot?.order || 0),
    );
  } catch (error) {
    console.error('Error fetching category attributes:', error);
    categoryAttributes.value = [];
  }
};

const selectCategory = async (category: Category) => {
  selectedCategory.value = category;
  form.value.category_id = category.id;
  await fetchCategoryAttributes(category.id);

  // Initialize attributes with default values
  categoryAttributes.value.forEach((attr) => {
    if (!(attr.id in form.value.attributes)) {
      form.value.attributes[attr.id] =
        attr.type === 'boolean' || attr.type === 'checkbox' ? false : attr.type === 'multiple' ? [] : '';
    }
  });
};

const changeCategory = () => {
  selectedCategory.value = null;
  form.value.category_id = null;
  categoryAttributes.value = [];
  form.value.attributes = {};
};

const handleFloorPlanChange = (value: string | File | null) => {
  form.value.floor_plan = value;
};

const handlePhotoUpload = (files: File[]) => {
  form.value.photos = [...form.value.photos, ...files];
};

const handlePhotoReorder = (photos: File[]) => {
  form.value.photos = photos;
};

const handlePhotoEdit = (index: number, editedPhoto: File) => {
  form.value.photos[index] = editedPhoto;
};

const handlePhotoDelete = (index: number) => {
  form.value.photos.splice(index, 1);
};

const handleCoordinatesUpdate = (coordinates: { latitude: number; longitude: number }) => {
  form.value.latitude = coordinates.latitude;
  form.value.longitude = coordinates.longitude;
};

const validateForm = () => {
  errors.value = {};

  if (!form.value.name) errors.value.name = t('forms.required');
  if (!form.value.price) errors.value.price = t('forms.required');
  if (!form.value.location_id) errors.value.location_id = t('properties.location_required');

  // Validate required attributes
  categoryAttributes.value.forEach((attr) => {
    const isRequired = attr.pivot?.required || attr.is_required;
    if (isRequired && !form.value.attributes[attr.id]) {
      errors.value[`attribute_${attr.id}`] = t('forms.required');
    }
  });

  return Object.keys(errors.value).length === 0;
};

const submitForm = async () => {
  if (!validateForm()) {
    toast.add({
      title: t('forms.validation_error'),
      color: 'error',
    });
    return;
  }

  try {
    isSubmitting.value = true;

    const token = authStore.token;
    if (!token) throw new Error('Authentication token not found');

    // Create FormData for file upload
    const formData = new FormData();
    formData.append('name', form.value.name);
    formData.append('slug', form.value.slug);
    formData.append('description', form.value.description);
    formData.append('price', form.value.price);
    formData.append('location_id', form.value.location_id?.toString() || '');
    formData.append('category_id', form.value.category_id?.toString() || '');

    // Add address fields
    if (form.value.zip_code) formData.append('zip_code', form.value.zip_code);
    if (form.value.address) formData.append('address', form.value.address);
    if (form.value.house_number) formData.append('house_number', form.value.house_number);
    if (form.value.latitude) formData.append('latitude', form.value.latitude.toString());
    if (form.value.longitude) formData.append('longitude', form.value.longitude.toString());
    formData.append('show_address_on_map', form.value.show_address_on_map ? '1' : '0');
    formData.append('show_exact_address', form.value.show_exact_address ? '1' : '0');

    // Add attributes
    Object.entries(form.value.attributes).forEach(([key, value]) => {
      formData.append(`attributes[${key}]`, value);
    });

    // Add photos
    form.value.photos.forEach((photo, index) => {
      formData.append(`photos[${index}]`, photo);
    });

    // Add floor plan
    if (form.value.floor_plan) {
      if (typeof form.value.floor_plan === 'string') {
        // If it's JSON data from drawing
        formData.append('floor_plan_data', form.value.floor_plan);
      } else {
        // If it's an uploaded file
        formData.append('floor_plan', form.value.floor_plan);
      }
    }

    const response = await fetch(`/api/estates`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
      },
      body: formData,
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      throw new Error(errorData.message || 'Failed to create property');
    }

    toast.add({
      title: t('properties.property_created'),
      color: 'success',
    });

    await router.push('/ingatlan');
  } catch (error) {
    console.error('Error creating property:', error);
    toast.add({
      title: error instanceof Error ? error.message : t('common.error'),
      color: 'error',
    });
  } finally {
    isSubmitting.value = false;
  }
};

// Initialize
onMounted(() => {
  fetchCategories();
});
</script>
