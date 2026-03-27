<template>
  hello

  <button @click="showHello = true">show</button>
  <input v-model="user.name" type="text" />

  {{ nameField }}

  {{ showHello }}

  <div v-if="showHello">hello2</div>

  <DemoNew>aha</DemoNew>
</template>

<script setup>
const showHello = ref(false)
const nameField = ref(false)

// Middleware: Guest only (redirects authenticated users)
definePageMeta({
  layout: 'selling',
})
</script>
