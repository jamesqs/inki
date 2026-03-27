<template>
  <div class="relative" :style="{ height }">
    <canvas ref="canvasRef"></canvas>
  </div>
</template>

<script setup lang="ts">
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

interface Dataset {
  label: string;
  data: number[];
  fill?: boolean;
}

const props = withDefaults(
  defineProps<{
    labels: string[];
    datasets: Dataset[];
    variant?: 'blue' | 'green' | 'purple' | 'orange';
    height?: string;
  }>(),
  {
    variant: 'blue',
    height: undefined,
  },
);

const canvasRef = ref<HTMLCanvasElement | null>(null);
const chartInstance = ref<Chart | null>(null);
const { isDark } = useTheme();

const colorMap = {
  blue: { bg: 'rgba(59, 130, 246, 0.1)', border: 'rgb(59, 130, 246)' },
  green: { bg: 'rgba(34, 197, 94, 0.1)', border: 'rgb(34, 197, 94)' },
  purple: { bg: 'rgba(168, 85, 247, 0.1)', border: 'rgb(168, 85, 247)' },
  orange: { bg: 'rgba(249, 115, 22, 0.1)', border: 'rgb(249, 115, 22)' },
};

const createChart = () => {
  if (!canvasRef.value) return;

  const ctx = canvasRef.value.getContext('2d');
  if (!ctx) return;

  if (chartInstance.value) {
    chartInstance.value.destroy();
  }

  const color = colorMap[props.variant || 'blue'];
  const textColor = isDark.value ? '#9CA3AF' : '#6B7280';
  const gridColor = isDark.value ? 'rgba(75, 85, 99, 0.3)' : 'rgba(229, 231, 235, 1)';

  chartInstance.value = new Chart(ctx, {
    type: 'line',
    data: {
      labels: props.labels,
      datasets: props.datasets.map((ds) => ({
        label: ds.label,
        data: ds.data,
        fill: ds.fill ?? true,
        backgroundColor: color.bg,
        borderColor: color.border,
        borderWidth: 2,
        tension: 0.4,
        pointBackgroundColor: color.border,
        pointBorderColor: isDark.value ? '#1F2937' : '#FFFFFF',
        pointBorderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6,
      })),
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false,
        },
        tooltip: {
          backgroundColor: isDark.value ? '#374151' : '#FFFFFF',
          titleColor: isDark.value ? '#F9FAFB' : '#111827',
          bodyColor: isDark.value ? '#D1D5DB' : '#4B5563',
          borderColor: isDark.value ? '#4B5563' : '#E5E7EB',
          borderWidth: 1,
          padding: 12,
          cornerRadius: 8,
        },
      },
      scales: {
        x: {
          grid: {
            display: false,
          },
          ticks: {
            color: textColor,
          },
        },
        y: {
          grid: {
            color: gridColor,
          },
          ticks: {
            color: textColor,
          },
          beginAtZero: true,
        },
      },
    },
  });
};

watch(() => props.datasets, createChart, { deep: true });
watch(() => props.labels, createChart, { deep: true });
watch(isDark, createChart);

onMounted(() => {
  createChart();
});

onBeforeUnmount(() => {
  if (chartInstance.value) {
    chartInstance.value.destroy();
  }
});
</script>
