<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-center gap-3">
        <button
          class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
          @click="$router.back()"
        >
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
        </button>
        <div>
          <nav class="mb-1">
            <ol class="flex items-center gap-2 text-sm">
              <li>
                <NuxtLink
                  to="/listings/settings/subcategories"
                  class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300"
                >
                  Alkategóriák
                </NuxtLink>
              </li>
              <li class="text-gray-400 dark:text-gray-500">/</li>
              <li class="text-blue-600 dark:text-blue-400">{{ subcategoryName }}</li>
            </ol>
          </nav>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ subcategoryName }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Kategória: <span class="font-medium">{{ categoryName }}</span> • Attribútumok kezelése
          </p>
        </div>
      </div>
      <button
        :disabled="saving || selectedAttributes.length === 0"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
        @click="saveAttributes"
      >
        <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ saving ? 'Mentés...' : 'Változások mentése' }}
      </button>
    </div>

    <!-- Add Attribute Section -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
      <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Attribútum hozzáadása</h3>
      <div class="flex gap-3">
        <div class="relative flex-1">
          <select
            v-model="selectedAttributeId"
            :disabled="loading"
            class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
          >
            <option value="">Válassz attribútumot...</option>
            <option v-for="option in attributeOptions" :key="option.value" :value="option.value">
              {{ option.label }}
            </option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
        <button
          :disabled="!selectedAttributeId || loading"
          class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
          @click="addAttributeToList"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Hozzáadás
        </button>
      </div>
    </div>

    <!-- Selected Attributes Section with Groups -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
      <div class="mb-4 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
          Kiválasztott attribútumok
          <span class="ml-2 text-sm font-normal text-gray-500 dark:text-gray-400"
            >({{ selectedAttributes.length }})</span
          >
        </h3>
        <div class="flex items-center gap-3">
          <!-- View toggle -->
          <div class="flex overflow-hidden rounded-lg border border-gray-300 dark:border-gray-600">
            <button
              :class="[
                viewMode === 'list'
                  ? 'bg-gray-100 text-gray-900 dark:bg-gray-700 dark:text-white'
                  : 'bg-white text-gray-500 dark:bg-gray-800 dark:text-gray-400',
              ]"
              class="flex items-center gap-1.5 px-3 py-1.5 text-sm transition-colors hover:bg-gray-50 dark:hover:bg-gray-700"
              @click="viewMode = 'list'"
            >
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 6h16M4 10h16M4 14h16M4 18h16"
                />
              </svg>
              Lista
            </button>
            <button
              :class="[
                viewMode === 'tree'
                  ? 'bg-gray-100 text-gray-900 dark:bg-gray-700 dark:text-white'
                  : 'bg-white text-gray-500 dark:bg-gray-800 dark:text-gray-400',
              ]"
              class="flex items-center gap-1.5 border-l border-gray-300 px-3 py-1.5 text-sm transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
              @click="viewMode = 'tree'"
            >
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 7h4m0 0v10m0-10h10M7 12h6m0 0v5"
                />
              </svg>
              Fa nézet
            </button>
          </div>
          <span
            v-if="viewMode === 'list'"
            class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
          >
            Húzd a sorrendezéshez
          </span>
          <button
            v-if="viewMode === 'list'"
            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="showGroupModal = true"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Új csoport
          </button>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex items-center justify-center py-12">
        <svg class="h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span class="ml-3 text-gray-500 dark:text-gray-400">Attribútumok betöltése...</span>
      </div>

      <!-- Empty State -->
      <div v-else-if="selectedAttributes.length === 0" class="py-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
          />
        </svg>
        <p class="mt-3 text-gray-500 dark:text-gray-400">Még nincsenek attribútumok</p>
        <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">Válassz ki attribútumokat a fenti listából</p>
      </div>

      <!-- Grouped Attributes -->
      <div v-else class="space-y-6">
        <!-- Tree view -->
        <template v-if="viewMode === 'tree'">
          <div
            v-for="group in orderedGroups"
            :key="group"
            class="space-y-2 rounded-xl border-2 border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
          >
            <div class="mb-3 flex items-center gap-2">
              <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                />
              </svg>
              <h4 class="text-base font-semibold text-gray-900 dark:text-white">{{ group }}</h4>
              <span class="text-xs text-gray-400 dark:text-gray-500"
                >{{ groupedAttributesMap[group]?.length || 0 }} attribútum</span
              >
            </div>
            <div class="space-y-2">
              <FormTreeNode
                v-for="attr in groupedAttributesMap[group]"
                :key="attr.id"
                :attribute="attr"
                :all-attributes="allSubcategoryAttributes"
              />
            </div>
          </div>
          <div
            v-if="ungroupedAttributes.length > 0"
            class="space-y-2 rounded-xl border-2 border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
          >
            <div class="mb-3 flex items-center gap-2">
              <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                />
              </svg>
              <h4 class="text-base font-semibold text-gray-600 dark:text-gray-400">Csoportosítatlan</h4>
              <span class="text-xs text-gray-400 dark:text-gray-500">{{ ungroupedAttributes.length }} attribútum</span>
            </div>
            <div class="space-y-2">
              <FormTreeNode
                v-for="attr in ungroupedAttributes"
                :key="attr.id"
                :attribute="attr"
                :all-attributes="allSubcategoryAttributes"
              />
            </div>
          </div>
        </template>

        <!-- List view (Draggable Groups) -->
        <template v-else>
          <draggable
            v-model="orderedGroups"
            :item-key="(item) => item"
            handle=".group-drag-handle"
            ghost-class="opacity-50"
            class="space-y-6"
            :animation="200"
            :group="{ name: 'groups', pull: false, put: false }"
          >
            <template #item="{ element: group }">
              <div
                class="space-y-3 rounded-xl border-2 border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
              >
                <div class="mb-3 flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <button
                      class="group-drag-handle cursor-move p-1 text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300"
                    >
                      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                      </svg>
                    </button>
                    <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                      />
                    </svg>
                    <h4 class="text-base font-semibold text-gray-900 dark:text-white">{{ group }}</h4>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400 dark:text-gray-500"
                      >{{ groupedAttributesMap[group]?.length || 0 }} attribútum</span
                    >
                    <button
                      class="rounded-lg p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                      @click="renameGroup(group)"
                    >
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                        />
                      </svg>
                    </button>
                    <button
                      class="rounded-lg p-1.5 text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                      @click="deleteGroup(group)"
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
                </div>
                <draggable
                  :model-value="groupedAttributesMap[group]"
                  item-key="id"
                  class="min-h-[60px] space-y-3 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-900"
                  handle=".drag-handle"
                  ghost-class="opacity-50"
                  :group="{ name: 'attributes', pull: true, put: true }"
                  @update:model-value="(newValue) => updateGroupAttributes(group, newValue)"
                  @change="(e) => handleGroupChange(e, group)"
                >
                  <template #item="{ element }">
                    <AttributeCard
                      :attribute="element"
                      :index="getGlobalIndex(element)"
                      :groups="groups"
                      :all-attributes="allSubcategoryAttributes"
                      @remove="removeAttribute"
                      @update-group="updateAttributeGroup"
                      @update-listing-type="updateAttributeListingType"
                    />
                  </template>
                </draggable>
              </div>
            </template>
          </draggable>

          <!-- Ungrouped Attributes -->
          <div
            v-if="ungroupedAttributes.length > 0"
            class="space-y-3 rounded-xl border-2 border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
          >
            <div class="mb-3 flex items-center justify-between">
              <div class="flex items-center gap-2">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                  />
                </svg>
                <h4 class="text-base font-semibold text-gray-600 dark:text-gray-400">Csoportosítatlan</h4>
              </div>
              <span class="text-xs text-gray-400 dark:text-gray-500">{{ ungroupedAttributes.length }} attribútum</span>
            </div>
            <draggable
              :model-value="ungroupedAttributes"
              item-key="id"
              class="min-h-[60px] space-y-3 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-900"
              handle=".drag-handle"
              ghost-class="opacity-50"
              :group="{ name: 'attributes', pull: true, put: true }"
              @update:model-value="updateUngroupedAttributes"
              @change="handleUngroupedChange"
            >
              <template #item="{ element }">
                <AttributeCard
                  :attribute="element"
                  :index="getGlobalIndex(element)"
                  :groups="groups"
                  :all-attributes="allSubcategoryAttributes"
                  @remove="removeAttribute"
                  @update-group="updateAttributeGroup"
                  @update-listing-type="updateAttributeListingType"
                />
              </template>
            </draggable>
          </div>
        </template>
      </div>
    </div>

    <!-- Group Creation Modal -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition-opacity duration-200"
        leave-active-class="transition-opacity duration-200"
        enter-from-class="opacity-0"
        leave-to-class="opacity-0"
      >
        <div v-if="showGroupModal" class="fixed inset-0 z-[9999] overflow-y-auto">
          <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="closeGroupModal"></div>
          <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-2xl dark:bg-gray-800" @click.stop>
              <h3 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">
                {{ editingGroup ? 'Csoport átnevezése' : 'Új csoport létrehozása' }}
              </h3>
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Csoport neve</label>
                <input
                  v-model="newGroupName"
                  type="text"
                  placeholder="pl. Alapadatok, Méretek, Jellemzők..."
                  class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                  :class="
                    groupNameError
                      ? 'border-red-500 focus:ring-red-500/20'
                      : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600'
                  "
                />
                <p v-if="groupNameError" class="mt-1 text-sm text-red-500">{{ groupNameError }}</p>
              </div>
              <div class="mt-6 flex gap-3">
                <button
                  class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                  @click="closeGroupModal"
                >
                  Mégse
                </button>
                <button
                  :disabled="!newGroupName.trim()"
                  class="flex-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                  @click="saveGroup"
                >
                  {{ editingGroup ? 'Átnevezés' : 'Létrehozás' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import draggable from 'vuedraggable';
import { useAuthStore } from '~/stores/auth';

definePageMeta({
  layout: 'default',
});

const authStore = useAuthStore();
const route = useRoute();
const toast = useToast();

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
}

interface ApiResponse {
  data: Attribute[];
}

interface DraggableChangeEvent {
  added?: { element: Attribute; newIndex: number };
  removed?: { element: Attribute; oldIndex: number };
  moved?: { element: Attribute; newIndex: number; oldIndex: number };
}

interface SubcategoryAttribute extends Attribute {
  pivot?: {
    order?: number;
    group?: string | null;
    required?: boolean;
    listing_type?: 'sale' | 'rent' | null;
  };
  conditional_fields_true?: number[] | null;
  conditional_fields_false?: number[] | null;
  conditional_fields_map?: Record<string, number[]> | null;
}

// State
const attributes = ref<Attribute[]>([]);
const selectedAttributeId = ref<string | number>('');
const selectedAttributes = ref<Attribute[]>([]);
const loading = ref(true);
const saving = ref(false);
const subcategoryName = ref<string>('');
const categoryName = ref<string>('');
const showGroupModal = ref(false);
const newGroupName = ref('');
const editingGroup = ref<string | null>(null);
const groupNameError = ref('');
const createdGroups = ref<string[]>([]);
const groupOrder = ref<string[]>([]);
const allSubcategoryAttributes = ref<SubcategoryAttribute[]>([]);
const viewMode = ref<'list' | 'tree'>('list');

// Computed
const groups = computed(() => {
  const groupSet = new Set<string>();
  selectedAttributes.value.forEach((attr) => {
    if (attr.group) {
      groupSet.add(attr.group);
    }
  });
  createdGroups.value.forEach((group) => {
    groupSet.add(group);
  });
  return Array.from(groupSet);
});

const orderedGroups = computed({
  get: () => {
    const allGroups = groups.value;

    if (groupOrder.value.length === 0) {
      return allGroups.sort();
    }

    const ordered = groupOrder.value.filter((g) => allGroups.includes(g));
    const newGroups = allGroups.filter((g) => !groupOrder.value.includes(g));

    return [...ordered, ...newGroups.sort()];
  },
  set: (value: string[]) => {
    groupOrder.value = [...value];
  },
});

const ungroupedAttributes = computed(() => {
  return selectedAttributes.value.filter((attr) => !attr.group);
});

const groupedAttributesMap = computed(() => {
  const map: Record<string, Attribute[]> = {};
  groups.value.forEach((group) => {
    map[group] = selectedAttributes.value.filter((attr) => attr.group === group);
  });
  return map;
});

const getGlobalIndex = (attribute: Attribute) => {
  return selectedAttributes.value.findIndex((attr) => attr.id === attribute.id) + 1;
};

const attributeOptions = computed(() => {
  const availableAttributes = attributes.value.filter(
    (attr) => !selectedAttributes.value.some((selected) => selected.id === attr.id),
  );
  return availableAttributes.map((attr) => ({
    label: attr.name,
    value: String(attr.id),
  }));
});

// Update functions for model-value
const updateGroupAttributes = (group: string, newValue: Attribute[]) => {
  const otherAttrs = selectedAttributes.value.filter((attr) => attr.group !== group);
  const updatedGroupAttrs = newValue.map((attr) => ({ ...attr, group }));
  selectedAttributes.value = [...otherAttrs, ...updatedGroupAttrs];
};

const updateUngroupedAttributes = (newValue: Attribute[]) => {
  const grouped = selectedAttributes.value.filter((attr) => attr.group);
  const updatedUngroupedAttrs = newValue.map((attr) => ({ ...attr, group: null }));
  selectedAttributes.value = [...grouped, ...updatedUngroupedAttrs];
};

// Change event handlers for cross-list moves
const handleGroupChange = (evt: DraggableChangeEvent, group: string) => {
  if (evt.added) {
    const element = evt.added.element;
    const index = selectedAttributes.value.findIndex((attr) => attr.id === element.id);
    if (index !== -1) {
      selectedAttributes.value[index].group = group;
    }
  }
};

const handleUngroupedChange = (evt: DraggableChangeEvent) => {
  if (evt.added) {
    const element = evt.added.element;
    const index = selectedAttributes.value.findIndex((attr) => attr.id === element.id);
    if (index !== -1) {
      selectedAttributes.value[index].group = null;
    }
  }
};

// API methods
const fetchAttributes = async () => {
  try {
    const response = await fetch('/api/attributes?raw');
    if (!response.ok) throw new Error(`API hiba: ${response.status}`);
    const data: ApiResponse = await response.json();
    attributes.value = data.data;
  } catch (error) {
    console.error('Failed to fetch attributes:', error);
  }
};

const fetchSubcategoryDetails = async () => {
  try {
    const subcategoryId = route.params.id;
    const response = await fetch(`/api/subcategories/${subcategoryId}`);
    if (!response.ok) throw new Error(`Hiba: ${response.status}`);
    const data = await response.json();
    subcategoryName.value = data.name || data.data?.name || `Alkategória ${subcategoryId}`;
    categoryName.value = data.category?.name || data.data?.category?.name || 'Ismeretlen kategória';
  } catch (error) {
    console.error('Failed to fetch subcategory details:', error);
    subcategoryName.value = `Alkategória ${route.params.id}`;
  }
};

const fetchSubcategoryAttributes = async () => {
  try {
    const subcategoryId = route.params.id;
    const response = await fetch(`/api/subcategories/${subcategoryId}/attributes`);
    if (!response.ok) throw new Error(`Hiba: ${response.status}`);
    const data = await response.json();

    if (data.data && Array.isArray(data.data)) {
      const allFetched = data.data as SubcategoryAttribute[];
      allSubcategoryAttributes.value = allFetched;

      // Collect all child attribute IDs referenced in any conditional field
      const childIds = new Set<number>();
      allFetched.forEach((attr) => {
        (attr.conditional_fields_true || []).forEach((id) => childIds.add(id));
        (attr.conditional_fields_false || []).forEach((id) => childIds.add(id));
        if (attr.conditional_fields_map) {
          Object.values(attr.conditional_fields_map).forEach((ids) => ids.forEach((id) => childIds.add(id)));
        }
      });

      // Only keep primary (non-child) attributes
      selectedAttributes.value = allFetched
        .filter((attr) => !childIds.has(attr.id))
        .sort((a, b) => (a.pivot?.order || 0) - (b.pivot?.order || 0))
        .map((attr) => ({
          ...attr,
          group: attr.pivot?.group || null,
          listing_type: attr.pivot?.listing_type || null,
        }));
    }

    const existingGroups = new Set<string>();
    const groupFirstAppearance: Record<string, number> = {};

    selectedAttributes.value.forEach((attr, index) => {
      if (attr.group && !existingGroups.has(attr.group)) {
        existingGroups.add(attr.group);
        groupFirstAppearance[attr.group] = index;
      }
    });

    createdGroups.value = Array.from(existingGroups);

    if (groupOrder.value.length === 0 && existingGroups.size > 0) {
      groupOrder.value = Array.from(existingGroups).sort((a, b) => {
        return groupFirstAppearance[a] - groupFirstAppearance[b];
      });
    }
  } catch (error) {
    console.error('Failed to fetch subcategory attributes:', error);
    selectedAttributes.value = [];
  }
};

const loadData = async () => {
  try {
    loading.value = true;
    await Promise.all([fetchAttributes(), fetchSubcategoryDetails(), fetchSubcategoryAttributes()]);
  } catch (error) {
    console.error('Failed to load data:', error);
  } finally {
    loading.value = false;
  }
};

const addAttributeToList = () => {
  if (!selectedAttributeId.value) return;
  const attributeId =
    typeof selectedAttributeId.value === 'string' ? parseInt(selectedAttributeId.value) : selectedAttributeId.value;
  const attributeToAdd = attributes.value.find((attr) => attr.id === attributeId);
  if (attributeToAdd) {
    selectedAttributes.value = [...selectedAttributes.value, { ...attributeToAdd, group: null }];
    toast.add({
      title: 'Sikeres',
      description: `${attributeToAdd.name} hozzáadva`,
      color: 'success',
    });
    selectedAttributeId.value = '';
  }
};

const removeAttribute = (id: number) => {
  selectedAttributes.value = selectedAttributes.value.filter((attr) => attr.id !== id);
};

const updateAttributeGroup = (attributeId: number, newGroup: string | null) => {
  const attribute = selectedAttributes.value.find((attr) => attr.id === attributeId);
  if (attribute) {
    attribute.group = newGroup;
  }
};

const updateAttributeListingType = (attributeId: number, listingType: 'sale' | 'rent' | null) => {
  const attribute = selectedAttributes.value.find((attr) => attr.id === attributeId);
  if (attribute) {
    attribute.listing_type = listingType;
  }
};

const saveGroup = () => {
  if (!newGroupName.value.trim()) {
    groupNameError.value = 'A csoport neve kötelező';
    return;
  }

  if (editingGroup.value) {
    const oldGroupName = editingGroup.value;
    const newName = newGroupName.value;
    selectedAttributes.value.forEach((attr) => {
      if (attr.group === oldGroupName) {
        attr.group = newName;
      }
    });
    const index = createdGroups.value.indexOf(oldGroupName);
    if (index !== -1) {
      createdGroups.value[index] = newName;
    }
    const orderIndex = groupOrder.value.indexOf(oldGroupName);
    if (orderIndex !== -1) {
      groupOrder.value[orderIndex] = newName;
    }
    toast.add({
      title: 'Sikeres',
      description: `Csoport átnevezve: "${newName}"`,
      color: 'success',
    });
  } else {
    if (groups.value.includes(newGroupName.value)) {
      groupNameError.value = 'Ilyen nevű csoport már létezik';
      return;
    }
    createdGroups.value.push(newGroupName.value);
    groupOrder.value.push(newGroupName.value);
    toast.add({
      title: 'Sikeres',
      description: `"${newGroupName.value}" csoport létrehozva`,
      color: 'success',
    });
  }
  closeGroupModal();
};

const renameGroup = (group: string) => {
  editingGroup.value = group;
  newGroupName.value = group;
  showGroupModal.value = true;
};

const deleteGroup = (group: string) => {
  if (confirm(`"${group}" csoport törlése? Az attribútumok átkerülnek a csoportosítatlanok közé.`)) {
    selectedAttributes.value.forEach((attr) => {
      if (attr.group === group) {
        attr.group = null;
      }
    });
    const index = createdGroups.value.indexOf(group);
    if (index !== -1) {
      createdGroups.value.splice(index, 1);
    }
    const orderIndex = groupOrder.value.indexOf(group);
    if (orderIndex !== -1) {
      groupOrder.value.splice(orderIndex, 1);
    }
    toast.add({
      title: 'Sikeres',
      description: `"${group}" csoport törölve`,
      color: 'success',
    });
  }
};

const closeGroupModal = () => {
  showGroupModal.value = false;
  newGroupName.value = '';
  editingGroup.value = null;
  groupNameError.value = '';
};

const saveAttributes = async () => {
  try {
    saving.value = true;
    const subcategoryId = route.params.id;

    const sortedAttributes: Attribute[] = [];

    orderedGroups.value.forEach((group) => {
      const groupAttrs = selectedAttributes.value.filter((attr) => attr.group === group);
      sortedAttributes.push(...groupAttrs);
    });

    const ungrouped = selectedAttributes.value.filter((attr) => !attr.group);
    sortedAttributes.push(...ungrouped);

    const attributeData = sortedAttributes.map((attr, index) => ({
      attribute_id: attr.id,
      order: index + 1,
      group: attr.group || null,
      listing_type: attr.listing_type || null,
    }));

    const token = authStore.token;
    if (!token) throw new Error('Nincs authentikációs token');

    const response = await fetch(`/api/subcategories/${subcategoryId}/attributes`, {
      method: 'PUT',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({ attributes: attributeData }),
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      throw new Error(errorData.message || `API hiba: ${response.status}`);
    }

    toast.add({
      title: 'Sikeres',
      description: 'Attribútumok mentve',
      color: 'success',
    });
  } catch (error) {
    console.error('Failed to save attributes:', error);
    toast.add({
      title: 'Hiba',
      description: error instanceof Error ? error.message : 'Nem sikerült menteni az attribútumokat',
      color: 'error',
    });
  } finally {
    saving.value = false;
  }
};

onMounted(() => {
  loadData();
});
</script>
