<template>
  <div class="space-y-6 min-w-0 overflow-hidden">
    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center p-12">
      <svg class="w-8 h-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
        ></path>
      </svg>
    </div>

    <!-- Error State -->
    <UICard v-else-if="error">
      <div class="flex items-center gap-3 p-6">
        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <div>
          <h3 class="text-lg font-semibold text-red-900 dark:text-red-300">Error loading user data</h3>
          <p class="text-red-700 dark:text-red-400 mt-1">{{ error }}</p>
        </div>
      </div>
    </UICard>

    <!-- User Content -->
    <div v-else-if="user" class="space-y-6">
      <!-- Page Header with Back Button -->
      <UIPageHeader
        title="User Details"
        description="View and manage user information"
        :breadcrumbs="[{ label: 'Users', to: '/users' }, { label: user.name }]"
      >
        <template #actions>
          <UIButton variant="primary" @click="editUser">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
              />
            </svg>
            Edit User
          </UIButton>
        </template>
      </UIPageHeader>

      <!-- User Header Card -->
      <UICard>
        <div class="p-6">
          <div class="flex items-center gap-4">
            <!-- Avatar -->
            <div
              class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold"
            >
              {{ getInitials(user.name) }}
            </div>

            <!-- User Info -->
            <div class="flex-1">
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ user.name }}</h2>
              <p class="text-gray-600 dark:text-gray-400 mt-1">{{ user.email }}</p>
              <div class="flex items-center gap-2 mt-3">
                <UIBadge :color="getRoleBadgeColor(user.role)">{{ user.role }}</UIBadge>
                <UIBadge v-if="user.email_verified_at" color="success" class="flex items-center gap-1">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                  </svg>
                  Verified
                </UIBadge>
                <UIBadge v-else color="warning" class="flex items-center gap-1">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                  </svg>
                  Unverified
                </UIBadge>
              </div>
            </div>
          </div>
        </div>
      </UICard>

      <!-- Details Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Personal Information -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-2 mb-6">
              <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-blue-600 dark:text-blue-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Personal Information</h3>
            </div>

            <div class="space-y-4">
              <div
                v-for="(field, key) in personalInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</div>
              </div>
            </div>
          </div>
        </UICard>

        <!-- Account Details -->
        <UICard>
          <div class="p-6">
            <div class="flex items-center gap-2 mb-6">
              <div class="w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-purple-600 dark:text-purple-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Account Details</h3>
            </div>

            <div class="space-y-4">
              <div
                v-for="(field, key) in accountInfo"
                :key="key"
                class="flex items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0"
              >
                <div class="w-1/3 text-sm font-medium text-gray-600 dark:text-gray-400">{{ field.label }}</div>
                <div class="w-2/3 text-sm text-gray-900 dark:text-white font-medium">{{ field.value }}</div>
              </div>
            </div>
          </div>
        </UICard>
      </div>

      <!-- Activity Timeline -->
      <UICard>
        <div class="p-6">
          <div class="flex items-center gap-2 mb-6">
            <div class="w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
              <svg
                class="w-5 h-5 text-green-600 dark:text-green-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Activity Timeline</h3>
          </div>

          <div class="space-y-6">
            <!-- Account Created -->
            <div class="flex gap-4">
              <div class="flex flex-col items-center">
                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-full flex items-center justify-center">
                  <svg
                    class="w-5 h-5 text-green-600 dark:text-green-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"
                    />
                  </svg>
                </div>
                <div
                  v-if="user.email_verified_at || user.updated_at !== user.created_at"
                  class="w-0.5 h-full bg-gray-200 dark:bg-gray-700 mt-2"
                ></div>
              </div>
              <div class="flex-1 pb-6">
                <h4 class="font-semibold text-gray-900 dark:text-white">Account Created</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">User account was created</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">{{ formatDate(user.created_at) }}</p>
              </div>
            </div>

            <!-- Email Verified -->
            <div v-if="user.email_verified_at" class="flex gap-4">
              <div class="flex flex-col items-center">
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/50 rounded-full flex items-center justify-center">
                  <svg
                    class="w-5 h-5 text-blue-600 dark:text-blue-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                  </svg>
                </div>
                <div
                  v-if="user.updated_at !== user.created_at"
                  class="w-0.5 h-full bg-gray-200 dark:bg-gray-700 mt-2"
                ></div>
              </div>
              <div class="flex-1 pb-6">
                <h4 class="font-semibold text-gray-900 dark:text-white">Email Verified</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">User email was verified</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">{{ formatDate(user.email_verified_at) }}</p>
              </div>
            </div>

            <!-- Account Updated -->
            <div v-if="user.updated_at !== user.created_at" class="flex gap-4">
              <div class="flex flex-col items-center">
                <div
                  class="w-10 h-10 bg-orange-100 dark:bg-orange-900/50 rounded-full flex items-center justify-center"
                >
                  <svg
                    class="w-5 h-5 text-orange-600 dark:text-orange-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                    />
                  </svg>
                </div>
              </div>
              <div class="flex-1">
                <h4 class="font-semibold text-gray-900 dark:text-white">Account Updated</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">User information was updated</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">{{ formatDate(user.updated_at) }}</p>
              </div>
            </div>
          </div>
        </div>
      </UICard>

      <!-- User's Properties -->
      <UICard>
        <div class="p-6">
          <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
              <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                <svg
                  class="w-5 h-5 text-blue-600 dark:text-blue-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                  />
                </svg>
              </div>
              <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Felhasználó ingatlanjai</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ estatesTotalCount }} ingatlan</p>
              </div>
            </div>
            <NuxtLink
              v-if="userEstates.length > 0"
              :to="`/ingatlan?user_id=${userId}`"
              class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-medium"
            >
              Összes megtekintése →
            </NuxtLink>
          </div>

          <!-- Loading state -->
          <div v-if="estatesLoading" class="flex justify-center py-8">
            <svg class="w-6 h-6 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
              ></path>
            </svg>
          </div>

          <!-- Empty state -->
          <div v-else-if="userEstates.length === 0" class="text-center py-8">
            <div
              class="w-16 h-16 mx-auto bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4"
            >
              <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                />
              </svg>
            </div>
            <p class="text-gray-500 dark:text-gray-400">A felhasználónak nincs még ingatlanja</p>
          </div>

          <!-- Estates list -->
          <div v-else class="space-y-3">
            <div
              v-for="estate in userEstates.slice(0, 5)"
              :key="estate.id"
              class="flex items-center gap-4 p-3 rounded-xl border border-gray-100 bg-gray-50/50 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800/50 dark:hover:bg-gray-700/50 cursor-pointer transition-colors"
              @click="viewEstate(estate)"
            >
              <!-- Estate image -->
              <div class="w-16 h-12 rounded-lg bg-gray-200 dark:bg-gray-700 overflow-hidden flex-shrink-0 relative">
                <img
                  v-if="estate.photos?.[0]?.url"
                  :src="estate.photos[0].url"
                  :alt="estate.name"
                  class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full flex items-center justify-center">
                  <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                    />
                  </svg>
                </div>
              </div>

              <!-- Estate info -->
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                  <p class="font-medium text-gray-900 dark:text-white truncate">{{ estate.name }}</p>
                  <span v-if="estate.status === 'archived'" class="text-xs text-red-600 dark:text-red-400 font-medium"
                    >(Archivált)</span
                  >
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                  {{ estate.location?.name || '-' }}
                  <span v-if="estate.category?.name"> · {{ estate.category.name }}</span>
                </p>
              </div>

              <!-- Price and status -->
              <div class="flex items-center gap-3 flex-shrink-0">
                <span class="text-sm font-semibold text-gray-900 dark:text-white hidden sm:block">
                  {{ formatPrice(estate.price) }}
                </span>
                <UIBadge :color="getStatusBadgeColor(estate.status)" size="sm">
                  {{ getStatusLabel(estate.status) }}
                </UIBadge>
              </div>
            </div>

            <!-- Show more link if there are more than 5 estates -->
            <div v-if="estatesTotalCount > 5" class="pt-3 text-center">
              <NuxtLink
                :to="`/ingatlan?user_id=${userId}`"
                class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-medium"
              >
                <span>+{{ estatesTotalCount - 5 }} további ingatlan megtekintése</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </NuxtLink>
            </div>
          </div>
        </div>
      </UICard>
    </div>
  </div>
