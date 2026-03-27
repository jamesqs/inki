<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Hírlevelek"
      subtitle="Automatikus email küldés események alapján"
      :breadcrumbs="[{ label: 'Hírlevelek', to: '/hirlevelek' }, { label: 'Automatizációk' }]"
    >
      <template #actions>
        <UIButton @click="showCreateModal = true">
          <template #icon-left>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </template>
          Új automatizáció
        </UIButton>
      </template>
    </UIPageHeader>

    <!-- Navigation Tabs -->
    <UINavTabs :tabs="newsletterTabs" />

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
      <UIStatsCard label="Aktív automatizációk" :value="activeCount" color="green">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
      </UIStatsCard>
      <UIStatsCard label="Várakozó küldések" :value="pendingCount" color="yellow">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
      </UIStatsCard>
      <UIStatsCard label="Összes elküldött" :value="totalSent" color="blue">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
            />
          </svg>
        </template>
      </UIStatsCard>
    </div>

    <!-- Loading State -->
    <UICard v-if="loading" class="py-12 text-center">
      <div class="flex items-center justify-center gap-2 text-gray-500">
        <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span>Betöltés...</span>
      </div>
    </UICard>

    <!-- Automations List -->
    <div v-else class="space-y-4">
      <UICard v-for="automation in automations" :key="automation.id">
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center gap-3">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ automation.name }}</h3>
              <UIBadge :color="automation.is_active ? 'green' : 'gray'">
                {{ automation.is_active ? 'Aktív' : 'Inaktív' }}
              </UIBadge>
            </div>
            <p class="mt-1 text-gray-600 dark:text-gray-400">{{ automation.description }}</p>

            <div class="mt-3 flex flex-wrap gap-4 text-sm">
              <div class="flex items-center gap-1">
                <span class="text-gray-500 dark:text-gray-400">Trigger:</span>
                <span class="font-medium text-gray-900 dark:text-white">{{
                  getTriggerName(automation.trigger_event)
                }}</span>
              </div>
              <div class="flex items-center gap-1">
                <span class="text-gray-500 dark:text-gray-400">Késleltetés:</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ formatDelay(automation) }}</span>
              </div>
              <div class="flex items-center gap-1">
                <span class="text-gray-500 dark:text-gray-400">Elküldve:</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ automation.total_sent }}</span>
              </div>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <UIButton
              :variant="automation.is_active ? 'warning' : 'success'"
              size="sm"
              @click="toggleAutomation(automation)"
            >
              {{ automation.is_active ? 'Deaktiválás' : 'Aktiválás' }}
            </UIButton>
            <UIButton variant="outline" size="sm" @click="editAutomation(automation)"> Szerkesztés </UIButton>
            <UIButton variant="danger" size="sm" @click="deleteAutomation(automation)"> Törlés </UIButton>
          </div>
        </div>
      </UICard>

      <!-- Empty State -->
      <UICard v-if="automations.length === 0" class="py-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
          />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Még nincs automatizáció</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Hozz létre automatikus email küldéseket események alapján
        </p>
        <div class="mt-6">
          <UIButton @click="showCreateModal = true">
            <template #icon-left>
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
            </template>
            Új automatizáció
          </UIButton>
        </div>
      </UICard>
    </div>

    <!-- Create/Edit Modal -->
    <UIModal
      v-model="isModalOpen"
      :title="showEditModal ? 'Automatizáció szerkesztése' : 'Új automatizáció'"
      size="lg"
      show-close
      close-on-backdrop
      @close="closeModal"
    >
      <div class="max-h-[70vh] space-y-4 overflow-y-auto">
        <UIInput v-model="form.name" label="Név" placeholder="pl. Üdvözlő email" required />

        <UITextarea v-model="form.description" label="Leírás" placeholder="Mit csinál ez az automatizáció?" :rows="2" />

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
            Trigger esemény <span class="text-red-500">*</span>
          </label>
          <select
            v-model="form.trigger_event"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
          >
            <option value="">Válassz eseményt...</option>
            <optgroup v-for="(events, category) in triggerEvents" :key="category" :label="getCategoryLabel(category)">
              <option v-for="event in events" :key="event.key" :value="event.key">
                {{ event.name }}
              </option>
            </optgroup>
          </select>
          <p
            v-if="form.trigger_event && getTriggerDescription(form.trigger_event)"
            class="mt-1 text-sm text-gray-500 dark:text-gray-400"
          >
            {{ getTriggerDescription(form.trigger_event) }}
          </p>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <UIInput v-model.number="form.delay_value" type="number" label="Késleltetés" :min="0" required />
          <UISelect v-model="form.delay_unit" label="Egység" :options="delayUnitOptions" required />
        </div>

        <UIInput
          v-model="form.email_subject"
          label="Email tárgy"
          placeholder="pl. Üdvözlünk az Inki.hu-n!"
          required
          hint="Használható: {{user_name}}, {{user_first_name}}"
        />

        <UITextarea
          v-model="form.email_content"
          label="Email tartalom (HTML)"
          placeholder="<html>..."
          :rows="10"
          monospace
          required
          hint="Használható változók az email tartalomban: {{user_name}}, {{user_first_name}}, {{user_email}}, {{current_date}}, {{listing_title}}, {{listing_price}}, {{listing_url}}"
        />

        <UIInput
          v-model.number="form.priority"
          type="number"
          label="Prioritás"
          :min="0"
          hint="Alacsonyabb szám = magasabb prioritás"
        />

        <div class="flex items-center gap-2">
          <input
            id="is_active"
            v-model="form.is_active"
            type="checkbox"
            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
          />
          <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-200">Aktív</label>
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" @click="closeModal"> Mégse </UIButton>
          <UIButton :loading="saving" @click="saveAutomation"> Mentés </UIButton>
        </div>
      </template>
    </UIModal>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const authStore = useAuthStore();
