<template>
  <TransitionRoot :show="isOpen" as="template">
    <Dialog as="div" class="relative z-50" @close="close">
      <TransitionChild
        as="template"
        enter="ease-out duration-300"
        enter-from="opacity-0"
        enter-to="opacity-100"
        leave="ease-in duration-200"
        leave-from="opacity-100"
        leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" />
      </TransitionChild>

      <div class="fixed inset-0 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
          <TransitionChild
            as="template"
            enter="ease-out duration-300"
            enter-from="opacity-0 scale-95"
            enter-to="opacity-100 scale-100"
            leave="ease-in duration-200"
            leave-from="opacity-100 scale-100"
            leave-to="opacity-0 scale-95"
          >
            <DialogPanel
              class="w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-6 shadow-xl transition-all"
            >
              <div class="flex items-center justify-between mb-4">
                <DialogTitle class="text-lg font-semibold text-gray-900"> Válasszon települést </DialogTitle>
                <button class="text-gray-400 hover:text-gray-500 transition-colors" @click="close">
                  <XMarkIcon class="h-6 w-6" />
                </button>
              </div>

              <p class="text-sm text-gray-600 mb-4">
                A megadott irányítószámhoz ({{ zipCode }}) több település is tartozik. Kérjük, válassza ki a megfelelőt:
              </p>

              <div class="space-y-2 max-h-64 overflow-y-auto">
                <button
                  v-for="location in locations"
                  :key="location.id"
                  class="w-full text-left px-4 py-3 rounded-lg border border-gray-200 hover:border-blue-500 hover:bg-blue-50 transition-colors flex items-center justify-between group"
                  @click="selectLocation(location)"
                >
                  <span class="font-medium text-gray-900">{{ location.name }}</span>
                  <ChevronRightIcon class="h-5 w-5 text-gray-400 group-hover:text-blue-500 transition-colors" />
                </button>
              </div>

              <div class="mt-4 pt-4 border-t border-gray-100">
                <button
                  class="w-full px-4 py-2 text-gray-600 hover:text-gray-900 transition-colors text-sm"
                  @click="close"
                >
                  Mégse
                </button>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionRoot, TransitionChild } from '@headlessui/vue'
import { XMarkIcon, ChevronRightIcon } from '@heroicons/vue/20/solid'

interface Location {
  id: number
  name: string
  slug: string
}

const props = defineProps<{
  modelValue: boolean
  locations: Location[]
  zipCode: string
}>()

const emit = defineEmits<{
  'update:modelValue': [value: boolean]
  select: [location: Location]
}>()

const isOpen = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
})

const close = () => {
  isOpen.value = false
}

const selectLocation = (location: Location) => {
  emit('select', location)
  close()
}
</script>
