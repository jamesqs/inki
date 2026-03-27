<template>
  <div class="w-full animate-fade-in">
    <!-- Text/Number Input -->
    <div v-if="attribute.type === 'text' || attribute.type === 'number'" class="w-full">
      <InkiInput
        :model-value="ctx.attributes[attribute.slug]"
        :type="attribute.type"
        :label="attribute.name"
        :placeholder="(attribute as any).placeholder || ''"
        :required="attribute.is_required || attribute.pivot?.required"
        @update:model-value="(val) => ctx.handleFieldChange(attribute.id, val)"
      >
        <template v-if="attribute.unit" #suffix>
          <span class="text-sm text-gray-500 select-none">{{ attribute.unit }}</span>
        </template>
      </InkiInput>
    </div>

    <!-- Select Input -->
    <div v-else-if="attribute.type === 'select'" class="w-full">
      <InkiSelect
        :model-value="ctx.attributes[attribute.slug]"
        :label="attribute.name"
        :options="ctx.getAttributeOptions(attribute)"
        :required="attribute.is_required || attribute.pivot?.required"
        placeholder="Válassz..."
        @update:model-value="(val) => ctx.handleFieldChange(attribute.id, val)"
      />
    </div>

    <!-- Boolean -->
    <div v-else-if="attribute.type === 'boolean'" class="w-full">
      <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ attribute.name }}
        <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
      </label>
      <label
        class="flex items-center p-4 border-2 border-gray-200 rounded-2xl cursor-pointer hover:bg-gray-50 transition-colors"
      >
        <input
          :checked="ctx.attributes[attribute.slug] as boolean"
          type="checkbox"
          class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          @change="ctx.handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
        />
        <span class="ml-3 text-sm text-gray-700">Igen</span>
      </label>
    </div>

    <!-- Checkbox -->
    <div v-else-if="attribute.type === 'checkbox'" class="w-full">
      <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ attribute.name }}
        <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
      </label>
      <label
        class="flex items-center p-4 border-2 border-gray-200 rounded-2xl cursor-pointer hover:bg-gray-50 transition-colors"
      >
        <input
          :checked="ctx.attributes[attribute.slug] as boolean"
          type="checkbox"
          class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          @change="ctx.handleFieldChange(attribute.id, ($event.target as HTMLInputElement).checked)"
        />
        <span class="ml-3 text-sm text-gray-700">Igen</span>
      </label>
    </div>

    <!-- Multiple Select -->
    <div v-else-if="attribute.type === 'multiple'" class="w-full">
      <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ attribute.name }}
        <span v-if="attribute.is_required || attribute.pivot?.required" class="text-red-500">*</span>
      </label>
      <div class="space-y-2">
        <label
          v-for="option in attribute.options"
          :key="option"
          class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
        >
          <input
            type="checkbox"
            :value="option"
            :checked="
              Array.isArray(ctx.attributes[attribute.slug]) &&
              (ctx.attributes[attribute.slug] as string[]).includes(option)
            "
            class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            @change="ctx.handleMultipleChange(attribute, option, ($event.target as HTMLInputElement).checked)"
          />
          <span class="ml-3 text-sm text-gray-700">{{ option }}</span>
        </label>
      </div>
    </div>

    <!-- Textarea -->
    <div v-else-if="attribute.type === 'textarea'" class="w-full">
      <InkiTextarea
        :model-value="ctx.attributes[attribute.slug] as string"
        :label="attribute.name"
        :placeholder="(attribute as any).placeholder || ''"
        :required="attribute.is_required || attribute.pivot?.required"
        :rows="4"
        @update:model-value="(val) => ctx.handleFieldChange(attribute.id, val)"
      />
    </div>

    <!-- Recursive children -->
    <div v-if="children.length > 0" class="mt-4 space-y-4 ml-4 pl-4 border-l-2 border-gray-100">
      <AttributeConditionalField v-for="child in children" :key="child.id" :attribute="child" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, inject } from 'vue'
import type { Attribute } from '~/types'

defineOptions({ name: 'AttributeConditionalField' })

const props = defineProps<{
  attribute: Attribute
}>()

type AttributeValue = string | number | boolean | string[] | null

interface AttrFormCtx {
  attributes: Record<string, AttributeValue>
  handleFieldChange: (id: number, val: AttributeValue, update?: boolean) => void
  handleMultipleChange: (attr: Attribute, option: string, checked: boolean) => void
  getConditionalFieldsFor: (parentId: number) => Attribute[]
  getAttributeOptions: (attr: Attribute) => { label: string; value: string }[]
}

const ctx = inject<AttrFormCtx>('attrFormCtx')!

const children = computed(() => ctx.getConditionalFieldsFor(props.attribute.id))
</script>
