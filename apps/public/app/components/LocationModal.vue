<template>
  <TransitionRoot :show="isOpen" as="template">
    <Dialog as="div" class="relative z-50" @close="isOpen = false">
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
              class="w-full max-w-3xl transform overflow-hidden rounded-2xl bg-white p-6 shadow-2xl transition-all"
            >
              <!-- Header -->
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h3 class="text-xl font-bold text-gray-900">Helyszín kiválasztása</h3>
                  <p class="text-sm text-gray-500 mt-1">Keress rá a helyszínre vagy válassz a listából</p>
                </div>
                <button
                  class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-colors"
                  @click="isOpen = false"
                >
                  <XMarkIcon class="h-5 w-5" />
                </button>
              </div>

              <!-- Location Search -->
              <div class="mb-6">
                <Combobox v-model="selectedLocation">
                  <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                      <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" />
                    </div>
                    <ComboboxInput
                      :display-value="(location) => location?.label ?? ''"
                      placeholder="Keresés településre, kerületre vagy megyére..."
                      class="w-full rounded-xl bg-gray-100 py-3.5 pl-11 pr-4 border-0 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:bg-white transition-all placeholder:text-gray-400"
                      @change="handleSearchInput"
                    />
                    <transition
                      leave-active-class="transition duration-100 ease-in"
                      leave-from-class="opacity-100"
                      leave-to-class="opacity-0"
                    >
                      <ComboboxOptions
                        class="absolute mt-2 max-h-60 w-full overflow-auto rounded-xl bg-white py-2 shadow-lg ring-1 ring-gray-200 z-10 focus:outline-none"
                      >
                        <div
                          v-if="locationsLoading"
                          class="px-4 py-3 text-gray-500 flex items-center justify-center gap-2"
                        >
                          <svg
                            class="animate-spin h-4 w-4"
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
                          <span class="text-sm">Keresés...</span>
                        </div>
                        <div
                          v-else-if="locationOptions.length === 0 && searchQuery.length >= 2"
                          class="px-4 py-3 text-gray-500 text-sm text-center"
                        >
                          Nincs találat erre: "{{ searchQuery }}"
                        </div>
                        <ComboboxOption
                          v-for="option in locationOptions"
                          :key="option.id"
                          v-slot="{ active, selected }"
                          :value="option"
                        >
                          <li
                            :class="[
                              active ? 'bg-primary text-white' : 'text-gray-900',
                              'relative cursor-pointer select-none py-2.5 px-4 flex items-center gap-3',
                            ]"
                          >
                            <MapPinIcon
                              class="h-4 w-4 flex-shrink-0"
                              :class="active ? 'text-white' : 'text-gray-400'"
                            />
                            <span :class="[selected ? 'font-semibold' : '', 'block truncate']">{{ option.label }}</span>
                            <CheckIcon
                              v-if="selected"
                              class="absolute right-4 h-4 w-4"
                              :class="active ? 'text-white' : 'text-primary'"
                            />
                          </li>
                        </ComboboxOption>
                      </ComboboxOptions>
                    </transition>
                  </div>
                </Combobox>
              </div>

              <!-- Selected Locations as Badges -->
              <div v-if="selectedLocations.length > 0" class="mb-6">
                <div class="flex items-center gap-2 mb-3">
                  <span class="text-sm font-medium text-gray-700">Kiválasztva:</span>
                  <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full"
                    >{{ selectedLocations.length }} helyszín</span
                  >
                </div>
                <div class="flex flex-wrap gap-2">
                  <span
                    v-for="location in selectedLocations"
                    :key="location.value"
                    class="inline-flex items-center gap-2 bg-primary text-white rounded-full font-medium pl-3 pr-1 py-1 text-sm"
                  >
                    {{ location.label }}
                    <button
                      class="flex items-center justify-center w-5 h-5 bg-black rounded-full hover:bg-gray-800 transition-colors"
                      @click="removeLocation(location.value)"
                    >
                      <XMarkIcon class="h-3 w-3 text-white" />
                    </button>
                  </span>
                </div>
              </div>

              <!-- Popular Searches Tabs -->
              <div class="space-y-4">
                <h4 class="text-sm font-medium text-gray-700">Népszerű helyszínek:</h4>

                <TabGroup>
                  <TabList class="flex gap-1 p-1 bg-gray-100 rounded-xl">
                    <Tab v-for="tab in popularTabs" :key="tab.key" v-slot="{ selected }" class="flex-1">
                      <span
                        :class="[
                          selected
                            ? 'bg-white text-gray-900 shadow-sm'
                            : 'text-gray-600 hover:text-gray-900 hover:bg-white/50',
                          'block px-3 py-2 rounded-lg text-sm font-medium transition-all cursor-pointer',
                        ]"
                      >
                        {{ tab.label }}
                      </span>
                    </Tab>
                  </TabList>
                  <TabPanels class="mt-3">
                    <TabPanel v-for="tab in popularTabs" :key="tab.key">
                      <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-[240px] overflow-y-auto p-1">
                        <label
                          v-for="option in tab.options"
                          :key="option.value"
                          :class="[
                            isLocationSelected(option.value)
                              ? 'bg-primary/10 border-primary/30 text-primary'
                              : 'bg-white border-gray-200 text-gray-700 hover:border-gray-300 hover:bg-gray-50',
                            'flex items-center gap-2.5 px-3 py-2.5 rounded-xl border cursor-pointer transition-all',
                          ]"
                        >
                          <input
                            type="checkbox"
                            :value="option.value"
                            :checked="isLocationSelected(option.value)"
                            class="sr-only"
                            @change="toggleLocation(option)"
                          />
                          <div
                            :class="[
                              isLocationSelected(option.value)
                                ? 'bg-primary border-primary text-white'
                                : 'bg-white border-gray-300',
                              'w-4 h-4 rounded border flex items-center justify-center flex-shrink-0 transition-colors',
                            ]"
                          >
                            <CheckIcon v-if="isLocationSelected(option.value)" class="h-3 w-3" />
                          </div>
                          <span class="text-sm truncate">{{ option.label }}</span>
                        </label>
                      </div>
                    </TabPanel>
                  </TabPanels>
                </TabGroup>
              </div>

              <!-- Action Buttons -->
              <div class="flex items-center justify-between gap-3 mt-6 pt-4 border-t border-gray-100">
                <button
                  class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-colors"
                  :class="{ 'opacity-50 cursor-not-allowed': selectedLocations.length === 0 }"
                  :disabled="selectedLocations.length === 0"
                  @click="clearAll"
                >
                  Összes törlése
                </button>
                <div class="flex gap-2">
                  <button
                    class="px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-xl transition-colors"
                    @click="isOpen = false"
                  >
                    Mégse
                  </button>
                  <button
                    class="px-6 py-2.5 text-sm font-medium bg-primary text-white rounded-xl hover:bg-primary/90 transition-colors shadow-sm"
                    @click="applySelection"
                  >
                    Alkalmaz{{ selectedLocations.length > 0 ? ` (${selectedLocations.length})` : '' }}
                  </button>
                </div>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { useLocations } from '~/composables/useLocations'
