<template>
  <div>
    <div v-if="hasData" class="relative" :style="{ height: height }">
      <canvas ref="chartCanvas"></canvas>
    </div>
    <div v-else class="flex items-center justify-center text-gray-400 dark:text-gray-500" :style="{ height: height }">
      <div class="text-center">
        <svg class="mx-auto h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.5"
            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
          />
        </svg>
        <p class="text-sm">Nincs megjeleníthető adat</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch, onBeforeUnmount, nextTick } from 'vue';
import {
  Chart,
  LineController,
  LineElement,
  PointElement,
  LinearScale,
  CategoryScale,
  Title,
  Tooltip,
  Legend,
  Filler,
} from 'chart.js';

// Register Chart.js components
Chart.register(LineController, LineElement, PointElement, LinearScale, CategoryScale, Title, Tooltip, Legend, Filler);

interface Dataset {
  label: string;
  data: number[];
  borderColor?: string;
  backgroundColor?: string;
  fill?: boolean;
  tension?: number;
}

interface Props {
  title?: string;
  subtitle?: string;
  labels: string[];
  datasets: Dataset[];
  height?: string;
  variant?: 'blue' | 'green' | 'purple' | 'orange' | 'red' | 'multi';
}

const props = withDefaults(defineProps<Props>(), {
  title: undefined,
  subtitle: undefined,
  height: '300px',
  variant: 'blue',
});

const chartCanvas = ref<HTMLCanvasElement | null>(null);
let chartInstance: Chart | null = null;

const hasData = computed(() => {
  return props.labels.length > 0 && props.datasets.some((d) => d.data && d.data.length > 0);
});

const colorSchemes = {
  blue: {
    border: 'rgb(59, 130, 246)',
    background: 'rgba(59, 130, 246, 0.1)',
  },
  green: {
    border: 'rgb(34, 197, 94)',
    background: 'rgba(34, 197, 94, 0.1)',
  },
  purple: {
    border: 'rgb(168, 85, 247)',
    background: 'rgba(168, 85, 247, 0.1)',
  },
  orange: {
    border: 'rgb(249, 115, 22)',
    background: 'rgba(249, 115, 22, 0.1)',
  },
  red: {
    border: 'rgb(239, 68, 68)',
    background: 'rgba(239, 68, 68, 0.1)',
  },
  multi: {
    colors: [
      { border: 'rgb(59, 130, 246)', background: 'rgba(59, 130, 246, 0.1)' },
      { border: 'rgb(34, 197, 94)', background: 'rgba(34, 197, 94, 0.1)' },
      { border: 'rgb(168, 85, 247)', background: 'rgba(168, 85, 247, 0.1)' },
      { border: 'rgb(249, 115, 22)', background: 'rgba(249, 115, 22, 0.1)' },
      { border: 'rgb(239, 68, 68)', background: 'rgba(239, 68, 68, 0.1)' },
    ],
  },
};

const createChart = () => {
  if (!chartCanvas.value || !hasData.value) return;

  const ctx = chartCanvas.value.getContext('2d');
  if (!ctx) return;

  // Destroy existing chart
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }

  // Apply colors to datasets
  const formattedDatasets = props.datasets.map((dataset, index) => {
    let colors;
    if (props.variant === 'multi') {
      const colorIndex = index % colorSchemes.multi.colors.length;
      colors = colorSchemes.multi.colors[colorIndex];
    } else {
      colors = colorSchemes[props.variant];
    }

    return {
      label: dataset.label,
      data: dataset.data,
      borderColor: dataset.borderColor || colors.border,
      backgroundColor: dataset.backgroundColor || colors.background,
      fill: dataset.fill !== undefined ? dataset.fill : true,
      tension: dataset.tension !== undefined ? dataset.tension : 0.4,
      borderWidth: 2,
      pointRadius: 4,
      pointHoverRadius: 6,
    };
  });

  chartInstance = new Chart(chartCanvas.value, {
    type: 'line',
    data: {
      labels: props.labels,
      datasets: formattedDatasets,
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: props.datasets.length > 1,
          position: 'bottom',
          labels: {
            padding: 15,
            usePointStyle: true,
            font: {
              size: 12,
            },
          },
        },
        tooltip: {
          mode: 'index',
          intersect: false,
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          padding: 12,
          cornerRadius: 8,
          titleFont: {
            size: 13,
            weight: 'bold',
          },
          bodyFont: {
            size: 12,
          },
        },
      },
      scales: {
        x: {
          grid: {
            display: false,
          },
          ticks: {
            font: {
              size: 11,
            },
          },
        },
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)',
          },
          ticks: {
            font: {
              size: 11,
            },
          },
        },
      },
      interaction: {
        mode: 'nearest',
        axis: 'x',
        intersect: false,
      },
    },
  });
};

onMounted(() => {
  if (hasData.value) {
    nextTick(() => createChart());
  }
});

watch(
  [() => props.labels, () => props.datasets, hasData],
  () => {
    if (hasData.value) {
      nextTick(() => createChart());
    }
  },
  { deep: true },
);

onBeforeUnmount(() => {
  if (chartInstance) {
    chartInstance.destroy();
  }
});
</script>
