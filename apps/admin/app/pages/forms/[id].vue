<template>
  <div class="flex flex-col space-y-4">
    <div class="flex">
      <Heading>{{ moduleName }}</Heading>

      <UIButton variant="outline" @click="openCreateModal">Create</UIButton>

      <UIModal v-model="isCreateModalOpen" title="Create New Form">
        <form class="space-y-4" @submit.prevent="submitForm">
          <UIInput v-model="formState.dateFrom" label="Start Date" type="date" placeholder="Select start date" />

          <UIInput
            v-model="formState.dateTo"
            label="End Date"
            type="date"
            placeholder="Select end date"
            :disabled="!formState.dateFrom"
          />

          <div class="flex justify-end pt-4">
            <UIButton type="submit" :loading="isSubmitting">Create</UIButton>
          </div>
        </form>
      </UIModal>
    </div>

    <!-- Filter section -->
    <div class="mb-4 rounded-lg bg-gray-50 p-4 dark:bg-gray-800">
      <div class="flex flex-wrap gap-4">
        <UIInput v-model="filters.search" placeholder="Search..." class="w-full sm:w-64" />

        <UISelect
          v-model="filters.status"
          :options="statusOptions"
          placeholder="Status"
          class="w-full sm:w-48"
        />

        <div class="ml-auto flex gap-2">
          <UIButton variant="outline" @click="resetFilters">Reset</UIButton>
          <UIButton @click="applyFilters">Apply</UIButton>
        </div>
      </div>
    </div>
  </div>

  <div class="w-full">
    <UIDataTable :columns="tableColumns" :data="filteredData" @select="handleRowClick" />
  </div>

  <div v-if="formData" class="mt-4 flex items-center justify-between">
    <div class="text-sm text-gray-600">
      Showing {{ formData.from }} to {{ formData.to }} of {{ formData.total }} results
    </div>
  </div>

  <div
    v-if="isDrawerOpen"
    class="fixed bottom-10 left-1/2 z-50 flex -translate-x-1/2 gap-3 rounded-md p-4 shadow-lg dark:bg-slate-800"
  >
    <UIButton>details</UIButton>
    <UIButton>details</UIButton>
    <UIButton>details</UIButton>
    <UIButton>details</UIButton>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

const tableColumns = [
  { key: 'form_id', label: 'Form ID' },
  { key: 'created_at', label: 'Created At' },
  { key: 'user.name', label: 'Created By' },
  { key: 'status', label: 'Status' },
  { key: 'dateFrom', label: 'Start Date' },
  { key: 'dateTo', label: 'End Date' },
  { key: 'location.location_name', label: 'Location' },
]

const route = useRoute()
const router = useRouter()

const formId = computed(() => route.params.id)
const currentPage = ref(Number(route.query.page) || 1)

function navigateToPage(page: number) {
  currentPage.value = page

  router.push({
    query: {
      ...route.query,
      page: page.toString(),
    },
  })

  refreshNuxtData()
}

const isDrawerOpen = ref(false)
const selectedRow = ref(null)

function handleRowClick(row: Record<string, unknown>) {
  selectedRow.value = row
  isDrawerOpen.value = true
}

const filters = ref({
  search: '',
  status: null as string | null,
  dateRange: null as string[] | null,
})

const statusOptions = [
  { label: 'All', value: '' },
  { label: 'Pending', value: 'pending' },
  { label: 'Completed', value: 'completed' },
  { label: 'Rejected', value: 'rejected' },
]

function resetFilters() {
  filters.value = {
    search: '',
    status: null,
    dateRange: null,
  }
}

async function applyFilters() {
  currentPage.value = 1

  await router.push({
    query: {
      ...route.query,
      page: '1',
      search: filters.value.search || undefined,
      status: filters.value.status || undefined,
    },
  })

  await refreshNuxtData()
}

const filteredData = computed(() => {
  return formData.value?.data || []
})

const {
  data: formData,
  pending: _pending,
  error: _error,
} = await useFetch(`/api/forms`, {
  query: {
    id: formId.value,
    page: currentPage.value,
    search: route.query.search,
    status: route.query.status,
    startDate: route.query.startDate,
    endDate: route.query.endDate,
  },
  headers: {
    Authorization: `Bearer ${localStorage.getItem('token')}`,
  },
})

const isCreateModalOpen = ref(false)
const isSubmitting = ref(false)

const formState = reactive({
  dateFrom: '',
  dateTo: '',
})

const validateForm = () => {
  if (!formState.dateFrom) return false
  if (formState.dateTo && formState.dateTo <= formState.dateFrom) return false
  return true
}

const openCreateModal = () => {
  formState.dateFrom = ''
  formState.dateTo = ''
  isCreateModalOpen.value = true
}

const authStore = useAuthStore()

const submitForm = async () => {
  if (!validateForm()) return

  isSubmitting.value = true

  try {
    const requestData = {
      data: {
        module_id: formId.value,
        form: {
          dateFrom: formState.dateFrom,
          dateTo: formState.dateTo || null,
          location_id: authStore.user.data.location_id,
        },
      },
    }

    const response = await fetch(`/api/forms`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
      body: JSON.stringify(requestData),
    })

    if (!response.ok) {
      console.error('Failed to create form:', response.status)
      return
    }

    isCreateModalOpen.value = false
  } catch (error) {
    console.error('Error creating form:', error)
  } finally {
    isSubmitting.value = false
  }
}

const moduleName = computed(() => {
  if (formData.value?.data?.length > 0 && formData.value.data[0]?.module?.moduleName) {
    return formData.value.data[0].module.moduleName
  }
  return ''
})
</script>
