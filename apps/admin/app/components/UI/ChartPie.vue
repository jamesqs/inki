<template>
  <div class="relative" :style="{ height }">
    <canvas ref="canvasRef"></canvas>
  </div>
</template>

<script setup lang="ts">
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const props = withDefaults(
  defineProps<{
    labels: string[];
    data: number[];
    variant?: 'pie' | 'doughnut';
    height?: string;
  }>(),
  {
    variant: 'pie',
    height: undefined,
  },
);

const canvasRef = ref<HTMLCanvasElement | null>(null);
const chartInstance = ref<Chart | null>(null);
const { isDark } = useTheme();

const colors = [
  'rgb(59, 130, 246)', // blue
  'rgb(34, 197, 94)', // green
  'rgb(168, 85, 247)', // purple
  'rgb(249, 115, 22)', // orange
  'rgb(236, 72, 153)', // pink
  'rgb(20, 184, 166)', // teal
  'rgb(245, 158, 11)', // amber
  'rgb(239, 68, 68)', // red
];

const createChart = () => {
  if (!canvasRef.value) return;

  const ctx = canvasRef.value.getContext('2d');
  if (!ctx) return;

  if (chartInstance.value) {
    chartInstance.value.destroy();
  }

  const textColor = isDark.value ? '#9CA3AF' : '#6B7280';

  chartInstance.value = new Chart(ctx, {
    type: props.variant === 'doughnut' ? 'doughnut' : 'pie',
    data: {
      labels: props.labels,
      datasets: [
        {
          data: props.data,
          backgroundColor: colors.slice(0, props.data.length),
          borderColor: isDark.value ? '#1F2937' : '#FFFFFF',
          borderWidth: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: textColor,
            padding: 16,
            usePointStyle: true,
            pointStyle: 'circle',
          },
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
      cutout: props.variant === 'doughnut' ? '60%' : 0,
    },
  });
};

watch(() => props.data, createChart, { deep: true });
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
