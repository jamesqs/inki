<template>
  <div
    class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden transition-all duration-200 hover:shadow-lg dark:hover:shadow-gray-900/50 cursor-pointer flex flex-col h-full"
    @click="$emit('view-details', estate)"
  >
    <!-- Property Image -->
    <div class="relative">
      <img :src="imageUrl" :alt="estate.name" class="w-full h-48 object-cover" />

      <!-- Status Badge -->
      <div class="absolute top-3 right-3 flex gap-2 flex-wrap max-w-[200px] justify-end">
        <UIBadge :color="statusVariant">
          {{ statusLabel }}
        </UIBadge>
        <UIBadge v-if="estate.is_featured" color="warning" class="flex items-center gap-1">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
            />
          </svg>
          Kiemelt
        </UIBadge>
        <!-- Highlight Type Badges -->
        <template v-for="highlight in estateHighlights" :key="highlight.id">
          <!-- Prominent Fooldali badge -->
          <span
            v-if="highlight.slug === 'homepage'"
            class="inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-blue-600 to-indigo-600 px-2.5 py-1 text-xs font-bold text-white shadow-sm"
          >
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
              />
            </svg>
            Főoldali
          </span>
          <!-- Regular highlight badges -->
          <UIBadge v-else :color="getHighlightBadgeVariant(highlight.slug)" class="flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
              />
            </svg>
            {{ getHighlightBadgeLabel(highlight.slug) }}
          </UIBadge>
        </template>
      </div>
    </div>

    <div class="p-5 space-y-4 flex-1 flex flex-col">
      <!-- Property Info -->
      <div>
        <h2 class="font-semibold text-lg mb-2 text-gray-900 dark:text-white">
          {{ estate.name }}
        </h2>

        <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400 mb-2">
          <div class="flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
              />
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
              />
            </svg>
            <span>{{ estate.location?.name || `Helyszín #${estate.location_id}` }}</span>
          </div>
          <div class="flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
              />
            </svg>
            <span>{{ estate.category?.name || `Kategória #${estate.category_id}` }}</span>
          </div>
        </div>

        <div class="text-2xl font-bold text-gray-900 dark:text-white mb-3 text-center">
          {{ formatPrice(estate.price) }}
        </div>
      </div>

      <!-- Submitted By (if available) -->
      <div
        v-if="estate.user"
        class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 pb-3 border-b border-gray-100 dark:border-gray-700"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
          />
        </svg>
        <span>{{ estate.user.name }}</span>
        <span class="text-gray-400 dark:text-gray-500">•</span>
        <span class="text-gray-500 dark:text-gray-400">{{ estate.user.email }}</span>
      </div>

      <!-- Submission Date -->
      <div v-if="estate.submitted_at" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <span>Beküldve: {{ formatDate(estate.submitted_at) }}</span>
      </div>

      <!-- Rejection Reason (if rejected) -->
      <div
        v-if="estate.status === 'rejected' && estate.rejection_reason"
        class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3"
      >
        <div class="flex items-start gap-2">
          <svg
            class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          <div class="flex-1">
            <p class="text-sm font-medium text-red-900 dark:text-red-300 mb-1">Elutasítás oka:</p>
            <p class="text-sm text-red-700 dark:text-red-400">{{ estate.rejection_reason }}</p>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-100 dark:border-gray-700 mt-auto" @click.stop>
        <!-- Primary Actions Row -->
        <div class="flex gap-2 w-full">
          <UIButton variant="outline" size="sm" class="flex-1" @click="$emit('view-details', estate)">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            Részletek
          </UIButton>

          <UIButton variant="outline" size="sm" title="Szerkesztés" @click="$emit('edit', estate)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
              />
            </svg>
          </UIButton>

          <!-- Approved - Already Reviewed - Show Highlights Button -->
          <UIButton
            v-if="estate.status === 'approved' && estate.admin_review_status !== 'pending'"
            :variant="hasAnyHighlight ? 'primary' : 'outline'"
            size="sm"
            :class="hasAnyHighlight ? 'bg-amber-500 hover:bg-amber-600 text-white border-amber-500' : ''"
            title="Kiemelések kezelése"
            @click="$emit('manage-highlights', estate)"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
              />
            </svg>
          </UIButton>
        </div>

        <!-- Pending Review Actions -->
        <div v-if="estate.status === 'pending_review'" class="flex gap-2 w-full">
          <UIButton variant="success" size="sm" class="flex-1" @click="$emit('approve', estate)">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Ellenőrzés
          </UIButton>

          <UIButton variant="danger" size="sm" title="Elutasítás" @click="$emit('reject', estate)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </UIButton>
        </div>

        <!-- Approved - Pending Admin Review Actions -->
        <div v-if="estate.status === 'approved' && estate.admin_review_status === 'pending'" class="flex gap-2 w-full">
          <UIButton variant="success" size="sm" class="flex-1" @click="$emit('admin-approve', estate)">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Ellenőrizve
          </UIButton>

          <UIButton variant="primary" size="sm" title="Javaslatok" @click="$emit('admin-suggestions', estate)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
              />
            </svg>
          </UIButton>

          <UIButton variant="danger" size="sm" title="Visszavonás" @click="$emit('admin-return', estate)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </UIButton>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Estate } from '~/types/estate';
