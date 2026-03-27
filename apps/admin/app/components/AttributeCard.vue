<template>
  <div
    class="rounded-xl border border-gray-200 bg-white transition-colors hover:border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:hover:border-gray-600"
  >
    <!-- Main Attribute Row -->
    <div class="flex items-center gap-3 p-4">
      <!-- Drag Handle -->
      <button
        class="drag-handle cursor-move text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
        </svg>
      </button>

      <!-- Order Badge -->
      <div
        class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700 dark:bg-blue-900/30 dark:text-blue-400"
      >
        {{ index }}
      </div>

      <!-- Attribute Info -->
      <div class="flex-1">
        <div class="flex items-center gap-2">
          <span class="font-semibold text-gray-900 dark:text-white">{{ attribute.name }}</span>
          <svg
            v-if="hasConditionalFields"
            class="h-4 w-4 text-purple-600 dark:text-purple-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            title="Feltételes mezők"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"
            />
          </svg>
        </div>
        <div class="mt-1 flex items-center gap-2">
          <span :class="getTypeBadgeClasses(attribute.type)">
            {{ getTypeLabel(attribute.type) }}
          </span>
          <span class="text-xs text-gray-500 dark:text-gray-400">{{ attribute.slug }}</span>
          <button
            v-if="hasConditionalFields"
            class="flex items-center gap-1 text-xs font-medium text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300"
            @click="showLinkedFields = !showLinkedFields"
          >
            <svg
              :class="['h-3 w-3 transition-transform', showLinkedFields ? 'rotate-180' : '']"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
            {{ conditionalFieldsCount }} kapcsolva
          </button>
        </div>
      </div>

      <!-- Listing Type Selector -->
      <div class="min-w-32.5">
        <div class="relative">
          <select
            :value="attribute.listing_type || ''"
            class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2 pl-3 pr-8 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
            @change="updateListingType(($event.target as HTMLSelectElement).value)"
          >
            <option value="">Mindkét típus</option>
            <option value="sale">Csak eladó</option>
            <option value="rent">Csak kiadó</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Group Selector -->
      <div class="min-w-[180px]">
        <div class="relative">
          <select
            :value="attribute.group || ''"
            class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2 pl-3 pr-10 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
            @change="updateGroup(($event.target as HTMLSelectElement).value)"
          >
            <option value="">Nincs csoport</option>
            <option v-for="group in groups" :key="group" :value="group">{{ group }}</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Remove Button -->
      <button
        class="rounded-lg p-2 text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
        @click="$emit('remove', attribute.id)"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
          />
        </svg>
      </button>
    </div>

    <!-- Linked Fields Section (Expandable) -->
    <div
      v-if="hasConditionalFields && showLinkedFields"
      class="border-t border-purple-100 bg-purple-50 p-4 dark:border-purple-900 dark:bg-purple-900/20"
    >
      <div class="space-y-2">
        <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-purple-900 dark:text-purple-300">
          <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
            />
          </svg>
          Kapcsolódó feltételes mezők
        </div>

        <!-- Boolean Type -->
        <div v-if="attribute.type === 'boolean'" class="space-y-2">
          <div v-if="linkedFieldsTrue.length > 0">
            <span class="mb-1 block text-xs font-semibold text-green-700 dark:text-green-400">Ha IGEN:</span>
            <div class="space-y-1 pl-2">
              <FormTreeNode
                v-for="field in linkedFieldsTrue"
                :key="field.id"
                :attribute="field"
                :all-attributes="(allAttributes as any) || []"
              />
            </div>
          </div>
          <div v-if="linkedFieldsFalse.length > 0">
            <span class="mb-1 block text-xs font-semibold text-red-700 dark:text-red-400">Ha NEM:</span>
            <div class="space-y-1 pl-2">
              <FormTreeNode
                v-for="field in linkedFieldsFalse"
                :key="field.id"
                :attribute="field"
                :all-attributes="(allAttributes as any) || []"
              />
            </div>
          </div>
        </div>

        <!-- Select Type -->
        <div v-if="attribute.type === 'select' && linkedFieldsMap" class="space-y-2">
          <div v-for="(fields, option) in linkedFieldsMap" :key="option">
            <span class="mb-1 block text-xs font-semibold text-purple-700 dark:text-purple-400"
              >Ha "{{ option }}":</span
            >
            <div class="space-y-1 pl-2">
              <FormTreeNode
                v-for="field in fields"
                :key="field.id"
                :attribute="field"
                :all-attributes="(allAttributes as any) || []"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';

