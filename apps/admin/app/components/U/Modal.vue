<template>
  <Teleport to="body">
    <Transition name="modal">
      <div
        v-if="modelValue"
        class="fixed inset-0 z-50 flex items-center justify-center"
        @click.self="handleBackdropClick"
      >
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-white/10 backdrop-blur-sm" :class="backdropClass"></div>

        <!-- Modal Container -->
        <div
          :class="modalClass"
          class="relative bg-white rounded-2xl shadow-xl max-h-[90vh] flex flex-col"
          role="dialog"
          aria-modal="true"
        >
          <!-- Header -->
          <div
            v-if="showHeader || $slots.header"
            class="flex items-center justify-between px-6 py-4 border-b border-gray-200"
          >
            <div class="flex-1">
              <slot name="header">
                <h2 v-if="title" class="text-xl font-semibold text-gray-900">{{ title }}</h2>
              </slot>
            </div>
            <button
              v-if="closable"
              class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
              aria-label="Close"
              @click="close"
            >
              <Icon name="i-lucide-x" class="w-5 h-5 text-gray-500" />
            </button>
          </div>

          <!-- Body -->
          <div class="flex-1 overflow-y-auto px-6 py-4" :class="bodyClass">
            <slot></slot>
          </div>

          <!-- Footer -->
          <div
            v-if="showFooter || $slots.footer"
            class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200"
            :class="footerClass"
          >
            <slot name="footer">
              <UButton v-if="showCancelButton" variant="outline" @click="handleCancel">
                {{ cancelText }}
              </UButton>
              <UButton v-if="showConfirmButton" variant="primary" :loading="loading" @click="handleConfirm">
                {{ confirmText }}
              </UButton>
            </slot>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
interface Props {
  modelValue?: boolean;
  title?: string;
  size?: 'sm' | 'md' | 'lg' | 'xl' | 'full';
  closable?: boolean;
  closeOnBackdrop?: boolean;
  showHeader?: boolean;
  showFooter?: boolean;
  showCancelButton?: boolean;
  showConfirmButton?: boolean;
  cancelText?: string;
  confirmText?: string;
  loading?: boolean;
  bodyClass?: string;
  footerClass?: string;
  backdropClass?: string;
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: false,
  title: undefined,
  size: 'md',
  closable: true,
  closeOnBackdrop: true,
  showHeader: true,
  showFooter: false,
  showCancelButton: false,
  showConfirmButton: false,
  cancelText: 'Cancel',
  confirmText: 'Confirm',
  loading: false,
  bodyClass: undefined,
  footerClass: undefined,
  backdropClass: undefined,
});

const emit = defineEmits<{
  'update:modelValue': [value: boolean];
  close: [];
  cancel: [];
  confirm: [];
}>();

const modalClass = computed(() => {
  const sizes = {
    sm: 'w-full max-w-md',
    md: 'w-full max-w-lg',
    lg: 'w-full max-w-2xl',
    xl: 'w-full max-w-4xl',
    full: 'w-full max-w-[95vw] h-[95vh]',
  };

  return sizes[props.size];
});

const close = () => {
  emit('update:modelValue', false);
  emit('close');
};

const handleBackdropClick = () => {
  if (props.closeOnBackdrop) {
    close();
  }
};

const handleCancel = () => {
  emit('cancel');
  close();
};

const handleConfirm = () => {
  emit('confirm');
};

// Handle ESC key to close modal
const handleKeydown = (e: KeyboardEvent) => {
  if (e.key === 'Escape' && props.closable && props.modelValue) {
    close();
  }
};

// Prevent body scroll when modal is open
watch(
  () => props.modelValue,
  (isOpen) => {
    if (isOpen) {
      document.body.style.overflow = 'hidden';
      document.addEventListener('keydown', handleKeydown);
    } else {
      document.body.style.overflow = '';
      document.removeEventListener('keydown', handleKeydown);
    }
  },
);

// Cleanup on unmount
onUnmounted(() => {
  document.body.style.overflow = '';
  document.removeEventListener('keydown', handleKeydown);
});
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.2s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .relative,
.modal-leave-active .relative {
  transition:
    transform 0.2s ease,
    opacity 0.2s ease;
}

.modal-enter-from .relative,
.modal-leave-to .relative {
  transform: scale(0.95);
  opacity: 0;
}
</style>