const _config = useRuntimeConfig();

interface Automation {
  id: number;
  name: string;
  description: string | null;
  trigger_event: string;
  delay_value: number;
  delay_unit: string;
  email_subject: string;
  email_content: string;
  priority: number;
  is_active: boolean;
  total_sent: number;
}

interface TriggerEvent {
  key: string;
  name: string;
  description: string;
}

const loading = ref(true);
const saving = ref(false);
const automations = ref<Automation[]>([]);
const triggerEvents = ref<Record<string, TriggerEvent[]>>({});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const editingId = ref<number | null>(null);

const isModalOpen = computed({
  get: () => showCreateModal.value || showEditModal.value,
  set: (val: boolean) => {
    if (!val) {
      showCreateModal.value = false;
      showEditModal.value = false;
    }
  },
});

const form = ref({
  name: '',
  description: '',
  trigger_event: '',
  delay_value: 0,
  delay_unit: 'days',
  email_subject: '',
  email_content: '',
  priority: 0,
  is_active: true,
});

const newsletterTabs = [
  { to: '/hirlevelek', label: 'Kampányok', exact: true },
  { to: '/hirlevelek/feliratkozok', label: 'Feliratkozók' },
  { to: '/hirlevelek/automatizaciok', label: 'Automatizációk' },
];

const delayUnitOptions = [
  { value: 'minutes', label: 'Perc' },
  { value: 'hours', label: 'Óra' },
  { value: 'days', label: 'Nap' },
  { value: 'weeks', label: 'Hét' },
];

// Computed stats
const activeCount = computed(() => automations.value.filter((a) => a.is_active).length);
const totalSent = computed(() => automations.value.reduce((sum, a) => sum + (a.total_sent || 0), 0));
const pendingCount = ref(0);

// Load data
async function loadAutomations() {
  loading.value = true;
  try {
    const response = await fetch('/api/newsletter-automations', {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
    });
    const data = await response.json();
    automations.value = data.data?.data || data.data || [];
  } catch (error: unknown) {
    console.error('Error loading automations:', error);
  } finally {
    loading.value = false;
  }
}

