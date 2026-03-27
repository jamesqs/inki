<template>
  <div>
    <!-- Conversational Voice Component (Fullscreen) -->
    <VoiceConversation @conversation-complete="handleConversationComplete" />

    <!-- Results Modal (shown after conversation) -->
    <div
      v-if="collectedData"
      class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
    >
      <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[80vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b px-6 py-4 flex items-center justify-between">
          <h2 class="text-2xl font-bold">Conversation Results</h2>
          <button class="text-gray-500 hover:text-gray-700" @click="collectedData = null">
            <UIcon name="i-heroicons-x-mark" class="w-6 h-6" />
          </button>
        </div>

        <div class="p-6 space-y-4">
          <!-- Category Info -->
          <div v-if="collectedData.category" class="bg-blue-50 rounded-lg shadow p-4 border border-blue-200">
            <h3 class="text-lg font-semibold text-blue-900 mb-2">Property Category:</h3>
            <p class="text-blue-800">{{ collectedData.category.name }}</p>
          </div>

          <!-- Formatted Data -->
          <div v-if="collectedData.formatted" class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">📋 Collected Information:</h2>

            <div class="space-y-4">
              <div v-if="collectedData.formatted.location" class="border-l-4 border-green-500 pl-4">
                <span class="text-sm text-gray-600">Location</span>
                <p class="font-medium text-gray-900">{{ collectedData.formatted.location }}</p>
              </div>

              <div v-if="collectedData.formatted.type" class="border-l-4 border-blue-500 pl-4">
                <span class="text-sm text-gray-600">Property Type</span>
                <p class="font-medium text-gray-900">{{ collectedData.formatted.type }}</p>
              </div>

              <div
                v-if="collectedData.formatted.attributes && Object.keys(collectedData.formatted.attributes).length > 0"
                class="mt-4"
              >
                <h3 class="text-lg font-semibold mb-3">Property Details:</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                  <div
                    v-for="(value, attrId) in collectedData.formatted.attributes"
                    :key="attrId"
                    class="bg-gray-50 rounded p-3 border border-gray-200"
                  >
                    <span class="text-xs text-gray-600">Attribute ID: {{ attrId }}</span>
                    <p class="font-medium text-gray-900 mt-1">{{ value }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Conversation History -->
          <div
            v-if="collectedData.history && collectedData.history.length > 0"
            class="bg-gray-50 rounded-lg shadow p-6"
          >
            <h3 class="text-lg font-semibold mb-4">💬 Conversation History:</h3>
            <div class="space-y-3">
              <div v-for="(item, index) in collectedData.history" :key="index" class="bg-white rounded p-3 border">
                <p class="text-sm text-purple-700 font-medium">Q: {{ item.question }}</p>
                <p class="text-sm text-gray-900 mt-1">A: {{ item.answer || '(skipped)' }}</p>
              </div>
            </div>
          </div>

          <!-- Raw Data -->
          <details class="bg-white rounded-lg shadow p-4">
            <summary class="cursor-pointer text-sm font-medium text-gray-700">🐛 View Raw JSON Data</summary>
            <pre class="mt-4 bg-gray-100 p-4 rounded overflow-auto text-xs">{{
              JSON.stringify(collectedData, null, 2)
            }}</pre>
          </details>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const collectedData = ref(null)

const handleConversationComplete = (data) => {
  collectedData.value = data
}
</script>
