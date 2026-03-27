<template>
  <div class="space-y-8">
    <!-- Basic Property Information -->
    <div class="space-y-6">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
          <svg
            class="w-5 h-5 text-purple-600 dark:text-purple-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
            />
          </svg>
        </div>
        <div>
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('properties.basic_information') }}</h3>
          <p class="text-sm text-gray-500 dark:text-gray-400">Ingatlan alapvető adatai</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ $t('properties.property_name') }} <span class="text-red-500">*</span>
          </label>
          <input
            type="text"
            :value="form.name"
            :placeholder="$t('properties.enter_property_name')"
            class="w-full px-4 py-2.5 rounded-lg border transition-colors bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"
            :class="
              errors.name
                ? 'border-red-500 focus:ring-red-500'
                : 'border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500'
            "
            @input="updateForm('name', ($event.target as HTMLInputElement).value)"
          />
          <p v-if="errors.name" class="text-red-500 text-xs mt-1">{{ errors.name }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ $t('properties.price') }} <span class="text-red-500">*</span>
          </label>
          <input
            type="number"
            :value="form.price"
            :placeholder="$t('properties.enter_price')"
            class="w-full px-4 py-2.5 rounded-lg border transition-colors bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"
            :class="
              errors.price
                ? 'border-red-500 focus:ring-red-500'
                : 'border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500'
            "
            @input="updateForm('price', ($event.target as HTMLInputElement).value)"
          />
          <p v-if="errors.price" class="text-red-500 text-xs mt-1">{{ errors.price }}</p>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ $t('properties.property_description') }}
        </label>
        <textarea
          :value="form.description"
          :placeholder="$t('properties.enter_property_description')"
          rows="4"
          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500 transition-colors"
          @input="updateForm('description', ($event.target as HTMLTextAreaElement).value)"
        ></textarea>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ $t('properties.location') }} <span class="text-red-500">*</span>
          </label>
          <LocationSelector
            :model-value="form.location_id"
            :placeholder="$t('properties.search_select_location')"
            :error="errors.location_id"
            @update:model-value="updateForm('location_id', $event)"
            @location-selected="handleLocationSelected"
          />
          <p v-if="errors.location_id" class="text-red-500 text-xs mt-1">{{ errors.location_id }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ $t('properties.slug') }}
          </label>
          <input
            type="text"
            :value="form.slug"
            disabled
            :placeholder="$t('properties.slug_auto_generated')"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed"
          />
        </div>
      </div>

      <!-- Address Fields -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ $t('properties.zip_code') }}
          </label>
          <input
            type="text"
            :value="form.zip_code"
            :placeholder="$t('properties.enter_zip_code')"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500 transition-colors"
            @input="updateForm('zip_code', ($event.target as HTMLInputElement).value)"
          />
        </div>

        <div class="space-y-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              {{ $t('properties.address') }}
            </label>
            <input
              type="text"
              :value="form.address"
              :placeholder="$t('properties.enter_address')"
              class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500 transition-colors"
              @input="updateForm('address', ($event.target as HTMLInputElement).value)"
            />
          </div>
          <label class="flex items-center gap-2 cursor-pointer">
            <input
              type="checkbox"
              :checked="form.show_address_on_map"
              class="w-4 h-4 text-blue-600 border-gray-300 dark:border-gray-600 rounded focus:ring-blue-500 dark:bg-gray-800"
              @change="updateForm('show_address_on_map', ($event.target as HTMLInputElement).checked)"
            />
            <span class="text-sm text-gray-600 dark:text-gray-400">Cím megjelenítése térképen</span>
          </label>
        </div>

        <div class="space-y-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              {{ $t('properties.house_number') }}
            </label>
            <input
              type="text"
              :value="form.house_number"
              :placeholder="$t('properties.enter_house_number')"
              class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500 transition-colors"
              @input="updateForm('house_number', ($event.target as HTMLInputElement).value)"
            />
          </div>
          <label
            class="flex items-center gap-2 cursor-pointer"
            :class="{ 'opacity-50 cursor-not-allowed': !form.show_address_on_map }"
          >
            <input
              type="checkbox"
              :checked="form.show_exact_address"
              :disabled="!form.show_address_on_map"
              class="w-4 h-4 text-blue-600 border-gray-300 dark:border-gray-600 rounded focus:ring-blue-500 dark:bg-gray-800 disabled:opacity-50"
              @change="updateForm('show_exact_address', ($event.target as HTMLInputElement).checked)"
            />
            <span class="text-sm text-gray-600 dark:text-gray-400">Pontos cím megjelenítése</span>
          </label>
        </div>
      </div>
    </div>

    <!-- Dynamic Category Attributes -->
    <div v-if="categoryAttributes.length > 0" class="space-y-6">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
          <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
          </svg>
        </div>
        <div>
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            {{ $t('properties.category_specific_fields') }}
          </h3>
          <p class="text-sm text-gray-500 dark:text-gray-400">Kategória specifikus tulajdonságok</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-5">
        <template v-for="group in visibleAttributeGroups" :key="group.parent.id">
          <!-- Parent field -->
          <PropertyAttributeField
            :attribute="group.parent"
            :value="form.attributes[group.parent.id]"
            @update="updateAttribute(group.parent.id, $event)"
          />

          <!-- Conditional children - span full width with visual nesting -->
          <Transition
            enter-active-class="transition-all duration-200 ease-out"
            leave-active-class="transition-all duration-150 ease-in"
            enter-from-class="opacity-0 -translate-y-1"
            leave-to-class="opacity-0 -translate-y-1"
          >
            <div v-if="group.children.length > 0" class="col-span-full">
              <div class="relative ml-6 mt-1">
                <!-- L-shaped connector line -->
                <div class="absolute -left-5 -top-2 bottom-4 w-px bg-blue-300 dark:bg-blue-700"></div>
                <div class="absolute -left-5 top-5 w-4 h-px bg-blue-300 dark:bg-blue-700"></div>

                <!-- Children container -->
                <div
                  class="rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50/50 dark:bg-blue-950/20 px-4 pb-4 pt-3"
                >
                  <!-- Condition badge -->
                  <div class="mb-3">
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 dark:bg-blue-900/60 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:text-blue-300 ring-1 ring-inset ring-blue-200 dark:ring-blue-700"
                    >
                      <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                      </svg>
                      {{ getConditionLabel(group) }}
                    </span>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <PropertyAttributeField
                      v-for="child in group.children"
                      :key="child.id"
                      :attribute="child"
                      :value="form.attributes[child.id]"
                      @update="updateAttribute(child.id, $event)"
                    />
                  </div>
                </div>
              </div>
            </div>
          </Transition>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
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
  show_address_on_map: boolean;
  show_exact_address: boolean;
  attributes: Record<string, string | number | boolean | string[] | null>;
}

