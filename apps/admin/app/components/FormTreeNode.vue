<template>
  <div>
    <!-- Node card -->
    <div
      class="inline-flex items-center gap-2 rounded-lg border px-3 py-2 shadow-sm transition-all duration-150 select-none"
      :class="
        hasBranches
          ? 'cursor-pointer border-gray-300 bg-white hover:border-blue-400 hover:shadow-md dark:border-gray-600 dark:bg-gray-800 dark:hover:border-blue-500'
          : 'border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900/60'
      "
      @click="hasBranches && (isOpen = !isOpen)"
    >
      <!-- Chevron toggle -->
      <svg
        v-if="hasBranches"
        class="h-3.5 w-3.5 shrink-0 text-gray-400 transition-transform duration-200"
        :class="isOpen ? 'rotate-90' : ''"
        fill="currentColor"
        viewBox="0 0 20 20"
      >
        <path
          fill-rule="evenodd"
          d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
          clip-rule="evenodd"
        />
      </svg>
      <span v-else class="h-3.5 w-3.5 shrink-0" />

      <span class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ attribute.name }}</span>
      <span :class="typeBadgeClass">{{ typeLabel }}</span>

      <span v-if="hasBranches && !isOpen" class="ml-1 text-xs text-gray-400 dark:text-gray-500">
        ({{ branches.length }} ág)
      </span>
    </div>

    <!-- Branches with connector lines -->
    <div
      v-if="isOpen && hasBranches"
      class="relative ml-4 mt-1 space-y-3 border-l-2 border-gray-200 pb-2 pl-5 dark:border-gray-600"
    >
      <div v-for="branch in branches" :key="branch.condition" class="relative">
        <!-- Horizontal connector to condition -->
        <div class="absolute -left-5 top-3 h-px w-5 bg-gray-200 dark:bg-gray-600" />

        <!-- Condition pill -->
        <span
          :class="branch.pillClass"
          class="mb-2 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold"
        >
          {{ branch.label }}
        </span>

        <!-- Child nodes (recursive) -->
        <div class="space-y-2">
          <FormTreeNode
            v-for="child in branch.children"
            :key="child.id"
            :attribute="child"
            :all-attributes="allAttributes"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
defineOptions({ name: 'FormTreeNode' });

interface TreeAttribute {
  id: number;
  name: string;
  type: string;
  options?: string[];
  conditional_fields_true?: number[] | null;
  conditional_fields_false?: number[] | null;
  conditional_fields_map?: Record<string, number[]> | null;
}

const props = defineProps<{
  attribute: TreeAttribute;
  allAttributes: TreeAttribute[];
}>();

const isOpen = ref(false);

const resolveIds = (ids: number[] | null | undefined): TreeAttribute[] => {
  if (!ids?.length) return [];
  return ids
    .map((id) => props.allAttributes.find((a) => a.id === id))
    .filter((a): a is TreeAttribute => a !== undefined);
};

interface Branch {
  condition: string;
  label: string;
  pillClass: string;
  children: TreeAttribute[];
}

const branches = computed((): Branch[] => {
  const result: Branch[] = [];
  const attr = props.attribute;

  if (attr.type === 'boolean') {
    const trueKids = resolveIds(attr.conditional_fields_true);
    if (trueKids.length > 0)
      result.push({
        condition: 'true',
        label: 'Ha IGEN',
        pillClass: 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
        children: trueKids,
      });

    const falseKids = resolveIds(attr.conditional_fields_false);
    if (falseKids.length > 0)
      result.push({
        condition: 'false',
        label: 'Ha NEM',
        pillClass: 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
        children: falseKids,
      });
  } else if (attr.type === 'select' && attr.conditional_fields_map) {
    const map = attr.conditional_fields_map;
    (attr.options || []).forEach((option) => {
      const kids = resolveIds(map[option]);
      if (kids.length > 0)
        result.push({
          condition: option,
          label: `"${option}"`,
          pillClass: 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
          children: kids,
        });
    });
  }

  return result;
});

const hasBranches = computed(() => branches.value.length > 0);

const typeLabels: Record<string, string> = {
  string: 'Szöveg',
  number: 'Szám',
  boolean: 'Igen/Nem',
  select: 'Választó',
  multiple: 'Többválasztós',
  checkbox: 'Jelölőnégyzet',
  textarea: 'Szövegdoboz',
};

const typeColors: Record<string, string> = {
  string: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
  number: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
  boolean: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
  select: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
  multiple: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400',
  checkbox: 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400',
};

const typeLabel = computed(() => typeLabels[props.attribute.type] || props.attribute.type);
const typeBadgeClass = computed(
  () =>
    `inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ${typeColors[props.attribute.type] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'}`,
);
</script>
