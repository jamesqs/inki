<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader title="Nyitólap Szerkesztő" subtitle="Húzd a blokkokat a kívánt pozícióba">
      <template #actions>
        <UIButton variant="outline" @click="resetToDefault"> Alapértelmezett visszaállítása </UIButton>
        <UIButton variant="outline" :loading="saving && isDraft" @click="saveConfig(true)">
          Mentés vázlatként
        </UIButton>
        <UIButton variant="primary" :loading="saving && !isDraft" @click="saveConfig(false)"> Közzététel </UIButton>
      </template>
    </UIPageHeader>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-12 gap-6">
      <!-- Left Sidebar: Block Palette -->
      <div class="col-span-12 lg:col-span-3">
        <UICard title="Elérhető blokkok">
          <div class="space-y-6">
            <div v-for="category in blockCategories" :key="category" class="space-y-3">
              <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                {{ categoryLabels[category] }}
              </h4>
              <div class="space-y-2">
                <div
                  v-for="blockType in getBlockTypesByCategory(category)"
                  :key="blockType.type"
                  draggable="true"
                  class="cursor-move rounded-lg border border-gray-200 bg-gray-50 p-3 transition-all hover:border-blue-400 hover:bg-blue-50 dark:border-gray-700 dark:bg-gray-700/50 dark:hover:border-blue-500 dark:hover:bg-blue-900/20"
                  @dragstart="onDragStart($event, blockType)"
                  @dragend="onDragEnd"
                >
                  <div class="flex items-start gap-3">
                    <div
                      class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30"
                    >
                      <Icon :name="`i-lucide-${blockType.icon}`" class="h-4 w-4 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-medium text-gray-900 dark:text-white">
                        {{ blockType.name }}
                      </p>
                      <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        {{ blockType.description }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </UICard>
      </div>

      <!-- Center: Live Preview with Drag & Drop -->
      <div class="col-span-12 lg:col-span-6">
        <UICard title="Előnézet" subtitle="Húzd a blokkokat az átrendezéshez">
          <!-- Empty state -->
          <div
            v-if="blocks.length === 0"
            :class="[
              'flex flex-col items-center justify-center rounded-xl border-2 border-dashed p-12 transition-all',
              dragOverIndex === 0
                ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20'
                : 'border-gray-300 bg-gray-50 dark:border-gray-600 dark:bg-gray-700/50',
            ]"
            @drop="onDrop($event, 0)"
            @dragover.prevent
            @dragenter="onDragEnter"
            @dragleave="onDragLeave"
          >
            <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-200 dark:bg-gray-600">
              <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                />
              </svg>
            </div>
            <p class="text-center text-gray-500 dark:text-gray-400">Húzz ide egy blokkot a kezdéshez</p>
          </div>

          <!-- Blocks list -->
          <div v-else class="space-y-4">
            <!-- Drop zone at top -->
            <div
              :class="[
                'flex h-12 items-center justify-center rounded-lg border-2 border-dashed transition-all',
                dragOverIndex === 0
                  ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20'
                  : 'border-gray-300 dark:border-gray-600',
              ]"
              @drop="onDrop($event, 0)"
              @dragover.prevent
              @dragenter="() => (dragOverIndex = 0)"
              @dragleave="() => (dragOverIndex = null)"
            >
              <span class="text-xs text-gray-400 dark:text-gray-500">Húzd ide</span>
            </div>

            <div v-for="(block, index) in blocks" :key="block.id" class="group">
              <!-- Block Card -->
              <div
                :class="[
                  'rounded-lg border-2 bg-white transition-all dark:bg-gray-800',
                  selectedBlock?.id === block.id
                    ? 'border-blue-500 ring-2 ring-blue-500/20'
                    : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600',
                  !block.visible ? 'opacity-50' : '',
                ]"
                @click="selectBlock(block)"
              >
                <div class="p-4">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                      <!-- Drag Handle -->
                      <div
                        draggable="true"
                        class="cursor-grab rounded p-1.5 transition-colors hover:bg-gray-100 active:cursor-grabbing dark:hover:bg-gray-700"
                        title="Fogd meg és húzd"
                        @dragstart="onBlockDragStart($event, index)"
                        @dragend="onDragEnd"
                      >
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                        </svg>
                      </div>
                      <div
                        class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30"
                      >
                        <Icon
                          :name="`i-lucide-${getBlockTypeIcon(block.type)}`"
                          class="h-4 w-4 text-blue-600 dark:text-blue-400"
                        />
                      </div>
                      <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                          {{ getBlockTypeName(block.type) }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">#{{ block.order + 1 }}</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-1">
                      <!-- Move Up -->
                      <button
                        v-if="index > 0"
                        class="rounded p-1.5 transition-colors hover:bg-gray-100 dark:hover:bg-gray-700"
                        title="Fel"
                        @click.stop="moveBlockUp(index)"
                      >
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                        </svg>
                      </button>
                      <!-- Move Down -->
                      <button
                        v-if="index < blocks.length - 1"
                        class="rounded p-1.5 transition-colors hover:bg-gray-100 dark:hover:bg-gray-700"
                        title="Le"
                        @click.stop="moveBlockDown(index)"
                      >
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </button>
                      <div class="mx-1 h-5 w-px bg-gray-200 dark:bg-gray-700"></div>
                      <button
                        class="rounded p-1.5 transition-colors hover:bg-gray-100 dark:hover:bg-gray-700"
                        :title="block.visible ? 'Elrejtés' : 'Megjelenítés'"
                        @click.stop="toggleBlockVisibility(block)"
                      >
                        <svg
                          v-if="block.visible"
                          class="h-4 w-4 text-gray-500"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                          />
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                          />
                        </svg>
                        <svg v-else class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                          />
                        </svg>
                      </button>
                      <button
                        class="rounded p-1.5 transition-colors hover:bg-gray-100 dark:hover:bg-gray-700"
                        title="Duplikálás"
                        @click.stop="duplicateBlock(block)"
                      >
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                          />
                        </svg>
                      </button>
                      <button
                        class="rounded p-1.5 text-red-500 transition-colors hover:bg-red-50 dark:hover:bg-red-900/20"
                        title="Törlés"
                        @click.stop="deleteBlock(index)"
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

                  <!-- Block Preview -->
                  <div class="mt-3 rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50">
                    <pre class="overflow-x-auto font-mono text-xs text-gray-600 dark:text-gray-300">{{
                      JSON.stringify(block.settings, null, 2)
                    }}</pre>
                  </div>
                </div>
              </div>

              <!-- Drop zone below -->
              <div
                :class="[
                  'mt-4 flex h-12 items-center justify-center rounded-lg border-2 border-dashed transition-all',
                  dragOverIndex === index + 1
                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20'
                    : 'border-gray-300 dark:border-gray-600',
                ]"
                @drop="onDrop($event, index + 1)"
                @dragover.prevent
                @dragenter="() => (dragOverIndex = index + 1)"
                @dragleave="onDragLeave"
              >
                <span class="text-xs text-gray-400 dark:text-gray-500">Húzd ide</span>
              </div>
            </div>
          </div>
        </UICard>
      </div>

      <!-- Right Sidebar: Block Settings -->
      <div class="col-span-12 lg:col-span-3">
        <UICard title="Beállítások">
          <div v-if="!selectedBlock" class="py-8 text-center">
            <div
              class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700"
            >
              <svg class="h-7 w-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                />
              </svg>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Válassz ki egy blokkot a szerkesztéshez</p>
          </div>

          <div v-else class="space-y-5">
            <div>
              <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                Blokk típus
              </label>
              <p class="text-sm font-medium text-gray-900 dark:text-white">
                {{ getBlockTypeName(selectedBlock.type) }}
              </p>
            </div>

            <div class="border-t border-gray-200 pt-5 dark:border-gray-700">
              <label class="flex cursor-pointer items-center gap-3">
                <input
                  v-model="selectedBlock.visible"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <span class="text-sm text-gray-700 dark:text-gray-300">Látható a weboldalon</span>
              </label>
            </div>

            <!-- Dynamic settings based on block type -->
            <div class="border-t border-gray-200 pt-5 dark:border-gray-700">
              <h4 class="mb-3 text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                Blokk beállítások
              </h4>

              <!-- Settings will be rendered based on block type -->
              <component
                :is="blockSettingsComponents[selectedBlock.type]"
                v-if="hasSettings(selectedBlock.type)"
                v-model="selectedBlock.settings"
              />
              <div v-else>
                <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Nincs elérhető beállítás ehhez a blokkhoz</p>
                <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50">
                  <pre class="overflow-x-auto font-mono text-xs text-gray-600 dark:text-gray-300">{{
                    JSON.stringify(selectedBlock.settings, null, 2)
                  }}</pre>
                </div>
              </div>
            </div>
          </div>
        </UICard>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, type Component } from 'vue';

