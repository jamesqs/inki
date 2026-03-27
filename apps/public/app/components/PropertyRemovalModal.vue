<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="isOpen"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4"
        @click.self="close"
      >
        <Transition
          enter-active-class="transition-all duration-300 ease-out"
          enter-from-class="opacity-0 scale-95"
          enter-to-class="opacity-100 scale-100"
          leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="opacity-100 scale-100"
          leave-to-class="opacity-0 scale-95"
        >
          <div
            v-if="isOpen"
            class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto"
            @click.stop
          >
            <!-- Header -->
            <div class="sticky top-0 bg-white border-b border-gray-200 px-8 py-6 rounded-t-3xl">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      />
                    </svg>
                  </div>
                  <div>
                    <h2 class="text-2xl font-bold text-gray-900">Hirdetés eltávolítása</h2>
                    <p class="text-sm text-gray-600">{{ propertyName }}</p>
                  </div>
                </div>
                <button class="text-gray-400 hover:text-gray-600 transition-colors p-2" @click="close">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Body -->
            <div class="px-8 py-6 space-y-6">
              <!-- Warning Message -->
              <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-4 flex items-start gap-3">
                <svg
                  class="w-6 h-6 text-yellow-600 flex-shrink-0 mt-0.5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                  />
                </svg>
                <div>
                  <p class="font-semibold text-yellow-900 mb-1">Fontos információ</p>
                  <p class="text-sm text-yellow-800">
                    Ez a művelet visszavonhatatlan. A hirdetés véglegesen el lesz távolítva az oldalról.
                  </p>
                </div>
              </div>

              <!-- Removal Reason -->
              <div>
                <label class="block text-sm font-semibold text-gray-900 mb-3">
                  Miért szeretné eltávolítani a hirdetést? <span class="text-red-500">*</span>
                </label>
                <div class="space-y-3">
                  <label
                    v-for="reason in removalReasons"
                    :key="reason.value"
                    class="flex items-start p-4 border-2 rounded-xl cursor-pointer transition-all"
                    :class="[
                      selectedReason === reason.value
                        ? 'border-primary bg-blue-50'
                        : 'border-gray-200 hover:border-gray-300 bg-white',
                    ]"
                  >
                    <input
                      v-model="selectedReason"
                      type="radio"
                      :value="reason.value"
                      class="mt-1 w-4 h-4 text-primary focus:ring-primary"
                    />
                    <div class="ml-3 flex-1">
                      <span class="block font-medium text-gray-900">{{ reason.label }}</span>
                      <span class="block text-sm text-gray-600 mt-1">{{ reason.description }}</span>
                    </div>
                  </label>
                </div>
              </div>

              <!-- Selling/Rental Price (shown when sold/rented) -->
              <Transition
                enter-active-class="transition-all duration-300 ease-out"
                enter-from-class="opacity-0 max-h-0"
                enter-to-class="opacity-100 max-h-96"
                leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="opacity-100 max-h-96"
                leave-to-class="opacity-0 max-h-0"
              >
                <div v-if="needsFinalPrice" class="overflow-hidden">
                  <div class="bg-green-50 border-2 border-green-200 rounded-xl p-6 space-y-4">
                    <div class="flex items-center gap-3 mb-4">
                      <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                          />
                        </svg>
                      </div>
                      <div>
                        <h3 class="font-bold text-green-900">Gratulálunk!</h3>
                        <p class="text-sm text-green-700">
                          Kérjük, adja meg a végleges {{ selectedReason === 'sold' ? 'eladási' : 'bérleti' }} árat.
                        </p>
                      </div>
                    </div>

                    <div>
                      <label class="block text-sm font-semibold text-gray-900 mb-2">
                        Végleges
                        {{ selectedReason === 'sold' ? 'eladási' : selectedReason === 'rented' ? 'bérleti' : '' }} ár
                        <span class="text-red-500">*</span>
                      </label>
                      <div class="relative">
                        <input
                          v-model="finalPrice"
                          type="number"
                          min="0"
                          step="1000"
                          :placeholder="getCurrencyPlaceholder()"
                          class="w-full px-4 py-3 pr-20 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-lg font-semibold"
                          :class="{ 'border-red-300': showErrors && !finalPrice }"
                        />
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">
                          {{ props.currency }}
                        </span>
                      </div>
                      <p v-if="formattedFinalPrice" class="text-sm text-gray-600 mt-2">
                        {{ formattedFinalPrice }}
                      </p>
                      <p v-if="showErrors && !finalPrice" class="text-sm text-red-600 mt-2">
                        Kérjük, adja meg a végleges árat.
                      </p>
                    </div>

                    <!-- Price Comparison (if original price exists) -->
                    <div v-if="originalPrice && finalPrice" class="pt-4 border-t border-green-300">
                      <div class="flex items-center justify-between text-sm">
                        <span class="text-green-800">Eredeti ár:</span>
                        <span class="font-semibold text-green-900">{{ formatPrice(originalPrice) }}</span>
                      </div>
                      <div class="flex items-center justify-between text-sm mt-2">
                        <span class="text-green-800">Végleges ár:</span>
                        <span class="font-semibold text-green-900">{{ formatPrice(finalPrice) }}</span>
                      </div>
                      <div class="flex items-center justify-between text-sm mt-2 pt-2 border-t border-green-300">
                        <span class="text-green-800 font-semibold">Különbség:</span>
                        <span
                          :class="[
                            'font-bold',
                            priceDifference > 0
                              ? 'text-green-700'
                              : priceDifference < 0
                                ? 'text-red-700'
                                : 'text-green-700',
                          ]"
                        >
                          {{ priceDifference > 0 ? '+' : '' }}{{ formatPrice(Math.abs(priceDifference)) }} ({{
                            priceChangePercentage
                          }}%)
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </Transition>

              <!-- Additional Notes (Optional) -->
              <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">
                  További megjegyzések (opcionális)
                </label>
                <textarea
                  v-model="additionalNotes"
                  rows="3"
                  placeholder="Pl. Megjegyzések az eladással/bérleti szerződéssel kapcsolatban..."
                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary resize-none"
                />
              </div>

              <!-- Error Message -->
              <div
                v-if="showErrors && !selectedReason"
                class="bg-red-50 border-2 border-red-200 rounded-xl p-4 flex items-center gap-3"
              >
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
                <p class="text-sm text-red-800 font-medium">Kérjük, válasszon okot a hirdetés eltávolításához.</p>
              </div>
            </div>

            <!-- Footer -->
            <div
              class="sticky bottom-0 bg-gray-50 border-t border-gray-200 px-8 py-6 rounded-b-3xl flex items-center justify-between gap-4"
            >
              <button
                class="px-6 py-3 border-2 border-gray-300 rounded-xl font-semibold text-gray-700 hover:bg-gray-100 transition-colors"
                @click="close"
              >
                Mégse
              </button>
              <button
                :disabled="isSubmitting"
                class="px-6 py-3 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                @click="handleRemove"
              >
                <svg
                  v-if="isSubmitting"
                  class="animate-spin h-5 w-5"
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
                <span>{{ isSubmitting ? 'Eltávolítás...' : 'Hirdetés eltávolítása' }}</span>
              </button>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'

