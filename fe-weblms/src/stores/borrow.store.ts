import { ref, computed } from 'vue'
import type { Book } from '@/types/books'

// Module-level — shared across all components
const selectedBooks = ref<Book[]>([])

export function useBorrowStore() {
  const MAX = 3

  const count = computed(() => selectedBooks.value.length)
  const isFull = computed(() => selectedBooks.value.length >= MAX)

  function isSelected(bookId: number) {
    return selectedBooks.value.some((b) => b.id === bookId)
  }

  function toggle(book: Book) {
    if (isSelected(book.id)) {
      selectedBooks.value = selectedBooks.value.filter((b) => b.id !== book.id)
    } else {
      if (selectedBooks.value.length < MAX) {
        selectedBooks.value = [...selectedBooks.value, book]
      }
    }
  }

  function clear() {
    selectedBooks.value = []
  }

  return {
    selectedBooks,
    count,
    isFull,
    isSelected,
    toggle,
    clear,
  }
}