// Import block settings components
import BlockSettingsHeroSearch from '~/components/BlockSettings/HeroSearch.vue';
import BlockSettingsFeaturedProperties from '~/components/BlockSettings/FeaturedProperties.vue';
import BlockSettingsLatestBlog from '~/components/BlockSettings/LatestBlog.vue';
import BlockSettingsStatsCounter from '~/components/BlockSettings/StatsCounter.vue';
import BlockSettingsCategoriesGrid from '~/components/BlockSettings/CategoriesGrid.vue';
import BlockSettingsHowItWorks from '~/components/BlockSettings/HowItWorks.vue';
import BlockSettingsCtaBanner from '~/components/BlockSettings/CtaBanner.vue';
import BlockSettingsNewsletter from '~/components/BlockSettings/Newsletter.vue';
import BlockSettingsTestimonials from '~/components/BlockSettings/Testimonials.vue';
import BlockSettingsLocationHighlights from '~/components/BlockSettings/LocationHighlights.vue';
import BlockSettingsTrustBadges from '~/components/BlockSettings/TrustBadges.vue';

definePageMeta({
  layout: 'default',
});

// Component mapping
const blockSettingsComponents: Record<string, Component> = {
  'hero-search': BlockSettingsHeroSearch,
  'featured-properties': BlockSettingsFeaturedProperties,
  'latest-blog': BlockSettingsLatestBlog,
  'stats-counter': BlockSettingsStatsCounter,
  'categories-grid': BlockSettingsCategoriesGrid,
  'how-it-works': BlockSettingsHowItWorks,
  'cta-banner': BlockSettingsCtaBanner,
  newsletter: BlockSettingsNewsletter,
  testimonials: BlockSettingsTestimonials,
  'location-highlights': BlockSettingsLocationHighlights,
  'trust-badges': BlockSettingsTrustBadges,
};