const props = defineProps({
  isOpen: {
    type: Boolean,
    required: true,
  },
  propertyId: {
    type: Number,
    required: true,
  },
  propertyName: {
    type: String,
    required: true,
  },
  originalPrice: {
    type: Number,
    default: null,
  },
  listingType: {
    type: String,
    default: 'sale',
    validator: (value: string) => ['sale', 'rent'].includes(value),
  },
  currency: {
    type: String,
    default: 'Ft',
  },
})

const emit = defineEmits(['close', 'confirm'])

// State
const selectedReason = ref('')
const finalPrice = ref<number | null>(null)
const additionalNotes = ref('')
const isSubmitting = ref(false)
const showErrors = ref(false)

// Removal reasons - dynamically filtered based on listing type
const allRemovalReasons = [
  {
    value: 'sold',
    label: 'Sikeresen eladtam',
    description: 'Az ingatlan eladásra került',
    listingType: 'sale',
  },
  {
    value: 'rented',
    label: 'Sikeresen kiadtam',
    description: 'Az ingatlan bérbeadásra került',
    listingType: 'rent',
  },
  {
    value: 'no_longer_available',
    label: 'Már nem elérhető',
    description: 'Az ingatlan már nem áll rendelkezésre más okból',
    listingType: 'both',
  },
  {
    value: 'changed_mind',
    label: 'Meggondoltam magam',
    description:
      props.listingType === 'sale' ? 'Mégsem szeretném eladni az ingatlant' : 'Mégsem szeretném kiadni az ingatlant',
    listingType: 'both',
  },
  {
    value: 'other',
    label: 'Egyéb ok',
    description: 'Más okból szeretném eltávolítani',
    listingType: 'both',
  },
]

const removalReasons = computed(() => {
  return allRemovalReasons.filter((reason) => {
    if (reason.listingType === 'both') return true
    return reason.listingType === props.listingType
  })
})

// Computed
const needsFinalPrice = computed(() => {
  return selectedReason.value === 'sold' || selectedReason.value === 'rented'
})

const formattedFinalPrice = computed(() => {
  if (!finalPrice.value) return ''
  return formatPrice(finalPrice.value)
})

const priceDifference = computed(() => {
  if (!props.originalPrice || !finalPrice.value) return 0
  return finalPrice.value - props.originalPrice
})

const priceChangePercentage = computed(() => {
  if (!props.originalPrice || !finalPrice.value) return '0'
  const percentage = ((finalPrice.value - props.originalPrice) / props.originalPrice) * 100
  return percentage.toFixed(1)
})

// Methods
const formatPrice = (price: number) => {
  return new Intl.NumberFormat('hu-HU').format(price) + ' ' + props.currency
}

const getCurrencyPlaceholder = () => {
  const examplePrice = props.currency === 'EUR' ? '250000' : props.currency === 'USD' ? '300000' : '45000000'
  return `Pl. ${examplePrice}`
}

const close = () => {
  if (!isSubmitting.value) {
    emit('close')
    resetForm()
  }
}

const resetForm = () => {
  selectedReason.value = ''
  finalPrice.value = null
  additionalNotes.value = ''
  showErrors.value = false
}

const handleRemove = async () => {
  showErrors.value = true

  // Validation
  if (!selectedReason.value) {
    return
  }

  if (needsFinalPrice.value && !finalPrice.value) {
    return
  }

  isSubmitting.value = true

  try {
    // Emit the removal data
    emit('confirm', {
      propertyId: props.propertyId,
      reason: selectedReason.value,
      finalPrice: needsFinalPrice.value ? finalPrice.value : null,
      notes: additionalNotes.value || null,
    })
  } catch {
    // Error is handled by the parent component via the confirm event
  } finally {
    isSubmitting.value = false
  }
}

// Watch for modal close to reset form
watch(
  () => props.isOpen,
  (newVal) => {
    if (!newVal) {
      resetForm()
    }
  }
)
</script>

<style scoped>
/* Hide scrollbar for Chrome, Safari and Opera */
.overflow-y-auto::-webkit-scrollbar {
  width: 8px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #555;
}

/* Hide number input spinners */
input[type='number']::-webkit-inner-spin-button,
input[type='number']::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type='number'] {
  -moz-appearance: textfield;
}
</style>
