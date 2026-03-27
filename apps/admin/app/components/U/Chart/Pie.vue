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
            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.5"
            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"
          />
        </svg>
        <p class="text-sm">Nincs megjeleníthető adat</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch, onBeforeUnmount, nextTick } from 'vue';
import { Chart, ArcElement, PieController, DoughnutController, Tooltip, Legend } from 'chart.js';

// Register Chart.js components
Chart.register(ArcElement, PieController, DoughnutController, Tooltip, Legend);

interface Props {
  title?: string;
  subtitle?: string;
  labels: string[];
  data: number[];
  height?: string;
  variant?: 'doughnut' | 'pie';
}

const props = withDefaults(defineProps<Props>(), {
  title: undefined,
  subtitle: undefined,
  height: '300px',
  variant: 'doughnut',
});

const chartCanvas = ref<HTMLCanvasElement | null>(null);
let chartInstance: Chart | null = null;

const hasData = computed(() => {
  return props.labels.length > 0 && props.data.length > 0 && props.data.some((v) => v > 0);
});

const colorPalette = [
  'rgba(59, 130, 246, 0.8)', // blue
  'rgba(34, 197, 94, 0.8)', // green
  'rgba(168, 85, 247, 0.8)', // purple
  'rgba(249, 115, 22, 0.8)', // orange
  'rgba(239, 68, 68, 0.8)', // red
  'rgba(236, 72, 153, 0.8)', // pink
  'rgba(14, 165, 233, 0.8)', // sky
  'rgba(132, 204, 22, 0.8)', // lime
  'rgba(234, 179, 8, 0.8)', // yellow
  'rgba(99, 102, 241, 0.8)', // indigo
];

const borderColorPalette = [
  'rgb(59, 130, 246)',
  'rgb(34, 197, 94)',
  'rgb(168, 85, 247)',
  'rgb(249, 115, 22)',
  'rgb(239, 68, 68)',
  'rgb(236, 72, 153)',
  'rgb(14, 165, 233)',
  'rgb(132, 204, 22)',
  'rgb(234, 179, 8)',
  'rgb(99, 102, 241)',
];

const createChart = () => {
  if (!chartCanvas.value || !hasData.value) return;

  const ctx = chartCanvas.value.getContext('2d');
  if (!ctx) return;

  // Destroy existing chart
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }

  // Generate background colors for each data point
  const backgroundColor = props.labels.map((_, index) => colorPalette[index % colorPalette.length]);

  const borderColor = props.labels.map((_, index) => borderColorPalette[index % borderColorPalette.length]);

  chartInstance = new Chart(chartCanvas.value, {
    type: props.variant === 'doughnut' ? 'doughnut' : 'pie',
    data: {
      labels: props.labels,
      datasets: [
        {
          data: props.data,
          backgroundColor,
          borderColor,
          borderWidth: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: true,
          position: 'right',
          labels: {
            padding: 15,
            usePointStyle: true,
            font: {
              size: 12,
            },
            generateLabels: (chart) => {
              const data = chart.data;
              if (data.labels && data.datasets.length) {
                return data.labels.map((label, i) => {
                  const value = data.datasets[0].data[i];
                  const total = (data.datasets[0].data as number[]).reduce((a, b) => a + b, 0);
                  const percentage = (((value as number) / total) * 100).toFixed(1);

                  return {
                    text: `${label}: ${percentage}%`,
                    fillStyle: backgroundColor[i],
                    hidden: false,
                    index: i,
                  };
                });
              }
              return [];
            },
          },
        },
        tooltip: {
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
          callbacks: {
            label: (context) => {
              const label = context.label || '';
              const value = context.parsed;
              const total = (context.dataset.data as number[]).reduce((a, b) => a + b, 0);
              const percentage = ((value / total) * 100).toFixed(1);
              return `${label}: ${value} (${percentage}%)`;
            },
          },
        },
      },
      cutout: props.variant === 'doughnut' ? '60%' : undefined,
    },
  });
};

onMounted(() => {
  if (hasData.value) {
    nextTick(() => createChart());
  }
});

watch(
  [() => props.labels, () => props.data, () => props.variant, hasData],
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
