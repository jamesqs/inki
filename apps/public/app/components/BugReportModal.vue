<template>
  <TransitionRoot :show="isOpen" as="template">
    <Dialog as="div" class="relative z-50" @close="closeModal">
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
              class="w-full max-w-lg transform overflow-hidden rounded-2xl bg-white p-6 shadow-xl transition-all border border-gray-200"
            >
              <!-- Success State -->
              <div v-if="submitted" class="text-center py-8">
                <div class="mx-auto w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mb-4">
                  <CheckCircleIcon class="w-10 h-10 text-green-600" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Köszönjük a visszajelzést!</h3>
                <p class="text-gray-600 mb-6">A hibajegy sikeresen létrejött. Hamarosan megvizsgáljuk a problémát.</p>
                <InkiButton variant="primary" @click="closeModal">Bezárás</InkiButton>
              </div>

              <!-- Form State -->
              <template v-else>
                <div class="flex items-center justify-between mb-6">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                      <BugAntIcon class="w-5 h-5 text-red-600" />
                    </div>
                    <h3 class="text-lg font-semibold">Hiba bejelentése</h3>
                  </div>
                  <button class="text-gray-400 hover:text-gray-500 -my-1" @click="closeModal">
                    <XMarkIcon class="h-6 w-6" />
                  </button>
                </div>

                <p class="text-gray-600 text-sm mb-6">
                  Segíts nekünk jobbá tenni az Inki-t! Írd le a hibát, amit tapasztaltál.
                </p>

                <form class="space-y-4" @submit.prevent="submitReport">
                  <InkiInput
                    v-model="form.title"
                    label="Hiba címe"
                    placeholder="Rövid összefoglaló a hibáról..."
                    :error="errors.title"
                    required
                  />

                  <InkiTextarea
                    v-model="form.description"
                    label="Részletes leírás"
                    placeholder="Írd le részletesen, hogy mi történt, mit csináltál amikor a hiba előjött..."
                    :rows="4"
                    :error="errors.description"
                    :show-char-count="true"
                    required
                  />

                  <InkiInput
                    v-model="form.email"
                    type="email"
                    label="Email cím (opcionális)"
                    placeholder="Ha szeretnél visszajelzést kapni..."
                    helper-text="Csak akkor kérjük, ha szeretnél értesítést kapni a hiba javításáról."
                  />

                  <!-- Error message -->
                  <div v-if="submitError" class="p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                    {{ submitError }}
                  </div>

                  <div class="flex justify-end gap-3 pt-4">
                    <InkiButton type="button" variant="ghost" @click="closeModal"> Mégse </InkiButton>
                    <InkiButton type="submit" variant="primary" :disabled="loading">
                      <svg
                        v-if="loading"
                        class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                      >
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path
                          class="opacity-75"
                          fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        />
                      </svg>
                      {{ loading ? 'Küldés...' : 'Hiba bejelentése' }}
                    </InkiButton>
                  </div>
                </form>
              </template>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { Dialog, DialogPanel, TransitionRoot, TransitionChild } from '@headlessui/vue'
import { XMarkIcon, CheckCircleIcon, BugAntIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['update:modelValue'])

const isOpen = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
})

const form = ref({
  title: '',
  description: '',
  email: '',
})

const errors = ref({
  title: '',
  description: '',
})

const loading = ref(false)
const submitted = ref(false)
const submitError = ref('')

const validateForm = () => {
  errors.value = { title: '', description: '' }
  let isValid = true

  if (!form.value.title.trim()) {
    errors.value.title = 'A cím megadása kötelező'
    isValid = false
  }

  if (!form.value.description.trim()) {
    errors.value.description = 'A leírás megadása kötelező'
    isValid = false
  } else if (form.value.description.trim().length < 10) {
    errors.value.description = 'A leírás túl rövid (min. 10 karakter)'
    isValid = false
  }

  return isValid
}

const submitReport = async () => {
  if (!validateForm()) return

  loading.value = true
  submitError.value = ''

  try {
    const response = await $fetch('/api/bug-report', {
      method: 'POST',
      body: {
        title: form.value.title,
        description: form.value.description,
        email: form.value.email || undefined,
        url: window.location.href,
        userAgent: navigator.userAgent,
      },
    })

    if (response.success) {
      submitted.value = true
    }
  } catch (error: unknown) {
    const fetchError = error as { data?: { message?: string } }
    submitError.value =
      fetchError.data?.message || 'Hiba történt a bejelentés küldése közben. Kérjük, próbáld újra később.'
  } finally {
    loading.value = false
  }
}

const closeModal = () => {
  isOpen.value = false
}

const resetForm = () => {
  form.value = { title: '', description: '', email: '' }
  errors.value = { title: '', description: '' }
  submitted.value = false
  submitError.value = ''
}

watch(isOpen, (newValue) => {
  if (newValue) {
    resetForm()
  }
})
</script>
