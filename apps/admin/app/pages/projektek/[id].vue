<template>
  <div class="p-6">
    <div class="mb-6">
      <NuxtLink to="/projektek" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 mb-4 inline-block">
        ← Vissza a projektekhez
      </NuxtLink>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
        {{ isNew ? 'Új projekt létrehozása' : 'Projekt szerkesztése' }}
      </h1>
    </div>

    <div v-if="loading" class="text-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left Column: Basic Info -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Basic Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
          <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Alapadatok</h2>

          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Projekt neve * </label>
              <input
                v-model="form.name"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Helyszín </label>
              <input
                v-model="form.location"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Leírás </label>
              <textarea
                v-model="form.description"
                rows="4"
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
              ></textarea>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Státusz * </label>
              <select
                v-model="form.status"
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
              >
                <option value="draft">Vázlat</option>
                <option value="active">Aktív</option>
                <option value="inactive">Inaktív</option>
              </select>
            </div>

            <div>
              <button
                :disabled="saving"
                class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
                @click="saveBasicInfo"
              >
                {{ saving ? 'Mentés...' : 'Alapadatok mentése' }}
              </button>
            </div>
          </div>
        </div>

        <!-- Cover Image -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
          <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Borítókép</h2>

          <div v-if="project?.cover_image_path" class="mb-4">
            <img
              :src="`${config.public.storageBaseUrl}/storage/${project.cover_image_path}`"
              alt="Borítókép"
              class="w-full h-64 object-cover rounded-lg"
            />
          </div>

          <input ref="coverImageInput" type="file" accept="image/*" class="hidden" @change="uploadCoverImage" />
          <button
            v-if="!isNew"
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700"
            @click="coverImageInput?.click()"
          >
            {{ project?.cover_image_path ? 'Borítókép cseréje' : 'Borítókép feltöltése' }}
          </button>
          <p v-else class="text-sm text-gray-600 dark:text-gray-400">
            Mentsd el először az alapadatokat a borítókép feltöltéséhez.
          </p>
        </div>

        <!-- Gallery Images -->
        <div v-if="!isNew" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Galéria</h2>
            <button
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
              @click="galleryInput?.click()"
            >
              + Kép hozzáadása
            </button>
          </div>

          <input ref="galleryInput" type="file" accept="image/*" class="hidden" @change="uploadGalleryImage" />

          <div v-if="project?.images?.length > 0" class="grid grid-cols-3 gap-4">
            <div v-for="(image, index) in project.images" :key="image.id" class="relative group">
              <img
                :src="`${config.public.storageBaseUrl}/storage/${image.image_path}`"
                alt=""
                class="w-full h-32 object-cover rounded-lg"
              />
              <button
                class="absolute top-2 right-2 p-1 bg-red-600 text-white rounded opacity-0 group-hover:opacity-100 transition-opacity"
                @click="deleteGalleryImage(image)"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
              <div class="absolute bottom-2 left-2 flex space-x-1">
                <button
                  v-if="index > 0"
                  class="p-1 bg-gray-800 bg-opacity-75 text-white rounded opacity-0 group-hover:opacity-100"
                  @click="moveImageUp(index)"
                >
                  ←
                </button>
                <button
                  v-if="index < project.images.length - 1"
                  class="p-1 bg-gray-800 bg-opacity-75 text-white rounded opacity-0 group-hover:opacity-100"
                  @click="moveImageDown(index)"
                >
                  →
                </button>
              </div>
            </div>
          </div>
          <p v-else class="text-gray-600 dark:text-gray-400">Még nincs kép a galériában.</p>
        </div>

        <!-- Estates -->
        <div v-if="!isNew" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Ingatlanok</h2>
            <button
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
              @click="showAddEstateDialog = true"
            >
              + Ingatlan hozzáadása
            </button>
          </div>

          <div v-if="project?.estates?.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                    Ingatlan
                  </th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                    Fázis
                  </th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                    Épület
                  </th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                    Szint
                  </th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                    Műveletek
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="estate in project.estates" :key="estate.id">
                  <td class="px-4 py-4">
                    <div class="flex items-center">
                      <img
                        v-if="estate.photos && estate.photos[0]"
                        :src="`${config.public.storageBaseUrl}/storage/${estate.photos[0]}`"
                        class="h-10 w-10 rounded object-cover"
                      />
                      <div class="ml-3">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                          {{ estate.name }}
                        </div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                          {{ estate.category?.name }}
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="px-4 py-4">
                    <input
                      v-model="estate.pivot.phase"
                      type="text"
                      class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                      @blur="updateEstateInProject(estate)"
                    />
                  </td>
                  <td class="px-4 py-4">
                    <input
                      v-model="estate.pivot.building"
                      type="text"
                      class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                      @blur="updateEstateInProject(estate)"
                    />
                  </td>
                  <td class="px-4 py-4">
                    <input
                      v-model="estate.pivot.floor"
                      type="text"
                      class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                      @blur="updateEstateInProject(estate)"
                    />
                  </td>
                  <td class="px-4 py-4">
                    <button
                      class="text-red-600 hover:text-red-900 dark:text-red-400"
                      @click="removeEstateFromProject(estate)"
                    >
                      Eltávolítás
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <p v-else class="text-gray-600 dark:text-gray-400">Még nincs ingatlan hozzáadva.</p>
        </div>
      </div>

      <!-- Right Column: Info -->
      <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Információk</h3>
          <div class="space-y-3 text-sm">
            <div v-if="!isNew">
              <span class="text-gray-600 dark:text-gray-400">Létrehozva:</span>
              <p class="text-gray-900 dark:text-white">
                {{ formatDate(project?.created_at) }}
              </p>
            </div>
            <div v-if="!isNew">
              <span class="text-gray-600 dark:text-gray-400">Utoljára frissítve:</span>
              <p class="text-gray-900 dark:text-white">
                {{ formatDate(project?.updated_at) }}
              </p>
            </div>
            <div v-if="!isNew">
              <span class="text-gray-600 dark:text-gray-400">Slug:</span>
              <p class="text-gray-900 dark:text-white font-mono text-xs">
                {{ project?.slug }}
              </p>
            </div>
          </div>
        </div>

        <div v-if="!isNew" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Statisztikák</h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-gray-600 dark:text-gray-400">Képek:</span>
              <span class="text-gray-900 dark:text-white font-bold">
                {{ project?.images?.length || 0 }}
              </span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-gray-600 dark:text-gray-400">Ingatlanok:</span>
              <span class="text-gray-900 dark:text-white font-bold">
                {{ project?.estates?.length || 0 }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Estate Dialog -->
    <div
      v-if="showAddEstateDialog"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click.self="showAddEstateDialog = false"
    >
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[80vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
          <h3 class="text-lg font-bold text-gray-900 dark:text-white">Ingatlan hozzáadása</h3>
        </div>
        <div class="p-6">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Ingatlan keresése </label>
            <input
              v-model="estateSearchQuery"
              type="text"
              placeholder="Keresés..."
              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900"
              @input="searchEstates"
            />
          </div>

          <div v-if="estateSearchResults.length > 0" class="space-y-2 mb-4">
            <div
              v-for="estate in estateSearchResults"
              :key="estate.id"
              class="p-3 border border-gray-200 dark:border-gray-700 rounded-md cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700"
              @click="selectEstateToAdd(estate)"
            >
              <div class="flex items-center">
                <img
                  v-if="estate.photos && estate.photos[0]"
                  :src="`${config.public.storageBaseUrl}/storage/${estate.photos[0]}`"
                  class="h-12 w-12 rounded object-cover"
                />
                <div class="ml-4">
                  <div class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ estate.name }}
                  </div>
                  <div class="text-sm text-gray-500 dark:text-gray-400">
                    {{ estate.category?.name }} - {{ estate.formatted_price }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div v-if="selectedEstateToAdd" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Fázis </label>
              <input
                v-model="estateForm.phase"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Épület </label>
              <input
                v-model="estateForm.building"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Szint </label>
              <input
                v-model="estateForm.floor"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-900"
              />
            </div>
          </div>
        </div>
        <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-4">
          <button
            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md"
            @click="showAddEstateDialog = false"
          >
            Mégse
          </button>
          <button
            :disabled="!selectedEstateToAdd"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
            @click="addEstateToProject"
          >
            Hozzáadás
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();
const config = useRuntimeConfig();

const project = ref(null);
const loading = ref(false);
const saving = ref(false);
const isNew = computed(() => route.params.id === 'uj');

// Refs for file inputs
const coverImageInput = ref(null);
const galleryInput = ref(null);

const form = ref({
  name: '',
  description: '',
  location: '',
  status: 'draft',
});

const showAddEstateDialog = ref(false);
const estateSearchQuery = ref('');
const estateSearchResults = ref([]);
const selectedEstateToAdd = ref(null);
const estateForm = ref({
  phase: '',
  building: '',
  floor: '',
  order: 0,
});

const fetchProject = async () => {
  if (isNew.value) return;

  loading.value = true;
  try {
    const response = await fetch(`/api/projects/${route.params.id}`, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });
    project.value = await response.json();
    form.value = {
      name: project.value.name,
      description: project.value.description || '',
      location: project.value.location || '',
      status: project.value.status,
    };
  } catch (error) {
    console.error('Hiba a projekt betöltésekor:', error);
  } finally {
    loading.value = false;
  }
};

