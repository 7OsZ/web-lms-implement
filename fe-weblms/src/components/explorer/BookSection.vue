<script setup lang="ts">
import BookCard from '@/components/books/BookCard.vue'
import type { Book } from '@/types/books'

defineProps<{
  title: string
  seeAllTo: string
  books: Book[]
  isLoading?: boolean
  errorMessage?: string
  showRank?: boolean
}>()
</script>

<template>
  <section class="w-full">
    <!-- Header -->
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-lg font-semibold text-gray-900">{{ title }}</h2>
      <RouterLink :to="seeAllTo" class="text-sm font-light text-blue-900 hover:underline">
        View All →
      </RouterLink>
    </div>

    <!-- Loading skeleton -->
    <div v-if="isLoading" class="flex gap-3 overflow-hidden pb-1">
      <div
        v-for="item in 5"
        :key="item"
        class="h-64 w-40 shrink-0 animate-pulse rounded-xl bg-gray-100"
      />
    </div>

    <!-- Error -->
    <p v-else-if="errorMessage" class="text-sm text-red-500">{{ errorMessage }}</p>

    <!-- Horizontal scroll row -->
    <div
      v-else
      class="-mx-4 flex gap-3 overflow-x-auto px-4 pb-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:mx-0 lg:flex-wrap lg:overflow-visible lg:px-0 lg:gap-4"
    >
      <BookCard v-for="book in books" :key="book.id" :book="book" />
    </div>
  </section>
</template>