</template>

<script setup lang="ts">
import { format, parseISO, isValid } from 'date-fns';
import { z } from 'zod';

// Define user schema using zod
const userResponseSchema = z.object({
  data: z.object({
    id: z.number(),
    first_name: z.string(),
    last_name: z.string(),
    name: z.string(),
    email: z.string().email(),
    role: z.string(),
    company_id: z.number().nullable(),
    email_verified_at: z.string().nullable(),
    created_by: z.number().nullable(),
    updated_by: z.number().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
    deleted_at: z.string().nullable(),
  }),
});

type UserResponse = z.infer<typeof userResponseSchema>;
type User = UserResponse['data'];

interface UserEstate {
  id: number;
  name: string;
  status: string;
  price: number | null;
  photos?: Array<{ url: string }>;
  location?: { name: string };
  category?: { name: string };
}

// Get user ID from route
const route = useRoute();
const router = useRouter();
const userId = computed(() => route.params.id as string);

// Import the auth store
const authStore = useAuthStore();

// API state
const user = ref<User | null>(null);
const isLoading = ref(true);
const error = ref<string | null>(null);

// User's estates
const userEstates = ref<UserEstate[]>([]);
const estatesTotalCount = ref(0);
const estatesLoading = ref(false);

// Navigate to edit page
const editUser = () => {
  router.push(`/users/${userId.value}/edit`);
};