const saveBasicInfo = async () => {
  saving.value = true;
  try {
    const url = isNew.value ? '/api/projects' : `/api/projects/${route.params.id}`;

    const response = await fetch(url, {
      method: isNew.value ? 'POST' : 'PUT',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(form.value),
    });

    const data = await response.json();

    if (response.ok) {
      if (isNew.value) {
        if (data.data && data.data.id) {
          await router.push(`/projektek/${data.data.id}`);
        } else {
          console.error('No ID in response:', data);
          alert('Hiba: nem érkezett ID a backend-től');
        }
      } else {
        project.value = data.data;
        alert('Sikeres mentés!');
      }
    } else {
      console.error('Server error:', data);
      alert(data.message || 'Hiba történt a mentés során');
    }
  } catch (error) {
    console.error('Hiba a mentés során:', error);
    alert('Hiba történt a mentés során');
  } finally {
    saving.value = false;
  }
};

const uploadCoverImage = async (event) => {
  const file = event.target.files[0];
  if (!file || isNew.value) return;

  const formData = new FormData();
  formData.append('cover_image', file);
  formData.append('_method', 'PUT'); // Laravel method spoofing for multipart

  try {
    const response = await fetch(`/api/projects/${route.params.id}`, {
      method: 'POST', // Laravel handles PUT via _method field
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
      body: formData,
    });

    if (response.ok) {
      await fetchProject();
    }
  } catch (error) {
    console.error('Hiba a kép feltöltésekor:', error);
  }
};

