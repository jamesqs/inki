<script setup lang="ts">
defineOptions({ name: 'AttributeConditionalField' })

interface Attribute {
  id: number
  name: string
  slug: string
  type: string
  options: string[] | null
  unit: string | null
  is_required: boolean
  pivot?: { required: boolean; order: number; group: string }
  conditional_fields_true?: number[]
  conditional_fields_false?: number[]
  conditional_fields_map?: Record<string, number[]>
  is_conditional?: boolean
}

type AttributeValue = string | number | boolean | null

interface AttrFormCtx {
  attributes: Record<string, AttributeValue>
  handleFieldChange: (id: number, val: AttributeValue, update?: boolean) => void
  getConditionalFieldsFor: (parentId: number) => Attribute[]
  disabled?: Ref<boolean> | boolean
  inputClass: string
  selectClass: string
}

const props = defineProps<{
  attribute: Attribute
}>()

const ctx = inject<AttrFormCtx>('attrFormCtx')!

const isDisabled = computed(() => unref(ctx.disabled) ?? false)
const children = computed(() => ctx.getConditionalFieldsFor(props.attribute.id))
</script>

<template>
  <div class="w-full">
    <!-- Text/Number -->
    <div v-if="attribute.type === 'text' || attribute.type === 'number'">
      <label class="mb-1.5 block text-sm text-gray-700 dark:text-gray-300">
        {{ attribute.name }}
        <span v-if="attribute.unit" class="text-xs text-gray-400">({{ attribute.unit }})</span>
        <span v-if="attribute.pivot?.required || attribute.is_required" class="text-red-400">*</span>
      </label>
      <input
        :value="ctx.attributes[attribute.slug]"
        :type="attribute.type"
        :disabled="isDisabled"
        :class="ctx.inputClass"
        @input="ctx.handleFieldChange(attribute.id, ($event.target as HTMLInputElement).value)"
      >
    </div>

    <!-- Select -->
    <div v-else-if="attribute.type === 'select' && attribute.options">
      <label class="mb-1.5 block text-sm text-gray-700 dark:text-gray-300">
        {{ attribute.name }}
        <span v-if="attribute.pivot?.required || attribute.is_required" class="text-red-400">*</span>
      </label>
      <select
        :value="ctx.attributes[attribute.slug]"
        :disabled="isDisabled"
        :class="ctx.selectClass"
        @change="ctx.handleFieldChange(attribute.id, ($event.target as HTMLSelectElement).value)"
      >
        <option value="">Válassz...</option>
        <option v-for="opt in attribute.options" :key="opt" :value="opt">{{ opt }}</option>
      </select>
    </div>

    <!-- Boolean / Checkbox -->
    <div v-else-if="attribute.type === 'boolean' || attribute.type === 'checkbox'">
      <label class="mb-1.5 block text-sm text-gray-700 dark:text-gray-300">
        {{ attribute.name }}
        <span v-if="attribute.pivot?.required || attribute.is_required" class="text-red-400">*</span>
      </label>
      <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-gray-200 px-4 py-3 transition hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
        <input
          :checked="ctx.attributes[attribute.slug] as boolean"
          :disabled="isDisabled"
          type="checkbox"
          class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
          @change="ctx.handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
        >
        <span class="text-sm text-gray-700 dark:text-gray-300">Igen</span>
      </label>
    </div>

    <!-- Recursive children -->
    <div v-if="children.length > 0" class="mt-3 rounded-lg bg-white/60 p-3 dark:bg-gray-800/60">
      <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
        <AttributeConditionalField v-for="child in children" :key="child.id" :attribute="child" />
      </div>
    </div>
  </div>
</template>