interface BlockType {
  type: string;
  name: string;
  description: string;
  icon: string;
  category: string;
}

interface Block {
  id: string;
  type: string;
  order: number;
  visible: boolean;
  settings: Record<string, unknown>;
}

const blocks = ref<Block[]>([]);
const blockTypes = ref<BlockType[]>([]);
const selectedBlock = ref<Block | null>(null);
const draggedBlockType = ref<BlockType | null>(null);
const draggedBlockIndex = ref<number | null>(null);
const dragOverIndex = ref<number | null>(null);
const saving = ref(false);
const isDraft = ref(false);
const toast = useToast();

const blockCategories = ['hero', 'properties', 'content', 'info', 'marketing', 'social'];
const categoryLabels: Record<string, string> = {
  hero: 'Hero szekciók',
  properties: 'Ingatlanok',
  content: 'Tartalom',
  info: 'Információ',
  marketing: 'Marketing',
  social: 'Közösségi',
};

// API functions
const fetchConfig = async () => {
  try {
    const { api } = useApi();
    const data = await api<{ success: boolean; data: { blocks: Block[] } }>('/homepage/blocks');
    if (data.success) {
      blocks.value = data.data.blocks || [];
    }
  } catch (error: unknown) {
    console.error('Error fetching config:', error);
    toast.add({ title: 'Hiba', description: 'Hiba történt a konfiguráció betöltése során', color: 'error' });
  }
};

