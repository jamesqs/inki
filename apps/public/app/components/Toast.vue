<template>
  <div class="fixed bottom-4 right-4 z-50 flex flex-col-reverse gap-3 max-w-md pointer-events-none">
    <TransitionGroup
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="transform translate-x-full opacity-0"
      enter-to-class="transform translate-x-0 opacity-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="transform translate-x-0 opacity-100"
      leave-to-class="transform translate-x-full opacity-0"
    >
      <div v-for="toast in toasts" :key="toast.id" class="pointer-events-auto">
        <div
          :class="['rounded-2xl shadow-2xl border-2 p-4 backdrop-blur-sm', getToastClasses(toast.type)]"
          role="alert"
        >
          <div class="flex items-start gap-3">
            <!-- Icon -->
            <div class="flex-shrink-0">
              <div :class="['w-10 h-10 rounded-xl flex items-center justify-center', getIconBgClasses(toast.type)]">
                <component :is="getIcon(toast.type)" class="w-6 h-6 text-white" />
              </div>
            </div>

            <!-- Content -->
            <div class="flex-1 pt-0.5">
              <h4 :class="['font-bold text-sm mb-1', getTitleClasses(toast.type)]">
                {{ toast.title }}
              </h4>
              <p v-if="toast.message" :class="['text-sm', getMessageClasses(toast.type)]">
                {{ toast.message }}
              </p>
            </div>

            <!-- Close Button -->
            <button
              :class="['flex-shrink-0 rounded-lg p-1.5 transition-colors', getCloseButtonClasses(toast.type)]"
              @click="removeToast(toast.id)"
            >
              <XMarkIcon class="w-5 h-5" />
            </button>
          </div>

          <!-- Progress Bar -->
          <div v-if="toast.duration && toast.duration > 0" class="mt-3 h-1 rounded-full overflow-hidden bg-white/20">
            <div
              :class="['h-full transition-all ease-linear', getProgressBarClasses(toast.type)]"
              :style="{
                width: '100%',
                animation: `shrink ${toast.duration}ms linear`,
              }"
            />
          </div>
        </div>
      </div>
    </TransitionGroup>
  </div>
</template>

<script setup lang="ts">
import {
  CheckCircleIcon,
  XCircleIcon,
  ExclamationTriangleIcon,
  InformationCircleIcon,
  XMarkIcon,
} from '@heroicons/vue/24/solid'
import type { ToastType } from '~/composables/useToast'

const { toasts, removeToast } = useToast()

const getIcon = (type: ToastType) => {
  switch (type) {
    case 'success':
      return CheckCircleIcon
    case 'error':
      return XCircleIcon
    case 'warning':
      return ExclamationTriangleIcon
    case 'info':
      return InformationCircleIcon
    default:
      return InformationCircleIcon
  }
}

const getToastClasses = (type: ToastType) => {
  switch (type) {
    case 'success':
      return 'bg-green-50 border-green-200'
    case 'error':
      return 'bg-red-50 border-red-200'
    case 'warning':
      return 'bg-amber-50 border-amber-200'
    case 'info':
      return 'bg-blue-50 border-blue-200'
    default:
      return 'bg-gray-50 border-gray-200'
  }
}

const getIconBgClasses = (type: ToastType) => {
  switch (type) {
    case 'success':
      return 'bg-gradient-to-br from-green-500 to-emerald-600'
    case 'error':
      return 'bg-gradient-to-br from-red-500 to-rose-600'
    case 'warning':
      return 'bg-gradient-to-br from-amber-500 to-orange-600'
    case 'info':
      return 'bg-gradient-to-br from-blue-500 to-indigo-600'
    default:
      return 'bg-gradient-to-br from-gray-500 to-gray-600'
  }
}

const getTitleClasses = (type: ToastType) => {
  switch (type) {
    case 'success':
      return 'text-green-900'
    case 'error':
      return 'text-red-900'
    case 'warning':
      return 'text-amber-900'
    case 'info':
      return 'text-blue-900'
    default:
      return 'text-gray-900'
  }
}

const getMessageClasses = (type: ToastType) => {
  switch (type) {
    case 'success':
      return 'text-green-700'
    case 'error':
      return 'text-red-700'
    case 'warning':
      return 'text-amber-700'
    case 'info':
      return 'text-blue-700'
    default:
      return 'text-gray-700'
  }
}

const getCloseButtonClasses = (type: ToastType) => {
  switch (type) {
    case 'success':
      return 'text-green-600 hover:bg-green-100'
    case 'error':
      return 'text-red-600 hover:bg-red-100'
    case 'warning':
      return 'text-amber-600 hover:bg-amber-100'
    case 'info':
      return 'text-blue-600 hover:bg-blue-100'
    default:
      return 'text-gray-600 hover:bg-gray-100'
  }
}

const getProgressBarClasses = (type: ToastType) => {
  switch (type) {
    case 'success':
      return 'bg-green-500'
    case 'error':
      return 'bg-red-500'
    case 'warning':
      return 'bg-amber-500'
    case 'info':
      return 'bg-blue-500'
    default:
      return 'bg-gray-500'
  }
}
</script>

<style scoped>
@keyframes shrink {
  from {
    width: 100%;
  }
  to {
    width: 0%;
  }
}
</style>