interface Attribute {
  id: number;
  name: string;
  type: string;
  slug: string | null;
  options: string[];
  group?: string | null;
  listing_type?: 'sale' | 'rent' | null;
  created_at: string;
  updated_at: string;
  conditional_fields_true?: number[];
  conditional_fields_false?: number[];
  conditional_fields_map?: Record<string, number[]>;
}

interface Props {
  attribute: Attribute;
  index: number;
  groups: string[];
  allAttributes?: Attribute[];
}

const props = defineProps<Props>();

const emit = defineEmits<{
  remove: [id: number];
  updateGroup: [attributeId: number, group: string | null];
  updateListingType: [attributeId: number, listingType: 'sale' | 'rent' | null];
}>();

const showLinkedFields = ref(false);

// Check if attribute has conditional fields
const hasConditionalFields = computed(() => {
  const attr = props.attribute;
  if (attr.conditional_fields_true?.length && attr.conditional_fields_true.length > 0) return true;
  if (attr.conditional_fields_false?.length && attr.conditional_fields_false.length > 0) return true;
  if (attr.conditional_fields_map && Object.keys(attr.conditional_fields_map).length > 0) {
    return Object.values(attr.conditional_fields_map).some((fields: number[]) => fields?.length > 0);
  }
  return false;
});

// Count conditional fields
const conditionalFieldsCount = computed(() => {
  const attr = props.attribute;
  let count = 0;
  if (attr.conditional_fields_true?.length) count += attr.conditional_fields_true.length;
  if (attr.conditional_fields_false?.length) count += attr.conditional_fields_false.length;
  if (attr.conditional_fields_map) {
    Object.values(attr.conditional_fields_map).forEach((fields: number[]) => {
      if (fields?.length) count += fields.length;
    });
  }
  return count;
});

// Get linked field objects for display
const linkedFieldsTrue = computed(() => {
  if (!props.attribute.conditional_fields_true || !props.allAttributes) return [];
  return props.attribute.conditional_fields_true
    .map((id) => props.allAttributes?.find((a) => a.id === id))
    .filter(Boolean) as Attribute[];
});

const linkedFieldsFalse = computed(() => {
  if (!props.attribute.conditional_fields_false || !props.allAttributes) return [];
  return props.attribute.conditional_fields_false
    .map((id) => props.allAttributes?.find((a) => a.id === id))
    .filter(Boolean) as Attribute[];
});

const linkedFieldsMap = computed(() => {
  if (!props.attribute.conditional_fields_map || !props.allAttributes) return {};

  const result: Record<string, Attribute[]> = {};
  Object.entries(props.attribute.conditional_fields_map).forEach(([option, ids]) => {
    if (ids && ids.length > 0) {
      result[option] = ids.map((id) => props.allAttributes?.find((a) => a.id === id)).filter(Boolean) as Attribute[];
    }
  });
  return result;
});

const getTypeLabel = (type: string): string => {
  const labels: Record<string, string> = {
    string: 'Szöveg',
    number: 'Szám',
    boolean: 'Igen/Nem',
    select: 'Választó',
    multiple: 'Többválasztós',
    checkbox: 'Jelölőnégyzet',
    textarea: 'Szövegdoboz',
  };
  return labels[type] || type;
};

const getTypeBadgeClasses = (type: string): string => {
  const baseClasses = 'inline-flex rounded-full px-2 py-0.5 text-xs font-medium';
  const typeClasses: Record<string, string> = {
    string: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
    number: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
    boolean: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
    select: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
    multiple: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400',
    checkbox: 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400',
    textarea: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
  };
  return `${baseClasses} ${typeClasses[type] || typeClasses['textarea']}`;
};

const updateGroup = (value: string) => {
  emit('updateGroup', props.attribute.id, value || null);
};

const updateListingType = (value: string) => {
  emit('updateListingType', props.attribute.id, (value as 'sale' | 'rent') || null);
};
</script>