const fetchBlockTypes = async () => {
  try {
    const { api } = useApi();
    const data = await api<{ success: boolean; data: BlockType[] }>('/homepage/block-types');
    if (data.success) {
      blockTypes.value = data.data || [];
    }
  } catch (error: unknown) {
    console.error('Error fetching block types:', error);
  }
};

const saveConfig = async (saveAsDraft = false) => {
  saving.value = true;
  isDraft.value = saveAsDraft;
  try {
    const { api } = useApi();
    const data = await api<{ success: boolean; message: string }>('/homepage/blocks', {
      method: 'POST',
      body: {
        blocks: blocks.value,
        save_as_draft: saveAsDraft,
      },
    });

    if (data.success) {
      toast.add({ title: 'Sikeres', description: data.message, color: 'success' });
      await fetchConfig();
    }
  } catch (error: unknown) {
    console.error('Error saving config:', error);
    toast.add({ title: 'Hiba', description: 'Hiba történt a mentés során', color: 'error' });
  } finally {
    saving.value = false;
  }
};

const resetToDefault = async () => {
  if (!confirm('Biztosan visszaállítod az alapértelmezett beállításokat?')) return;

  try {
    const { api } = useApi();
    const data = await api<{ success: boolean; message: string }>('/homepage/blocks-reset', {
      method: 'POST',
    });

    if (data.success) {
      toast.add({ title: 'Sikeres', description: data.message, color: 'success' });
      await fetchConfig();
    }
  } catch (error: unknown) {
    console.error('Error resetting:', error);
    toast.add({ title: 'Hiba', description: 'Hiba történt az alapértelmezett visszaállítása során', color: 'error' });
  }
};

// Drag and drop handlers
const onDragStart = (event: DragEvent, blockType: BlockType) => {
  draggedBlockType.value = blockType;
  draggedBlockIndex.value = null;
  if (event.dataTransfer) {
    event.dataTransfer.effectAllowed = 'move';
  }
};

const onBlockDragStart = (event: DragEvent, index: number) => {
  draggedBlockIndex.value = index;
  draggedBlockType.value = null;
  if (event.dataTransfer) {
    event.dataTransfer.effectAllowed = 'move';
  }
};

const onDragEnd = () => {
  draggedBlockType.value = null;
  draggedBlockIndex.value = null;
  dragOverIndex.value = null;
};

const onDragEnter = () => {
  dragOverIndex.value = 0;
};

const onDragLeave = (event: DragEvent) => {
  const rect = (event.currentTarget as HTMLElement).getBoundingClientRect();
  const x = event.clientX;
  const y = event.clientY;

  if (x < rect.left || x >= rect.right || y < rect.top || y >= rect.bottom) {
    dragOverIndex.value = null;
  }
};

const onDrop = (event: DragEvent, targetIndex: number) => {
  event.preventDefault();
  dragOverIndex.value = null;

  if (draggedBlockType.value) {
    // Adding new block
    const newBlock: Block = {
      id: `${draggedBlockType.value.type}-${Date.now()}`,
      type: draggedBlockType.value.type,
      order: targetIndex,
      visible: true,
      settings: getDefaultSettings(draggedBlockType.value.type),
    };
    blocks.value.splice(targetIndex, 0, newBlock);
  } else if (draggedBlockIndex.value !== null) {
    // Reordering existing block
    const [movedBlock] = blocks.value.splice(draggedBlockIndex.value, 1);
    const adjustedIndex = draggedBlockIndex.value < targetIndex ? targetIndex - 1 : targetIndex;
    blocks.value.splice(adjustedIndex, 0, movedBlock);
  }

  // Update order
  blocks.value.forEach((block, index) => {
    block.order = index;
  });
};

