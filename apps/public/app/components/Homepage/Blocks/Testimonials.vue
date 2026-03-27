<template>
  <section class="w-full my-16">
    <div class="flex mb-8 justify-center">
      <h2 class="text-3xl urbanist font-black text-center">Mit mondanak ügyfeleink?</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div v-for="(testimonial, index) in testimonials" :key="index" class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-center mb-4">
          <div class="w-12 h-12 rounded-full bg-gray-200 mr-4 overflow-hidden">
            <img
              v-if="testimonial.avatar"
              :src="testimonial.avatar"
              :alt="testimonial.name"
              class="w-full h-full object-cover"
            />
          </div>
          <div>
            <div class="font-bold">{{ testimonial.name }}</div>
            <div v-if="testimonial.rating" class="flex text-yellow-500">
              <span v-for="n in testimonial.rating" :key="n">★</span>
            </div>
          </div>
        </div>
        <p class="text-gray-600 italic">"{{ testimonial.text }}"</p>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
interface Testimonial {
  name: string
  text: string
  avatar?: string
  rating?: number
}

interface TestimonialsSettings {
  testimonials?: Testimonial[]
}

const props = defineProps<{
  settings?: TestimonialsSettings
}>()

const defaultTestimonials = [
  {
    name: 'Kiss Anna',
    text: 'Kiváló szolgáltatás, gyorsan megtaláltam álmaim otthonát!',
    rating: 5,
  },
  {
    name: 'Nagy Péter',
    text: 'Professzionális csapat, minden lépésben segítettek.',
    rating: 5,
  },
  {
    name: 'Szabó Márta',
    text: 'Átlátható, gyors és megbízható ügyintézés. Csak ajánlani tudom!',
    rating: 5,
  },
]

const testimonials = computed(() => props.settings?.testimonials || defaultTestimonials)
</script>
