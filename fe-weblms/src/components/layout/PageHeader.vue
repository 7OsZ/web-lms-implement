<script setup lang="ts">
import { useRouter } from 'vue-router'
import { ArrowLeftIcon } from '@heroicons/vue/24/outline'

defineProps<{
  title: string
  subtitle?: string
  backTo?: string // optional: specific route, default = router.back()
}>()

const router = useRouter()

function goBack(backTo?: string) {
  if (backTo) {
    router.push(backTo)
  } else {
    // If there's history, go back; else fallback to home
    if (window.history.length > 1) {
      router.back()
    } else {
      router.push('/')
    }
  }
}
</script>

<template>
  <div class="mb-6 flex items-center gap-3">
    <button
      type="button"
      aria-label="Go back"
      class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 shadow-xs transition hover:border-gray-300 hover:text-gray-800"
      @click="goBack(backTo)"
    >
      <ArrowLeftIcon class="size-4" />
    </button>
    <div class="min-w-0">
      <h1 class="text-xl font-bold text-gray-900 truncate">{{ title }}</h1>
      <p v-if="subtitle" class="mt-0.5 text-sm text-gray-400">{{ subtitle }}</p>
    </div>
    <!-- Slot for right-side actions e.g. badge/button -->
    <div v-if="$slots.actions" class="ml-auto shrink-0">
      <slot name="actions" />
    </div>
  </div>
</template>
