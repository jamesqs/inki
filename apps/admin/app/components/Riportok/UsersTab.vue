<template>
  <div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <RiportokGradientCard
        color="violet"
        label="Összes felhasználó"
        :value="String(data?.total || 0)"
        subtitle="Regisztrált"
        show-second-circle
      />
      <RiportokGradientCard
        color="blue"
        label="Email regisztráció"
        :value="String(data?.email_registrations || 0)"
        subtitle="Hagyományos"
      />
      <RiportokGradientCard
        color="red"
        label="Google regisztráció"
        :value="String(data?.google_registrations || 0)"
        subtitle="OAuth"
      />
      <RiportokGradientCard
        color="emerald"
        label="Megerősített"
        :value="String(data?.verified || 0)"
        :subtitle="`${verifiedPercentage}% (email)`"
      />
      <RiportokGradientCard
        color="amber"
        label="Nem megerősített"
        :value="String(data?.unverified || 0)"
        subtitle="Várakozik (email)"
      />
      <RiportokGradientCard
        color="indigo"
        label="Céges felhasználó"
        :value="String(data?.with_companies || 0)"
        subtitle="Céghez kapcsolva"
      />
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
      <!-- Roles Distribution -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-users"
          color="violet"
          title="Szerepkörök"
          subtitle="Felhasználók típus szerint"
        />
        <div class="grid grid-cols-2 gap-2 sm:gap-3">
          <div
            v-for="(count, role, idx) in data?.by_role"
            :key="role"
            class="group relative overflow-hidden rounded-xl p-4 transition-all hover:scale-[1.02]"
            :class="getColorClasses(idx, 'role').bg"
          >
            <div class="relative z-10">
              <p class="text-2xl font-bold" :class="getColorClasses(idx, 'role').text">{{ count }}</p>
              <p class="mt-1 text-sm font-medium" :class="getColorClasses(idx, 'role').label">
                {{ getRoleLabel(String(role)) }}
              </p>
            </div>
            <div
              class="absolute -bottom-2 -right-2 h-12 w-12 rounded-full opacity-20"
              :class="getColorClasses(idx, 'role').circle"
            ></div>
          </div>
        </div>
      </div>

      <!-- Verification Status -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-shield-check"
          color="emerald"
          title="Megerősítési státusz"
          subtitle="Csak email regisztrációk (Google kizárva)"
        />
        <div class="space-y-4">
          <div>
            <div class="mb-2 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Megerősített</span>
              <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ data?.verified || 0 }}</span>
            </div>
            <div class="h-3 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
              <div
                class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-emerald-500 transition-all duration-500"
                :style="{ width: verifiedPercentage + '%' }"
              ></div>
            </div>
          </div>
          <div>
            <div class="mb-2 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Nem megerősített</span>
              <span class="text-sm font-bold text-amber-600 dark:text-amber-400">{{ data?.unverified || 0 }}</span>
            </div>
            <div class="h-3 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
              <div
                class="h-full rounded-full bg-gradient-to-r from-amber-400 to-orange-500 transition-all duration-500"
                :style="{ width: unverifiedPercentage + '%' }"
              ></div>
            </div>
          </div>
          <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-500 dark:text-gray-400">Megerősítési arány</span>
              <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400">{{ verifiedPercentage }}%</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Top Listers -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <div class="mb-4 sm:mb-5 flex items-center justify-between">
        <RiportokSectionHeader
          icon="i-lucide-award"
          color="blue"
          title="Top hirdetők"
          subtitle="Legtöbb hirdetéssel rendelkező felhasználók"
        />
        <span
          class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-900/30 dark:text-blue-400"
        >
          Top {{ data?.top_listers?.length || 0 }}
        </span>
      </div>
      <div class="space-y-3">
        <div
          v-for="(user, idx) in data?.top_listers"
          :key="user.id"
          class="group flex items-center gap-4 rounded-xl border border-gray-100 bg-gray-50/50 p-4 transition-all hover:border-blue-200 hover:bg-blue-50/50 dark:border-gray-700 dark:bg-gray-800/50 dark:hover:border-blue-800 dark:hover:bg-blue-900/10"
        >
          <div
            class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl font-bold"
            :class="
              idx < 3
                ? 'bg-gradient-to-br from-blue-400 to-blue-500 text-white'
                : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400'
            "
          >
            {{ idx + 1 }}
          </div>
          <div
            class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-400 to-violet-500 text-white font-bold text-lg"
          >
            {{ user.name?.charAt(0)?.toUpperCase() || '?' }}
          </div>
          <div class="min-w-0 flex-1">
            <p class="font-semibold text-gray-900 dark:text-white truncate">{{ user.name }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ user.email }}</p>
          </div>
          <span
            class="hidden sm:inline-flex rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-700 dark:bg-violet-900/30 dark:text-violet-400"
          >
            {{ getRoleLabel(user.role) }}
          </span>
          <div class="flex flex-col items-end">
            <div class="flex items-center gap-1.5 text-blue-600 dark:text-blue-400">
              <Icon name="i-lucide-home" class="h-4 w-4" />
              <span class="text-lg font-bold">{{ user.estates_count }}</span>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400">hirdetés</p>
          </div>
        </div>
        <div v-if="!data?.top_listers?.length" class="py-8 text-center text-gray-500 dark:text-gray-400">
          Nincs elegendő adat a megjelenítéshez
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { UsersData } from '~/composables/useReports';
import { getRoleLabel, getColorClasses } from '~/utils/reportHelpers';

const props = defineProps<{
  data: UsersData | null;
}>();

const verifiedPercentage = computed(() => {
  const total = props.data?.email_registrations || 0;
  if (total === 0) return '0';
  return (((props.data?.verified || 0) / total) * 100).toFixed(0);
});

const unverifiedPercentage = computed(() => {
  const total = props.data?.email_registrations || 0;
  if (total === 0) return '0';
  return (((props.data?.unverified || 0) / total) * 100).toFixed(0);
});
</script>