import type { EstateWithHighlights } from '~/composables/useHighlightTypes';
import { getStatusLabel, getStatusVariant } from '~/utils/propertyStatus';
import { useHighlightTypes } from '~/composables/useHighlightTypes';

interface Props {
  estate: Estate | EstateWithHighlights;
}

const props = defineProps<Props>();

defineEmits<{
  'view-details': [estate: Estate];
  edit: [estate: Estate];
  approve: [estate: Estate];
  reject: [estate: Estate];
  'manage-highlights': [estate: Estate];
  'admin-approve': [estate: Estate];
  'admin-suggestions': [estate: Estate];
  'admin-return': [estate: Estate];
}>();

// Composables
const { getEstateHighlights, getHighlightBadgeLabel } = useHighlightTypes();

// Computed properties
const imageUrl = computed(() => {
  if (props.estate.photos && props.estate.photos.length > 0) {
    return props.estate.photos[0]?.thumbnail || props.estate.photos[0]?.url;
  }
  if (props.estate.image) {
    return props.estate.image;
  }
  // SVG placeholder with house icon
  return `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect fill='%23e5e7eb' width='400' height='300'/%3E%3Cpath d='M200 80l-80 60v100h160V140l-80-60zm-40 140v-50h30v50h-30zm50 0v-50h30v50h-30z' fill='%239ca3af'/%3E%3C/svg%3E`;
});

const statusLabel = computed(() => {
  if (!props.estate.status) return 'Ismeretlen';

  // Special handling for approved estates - check admin review status
  if (props.estate.status === 'approved') {
    const reviewStatus = props.estate.admin_review_status;
    if (reviewStatus === 'pending') {
      return 'Ellenőrzésre vár';
    }
    // If approved, suggestions_sent, or NULL (old estates) - show as reviewed
    return 'Ellenőrizve';
  }

  // For draft and returned_to_draft, show "Piszkozat"
  if (props.estate.status === 'draft' || props.estate.status === 'returned_to_draft') {
    return 'Piszkozat';
  }

  // For archived, show "Törölt"
  if (props.estate.status === 'archived') {
    return 'Törölt';
  }

  // Default to status label
  return getStatusLabel(props.estate.status);
});

const statusVariant = computed(() => {
  if (!props.estate.status) return 'neutral';

  // Special handling for approved estates - check admin review status
  if (props.estate.status === 'approved') {
    const reviewStatus = props.estate.admin_review_status;
    if (reviewStatus === 'pending') {
      return 'warning';
    }
    // If approved, suggestions_sent, or NULL (old estates) - show as success
    return 'success';
  }

  // Default to status variant
  return getStatusVariant(props.estate.status);
});

const estateHighlights = computed(() => {
  return getEstateHighlights(props.estate as EstateWithHighlights);
});

const hasAnyHighlight = computed(() => {
  return estateHighlights.value.length > 0 || props.estate.is_featured;
});

const getHighlightBadgeVariant = (
  slug: string,
): 'warning' | 'success' | 'primary' | 'secondary' | 'danger' | 'info' | 'neutral' => {
  const colorMap: Record<string, 'warning' | 'success' | 'primary' | 'secondary' | 'danger' | 'info' | 'neutral'> = {
    homepage: 'primary',
    central: 'secondary',
    featured: 'warning',
  };
  return colorMap[slug] || 'neutral';
};

// Format price
const formatPrice = (price: string | number) => {
  const numPrice = typeof price === 'string' ? parseFloat(price) : price;
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(numPrice);
};

// Format date
const formatDate = (dateString: string) => {
  const date = new Date(dateString);
  return new Intl.DateTimeFormat('hu-HU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(date);
};
</script>