// Get role badge color
const getRoleBadgeColor = (role: string): 'primary' | 'success' | 'warning' | 'info' | 'light' => {
  const roleColors: Record<string, 'primary' | 'success' | 'warning' | 'info' | 'light'> = {
    admin: 'primary',
    user: 'info',
    moderator: 'success',
    'company-user': 'warning',
  };
  return roleColors[role?.toLowerCase()] || 'light';
};

// Format date helper with better error handling
const formatDate = (dateString: string | null) => {
  if (!dateString) return 'Not available';

  try {
    // Parse the ISO string
    const date = parseISO(dateString);

    // Check if the date is valid
    if (!isValid(date)) {
      return 'Invalid date';
    }

    // Format the date
    return format(date, 'PPP');
  } catch (err) {
    console.error('Error formatting date:', dateString, err);
    return 'Invalid date format';
  }
};

// Get initials from name
const getInitials = (name: string) => {
  return name
    .split(' ')
    .map((part) => part.charAt(0))
    .join('')
    .toUpperCase();
};

// Computed properties for UI organization
const personalInfo = computed(() => {
  if (!user.value) return {};

  return {
    name: {
      label: 'Full Name',
      value: user.value.name,
    },
    firstName: {
      label: 'First Name',
      value: user.value.first_name,
    },
    lastName: {
      label: 'Last Name',
      value: user.value.last_name,
    },
    email: {
      label: 'Email',
      value: user.value.email,
    },
  };
});

const accountInfo = computed(() => {
  if (!user.value) return {};

  return {
    id: {
      label: 'User ID',
      value: user.value.id,
    },
    role: {
      label: 'Role',
      value: user.value.role.charAt(0).toUpperCase() + user.value.role.slice(1),
    },
    company: {
      label: 'Company ID',
      value: user.value.company_id ?? 'Not assigned',
    },
    emailVerified: {
      label: 'Email Verified',
      value: user.value.email_verified_at ? formatDate(user.value.email_verified_at) : 'Not verified',
    },
    created: {
      label: 'Created At',
      value: formatDate(user.value.created_at),
    },
    updated: {
      label: 'Last Updated',
      value: formatDate(user.value.updated_at),
    },
  };
});

// Fetch user data
const fetchUser = async () => {
  const token = authStore.token;
  if (!token) {
    error.value = 'Authentication token not found';
    isLoading.value = false;
    return;
  }

  isLoading.value = true;
  error.value = null;

  try {
    const apiUrl = `/api/users/${userId.value}`;

    const response = await fetch(apiUrl, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      error.value = `API request failed with status ${response.status}`;
      return;
    }

    const data = await response.json();

    // Validate data with zod
    const validatedResponse = userResponseSchema.parse(data);
    user.value = validatedResponse.data;
  } catch (err) {
    console.error('Error fetching user:', err);
    error.value = err instanceof Error ? err.message : 'Failed to load user data. Please try again.';
  } finally {
    isLoading.value = false;
  }
};

// Fetch user's estates
const fetchUserEstates = async () => {
  const currentUserId = userId.value;
  if (!currentUserId) return;

  const token = authStore.token;
  if (!token) return;

  estatesLoading.value = true;

  try {
    // Use dedicated server endpoint that filters by user_id
    const response = await $fetch<{ success: boolean; data: UserEstate[]; meta: { total: number } }>(
      `/api/users/${currentUserId}/estates`,
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      },
    );

    userEstates.value = response.data || [];
    estatesTotalCount.value = response.meta?.total || response.data?.length || 0;
  } catch (err) {
    console.error('Error fetching user estates:', err);
  } finally {
    estatesLoading.value = false;
  }
};

// Format price for display
const formatPrice = (price: number | null) => {
  if (!price) return '-';
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(price);
};

// Get status badge color
const getStatusBadgeColor = (status: string): 'success' | 'warning' | 'danger' | 'info' | 'light' => {
  const colors: Record<string, 'success' | 'warning' | 'danger' | 'info' | 'light'> = {
    approved: 'success',
    pending_admin_review: 'warning',
    returned_to_draft: 'danger',
    draft: 'light',
    archived: 'info',
  };
  return colors[status] || 'light';
};

// Get status label in Hungarian
const getStatusLabel = (status: string) => {
  const labels: Record<string, string> = {
    approved: 'Ellenőrzött',
    pending_admin_review: 'Ellenőrzésre vár',
    returned_to_draft: 'Visszaküldve',
    draft: 'Piszkozat',
    archived: 'Törölt',
  };
  return labels[status] || status;
};

// Navigate to estate detail
const viewEstate = (estate: UserEstate) => {
  router.push(`/ingatlan/${estate.id}`);
};

// Fetch data when component mounts
onMounted(() => {
  fetchUser();
  fetchUserEstates();
});

// Watch for route changes (when navigating between users)
watch(userId, (newId, oldId) => {
  if (newId !== oldId && newId) {
    // Reset state
    user.value = null;
    userEstates.value = [];
    estatesTotalCount.value = 0;
    // Fetch new data
    fetchUser();
    fetchUserEstates();
  }
});
</script>