import {
  Dialog,
  DialogPanel,
  TransitionRoot,
  TransitionChild,
  Combobox,
  ComboboxInput,
  ComboboxOptions,
  ComboboxOption,
  TabGroup,
  TabList,
  Tab,
  TabPanels,
  TabPanel,
} from '@headlessui/vue'
import { XMarkIcon, CheckIcon, MagnifyingGlassIcon, MapPinIcon } from '@heroicons/vue/20/solid'

interface LocationOption {
  id?: number
  label: string
  value: string
}

const props = defineProps<{
  modelValue: boolean
  initialSelection: LocationOption[]
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: boolean): void
  (e: 'apply', locations: LocationOption[]): void
}>()

// Modal state
const isOpen = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
})

// Location composable
const { locationOptions, loading: locationsLoading, searchLocationsDebounced } = useLocations()

// Selected locations state
const selectedLocations = ref<LocationOption[]>([...props.initialSelection])
const selectedLocation = ref<LocationOption | null>(null)
const searchQuery = ref('')

// Watch for initial selection changes
watch(
  () => props.initialSelection,
  (newSelection) => {
    selectedLocations.value = [...newSelection]
  },
  { deep: true }
)

// Popular search tabs data
const popularTabs = [
  {
    key: 'county-seats',
    label: 'Megyeszékhelyek',
    options: [
      { label: 'Budapest', value: 'budapest' },
      { label: 'Debrecen', value: 'debrecen' },
      { label: 'Szeged', value: 'szeged' },
      { label: 'Miskolc', value: 'miskolc' },
      { label: 'Pécs', value: 'pecs' },
      { label: 'Győr', value: 'gyor' },
      { label: 'Nyíregyháza', value: 'nyiregyhaza' },
      { label: 'Kecskemét', value: 'kecskemet' },
      { label: 'Székesfehérvár', value: 'szekesfehervar' },
      { label: 'Szombathely', value: 'szombathely' },
      { label: 'Szolnok', value: 'szolnok' },
      { label: 'Tatabánya', value: 'tatabanya' },
      { label: 'Kaposvár', value: 'kaposvar' },
      { label: 'Békéscsaba', value: 'bekescsaba' },
      { label: 'Zalaegerszeg', value: 'zalaegerszeg' },
      { label: 'Sopron', value: 'sopron' },
      { label: 'Eger', value: 'eger' },
      { label: 'Veszprém', value: 'veszprem' },
      { label: 'Salgótarján', value: 'salgotarjan' },
    ],
  },
  {
    key: 'budapest',
    label: 'Budapest',
    options: [
      { label: 'I. kerület', value: 'budapest_01_ker' },
      { label: 'II. kerület', value: 'budapest_02_ker' },
      { label: 'III. kerület', value: 'budapest_03_ker' },
      { label: 'IV. kerület', value: 'budapest_04_ker' },
      { label: 'V. kerület', value: 'budapest_05_ker' },
      { label: 'VI. kerület', value: 'budapest_06_ker' },
      { label: 'VII. kerület', value: 'budapest_07_ker' },
      { label: 'VIII. kerület', value: 'budapest_08_ker' },
      { label: 'IX. kerület', value: 'budapest_09_ker' },
      { label: 'X. kerület', value: 'budapest_10_ker' },
      { label: 'XI. kerület', value: 'budapest_11_ker' },
      { label: 'XII. kerület', value: 'budapest_12_ker' },
      { label: 'XIII. kerület', value: 'budapest_13_ker' },
      { label: 'XIV. kerület', value: 'budapest_14_ker' },
      { label: 'XV. kerület', value: 'budapest_15_ker' },
      { label: 'XVI. kerület', value: 'budapest_16_ker' },
      { label: 'XVII. kerület', value: 'budapest_17_ker' },
      { label: 'XVIII. kerület', value: 'budapest_18_ker' },
      { label: 'XIX. kerület', value: 'budapest_19_ker' },
      { label: 'XX. kerület', value: 'budapest_20_ker' },
      { label: 'XXI. kerület', value: 'budapest_21_ker' },
      { label: 'XXII. kerület', value: 'budapest_22_ker' },
      { label: 'XXIII. kerület', value: 'budapest_23_ker' },
    ],
  },
  {
    key: 'counties',
    label: 'Vármegyék',
    options: [
      { label: 'Pest', value: 'pest-megye' },
      { label: 'Bács-Kiskun', value: 'bacs-kiskun-megye' },
      { label: 'Baranya', value: 'baranya-megye' },
      { label: 'Békés', value: 'bekes-megye' },
      { label: 'Borsod-Abaúj-Zemplén', value: 'borsod-abauj-zemplen-megye' },
      { label: 'Csongrád-Csanád', value: 'csongrad-csanad-megye' },
      { label: 'Fejér', value: 'fejer-megye' },
      { label: 'Győr-Moson-Sopron', value: 'gyor-moson-sopron-megye' },
      { label: 'Hajdú-Bihar', value: 'hajdu-bihar-megye' },
      { label: 'Heves', value: 'heves-megye' },
      { label: 'Jász-Nagykun-Szolnok', value: 'jasz-nagykun-szolnok-megye' },
      { label: 'Komárom-Esztergom', value: 'komarom-esztergom-megye' },
      { label: 'Nógrád', value: 'nograd-megye' },
      { label: 'Somogy', value: 'somogy-megye' },
      { label: 'Szabolcs-Szatmár-Bereg', value: 'szabolcs-szatmar-bereg-megye' },
      { label: 'Tolna', value: 'tolna-megye' },
      { label: 'Vas', value: 'vas-megye' },
      { label: 'Veszprém', value: 'veszprem-megye' },
      { label: 'Zala', value: 'zala-megye' },
    ],
  },
  {
    key: 'popular',
    label: 'Népszerű',
    options: [
      { label: 'Balaton', value: 'balaton' },
      { label: 'Tisza-tó', value: 'tisza-to' },
      { label: 'Dunakanyar', value: 'dunakanyar' },
      { label: 'Mátra', value: 'matra' },
      { label: 'Bükk', value: 'bukk' },
      { label: 'Aggtelek', value: 'aggtelek' },
      { label: 'Hortobágy', value: 'hortobagy' },
      { label: 'Fertő-tó', value: 'ferto-to' },
      { label: 'Velencei-tó', value: 'velencei-to' },
      { label: 'Sopron környéke', value: 'sopron-kornyeke' },
      { label: 'Szentendre környéke', value: 'szentendre-kornyeke' },
      { label: 'Visegrád környéke', value: 'visegrad-kornyeke' },
    ],
  },
]

