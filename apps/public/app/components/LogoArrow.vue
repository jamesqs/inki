<template>
  <svg viewBox="0 0 90 146" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path
      d="M5.89861 85.4411C-0.756873 78.4822 -0.756869 67.5178 5.89861 60.5589L58.2416 5.82927C69.4597 -5.90027 89.25 2.03999 89.25 18.2704L89.25 127.73C89.25 143.96 69.4597 151.9 58.2416 140.171L5.89861 85.4411Z"
      :fill="colorValue"
    />
  </svg>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  color: {
    type: String,
    default: 'blue',
    validator: (value) => ['blue', 'red', 'white'].includes(value),
  },
})

const colorValue = computed(() => {
  const colors = {
    blue: '#7199BA',
    red: '#B02929',
    white: '#FFFFFF',
  }
  return colors[props.color]
})
</script>
