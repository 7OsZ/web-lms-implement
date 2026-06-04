<script setup lang="ts">
import { onMounted, ref } from 'vue'
import BookSection from '@/components/explorer/BookSection.vue'
import { bookService } from '@/services/bookService'
import type { Book } from '@/types/books'

const books = ref<Book[]>([])
const isLoading = ref(false)
const errorMessage = ref('')

onMounted(async () => {
  try {
    isLoading.value = true
    books.value = await bookService.getPopularBooks()
  } catch {
    errorMessage.value = 'Failed to load popular books'
  } finally {
    isLoading.value = false
  }
})
</script>

<template>
  <BookSection
    title="Popular"
    see-all-to="/search?sort=popular"
    :books="books"
    :is-loading="isLoading"
    :error-message="errorMessage"
    :show-rank="true"
  />
</template>