// Methods
const addLocation = (location: LocationOption) => {
  if (location && !isLocationSelected(location.value)) {
    selectedLocations.value.push({
      label: location.label,
      value: location.value,
    })
  }
}

const removeLocation = (value: string) => {
  const index = selectedLocations.value.findIndex((loc) => loc.value === value)
  if (index !== -1) {
    selectedLocations.value.splice(index, 1)
  }
}

const toggleLocation = (option: LocationOption) => {
  if (isLocationSelected(option.value)) {
    removeLocation(option.value)
  } else {
    selectedLocations.value.push(option)
  }
}

const isLocationSelected = (value: string): boolean => {
  return selectedLocations.value.some((loc) => loc.value === value)
}

const clearAll = () => {
  selectedLocations.value = []
}

const applySelection = () => {
  emit('apply', selectedLocations.value)
  isOpen.value = false
}

const handleSearchInput = (event: Event) => {
  const query = (event.target as HTMLInputElement).value
  searchQuery.value = query
  if (query.length >= 2) {
    searchLocationsDebounced(query)
  }
}

// Clear search when location is selected
watch(selectedLocation, (newLocation) => {
  if (newLocation) {
    addLocation(newLocation)
    selectedLocation.value = null
    searchQuery.value = ''
  }
})
</script>
