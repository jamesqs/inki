<template>
  <div v-if="isOpen" class="relative">
    <div class="fixed inset-0 z-40" @click="close" />
    <div
      :class="['absolute bottom-10 z-50 rounded-xl border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800', positionStyles]"
    >
      <div class="flex divide-x divide-gray-200 dark:divide-gray-700 p-0">
        <button
          v-for="action in actions"
          :key="action.key"
          class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700"
          @click="handleAction(action)"
        >
          {{ action.label }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
interface ActionItem {
  key: string
  label: string
  icon: string
  color?: string
  handler?: (item: Record<string, unknown>) => void
}

interface Props {
  actions: ActionItem[]
  item: Record<string, unknown>
  position: {
    x: number
    y: number
  }
}

const props = defineProps<Props>()
const emit = defineEmits(['action', 'close'])

const isOpen = ref(false)
const positionStyles = computed(() => {
  return {
    left: '50%',
    transform: 'translateX(-50%)',
  }
})

function open() {
  isOpen.value = true
}

function close() {
  isOpen.value = false
  emit('close')
}

function handleAction(action: ActionItem) {
  if (action.handler) {
    action.handler(props.item)
  }
  emit('action', { action: action.key, item: props.item })
  close()
}

defineExpose({
  open,
  close,
})
</script>
