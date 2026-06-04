<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute } from 'vue-router'
import AppLayout from '@/layouts/AppLayout.vue'
import { bookService } from '@/services/bookService'
import { wishlistService } from '@/services/wishlistService'
import { useBorrowStore } from '@/stores/borrow.store'
import type { Book } from '@/types/books'
import {
  BookOpenIcon,
  HeartIcon,
  CheckIcon,
  CalendarIcon,
  DocumentTextIcon,
  BuildingLibraryIcon,
} from '@heroicons/vue/24/outline'
import { HeartIcon as HeartSolidIcon } from '@heroicons/vue/24/solid'
import PageHeader from '@/components/layout/PageHeader.vue'

const route = useRoute()
const { isSelected, isFull, toggle } = useBorrowStore()

const book = ref<Book | null>(null)
const isLoading = ref(false)
const error = ref('')
const wishlisted = ref(false)
const wishlistLoading = ref(false)

onMounted(async () => {
  try {
    isLoading.value = true
    book.value = await bookService.getBookBySlug(route.params.slug as string)
    wishlisted.value = book.value.is_wishlisted
  } catch {
    error.value = 'Book not found.'
  } finally {
    isLoading.value = false
  }
})

const canSelect = computed(
  () => book.value?.is_available && (!isFull.value || isSelected(book.value.id)),
)

function handleSelect() {
  if (!book.value || !canSelect.value) return
  toggle(book.value)
}

async function toggleWishlist() {
  if (!book.value || wishlistLoading.value) return
  wishlistLoading.value = true
  wishlisted.value = !wishlisted.value
  try {
    const result = await wishlistService.toggle(book.value.id)
    wishlisted.value = result.is_wishlisted
  } catch {
    wishlisted.value = !wishlisted.value
  } finally {
    wishlistLoading.value = false
  }
}

const meta = computed(() => {
  if (!book.value) return []
  return [
    { icon: BuildingLibraryIcon, label: 'Publisher', value: book.value.publisher ?? '—' },
    { icon: CalendarIcon, label: 'Year', value: book.value.year ? String(book.value.year) : '—' },
    {
      icon: DocumentTextIcon,
      label: 'Pages',
      value: book.value.pages ? `${book.value.pages} pages` : '—',
    },
    { icon: BookOpenIcon, label: 'Category', value: book.value.category?.name ?? '—' },
  ]
})
</script>

<template>
  <AppLayout>
    <div class="mx-auto w-full max-w-6xl px-4 py-6 lg:px-8">
      <PageHeader
        title="Book Detail"
        subtitle="View book information and borrowing availability."
        back-label="Back to Books"
        fallback-path="/search"
      />
      <!-- Loading -->
      <div v-if="isLoading" class="flex gap-6 animate-pulse">
        <div class="w-36 h-52 shrink-0 rounded-xl bg-gray-200" />
        <div class="flex-1 flex flex-col gap-3 pt-2">
          <div class="h-5 w-2/3 rounded bg-gray-200" />
          <div class="h-4 w-1/3 rounded bg-gray-100" />
          <div class="h-4 w-1/4 rounded bg-gray-100" />
        </div>
      </div>

      <!-- Error -->
      <div v-else-if="error" class="py-16 text-center">
        <p class="text-sm text-gray-400">{{ error }}</p>
      </div>

      <!-- Content -->
      <div v-else-if="book">
        <!-- Top section -->
        <div class="flex gap-5 sm:gap-8">
          <!-- Cover -->
          <div class="w-32 sm:w-44 shrink-0">
            <div class="w-full aspect-2/3 overflow-hidden rounded-xl bg-gray-200 shadow-md">
              <img
                v-if="book.cover_image"
                :src="book.cover_image"
                :alt="book.title"
                class="w-full h-full object-cover"
              />
              <div v-else class="w-full h-full flex items-center justify-center bg-blue-50">
                <BookOpenIcon class="size-10 text-blue-200" />
              </div>
            </div>
          </div>

          <!-- Info -->
          <div class="flex flex-col min-w-0 flex-1">
            <!-- Category chip -->
            <span
              v-if="book.category"
              class="mb-2 w-fit rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700"
            >
              {{ book.category.name }}
            </span>

            <h1 class="text-xl font-bold leading-snug text-gray-900 sm:text-2xl">
              {{ book.title }}
            </h1>
            <p class="mt-1 text-sm text-gray-500">{{ book.author }}</p>

            <!-- Availability -->
            <p
              class="mt-3 text-sm font-medium"
              :class="book.is_available ? 'text-green-600' : 'text-red-500'"
            >
              {{ book.availability_label }}
            </p>

            <!-- Actions -->
            <div class="mt-4 flex items-center gap-2 flex-wrap">
              <button
                type="button"
                class="flex h-10 items-center justify-center gap-2 rounded-xl px-5 text-sm font-semibold transition-all"
                :class="
                  isSelected(book.id)
                    ? 'bg-blue-600 text-white'
                    : canSelect
                      ? 'bg-blue-900 text-white hover:bg-blue-800'
                      : 'cursor-not-allowed bg-gray-100 text-gray-400'
                "
                :disabled="!canSelect && !isSelected(book.id)"
                @click="handleSelect"
              >
                <CheckIcon v-if="isSelected(book.id)" class="size-4 stroke-[2.5]" />
                {{ isSelected(book.id) ? 'Selected' : 'Select to Borrow' }}
              </button>

              <button
                type="button"
                aria-label="Toggle wishlist"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white transition hover:border-red-200"
                :disabled="wishlistLoading"
                @click="toggleWishlist"
              >
                <HeartSolidIcon v-if="wishlisted" class="size-5 text-red-500" />
                <HeartIcon v-else class="size-5 text-gray-400" />
              </button>
            </div>
          </div>
        </div>

        <!-- Meta info grid -->
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
          <div
            v-for="item in meta"
            :key="item.label"
            class="flex flex-col gap-1 rounded-xl border border-gray-100 bg-white px-3 py-3"
          >
            <div class="flex items-center gap-1.5 text-gray-400">
              <component :is="item.icon" class="size-3.5" />
              <span class="text-xs">{{ item.label }}</span>
            </div>
            <p class="text-sm font-medium text-gray-800 truncate">{{ item.value }}</p>
          </div>
        </div>

        <!-- Description -->
        <div v-if="book.description" class="mt-6">
          <h2 class="mb-2 text-base font-semibold text-gray-900">About this book</h2>
          <p class="text-sm leading-relaxed text-gray-600 whitespace-pre-line">
            {{ book.description }}
          </p>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
