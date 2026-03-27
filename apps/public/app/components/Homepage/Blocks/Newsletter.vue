<template>
  <section class="w-full my-16">
    <div class="bg-gray-900 text-white rounded-3xl p-12 text-center">
      <h2 class="text-4xl font-black mb-4">{{ title }}</h2>
      <p class="text-xl mb-8">{{ subtitle }}</p>
      <form class="max-w-md mx-auto flex gap-4" @submit.prevent="handleSubmit">
        <input
          v-model="email"
          type="email"
          :placeholder="placeholder"
          class="flex-1 px-6 py-4 rounded-xl text-black"
          required
        />
        <button
          type="submit"
          class="bg-primary hover:bg-primary-dark text-white font-bold px-8 py-4 rounded-xl transition-colors"
        >
          Feliratkozás
        </button>
      </form>
    </div>
  </section>
</template>

<script setup lang="ts">
interface NewsletterSettings {
  title?: string
  subtitle?: string
  placeholder?: string
}

const props = defineProps<{
  settings?: NewsletterSettings
}>()

const title = computed(() => props.settings?.title || 'Iratkozz fel hírlevelünkre!')
const subtitle = computed(
  () => props.settings?.subtitle || 'Értesülj elsőként az új ingatlanokról és különleges ajánlatokról.'
)
const placeholder = computed(() => props.settings?.placeholder || 'Email címed')

const email = ref('')

const handleSubmit = () => {
  // TODO: Implement newsletter subscription API call
  email.value = ''
}
</script>