async function loadTriggerEvent() {
  try {
    const response = await fetch('/api/newsletter-automations/trigger-events', {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
    });
    const data = await response.json();
    triggerEvents.value = data.data || data || {};
  } catch (error: unknown) {
    console.error('Error loading trigger events:', error);
  }
}

// Helpers
function getTriggerName(event: string): string {
  for (const events of Object.values(triggerEvents.value)) {
    const found = events.find((e) => e.key === event);
    if (found) return found.name;
  }
  return event;
}

function getTriggerDescription(event: string): string {
  for (const events of Object.values(triggerEvents.value)) {
    const found = events.find((e) => e.key === event);
    if (found) return found.description;
  }
  return '';
}

function getCategoryLabel(category: string): string {
  const labels: Record<string, string> = {
    user: 'Felhasználó események',
    listing: 'Hirdetés események',
    engagement: 'Aktivitás események',
    price: 'Ár események',
    periodic: 'Időszakos',
  };
  return labels[category] || category;
}

function formatDelay(automation: Automation): string {
  if (automation.delay_value === 0) return 'Azonnal';
  const units: Record<string, string> = {
    minutes: 'perc',
    hours: 'óra',
    days: 'nap',
    weeks: 'hét',
  };
  return `+${automation.delay_value} ${units[automation.delay_unit] || automation.delay_unit}`;
}

// Actions
function editAutomation(automation: Automation) {
  editingId.value = automation.id;
  form.value = {
    name: automation.name,
    description: automation.description || '',
    trigger_event: automation.trigger_event,
    delay_value: automation.delay_value,
    delay_unit: automation.delay_unit,
    email_subject: automation.email_subject,
    email_content: automation.email_content,
    priority: automation.priority || 0,
    is_active: automation.is_active,
  };
  showEditModal.value = true;
}

function closeModal() {
  showCreateModal.value = false;
  showEditModal.value = false;
  editingId.value = null;
  form.value = {
    name: '',
    description: '',
    trigger_event: '',
    delay_value: 0,
    delay_unit: 'days',
    email_subject: '',
    email_content: '',
    priority: 0,
    is_active: true,
  };
}

async function saveAutomation() {
  if (!form.value.name || !form.value.trigger_event || !form.value.email_subject || !form.value.email_content) {
    alert('Kérlek töltsd ki az összes kötelező mezőt!');
    return;
  }

  saving.value = true;
  try {
    const url = editingId.value ? `/api/newsletter-automations/${editingId.value}` : '/api/newsletter-automations';

    const response = await fetch(url, {
      method: editingId.value ? 'PUT' : 'POST',
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(form.value),
    });

    if (!response.ok) {
      const data = await response.json();
      throw new Error(data.message || 'Hiba történt');
    }

    closeModal();
    await loadAutomations();
  } catch (error: unknown) {
    alert('Hiba: ' + (error instanceof Error ? error.message : 'Ismeretlen hiba'));
  } finally {
    saving.value = false;
  }
}

async function toggleAutomation(automation: Automation) {
  try {
    const response = await fetch(`/api/newsletter-automations/${automation.id}/toggle`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
    });

    if (!response.ok) {
      const data = await response.json();
      throw new Error(data.message || 'Hiba történt');
    }

    await loadAutomations();
  } catch (error: unknown) {
    alert('Hiba: ' + (error instanceof Error ? error.message : 'Ismeretlen hiba'));
  }
}

async function deleteAutomation(automation: Automation) {
  if (!confirm(`Biztosan törölni akarod: "${automation.name}"?`)) return;

  try {
    const response = await fetch(`/api/newsletter-automations/${automation.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
      },
    });

    if (!response.ok) {
      const data = await response.json();
      throw new Error(data.message || 'Hiba történt');
    }

    await loadAutomations();
  } catch (error: unknown) {
    alert('Hiba: ' + (error instanceof Error ? error.message : 'Ismeretlen hiba'));
  }
}

onMounted(() => {
  loadAutomations();
  loadTriggerEvent();
});
</script>
