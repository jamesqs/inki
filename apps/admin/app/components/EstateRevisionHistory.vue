<template>
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center gap-2">
        <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
          <Icon name="i-lucide-history" class="w-5 h-5 text-purple-600" />
        </div>
        <h3 class="text-lg font-semibold text-gray-900">Módosítási előzmények</h3>
      </div>
      <UButton v-if="!showRevisions && !isLoading" variant="outline" size="sm" rounded="full" @click="loadRevisions">
        <Icon name="i-lucide-eye" class="w-4 h-4 mr-2" />
        Előzmények megtekintése
      </UButton>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-xl p-4">
      <div class="flex items-center gap-2">
        <Icon name="i-lucide-alert-circle" class="w-5 h-5 text-red-600" />
        <p class="text-sm text-red-700">{{ error }}</p>
      </div>
    </div>

    <!-- No Revisions -->
    <div v-else-if="showRevisions && revisions.length === 0" class="text-center py-12">
      <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
        <Icon name="i-lucide-inbox" class="w-8 h-8 text-gray-400" />
      </div>
      <p class="text-gray-600">Még nincsenek módosítási előzmények</p>
    </div>

    <!-- Revisions List -->
    <div v-else-if="showRevisions && revisions.length > 0" class="space-y-4">
      <div
        v-for="revision in revisions"
        :key="revision.id"
        class="border border-gray-200 rounded-xl p-4 hover:bg-gray-50 transition-colors"
      >
        <!-- Revision Header -->
        <div class="flex items-start justify-between mb-3">
          <div class="flex items-center gap-3">
            <div
              class="w-10 h-10 bg-gradient-to-br from-purple-500 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm"
            >
              {{ getInitials(revision.user?.name) }}
            </div>
            <div>
              <p class="font-semibold text-gray-900">
                {{ revision.user?.name || 'Ismeretlen felhasználó' }}
              </p>
              <div class="flex items-center gap-2 text-xs text-gray-500">
                <span>{{ revision.created_at_human }}</span>
                <span>•</span>
                <span>{{ formatDate(revision.created_at) }}</span>
              </div>
            </div>
          </div>
          <UBadge :variant="getRevisionTypeBadgeVariant(revision.revision_type)">
            {{ getRevisionTypeLabel(revision.revision_type) }}
          </UBadge>
        </div>

        <!-- Changes Summary -->
        <div v-if="revision.changes_summary && revision.changes_summary.length > 0" class="space-y-2">
          <p class="text-sm font-medium text-gray-700 mb-2">Módosított mezők:</p>
          <div class="space-y-2">
            <div v-for="(change, index) in revision.changes_summary" :key="index" class="bg-gray-50 rounded-lg p-3">
              <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                  <p class="text-xs font-semibold text-gray-600 mb-1">{{ change.label }}</p>
                  <div class="grid grid-cols-2 gap-2">
                    <!-- Old Value -->
                    <div class="bg-red-50 border border-red-200 rounded px-2 py-1">
                      <p class="text-xs text-red-600 font-medium mb-0.5">Régi érték:</p>
                      <p class="text-sm text-red-900 break-words">
                        {{ formatValue(change.old_value, change.field) }}
                      </p>
                    </div>
                    <!-- New Value -->
                    <div class="bg-green-50 border border-green-200 rounded px-2 py-1">
                      <p class="text-xs text-green-600 font-medium mb-0.5">Új érték:</p>
                      <p class="text-sm text-green-900 break-words">
                        {{ formatValue(change.new_value, change.field) }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Notes -->
        <div v-if="revision.notes" class="mt-3 pt-3 border-t border-gray-200">
          <p class="text-xs font-medium text-gray-600 mb-1">Megjegyzés:</p>
          <p class="text-sm text-gray-700">{{ revision.notes }}</p>
        </div>

        <!-- IP Address (for admin) -->
        <div v-if="revision.ip_address" class="mt-2 text-xs text-gray-400">IP: {{ revision.ip_address }}</div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
interface RevisionChange {
  field: string;
  label: string;
  old_value: unknown;
  new_value: unknown;
}

interface Revision {
  id: number;
  revision_type: string;
  user: {
    id: number;
    name: string;
    email: string;
  } | null;
  changes_summary: RevisionChange[];
  changes: Record<string, { old: unknown; new: unknown }>;
  notes: string | null;
  ip_address: string | null;
  created_at: string;
  created_at_human: string;
}

const props = defineProps<{
  estateId: number | string;
}>();

const authStore = useAuthStore();
const { $toast } = useNuxtApp();

const revisions = ref<Revision[]>([]);
const isLoading = ref(false);
const error = ref('');
const showRevisions = ref(false);

const loadRevisions = async () => {
  isLoading.value = true;
  error.value = '';
  showRevisions.value = true;

  try {
    const token = authStore.token;
    const response = await $fetch(`/api/estates/${props.estateId}/revisions`, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    });

    if (response.data) {
      revisions.value = response.data;
    } else if (response.revisions) {
      revisions.value = response.revisions;
    } else if (Array.isArray(response)) {
      revisions.value = response;
    }
  } catch (err) {
    console.error('Failed to load revision history:', err);
    error.value = 'Nem sikerült betölteni a módosítási előzményeket';
    $toast.error('Hiba', 'Nem sikerült betölteni a módosítási előzményeket');
  } finally {
    isLoading.value = false;
  }
};

const getInitials = (name: string | undefined) => {
  if (!name) return '?';
  return name
    .split(' ')
    .map((n) => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2);
};

const getRevisionTypeLabel = (type: string) => {
  const labels: Record<string, string> = {
    created: 'Létrehozva',
    updated: 'Módosítva',
    status_changed: 'Státusz változás',
    admin_action: 'Admin művelet',
  };
  return labels[type] || type;
};

const getRevisionTypeBadgeVariant = (type: string) => {
  const variants: Record<string, string> = {
    created: 'success',
    updated: 'info',
    status_changed: 'warning',
    admin_action: 'error',
  };
  return variants[type] || 'default';
};

const formatDate = (dateString: string) => {
  const date = new Date(dateString);
  return date.toLocaleString('hu-HU', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const formatValue = (value: unknown, field: string) => {
  if (value === null || value === undefined) {
    return 'Nincs megadva';
  }

  // Handle arrays (like photos)
  if (Array.isArray(value)) {
    if (field === 'photos') {
      return `${value.length} kép`;
    }
    return `${value.length} elem`;
  }

  // Handle objects
  if (typeof value === 'object') {
    if (field === 'address_data' || field === 'address') {
      return value.street || JSON.stringify(value, null, 2);
    }
    if (field === 'custom_attributes') {
      const count = Object.keys(value).length;
      return `${count} tulajdonság`;
    }
    return JSON.stringify(value, null, 2);
  }

  // Handle price
  if (field === 'price') {
    return new Intl.NumberFormat('hu-HU').format(value) + ' Ft';
  }

  // Handle boolean
  if (typeof value === 'boolean') {
    return value ? 'Igen' : 'Nem';
  }

  return String(value);
};
</script>
