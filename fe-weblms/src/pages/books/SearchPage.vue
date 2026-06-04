<script setup lang="ts">
import { ref, watch, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLayout from '@/layouts/AppLayout.vue'
import BookCard from '@/components/books/BookCard.vue'
import { bookService } from '@/services/bookService'
import { api } from '@/services/api'
import type { Book } from '@/types/books'
import {
  MagnifyingGlassIcon,
  AdjustmentsHorizontalIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline'
import PageHeader from '@/components/layout/PageHeader.vue'

const route = useRoute()
const router = useRouter()

interface Category {
  id: number
  name: string
}
interface PaginatedBooks {
  data: Book[]
  meta: { current_page: number; last_page: number; total: number }
}

const books = ref<Book[]>([])
const categories = ref<Category[]>([])
const isLoading = ref(false)
const error = ref('')
const totalResults = ref(0)
const currentPage = ref(1)
const lastPage = ref(1)
const showFilters = ref(false)

// Filters — sync with URL query
const search = ref((route.query.q as string) ?? '')
const selectedCategory = ref((route.query.category as string) ?? '')
const availability = ref((route.query.availability as string) ?? '')
const sort = ref((route.query.sort as string) ?? 'latest')

const sortOptions = [
  { value: 'latest', label: 'Latest' },
  { value: 'popular', label: 'Most Popular' },
  { value: 'title', label: 'Title A–Z' },
]

const hasActiveFilters = computed(
  () => selectedCategory.value || availability.value || sort.value !== 'latest',
)

async function fetchBooks(page = 1) {
  try {
    isLoading.value = true
    error.value = ''

    const params: Record<string, string | number> = { page }
    if (search.value.trim()) params.search = search.value.trim()
    if (selectedCategory.value) params.category = selectedCategory.value
    if (availability.value) params.availability = availability.value
    if (sort.value) params.sort = sort.value

    const response = await api.get<PaginatedBooks>('/books', { params })
    books.value = response.data.data
    totalResults.value = response.data.meta?.total ?? books.value.length
    currentPage.value = response.data.meta?.current_page ?? 1
    lastPage.value = response.data.meta?.last_page ?? 1
  } catch {
    error.value = 'Failed to load books.'
  } finally {
    isLoading.value = false
  }
}

async function fetchCategories() {
  try {
    const response = await api.get<{ data: Category[] }>('/categories')
    categories.value = response.data.data
  } catch {}
}

function syncUrl() {
  const q: Record<string, string> = {}
  if (search.value.trim()) q.q = search.value.trim()
  if (selectedCategory.value) q.category = selectedCategory.value
  if (availability.value) q.availability = availability.value
  if (sort.value !== 'latest') q.sort = sort.value
  router.replace({ name: 'search', query: q })
}

function applyFilters() {
  currentPage.value = 1
  syncUrl()
  fetchBooks(1)
  showFilters.value = false
}

function clearFilters() {
  selectedCategory.value = ''
  availability.value = ''
  sort.value = 'latest'
  applyFilters()
}

let searchTimer: ReturnType<typeof setTimeout>
watch(search, () => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => applyFilters(), 400)
})

onMounted(async () => {
  await Promise.all([fetchCategories(), fetchBooks(1)])
})
</script>

