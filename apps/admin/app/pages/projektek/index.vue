<template>
  <div class="p-6">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Projektek</h1>
        <p class="text-gray-600 dark:text-gray-400">Ingatlan projektek kezelése</p>
      </div>
      <NuxtLink
        to="/projektek/uj"
        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
      >
        + Új projekt
      </NuxtLink>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6 p-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Keresés </label>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Projekt neve..."
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
            @input="debounceSearch"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Státusz </label>
          <select
            v-model="filters.status"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
            @change="fetchProjects"
          >
            <option value="">Összes</option>
            <option value="active">Aktív</option>
            <option value="inactive">Inaktív</option>
            <option value="draft">Vázlat</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Projects Grid -->
    <div v-if="loading" class="text-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
      <p class="mt-4 text-gray-600 dark:text-gray-400">Betöltés...</p>
    </div>

    <div v-else-if="projects.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="project in projects"
        :key="project.id"
        class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden hover:shadow-lg transition-shadow"
      >
        <div class="relative h-48 bg-gray-200 dark:bg-gray-700">
          <img
            v-if="project.cover_image_path"
            :src="`${config.public.storageBaseUrl}/storage/${project.cover_image_path}`"
            :alt="project.name"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center">
            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
          </div>
          <div class="absolute top-2 right-2">
            <span
              class="px-2 py-1 text-xs font-semibold rounded-full"
              :class="{
                'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': project.status === 'active',
                'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200': project.status === 'inactive',
                'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': project.status === 'draft',
              }"
            >
              {{ getStatusLabel(project.status) }}
            </span>
          </div>
        </div>

        <div class="p-6">
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
            {{ project.name }}
          </h3>
          <p v-if="project.location" class="text-sm text-gray-600 dark:text-gray-400 mb-2 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            {{ project.location }}
          </p>
          <p v-if="project.description" class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">
            {{ project.description }}
          </p>

          <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-4">
            <span>{{ project.images?.length || 0 }} kép</span>
            <span>{{ project.estates?.length || 0 }} ingatlan</span>
          </div>

          <div class="flex items-center justify-between">
            <NuxtLink
              :to="`/projektek/${project.id}`"
              class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium"
            >
              Szerkesztés →
            </NuxtLink>
            <button
              class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
              @click="deleteProject(project)"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <p class="text-gray-600 dark:text-gray-400">Még nincs projekt létrehozva.</p>
    </div>

    <!-- Pagination -->
    <div v-if="pagination.total > pagination.per_page" class="mt-6 flex justify-center">
      <nav class="flex items-center space-x-2">
        <button
          :disabled="pagination.current_page === 1"
          class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md disabled:opacity-50"
          @click="changePage(pagination.current_page - 1)"
        >
          Előző
        </button>
        <span class="px-4 py-2 text-gray-700 dark:text-gray-300">
          {{ pagination.current_page }} / {{ pagination.last_page }}
        </span>
        <button
          :disabled="pagination.current_page === pagination.last_page"
          class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md disabled:opacity-50"
          @click="changePage(pagination.current_page + 1)"
        >
          Következő
        </button>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRuntimeConfig } from '#app';

const config = useRuntimeConfig();
const projects = ref([]);
const loading = ref(false);
const filters = ref({
  search: '',
  status: '',
});
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 15,
  total: 0,
});

let searchTimeout = null;

const fetchProjects = async (page = 1) => {
  loading.value = true;
  try {
    const params = new URLSearchParams({
      page,
      per_page: pagination.value.per_page,
    });

    if (filters.value.search) {
      params.append('search', filters.value.search);
    }
    if (filters.value.status) {
      params.append('status', filters.value.status);
    }

    const response = await fetch(`/api/projects?${params}`, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });
    const data = await response.json();

    projects.value = data.data;
    pagination.value = {
      current_page: data.current_page,
      last_page: data.last_page,
      per_page: data.per_page,
      total: data.total,
    };
  } catch (error) {
    console.error('Hiba a projektek betöltésekor:', error);
  } finally {
    loading.value = false;
  }
};

const debounceSearch = () => {
  if (searchTimeout) clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    fetchProject();
  }, 500);
};

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    fetchProject(page);
  }
};

const deleteProject = async (project) => {
  if (!confirm(`Biztosan törölni szeretnéd a(z) "${project.name}" projektet?`)) return;

  try {
    const response = await fetch(`/api/projects/${project.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });

    if (response.ok) {
      await fetchProject(pagination.value.current_page);
    } else {
      alert('Hiba történt a projekt törlésekor');
    }
  } catch (error) {
    console.error('Hiba a projekt törlésekor:', error);
    alert('Hiba történt a projekt törlésekor');
  }
};

const getStatusLabel = (status) => {
  const labels = {
    active: 'Aktív',
    inactive: 'Inaktív',
    draft: 'Vázlat',
  };
  return labels[status] || status;
};

onMounted(() => {
  fetchProject();
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