const props = defineProps<{
  form: PropertyForm;
  categoryAttributes: CategoryAttribute[];
  errors: Record<string, string>;
}>();

const emit = defineEmits<{
  'update:form': [form: PropertyForm];
  'location-selected': [location: Record<string, unknown>];
}>();

interface AttributeGroup {
  parent: CategoryAttribute;
  children: CategoryAttribute[];
}

// Build set of attribute IDs that are conditional children (controlled by a parent)
const childAttributeIds = computed((): Set<number> => {
  const ids = new Set<number>();
  for (const attr of props.categoryAttributes) {
    attr.conditional_fields_true?.forEach((id) => ids.add(id));
    attr.conditional_fields_false?.forEach((id) => ids.add(id));
    if (attr.conditional_fields_map) {
      Object.values(attr.conditional_fields_map).forEach((fields) => fields?.forEach((id) => ids.add(id)));
    }
  }
  return ids;
});

// Map attribute ID → attribute object for quick lookup
const attributeById = computed((): Record<number, CategoryAttribute> => {
  const map: Record<number, CategoryAttribute> = {};
  for (const attr of props.categoryAttributes) {
    map[attr.id] = attr;
  }
  return map;
});

// Groups: each top-level attribute + its currently visible conditional children
const visibleAttributeGroups = computed((): AttributeGroup[] => {
  const childIds = childAttributeIds.value;
  const byId = attributeById.value;
  const groups: AttributeGroup[] = [];

  for (const attr of props.categoryAttributes) {
    if (childIds.has(attr.id)) continue;

    const currentValue = props.form.attributes[attr.id];
    let childrenIds: number[] = [];
    if (attr.type === 'boolean' || attr.type === 'checkbox') {
      childrenIds = currentValue ? attr.conditional_fields_true || [] : attr.conditional_fields_false || [];
    } else if (attr.type === 'select') {
      childrenIds = attr.conditional_fields_map?.[String(currentValue)] || [];
    }

    groups.push({
      parent: attr,
      children: childrenIds.map((id) => byId[id]).filter(Boolean) as CategoryAttribute[],
    });
  }

  return groups;
});

const getConditionLabel = (group: AttributeGroup): string => {
  const value = props.form.attributes[group.parent.id];
  if (group.parent.type === 'boolean' || group.parent.type === 'checkbox') {
    return value ? `Ha: ${group.parent.name} = Igen` : `Ha: ${group.parent.name} = Nem`;
  }
  if (group.parent.type === 'select') {
    return `Ha: ${group.parent.name} = "${value}"`;
  }
  return '';
};

const updateForm = (field: keyof PropertyForm, value: string | number | boolean | null) => {
  emit('update:form', { ...props.form, [field]: value });
};

const updateAttribute = (attributeId: number, value: string | number | boolean | string[]) => {
  const updatedAttributes = { ...props.form.attributes, [attributeId]: value };
  emit('update:form', { ...props.form, attributes: updatedAttributes });
};

const handleLocationSelected = (location: Record<string, unknown>) => {
  emit('location-selected', location);
};
</script>