<template>
  <AppLayout>
    <div class="mx-auto w-full max-w-6xl px-4 py-6 lg:px-8">
      <!-- Header -->
      <div class="mb-5">
        <h1 class="text-xl font-bold text-gray-900">Browse Books</h1>
        <p v-if="!isLoading" class="mt-0.5 text-sm text-gray-400">
          {{ totalResults }} book{{ totalResults !== 1 ? 's' : '' }} found
        </p>
      </div>

      <!-- Search + Filter row -->
      <div class="mb-5 flex gap-2">
        <!-- Search input -->
        <div
          class="flex flex-1 items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2.5 shadow-xs"
        >
          <MagnifyingGlassIcon class="size-4 shrink-0 text-gray-400" />
          <input
            v-model="search"
            type="search"
            placeholder="Search by title, author..."
            class="flex-1 bg-transparent text-sm text-gray-800 outline-none placeholder:text-gray-400"
          />
        </div>

        <!-- Filter toggle -->
        <button
          type="button"
          class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border transition"
          :class="
            showFilters || hasActiveFilters
              ? 'border-blue-500 bg-blue-50 text-blue-700'
              : 'border-gray-200 bg-white text-gray-500 hover:border-gray-300'
          "
          @click="showFilters = !showFilters"
        >
          <AdjustmentsHorizontalIcon class="size-5" />
        </button>
      </div>

      <!-- Filter panel -->
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div
          v-if="showFilters"
          class="mb-5 rounded-xl border border-gray-100 bg-white p-4 shadow-xs"
        >
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <!-- Category -->
            <div>
              <label class="mb-1.5 block text-xs font-medium text-gray-500">Category</label>
              <select
                v-model="selectedCategory"
                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none focus:border-blue-400"
              >
                <option value="">All Categories</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                  {{ cat.name }}
                </option>
              </select>
            </div>

            <!-- Availability -->
            <div>
              <label class="mb-1.5 block text-xs font-medium text-gray-500">Availability</label>
              <select
                v-model="availability"
                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none focus:border-blue-400"
              >
                <option value="">All</option>
                <option value="available">Available</option>
                <option value="out_of_stock">Out of Stock</option>
              </select>
            </div>

            <!-- Sort -->
            <div>
              <label class="mb-1.5 block text-xs font-medium text-gray-500">Sort by</label>
              <select
                v-model="sort"
                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none focus:border-blue-400"
              >
                <option v-for="opt in sortOptions" :key="opt.value" :value="opt.value">
                  {{ opt.label }}
                </option>
              </select>
            </div>
          </div>

          <!-- Actions -->
          <div class="mt-4 flex items-center justify-end gap-2">
            <button
              v-if="hasActiveFilters"
              type="button"
              class="flex items-center gap-1 text-xs text-gray-400 hover:text-gray-700 transition"
              @click="clearFilters"
            >
              <XMarkIcon class="size-3.5" /> Clear filters
            </button>
            <button
              type="button"
              class="rounded-lg bg-blue-900 px-4 py-1.5 text-sm font-medium text-white hover:bg-blue-800 transition"
              @click="applyFilters"
            >
              Apply
            </button>
          </div>
        </div>
      </Transition>

      <!-- Loading skeleton -->
      <div v-if="isLoading" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 lg:gap-5">
        <div v-for="i in 10" :key="i" class="h-64 animate-pulse rounded-xl bg-gray-100" />
      </div>

      <!-- Error -->
      <p v-else-if="error" class="text-sm text-red-500">{{ error }}</p>

      <!-- Empty -->
      <div v-else-if="!books.length" class="py-16 text-center">
        <p class="text-sm font-medium text-gray-500">No books found.</p>
        <p class="mt-1 text-xs text-gray-400">Try a different search or clear your filters.</p>
      </div>

      <!-- Grid -->
      <div v-else class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 lg:gap-5">
        <BookCard v-for="book in books" :key="book.id" :book="book" />
      </div>

      <!-- Pagination -->
      <div v-if="lastPage > 1" class="mt-8 flex items-center justify-center gap-2">
        <button
          type="button"
          class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 transition hover:bg-gray-50 disabled:opacity-40"
          :disabled="currentPage <= 1"
          @click="fetchBooks(currentPage - 1)"
        >
          ← Prev
        </button>
        <span class="text-sm text-gray-500">{{ currentPage }} / {{ lastPage }}</span>
        <button
          type="button"
          class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 transition hover:bg-gray-50 disabled:opacity-40"
          :disabled="currentPage >= lastPage"
          @click="fetchBooks(currentPage + 1)"
        >
          Next →
        </button>
      </div>
    </div>
  </AppLayout>
</template>
