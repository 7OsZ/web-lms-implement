<script setup lang="ts">
defineProps<{
  type?: string
  placeholder: string
}>()

const model = defineModel<string>()
</script>

<template>
  <input
    v-model="model"
    :type="type || 'text'"
    :placeholder="placeholder"
    class="flex-1 bg-transparent text-base font-normal text-black outline-none placeholder:text-gray-400"
  />
</template>
