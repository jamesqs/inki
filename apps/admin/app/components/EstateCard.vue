<template>
  <div
    class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-200 hover:shadow-lg group cursor-pointer"
    @click="navigateToDetail"
  >
    <div class="relative">
      <img :src="imageUrl" :alt="estate.name" class="w-full h-48 object-cover" />

      <!-- Gradient overlay -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>

      <!-- Agent avatar -->
      <div
        class="w-10 h-10 rounded-full absolute top-3 right-3 bg-white border-2 border-white overflow-hidden shadow-md"
      >
        <img
          src="https://images.unsplash.com/photo-1701615004837-40d8573b6652?q=80&w=1760&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
          :alt="$t('agent')"
          class="w-full h-full object-cover"
        />
      </div>

      <!-- Estate type badge -->
      <div class="absolute bottom-3 left-3">
        <UBadge variant="primary">
          {{ $t('private_person') }}
        </UBadge>
      </div>
    </div>

    <div class="p-5">
      <h2
        class="font-semibold text-lg mb-2 truncate text-gray-900 group-hover:text-blue-600 transition-colors"
        :title="estate.name"
      >
        {{ estate.name }}
      </h2>

      <div class="flex items-center gap-1 text-gray-500 text-sm mb-3">
        <Icon name="i-lucide-map-pin" class="w-4 h-4" />
        <span class="truncate">{{ estate.location_id }}</span>
      </div>

      <p class="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed">
        {{ estate.description }}
      </p>

      <div class="flex justify-between items-center pt-3 border-t border-gray-100">
        <span class="text-xl font-bold text-gray-900">
          {{ formatPrice(estate.price) }}
        </span>
        <UButton variant="ghost" rounded="full" size="sm" @click.stop="navigateToDetail">
          <Icon name="i-lucide-arrow-right" class="w-4 h-4" />
        </UButton>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Estate } from '~/types/estate';

interface Props {
  estate: Estate;
}

const props = defineProps<Props>();
const router = useRouter();

// Default image fallback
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

const formatPrice = (price: string) => {
  const numPrice = parseFloat(price);
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(numPrice);
};

const navigateToDetail = () => {
  router.push(`/ingatlan/${props.estate.id}`);
};
</script>
