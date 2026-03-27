<template>
  <div class="flex justify-between items-center text-white dark:from-primary-900 dark:to-primary-800 py-4 rounded-lg">
    <Heading class="text-primary">
      <slot name="heading"> </slot>
    </Heading>
    <div class="flex items-center space-x-3">
      <slot name="actions"></slot>
      <slot name="modal"></slot>
    </div>
  </div>
</template>
<script>
export default {
  name: 'PageHeading',
};
</script>
