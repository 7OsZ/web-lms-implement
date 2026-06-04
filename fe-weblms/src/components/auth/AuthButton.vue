<script setup lang="ts">
defineProps<{
  label: string
  loading?: boolean
  disabled?: boolean
}>()
</script>

<template>
  <button
    type="submit"
    class="w-full max-w-65 h-10 rounded-lg bg-blue-950 text-white font-medium transition disabled:opacity-60 disabled:cursor-not-allowed flex items-center justify-center gap-2"
    :disabled="disabled || loading"
  >
    <!-- Spinner -->
    <svg
      v-if="loading"
      class="size-4 animate-spin text-white"
      xmlns="http://www.w3.org/2000/svg"
      fill="none"
      viewBox="0 0 24 24"
    >
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
      <path
        class="opacity-75"
        fill="currentColor"
        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
      />
    </svg>
    {{ label }}
  </button>
</template>
