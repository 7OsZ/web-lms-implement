<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { wishlistService } from '@/services/wishlistService'
import { useBorrowStore } from '@/stores/borrow.store'
import type { Book } from '@/types/books'
import { HeartIcon, CheckIcon } from '@heroicons/vue/24/outline'
import { HeartIcon as HeartSolidIcon } from '@heroicons/vue/24/solid'
import PageHeader from '@/components/layout/PageHeader.vue'

const { isSelected, isFull, toggle } = useBorrowStore()

const books = ref<Book[]>([])
const isLoading = ref(false)
const error = ref('')
const removingIds = ref<Set<number>>(new Set())

onMounted(async () => {
  try {
    isLoading.value = true
    books.value = await wishlistService.getWishlist()
  } catch {
    error.value = 'Failed to load wishlist.'
  } finally {
    isLoading.value = false
  }
})

async function removeFromWishlist(book: Book) {
  removingIds.value.add(book.id)
  try {
    await wishlistService.toggle(book.id)
    books.value = books.value.filter((b) => b.id !== book.id)
  } catch {
    // ignore
  } finally {
    removingIds.value.delete(book.id)
  }
}

function handleSelect(book: Book) {
  if (!book.is_available) return
  toggle(book)
}
</script>

<template>
  <AppLayout>
    <div class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="mb-5 flex items-center justify-between">
        <PageHeader
          title="Wishlist"
          subtitle="Manage books you saved for later."
          back-label="Back to Home"
          fallback-path="/"
        />
        <span
          v-if="books.length"
          class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700"
        >
          {{ books.length }} book{{ books.length !== 1 ? 's' : '' }}
        </span>
      </div>

      <!-- Loading -->
      <div v-if="isLoading" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div v-for="i in 4" :key="i" class="h-28 animate-pulse rounded-xl bg-gray-100" />
      </div>

      <!-- Error -->
      <p v-else-if="error" class="text-sm text-red-500">{{ error }}</p>

      <!-- Empty -->
      <div
        v-else-if="!books.length"
        class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-16 text-center"
      >
        <HeartIcon class="mx-auto mb-3 size-10 text-gray-300" />
        <p class="text-sm font-medium text-gray-500">Your wishlist is empty.</p>
        <RouterLink to="/search" class="mt-2 inline-block text-xs text-blue-900 hover:underline">
          Browse books →
        </RouterLink>
      </div>

      <!-- Grid: 1 col mobile, 2 col sm+ -->
      <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div
          v-for="book in books"
          :key="book.id"
          class="flex items-center gap-3 rounded-xl border bg-white px-4 py-3 shadow-xs transition-all"
          :class="isSelected(book.id) ? 'border-blue-400 shadow-blue-50' : 'border-gray-100'"
        >
          <!-- Cover -->
          <RouterLink :to="`/books/${book.slug}`" class="shrink-0">
            <div class="w-12 h-16 overflow-hidden rounded-lg bg-gray-200">
              <img
                v-if="book.cover_image"
                :src="book.cover_image"
                :alt="book.title"
                class="w-full h-full object-cover"
              />
            </div>
          </RouterLink>

          <!-- Info -->
          <div class="min-w-0 flex-1">
            <RouterLink :to="`/books/${book.slug}`">
              <h3
                class="text-sm font-semibold text-gray-800 line-clamp-1 hover:text-blue-900 transition"
              >
                {{ book.title }}
              </h3>
            </RouterLink>
            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ book.author }}</p>
            <p
              class="mt-1 text-xs font-medium"
              :class="book.is_available ? 'text-green-600' : 'text-red-500'"
            >
              {{ book.availability_label }}
            </p>
          </div>

          <!-- Actions -->
          <div class="flex shrink-0 flex-col items-end gap-2">
            <!-- Select button -->
            <button
              type="button"
              class="flex h-8 w-20 items-center justify-center rounded-lg text-xs font-medium transition-all"
              :class="
                isSelected(book.id)
                  ? 'bg-blue-600 text-white'
                  : book.is_available && !isFull
                    ? 'bg-blue-900 text-white hover:bg-blue-800'
                    : 'cursor-not-allowed bg-gray-100 text-gray-400'
              "
              :disabled="!book.is_available || (isFull && !isSelected(book.id))"
              @click="handleSelect(book)"
            >
              <CheckIcon v-if="isSelected(book.id)" class="mr-1 size-3.5 stroke-[2.5]" />
              {{ isSelected(book.id) ? 'Selected' : 'Select' }}
            </button>

            <!-- Remove from wishlist -->
            <button
              type="button"
              class="flex items-center gap-1 text-xs text-gray-400 transition hover:text-red-500"
              :disabled="removingIds.has(book.id)"
              @click="removeFromWishlist(book)"
            >
              <HeartSolidIcon class="size-3.5 text-red-400" />
              Remove
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