const uploadGalleryImage = async (event) => {
  const file = event.target.files[0];
  if (!file) return;

  const formData = new FormData();
  formData.append('image', file);
  formData.append('order', project.value.images?.length || 0);

  try {
    const response = await fetch(`/api/projects/${route.params.id}/image`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
      body: formData,
    });

    if (response.ok) {
      await fetchProject();
    }
  } catch (error) {
    console.error('Hiba a kép feltöltésekor:', error);
  }
};

const deleteGalleryImage = async (image) => {
  if (!confirm('Biztosan törölni szeretnéd ezt a képet?')) return;

  try {
    const response = await fetch(`/api/projects/${route.params.id}/image/${image.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });

    if (response.ok) {
      await fetchProject();
    }
  } catch (error) {
    console.error('Hiba a kép törlésekor:', error);
  }
};

const searchEstates = async () => {
  if (estateSearchQuery.value.length < 2) {
    estateSearchResults.value = [];
    return;
  }

  try {
    const response = await fetch(`/api/estates/admin?search=${estateSearchQuery.value}&per_page=10`, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });
    const data = await response.json();
    estateSearchResults.value = data.data;
  } catch (error) {
    console.error('Hiba a keresés során:', error);
  }
};

const selectEstateToAdd = (estate) => {
  selectedEstateToAdd.value = estate;
  estateSearchResults.value = [];
  estateSearchQuery.value = estate.name;
};

const addEstateToProject = async () => {
  if (!selectedEstateToAdd.value) return;

  try {
    const response = await fetch(`/api/projects/${route.params.id}/estate`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        estate_id: selectedEstateToAdd.value.id,
        ...estateForm.value,
      }),
    });

    if (response.ok) {
      showAddEstateDialog.value = false;
      selectedEstateToAdd.value = null;
      estateSearchQuery.value = '';
      estateForm.value = { phase: '', building: '', floor: '', order: 0 };
      await fetchProject();
    } else {
      const error = await response.json();
      alert(error.message || 'Hiba történt');
    }
  } catch (error) {
    console.error('Hiba az ingatlan hozzáadásakor:', error);
  }
};

const updateEstateInProject = async (estate) => {
  try {
    await fetch(`/api/projects/${route.params.id}/estate/${estate.id}`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        phase: estate.pivot.phase,
        building: estate.pivot.building,
        floor: estate.pivot.floor,
        order: estate.pivot.order,
      }),
    });
  } catch (error) {
    console.error('Hiba a frissítés során:', error);
  }
};

const removeEstateFromProject = async (estate) => {
  if (!confirm('Biztosan eltávolítod ezt az ingatlant a projektből?')) return;

  try {
    const response = await fetch(`/api/projects/${route.params.id}/estate/${estate.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`,
      },
    });

    if (response.ok) {
      await fetchProject();
    }
  } catch (error) {
    console.error('Hiba az eltávolítás során:', error);
  }
};

const formatDate = (date) => {
  if (!date) return '';
  return new Date(date).toLocaleString('hu-HU');
};

const moveImageUp = async (_index: number) => {
  // Implement image reordering logic here
};

const moveImageDown = async (_index: number) => {
  // Implement image reordering logic here
};

onMounted(() => {
  if (!isNew.value) {
    fetchProject();
  }
});
</script>