// Block operations
const selectBlock = (block: Block) => {
  selectedBlock.value = block;
};

const moveBlockUp = (index: number) => {
  if (index > 0) {
    const temp = blocks.value[index];
    blocks.value[index] = blocks.value[index - 1];
    blocks.value[index - 1] = temp;
    // Update order
    blocks.value.forEach((block, idx) => {
      block.order = idx;
    });
  }
};

const moveBlockDown = (index: number) => {
  if (index < blocks.value.length - 1) {
    const temp = blocks.value[index];
    blocks.value[index] = blocks.value[index + 1];
    blocks.value[index + 1] = temp;
    // Update order
    blocks.value.forEach((block, idx) => {
      block.order = idx;
    });
  }
};

const toggleBlockVisibility = (block: Block) => {
  block.visible = !block.visible;
};

const duplicateBlock = (block: Block) => {
  const newBlock: Block = {
    ...JSON.parse(JSON.stringify(block)),
    id: `${block.type}-${Date.now()}`,
  };
  blocks.value.push(newBlock);
  // Update order
  blocks.value.forEach((b, idx) => {
    b.order = idx;
  });
};

const deleteBlock = (index: number) => {
  if (confirm('Biztosan törlöd ezt a blokkot?')) {
    const deletedBlock = blocks.value[index];
    blocks.value.splice(index, 1);
    if (selectedBlock.value?.id === deletedBlock?.id) {
      selectedBlock.value = null;
    }
    // Update order
    blocks.value.forEach((block, idx) => {
      block.order = idx;
    });
  }
};

// Helper functions
const getBlockTypesByCategory = (category: string) => {
  return blockTypes.value.filter((bt) => bt.category === category);
};

const getBlockTypeName = (type: string) => {
  return blockTypes.value.find((bt) => bt.type === type)?.name || type;
};

const getBlockTypeIcon = (type: string) => {
  return blockTypes.value.find((bt) => bt.type === type)?.icon || 'box';
};

const getDefaultSettings = (type: string): Record<string, unknown> => {
  const defaults: Record<string, Record<string, unknown>> = {
    'hero-search': { title: 'Találd meg álmaid otthonát', subtitle: '5000+ ingatlan' },
    'featured-properties': { count: 6, type: 'random' },
    'latest-blog': { count: 3 },
    'stats-counter': {
      stats: [
        { value: '5000+', label: 'Ingatlan', icon: 'building' },
        { value: '1200+', label: 'Eladott', icon: 'check-circle' },
      ],
    },
    'categories-grid': { categories: [] },
    'how-it-works': {
      steps: [
        { title: '1. Regisztráció', description: 'Hozd létre a fiókodat' },
        { title: '2. Hirdetés feladás', description: 'Add fel az ingatlanodat' },
        { title: '3. Értékesítés', description: 'Találd meg a vevőt' },
      ],
    },
    'cta-banner': {
      title: 'Add fel ingatlanodat ingyen!',
      buttonText: 'Hirdetés feladása',
      backgroundColor: '#3B82F6',
    },
    testimonials: { testimonials: [] },
    'location-highlights': { locations: [] },
    newsletter: { title: 'Iratkozz fel hírlevelünkre', subtitle: 'Értesülj elsőként az új ingatlanokról' },
    'trust-badges': {
      badges: [
        { title: 'Megbízható', icon: 'shield-check' },
        { title: 'Biztonságos', icon: 'lock' },
        { title: 'Gyors', icon: 'zap' },
      ],
    },
  };
  return defaults[type] || {};
};

const hasSettings = (type: string) => {
  const typesWithSettings = [
    'hero-search',
    'featured-properties',
    'latest-blog',
    'stats-counter',
    'categories-grid',
    'how-it-works',
    'cta-banner',
    'testimonials',
    'location-highlights',
    'newsletter',
    'trust-badges',
  ];
  return typesWithSettings.includes(type);
};

onMounted(() => {
  fetchConfig();
  fetchBlockTypes();
});
</script>
