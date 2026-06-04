<script setup lang="ts">
import { ref } from 'vue'
import type { Book } from '@/types/books'
import { HeartIcon, CheckIcon } from '@heroicons/vue/24/outline'
import { HeartIcon as HeartSolidIcon } from '@heroicons/vue/24/solid'
import { useBorrowStore } from '@/stores/borrow.store'
import { wishlistService } from '@/services/wishlistService'

const props = withDefaults(
  defineProps<{
    book: Book
    rank?: number
    variant?: 'scroll' | 'grid'
  }>(),
  { variant: 'scroll' },
)

const { isSelected, isFull, toggle } = useBorrowStore()

// Local wishlist state — optimistic update
const wishlisted = ref(props.book.is_wishlisted)
const wishlistLoading = ref(false)

async function toggleWishlist() {
  if (wishlistLoading.value) return
  wishlistLoading.value = true
  // Optimistic
  wishlisted.value = !wishlisted.value
  try {
    const result = await wishlistService.toggle(props.book.id)
    wishlisted.value = result.is_wishlisted
  } catch {
    // Revert on error
    wishlisted.value = !wishlisted.value
  } finally {
    wishlistLoading.value = false
  }
}

function handleSelect() {
  if (!props.book.is_available) return
  toggle(props.book)
}
</script>

<template>
  <article
    class="flex w-40 shrink-0 flex-col overflow-hidden rounded-xl bg-white shadow-sm outline-1 transition-all duration-200"
    :class="isSelected(book.id) ? 'outline-blue-500 shadow-blue-100 shadow-md' : 'outline-gray-100'"
  >
    <!-- Cover -->
    <RouterLink :to="`/books/${book.slug}`" class="block relative">
      <div class="relative h-44 w-full overflow-hidden bg-gray-200">
        <img
          :src="book.cover_image ?? undefined"
          :alt="book.title"
          class="w-full h-full object-cover"
        />

        <!-- Rank badge -->
        <div
          v-if="rank"
          class="absolute top-2 left-2 flex items-center gap-1 rounded-full bg-black/70 px-2 py-0.5"
        >
          <span class="text-xs">🔥</span>
          <span class="text-xs font-bold text-white">#{{ rank }}</span>
        </div>

        <!-- Out of stock badge -->
        <div
          v-if="!book.is_available"
          class="absolute top-2 right-2 rounded-full bg-red-500 px-2 py-0.5"
        >
          <span class="text-xs font-medium text-white">Out of stock</span>
        </div>

        <!-- Selected overlay checkmark -->
        <Transition
          enter-active-class="transition duration-150"
          enter-from-class="opacity-0 scale-90"
          enter-to-class="opacity-100 scale-100"
          leave-active-class="transition duration-100"
          leave-from-class="opacity-100 scale-100"
          leave-to-class="opacity-0 scale-90"
        >
          <div
            v-if="isSelected(book.id)"
            class="absolute inset-0 bg-blue-900/10 flex items-center justify-center"
          ></div>
        </Transition>
      </div>

      <!-- Title & Author -->
      <div class="px-3 pt-2 pb-1">
        <h3 class="line-clamp-2 text-sm font-medium leading-snug text-black">
          {{ book.title }}
        </h3>
        <p class="mt-0.5 truncate text-xs text-gray-400">
          {{ book.author }}
        </p>
      </div>
    </RouterLink>

    <!-- Bottom -->
    <div class="mt-auto px-3 pb-3">
      <p
        class="mb-2 truncate text-xs font-normal"
        :class="book.is_available ? 'text-green-600' : 'text-red-500'"
      >
        {{ book.availability_label }}
      </p>

      <div class="flex items-center justify-between gap-2">
        <!-- Select / Selected button -->
        <button
          type="button"
          class="flex h-8 flex-1 items-center justify-center rounded-md text-xs font-medium transition-all duration-150"
          :class="
            isSelected(book.id)
              ? 'bg-blue-600 text-white shadow-sm'
              : book.is_available && !isFull
                ? 'bg-blue-900 text-white hover:bg-blue-800'
                : book.is_available && isFull && !isSelected(book.id)
                  ? 'cursor-not-allowed bg-gray-100 text-gray-400'
                  : 'cursor-not-allowed bg-gray-100 text-gray-400'
          "
          :disabled="!book.is_available || (isFull && !isSelected(book.id))"
          @click.prevent="handleSelect"
        >
          <CheckIcon v-if="isSelected(book.id)" class="size-4 stroke-[2.5]" />
          <span v-else>Select</span>
        </button>

        <!-- Wishlist button -->
        <button
          type="button"
          aria-label="Toggle wishlist"
          class="flex h-8 w-9 shrink-0 items-center justify-center rounded-md bg-gray-50 outline-1 outline-gray-100 transition-all duration-150"
          :class="wishlisted ? 'text-red-500' : 'text-gray-400 hover:text-red-400'"
          :disabled="wishlistLoading"
          @click.prevent="toggleWishlist"
        >
          <HeartSolidIcon v-if="wishlisted" class="size-4 text-red-500" />
          <HeartIcon v-else class="size-4" />
        </button>
      </div>
    </div>
  </article>
</template>
