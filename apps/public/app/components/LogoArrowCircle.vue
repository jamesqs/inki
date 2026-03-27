<template>
  <svg :width="size" :height="size" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <!-- Define the arrow as a mask -->
      <mask :id="maskId">
        <!-- White circle (will show) -->
        <circle cx="100" cy="100" r="100" fill="white" />
        <!-- Black arrow (will hide/cut out) - positioned and scaled in center -->
        <g :transform="arrowTransform">
          <path
            d="M5.89861 85.4411C-0.756873 78.4822 -0.756869 67.5178 5.89861 60.5589L58.2416 5.82927C69.4597 -5.90027 89.25 2.03999 89.25 18.2704L89.25 127.73C89.25 143.96 69.4597 151.9 58.2416 140.171L5.89861 85.4411Z"
            fill="black"
          />
        </g>
      </mask>
    </defs>

    <!-- Circle with arrow cutout -->
    <circle cx="100" cy="100" r="100" :fill="colorValue" :mask="`url(#${maskId})`" />
  </svg>
</template>

<script setup>
import { computed, getCurrentInstance } from 'vue'

// Generate unique mask ID to avoid conflicts
// Use instance-based ID that's stable across SSR/client

const props = defineProps({
  color: {
    type: String,
    default: 'blue',
    validator: (value) => ['blue', 'red', 'white'].includes(value),
  },
  size: {
    type: String,
    default: '64px',
  },
  rotation: {
    type: Number,
    default: 0,
    validator: (value) => [0, 90, 180, 270].includes(value),
  },
})

const colorValue = computed(() => {
  const colors = {
    blue: '#7199BA',
    red: '#B02929',
    white: '#ffffff',
  }
  return colors[props.color]
})
const instance = getCurrentInstance()
const maskId = `arrow-mask-${instance?.uid || Math.random().toString(36).substr(2, 9)}`

// Transform to center and rotate the arrow
const arrowTransform = computed(() => {
  // Original arrow viewBox is 90x146
  // Center it in 200x200 viewBox and scale it to 60% size
  const scale = 0.6
  const arrowWidth = 90
  const arrowHeight = 146

  // Calculate the center position
  const centerX = 100 // center of 200x200 viewBox
  const centerY = 100

  // Calculate arrow's own center
  const arrowCenterX = arrowWidth / 2
  const arrowCenterY = arrowHeight / 2

  // First translate to center, then scale, then rotate around arrow center
  if (props.rotation !== 0) {
    return `translate(${centerX}, ${centerY}) scale(${scale}) rotate(${props.rotation}, 0, 0) translate(-${arrowCenterX}, -${arrowCenterY})`
  }

  return `translate(${centerX}, ${centerY}) scale(${scale}) translate(-${arrowCenterX}, -${arrowCenterY})`
})
</script>
