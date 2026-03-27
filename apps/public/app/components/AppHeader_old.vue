<template>
  <header class="py-4">
    <div class="container mx-auto">
      <div class="flex justify-between items-center h-16 container">
        <!-- Logo -->
        <div class="flex items-center items-center w-64">
          <NuxtLink to="/" class="flex items-center space-x-2">
            <img src="~/assets/logo.png" alt="Logo" class="w-16" />
          </NuxtLink>
        </div>

        <!-- Navigation -->
        <div class="grow flex items-center justify-center">
          <nav class="h-14 hidden md:flex items-center space-x-2 border-2 bg-gray-50 px-2 py-1 rounded-full text-sm">
            <!-- Categories Dropdown -->
            <UDropdown
              :items="categoryItems"
              :popper="{ placement: 'bottom-start' }"
              class="hover:bg-[#729AB9] transition px-3 py-3 rounded-full hover:text-white"
            >
              <UButton color="white" variant="ghost" trailing-icon="i-heroicons-chevron-down-20-solid">
                {{ $t('categories') }}
              </UButton>
            </UDropdown>
            <NuxtLink to="/sell" class="hover:bg-[#729AB9] transition px-3 py-3 rounded-full hover:text-white">{{
              $t('buy')
            }}</NuxtLink>
            <NuxtLink to="/rent" class="hover:bg-[#729AB9] transition px-3 py-3 rounded-full hover:text-white">{{
              $t('rent')
            }}</NuxtLink>
            <NuxtLink
              to="/property/sell"
              class="bg-[#112F47] hover:bg-[#729AB9] transition py-3 px-3 rounded-full text-white"
              >{{ $t('sell') }}</NuxtLink
            >
            <NuxtLink to="/news" class="hover:bg-[#729AB9] transition px-3 py-3 rounded-full hover:text-white">{{
              $t('news')
            }}</NuxtLink>
            <NuxtLink to="/blog" class="hover:bg-[#729AB9] transition px-3 py-3 rounded-full hover:text-white">{{
              $t('blog')
            }}</NuxtLink>
          </nav>
        </div>

        <!-- Auth Buttons -->
        <div class="flex items-center space-x-4 w-64">
          <UButton variant="ghost" color="gray" to="/login">Bejelentkezés</UButton>
          <UButton color="blue" to="/register" class="bg-[#729AB9] py-3 rounded-full px-4">Regisztráció</UButton>

          <!-- Mobile menu button -->
          <UButton
            class="md:hidden"
            variant="ghost"
            color="gray"
            icon="i-heroicons-bars-3-20-solid"
            @click="mobileMenuOpen = !mobileMenuOpen"
          />
        </div>
      </div>

      <!-- Mobile Search -->
      <div class="lg:hidden pb-4">
        <UInput
          v-model="searchQuery"
          placeholder="Ingatlanok keresése..."
          icon="i-heroicons-magnifying-glass-20-solid"
          size="md"
          class="w-full"
          @keyup.enter="handleSearch"
        />
      </div>

      <!-- Mobile Menu -->
      <div v-if="mobileMenuOpen" class="md:hidden border-t border-gray-200 pt-4 pb-4">
        <div class="space-y-4">
          <NuxtLink to="/sell" class="block text-gray-700 hover:text-blue-600 font-medium">{{ $t('buy') }}</NuxtLink>
          <NuxtLink to="/rent" class="block text-gray-700 hover:text-blue-600 font-medium">{{ $t('rent') }}</NuxtLink>
          <NuxtLink to="/property/sell" class="block text-gray-700 hover:text-blue-600 font-medium">{{
            $t('sell')
          }}</NuxtLink>

          <!-- Mobile Categories -->
          <div class="space-y-2">
            <p class="font-medium text-gray-900">{{ $t('categories') }}</p>
            <div v-if="categoriesLoading" class="pl-4">
              <p class="text-sm text-gray-500">Loading categories...</p>
            </div>
            <div v-else-if="categoriesError" class="pl-4">
              <p class="text-sm text-red-500">Failed to load categories</p>
            </div>
            <div v-else class="pl-4 space-y-2">
              <NuxtLink
                v-for="category in categories"
                :key="category.id"
                :to="`/category/${category.slug}`"
                class="block text-sm text-gray-700 hover:text-blue-600"
              >
                {{ category.name }}
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
//const { $t } = useI18n()

import type { Category } from '~/types'
import { computed, onMounted, ref } from 'vue'
import { useApi } from '~/composables/useApi'
import { navigateTo } from '#app'

const searchQuery = ref('')
const mobileMenuOpen = ref(false)

// Fetch categories from API
const { fetchCategories } = useApi()
const categories = ref<Category[]>([])
const categoriesLoading = ref(false)
const categoriesError = ref(false)

// Load categories on component mount
onMounted(async () => {
  categoriesLoading.value = true
  categoriesError.value = false

  try {
    const response = await fetchCategories()
    categories.value = Array.isArray(response) ? response : response.data || []
  } catch {
    categoriesError.value = true
  } finally {
    categoriesLoading.value = false
  }
})

const categoryItems = computed(() => [
  categories.value.map((category) => ({
    label: category.name,
    to: `/category/${category.slug}`,
  })),
])

const handleSearch = () => {
  if (searchQuery.value.trim()) {
    navigateTo(`/search?q=${encodeURIComponent(searchQuery.value)}`)
  }
}
</script>
