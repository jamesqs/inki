<template>
  <div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <RiportokGradientCard
        color="teal"
        label="Megyék"
        :value="String(data?.by_county?.length || 0)"
        subtitle="Aktív megyék"
      />
      <RiportokGradientCard
        color="cyan"
        label="Települések"
        :value="String(data?.by_city?.length || 0)"
        subtitle="Top települések"
      />
      <RiportokGradientCard
        color="indigo"
        label="Legtöbb ingatlan"
        :value="data?.by_county?.[0]?.name || '-'"
        :subtitle="`${data?.by_county?.[0]?.count || 0} ingatlan`"
        :large="false"
        truncate
      />
      <RiportokGradientCard
        color="sky"
        label="Top település"
        :value="data?.by_city?.[0]?.name || '-'"
        :subtitle="`${data?.by_city?.[0]?.count || 0} ingatlan`"
        :large="false"
        truncate
      />
    </div>

    <!-- Map -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <RiportokSectionHeader
        icon="i-lucide-map"
        color="teal"
        title="Interaktív térkép"
        subtitle="Ingatlanok földrajzi eloszlása"
      />
      <div class="relative">
        <div
          ref="mapContainer"
          class="w-full h-80 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
        ></div>
        <div
          v-if="!mapLoaded"
          class="absolute inset-0 flex items-center justify-center bg-gray-100 dark:bg-gray-800 rounded-xl"
        >
          <div class="text-center">
            <Icon name="i-lucide-loader-2" class="w-8 h-8 animate-spin text-teal-600 mx-auto mb-2" />
            <p class="text-gray-500 dark:text-gray-400 text-sm">Térkép betöltése...</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Two Column: Counties & Cities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
      <!-- By County -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-map-pin"
          color="indigo"
          title="Megyék szerinti megoszlás"
          subtitle="Ingatlanok megyénként"
        />
        <div class="max-h-80 overflow-y-auto space-y-2 pr-2">
          <div
            v-for="(county, idx) in data?.by_county"
            :key="county.id || county.name"
            class="group flex items-center gap-3 rounded-xl border border-gray-100 bg-gray-50/50 p-3 transition-all hover:border-indigo-200 hover:bg-indigo-50/50 dark:border-gray-700 dark:bg-gray-800/50 dark:hover:border-indigo-800 dark:hover:bg-indigo-900/10"
          >
            <div
              class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg text-sm font-bold"
              :class="
                idx < 3
                  ? 'bg-gradient-to-br from-indigo-400 to-indigo-500 text-white'
                  : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400'
              "
            >
              {{ idx + 1 }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="font-medium text-gray-900 dark:text-white truncate">{{ county.name }}</p>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-20 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                <div
                  class="h-full bg-gradient-to-r from-indigo-400 to-indigo-500 rounded-full transition-all"
                  :style="{ width: getPercentage(county.count, maxCountyCount) + '%' }"
                ></div>
              </div>
              <span class="font-bold text-indigo-600 dark:text-indigo-400 w-10 text-right">{{ county.count }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Top Cities -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <div class="mb-4 sm:mb-5 flex items-center justify-between">
          <RiportokSectionHeader
            icon="i-lucide-building-2"
            color="cyan"
            title="Top települések"
            subtitle="Legtöbb ingatlannal"
          />
          <span
            class="rounded-full bg-cyan-100 px-3 py-1 text-xs font-medium text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-400"
          >
            Top {{ data?.by_city?.length || 0 }}
          </span>
        </div>
        <div class="max-h-80 overflow-y-auto space-y-2 pr-2">
          <div
            v-for="(city, idx) in data?.by_city"
            :key="city.id || city.name"
            class="group flex items-center gap-3 rounded-xl border border-gray-100 bg-gray-50/50 p-3 transition-all hover:border-cyan-200 hover:bg-cyan-50/50 dark:border-gray-700 dark:bg-gray-800/50 dark:hover:border-cyan-800 dark:hover:bg-cyan-900/10"
          >
            <div
              class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg text-sm font-bold"
              :class="
                idx < 3
                  ? 'bg-gradient-to-br from-cyan-400 to-cyan-500 text-white'
                  : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400'
              "
            >
              {{ idx + 1 }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="font-medium text-gray-900 dark:text-white truncate">{{ city.name }}</p>
            </div>
            <span class="font-bold text-cyan-600 dark:text-cyan-400">{{ city.count }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Avg Price by County -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <div class="mb-4 sm:mb-5 flex items-center justify-between flex-wrap gap-3 sm:gap-4">
        <RiportokSectionHeader
          icon="i-lucide-circle-dollar-sign"
          color="emerald"
          title="Átlagár megyénként"
          subtitle="Minimum 3 hirdetés alapján"
        />
        <div class="flex flex-wrap items-center gap-2">
          <select
            :value="avgPriceListingType"
            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm border border-gray-200 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500"
            @change="emit('update:avgPriceListingType', ($event.target as HTMLSelectElement).value)"
          >
            <option value="">Minden típus</option>
            <option value="sale">Eladó</option>
            <option value="rent">Kiadó</option>
          </select>
          <select
            :value="avgPriceCategoryId"
            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm border border-gray-200 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500"
            @change="emit('update:avgPriceCategoryId', ($event.target as HTMLSelectElement).value)"
          >
            <option value="">Minden kategória</option>
            <option v-for="cat in data?.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
        <div
          v-for="(county, idx) in data?.avg_price_by_county?.slice(0, 12)"
          :key="county.name"
          class="group relative overflow-hidden rounded-xl p-4 transition-all hover:scale-[1.02]"
          :class="getColorClasses(idx, 'location').bg"
        >
          <div class="relative z-10">
            <p class="text-sm font-medium" :class="getColorClasses(idx, 'location').label">{{ county.name }}</p>
            <p class="mt-1 text-xl font-bold" :class="getColorClasses(idx, 'location').text">
              {{ formatPrice(county.avg_price) }}
            </p>
            <p class="text-xs mt-1" :class="getColorClasses(idx, 'location').sub">{{ county.count }} ingatlan</p>
          </div>
          <div
            class="absolute -bottom-2 -right-2 h-12 w-12 rounded-full opacity-20"
            :class="getColorClasses(idx, 'location').circle"
          ></div>
        </div>
      </div>
      <p
        v-if="!data?.avg_price_by_county?.length"
        class="text-center text-gray-500 dark:text-gray-400 text-sm mt-6 py-4"
      >
        Nincs elegendő adat a kiválasztott szűrőkkel.
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Map as MapboxMap, Marker, MapMouseEvent, GeoJSONSource, GeoJSONFeature } from 'mapbox-gl';
import type { LocationsData, LocationItem } from '~/composables/useReports';
import { formatPrice, getPercentage, getColorClasses } from '~/utils/reportHelpers';

const props = defineProps<{
  data: LocationsData | null;
  avgPriceListingType: string;
  avgPriceCategoryId: string;
}>();

const emit = defineEmits<{
  'update:avgPriceListingType': [value: string];
  'update:avgPriceCategoryId': [value: string];
}>();

const { $mapboxgl } = useNuxtApp();

const mapContainer = ref<HTMLElement | null>(null);
const mapLoaded = ref(false);
let map: MapboxMap | null = null;
let markers: Marker[] = [];

const maxCountyCount = computed(() => {
  if (!props.data?.by_county) return 1;
  return Math.max(...props.data.by_county.map((c) => c.count));
});

function initMap() {
  if (!mapContainer.value || !$mapboxgl || map) return;

  map = new $mapboxgl.Map({
    container: mapContainer.value,
    style: 'mapbox://styles/mapbox/light-v11',
    center: [19.5, 47.1],
    zoom: 6,
  });

  map.on('load', () => {
    mapLoaded.value = true;
    setupClusterLayers();
    updateMapMarkers();
  });

  map.addControl(new $mapboxgl.NavigationControl(), 'top-right');
}

function setupClusterLayers() {
  if (!map) return;

  map.addSource('estates', {
    type: 'geojson',
    data: { type: 'FeatureCollection', features: [] },
    cluster: true,
    clusterMaxZoom: 14,
    clusterRadius: 60,
    clusterProperties: { totalCount: ['+', ['get', 'count']] },
  });

  map.addLayer({
    id: 'clusters',
    type: 'circle',
    source: 'estates',
    filter: ['has', 'point_count'],
    paint: {
      'circle-color': '#3b82f6',
      'circle-radius': ['step', ['get', 'totalCount'], 20, 50, 25, 100, 30, 200, 35, 500, 45],
      'circle-stroke-width': 3,
      'circle-stroke-color': '#ffffff',
    },
  });

  map.addLayer({
    id: 'cluster-count',
    type: 'symbol',
    source: 'estates',
    filter: ['has', 'point_count'],
    layout: {
      'text-field': ['number-format', ['get', 'totalCount'], {}],
      'text-font': ['DIN Pro Medium', 'Arial Unicode MS Bold'],
      'text-size': 12,
    },
    paint: { 'text-color': '#ffffff' },
  });

  map.addLayer({
    id: 'unclustered-point',
    type: 'circle',
    source: 'estates',
    filter: ['!', ['has', 'point_count']],
    paint: {
      'circle-color': '#3b82f6',
      'circle-radius': ['interpolate', ['linear'], ['get', 'count'], 1, 18, 50, 24, 100, 30, 300, 40],
      'circle-stroke-width': 3,
      'circle-stroke-color': '#ffffff',
    },
  });

  map.addLayer({
    id: 'unclustered-count',
    type: 'symbol',
    source: 'estates',
    filter: ['!', ['has', 'point_count']],
    layout: {
      'text-field': ['number-format', ['get', 'count'], {}],
      'text-font': ['DIN Pro Medium', 'Arial Unicode MS Bold'],
      'text-size': 11,
    },
    paint: { 'text-color': '#ffffff' },
  });

  map.on('click', 'clusters', (e: MapMouseEvent & { features?: GeoJSONFeature[] }) => {
    const features = map!.queryRenderedFeatures(e.point, { layers: ['clusters'] });
    const clusterId = features[0].properties?.cluster_id;
    const source = map!.getSource('estates') as GeoJSONSource;
    (
      source as GeoJSONSource & {
        getClusterExpansionZoom: (id: number, cb: (err: unknown, zoom: number) => void) => void;
      }
    ).getClusterExpansionZoom(clusterId, (err: unknown, zoom: number) => {
      if (err) return;
      const geometry = features[0].geometry as GeoJSON.Point;
      map!.easeTo({ center: geometry.coordinates as [number, number], zoom });
    });
  });

  map.on('click', 'unclustered-point', (e: MapMouseEvent & { features?: GeoJSONFeature[] }) => {
    const featureProps = e.features?.[0].properties;
    const geometry = e.features?.[0].geometry as GeoJSON.Point;
    const coords = geometry.coordinates.slice();
    new $mapboxgl.Popup()
      .setLngLat(coords)
      .setHTML(
        `<div style="padding:8px"><strong>${featureProps?.name}</strong><br/>${featureProps?.count} ingatlan</div>`,
      )
      .addTo(map!);
  });

  map.on('mouseenter', 'clusters', () => {
    map!.getCanvas().style.cursor = 'pointer';
  });
  map.on('mouseleave', 'clusters', () => {
    map!.getCanvas().style.cursor = '';
  });
  map.on('mouseenter', 'unclustered-point', () => {
    map!.getCanvas().style.cursor = 'pointer';
  });
  map.on('mouseleave', 'unclustered-point', () => {
    map!.getCanvas().style.cursor = '';
  });
}

function updateMapMarkers() {
  if (!map || !props.data) return;
  const source = map.getSource('estates') as GeoJSONSource;
  if (!source) return;

  const dataSource = props.data.map_points?.length ? props.data.map_points : props.data.by_county;
  if (!dataSource) return;

  const features = dataSource
    .filter((item: LocationItem) => item.lng && item.lat)
    .map((item: LocationItem) => ({
      type: 'Feature' as const,
      properties: { name: item.name, count: item.count },
      geometry: { type: 'Point' as const, coordinates: [item.lng, item.lat] },
    }));

  source.setData({ type: 'FeatureCollection', features });
}

function destroyMap() {
  markers.forEach((marker) => marker.remove());
  markers = [];
  if (map) {
    map.remove();
    map = null;
    mapLoaded.value = false;
  }
}

watch(
  () => props.data,
  () => {
    if (map) nextTick(() => updateMapMarkers());
  },
  { deep: true },
);

onMounted(() => {
  nextTick(() => initMap());
});

onUnmounted(() => {
  destroyMap();
});
</script>
