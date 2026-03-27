<template>
  <div class="grid grid-cols-12 w-full gap-6 animate-pulse">
    <!-- Left Column -->
    <div class="col-span-12 lg:col-span-5">
      <div class="space-y-6">
        <!-- Breadcrumb skeleton -->
        <div class="flex space-x-2">
          <div class="h-4 bg-gray-200 rounded w-16" />
          <div class="h-4 bg-gray-200 rounded w-1" />
          <div class="h-4 bg-gray-200 rounded w-24" />
          <div class="h-4 bg-gray-200 rounded w-1" />
          <div class="h-4 bg-gray-200 rounded w-32" />
        </div>

        <!-- Title skeleton -->
        <div class="space-y-3">
          <div class="h-8 bg-gray-200 rounded w-3/4" />
          <div class="h-6 bg-gray-200 rounded w-1/2" />
        </div>

        <!-- Location skeleton -->
        <div class="flex items-center space-x-2">
          <div class="h-5 w-5 bg-gray-200 rounded" />
          <div class="h-4 bg-gray-200 rounded w-48" />
        </div>

        <!-- Price skeleton -->
        <div class="h-10 bg-gray-200 rounded w-40" />

        <!-- Key features skeleton -->
        <div class="grid grid-cols-3 gap-4">
          <div class="h-20 bg-gray-200 rounded" />
          <div class="h-20 bg-gray-200 rounded" />
          <div class="h-20 bg-gray-200 rounded" />
        </div>

        <!-- Description skeleton -->
        <div class="space-y-2">
          <div class="h-4 bg-gray-200 rounded w-full" />
          <div class="h-4 bg-gray-200 rounded w-full" />
          <div class="h-4 bg-gray-200 rounded w-3/4" />
          <div class="h-4 bg-gray-200 rounded w-full" />
          <div class="h-4 bg-gray-200 rounded w-5/6" />
        </div>

        <!-- Attributes skeleton -->
        <div class="grid grid-cols-2 gap-4">
          <div class="h-12 bg-gray-200 rounded" />
          <div class="h-12 bg-gray-200 rounded" />
          <div class="h-12 bg-gray-200 rounded" />
          <div class="h-12 bg-gray-200 rounded" />
          <div class="h-12 bg-gray-200 rounded" />
          <div class="h-12 bg-gray-200 rounded" />
        </div>

        <!-- Owner card skeleton -->
        <div class="h-48 bg-gray-200 rounded-lg" />
      </div>
    </div>

    <!-- Right Column - Gallery -->
    <div class="col-span-12 lg:col-span-7">
      <div class="sticky top-4 space-y-4">
        <!-- Main image skeleton -->
        <div class="h-96 bg-gray-200 rounded-xl" />

        <!-- Thumbnail skeleton -->
        <div class="grid grid-cols-5 gap-2">
          <div class="h-20 bg-gray-200 rounded" />
          <div class="h-20 bg-gray-200 rounded" />
          <div class="h-20 bg-gray-200 rounded" />
          <div class="h-20 bg-gray-200 rounded" />
          <div class="h-20 bg-gray-200 rounded" />
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
@keyframes pulse {
  0%,
  100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
