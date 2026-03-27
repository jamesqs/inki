<template>
  <div :class="containerClass">
    <div v-if="title" class="mb-4">
      <h3 class="text-lg font-semibold text-gray-900">{{ title }}</h3>
      <p v-if="subtitle" class="text-sm text-gray-600 mt-1">{{ subtitle }}</p>
    </div>
    <div class="relative" :style="{ height: height }">
      <canvas ref="chartCanvas"></canvas>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch, onBeforeUnmount } from 'vue';
import { Chart, BarController, BarElement, LinearScale, CategoryScale, Title, Tooltip, Legend } from 'chart.js';

// Register Chart.js components
Chart.register(BarController, BarElement, LinearScale, CategoryScale, Title, Tooltip, Legend);

interface Dataset {
  label: string;
  data: number[];
  backgroundColor?: string;
  borderColor?: string;
  borderWidth?: number;
}

interface Props {
  title?: string;
  subtitle?: string;
  labels: string[];
  datasets: Dataset[];
  height?: string;
  variant?: 'blue' | 'green' | 'purple' | 'orange' | 'red' | 'multi';
  horizontal?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  title: undefined,
  subtitle: undefined,
  height: '300px',
  variant: 'blue',
  horizontal: false,
});

const chartCanvas = ref<HTMLCanvasElement | null>(null);
let chartInstance: Chart | null = null;

const containerClass = computed(() => {
  return 'bg-white rounded-2xl border border-gray-200 p-6';
});

const colorSchemes = {
  blue: {
    background: 'rgba(59, 130, 246, 0.8)',
    border: 'rgb(59, 130, 246)',
  },
  green: {
    background: 'rgba(34, 197, 94, 0.8)',
    border: 'rgb(34, 197, 94)',
  },
  purple: {
    background: 'rgba(168, 85, 247, 0.8)',
    border: 'rgb(168, 85, 247)',
  },
  orange: {
    background: 'rgba(249, 115, 22, 0.8)',
    border: 'rgb(249, 115, 22)',
  },
  red: {
    background: 'rgba(239, 68, 68, 0.8)',
    border: 'rgb(239, 68, 68)',
  },
  multi: {
    colors: [
      { background: 'rgba(59, 130, 246, 0.8)', border: 'rgb(59, 130, 246)' },
      { background: 'rgba(34, 197, 94, 0.8)', border: 'rgb(34, 197, 94)' },
      { background: 'rgba(168, 85, 247, 0.8)', border: 'rgb(168, 85, 247)' },
      { background: 'rgba(249, 115, 22, 0.8)', border: 'rgb(249, 115, 22)' },
      { background: 'rgba(239, 68, 68, 0.8)', border: 'rgb(239, 68, 68)' },
    ],
  },
};

const createChart = () => {
  if (!chartCanvas.value) return;

  // Destroy existing chart
  if (chartInstance) {
    chartInstance.destroy();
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
      backgroundColor: dataset.backgroundColor || colors.background,
      borderColor: dataset.borderColor || colors.border,
      borderWidth: dataset.borderWidth || 0,
      borderRadius: 6,
      barThickness: 'flex',
      maxBarThickness: 50,
    };
  });

  chartInstance = new Chart(chartCanvas.value, {
    type: 'bar',
    data: {
      labels: props.labels,
      datasets: formattedDatasets,
    },
    options: {
      indexAxis: props.horizontal ? 'y' : 'x',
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
            display: props.horizontal,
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
            display: !props.horizontal,
            color: 'rgba(0, 0, 0, 0.05)',
          },
          ticks: {
            font: {
              size: 11,
            },
          },
        },
      },
    },
  });
};

onMounted(() => {
  createChart();
});

watch(
  () => [props.labels, props.datasets, props.horizontal],
  () => {
    createChart();
  },
  { deep: true },
);

onBeforeUnmount(() => {
  if (chartInstance) {
    chartInstance.destroy();
  }
});
</script>
