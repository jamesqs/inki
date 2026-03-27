<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader :title="$t('users.title')" :description="$t('users.description')">
      <template #actions>
        <UIButton variant="primary" @click="openInviteModal">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"
            />
          </svg>
          {{ $t('users.invite_user') }}
        </UIButton>
      </template>
    </UIPageHeader>

    <!-- Filters -->
    <UICard>
      <div class="p-4">
        <div class="flex gap-2 max-w-md">
          <UIInput
            v-model="searchTerm"
            :placeholder="$t('users.search_users')"
            class="flex-1"
            @keyup.enter="handleSearch"
          >
            <template #prefix>
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </template>
          </UIInput>
          <UIButton variant="outline" @click="handleSearch"> Keresés </UIButton>
        </div>
      </div>
    </UICard>

    <!-- Table -->
    <UICard>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-gray-200 dark:border-gray-700">
              <th
                v-for="column in tableColumns"
                :key="column.key"
                class="px-4 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white"
                :class="{ 'text-right': column.align === 'right' }"
              >
                <button
                  v-if="column.sortable"
                  class="flex items-center gap-1 hover:text-blue-600 dark:hover:text-blue-400"
                  @click="toggleSort(column.key)"
                >
                  {{ column.label }}
                  <svg
                    v-if="sortBy === column.key"
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      v-if="sortOrder === 'asc'"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M5 15l7-7 7 7"
                    />
                    <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <span v-else>{{ column.label }}</span>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="user in displayedUsers"
              :key="user.id"
              class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer transition-colors"
              @click="viewUser(user)"
            >
              <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ user.name }}</td>
              <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ user.email }}</td>
              <td class="px-4 py-3">
                <UIBadge :color="getRoleBadgeColor(user.role)">{{ user.role }}</UIBadge>
              </td>
              <td class="px-4 py-3">
                <div class="flex items-center space-x-2">
                  <div
                    class="w-2 h-2 rounded-full"
                    :class="user.email_verified_at ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600'"
                  ></div>
                  <span class="text-sm text-gray-600 dark:text-gray-300">
                    {{ user.email_verified_at ? $t('users.verified') : $t('users.unverified') }}
                  </span>
                </div>
              </td>
              <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                {{ formatDate(user.created_at) }}
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2 justify-end">
                  <UIButton size="sm" variant="outline" @click.stop="viewUser(user)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                      />
                    </svg>
                  </UIButton>
                  <UIButton size="sm" variant="danger" @click.stop="deleteUser(user.id)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      />
                    </svg>
                  </UIButton>
                </div>
              </td>
            </tr>
            <tr v-if="displayedUsers.length === 0">
              <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                {{ $t('users.no_users_found') }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="usersStore.hasPagination" class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $t('common.showing') }}
            {{ (usersStore.currentPage - 1) * (usersStore.pagination?.per_page || 15) + 1 }} -
            {{ Math.min(usersStore.currentPage * (usersStore.pagination?.per_page || 15), usersStore.totalItems) }}
            {{ $t('common.of') }} {{ usersStore.totalItems }}
          </p>
          <div class="flex gap-2">
            <UIButton
              size="sm"
              variant="outline"
              :disabled="usersStore.currentPage === 1"
              @click="handlePageChange(usersStore.currentPage - 1)"
            >
              {{ $t('common.previous') }}
            </UIButton>
            <UIButton
              size="sm"
              variant="outline"
              :disabled="usersStore.currentPage === usersStore.totalPages"
              @click="handlePageChange(usersStore.currentPage + 1)"
            >
              {{ $t('common.next') }}
            </UIButton>
          </div>
        </div>
      </div>
    </UICard>

    <!-- Invite User Modal -->
    <Modal-User-invite v-if="showInviteModal" @close="showInviteModal = false" @user-invited="onUserInvited" />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { format } from 'date-fns';
import type { User } from '~/composables/useUsers';

const { t } = useI18n();
const router = useRouter();
const usersStore = useUsersStore();

// State
const searchTerm = ref('');
const sortBy = ref('name');
const sortOrder = ref<'asc' | 'desc'>('asc');
const showInviteModal = ref(false);
const isLoading = ref(false);
const searchTimeout = ref<NodeJS.Timeout | null>(null);

// Debounced search
const handleSearch = () => {
  if (searchTimeout.value) {
    clearTimeout(searchTimeout.value);
  }
  searchTimeout.value = setTimeout(() => {
    usersStore.searchUsers(searchTerm.value);
  }, 300);
};

// Table configuration
const tableColumns = computed(() => [
  { key: 'name', label: t('users.name'), sortable: true },
  { key: 'email', label: t('users.email'), sortable: true },
  { key: 'role', label: t('users.role'), sortable: true },
  { key: 'email_verified_at', label: t('users.status'), sortable: false },
  { key: 'created_at', label: t('users.created'), sortable: true },
  { key: 'actions', label: '', align: 'right' as const },
]);

// Computed properties - users are now filtered server-side
const displayedUsers = computed(() => {
  return usersStore.users || [];
});

// Methods
const formatDate = (dateString?: string) => {
  if (!dateString) return '-';
  try {
    return format(new Date(dateString), 'MMM dd, yyyy');
  } catch {
    return '-';
  }
};

const toggleSort = (key: string) => {
  if (sortBy.value === key) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortBy.value = key;
    sortOrder.value = 'asc';
  }
};

const deleteUser = async (id: number) => {
  if (!confirm(t('users.confirm_delete'))) {
    return;
  }

  try {
    await usersStore.deleteUser(id);

    useToast().add({
      title: t('common.success'),
      description: t('users.user_deleted_successfully'),
      color: 'success',
    });
  } catch (err) {
    console.error('Error deleting user:', err);
    useToast().add({
      title: t('common.error'),
      description: err instanceof Error ? err.message : t('users.failed_to_delete_user'),
      color: 'error',
    });
  }
};

const viewUser = (user: User) => {
  router.push(`/users/${user.id}`);
};

const openInviteModal = () => {
  showInviteModal.value = true;
};

const onUserInvited = () => {
  showInviteModal.value = false;
  usersStore.fetchUsers(false, usersStore.currentPage); // Refresh current page
};

const handlePageChange = async (page: number) => {
  isLoading.value = true;
  await usersStore.goToPage(page);
  isLoading.value = false;
};

const getRoleBadgeColor = (role: string): 'primary' | 'success' | 'warning' | 'info' | 'light' => {
  const roleColors: Record<string, 'primary' | 'success' | 'warning' | 'info' | 'light'> = {
    admin: 'primary',
    user: 'info',
    moderator: 'success',
    'company-user': 'warning',
  };
  return roleColors[role?.toLowerCase()] || 'light';
};

// Initialize
onMounted(async () => {
  isLoading.value = true;
  await usersStore.fetchUsers(false);
  isLoading.value = false;
});

onBeforeUnmount(() => {
  if (searchTimeout.value) {
    clearTimeout(searchTimeout.value);
  }
});
</script>
