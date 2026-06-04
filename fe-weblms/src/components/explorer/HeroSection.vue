<script setup lang="ts">
import { ref, watch, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { api } from '@/services/api'
import type { Book } from '@/types/books'

const router = useRouter()

// --- Stats ---
const totalTitles = ref<number | null>(null)
onMounted(async () => {
  try {
    const response = await api.get<{ data: { total_titles: number } }>('/dashboard/stats')
    totalTitles.value = response.data.data.total_titles
  } catch {
    // non-critical
  }
})

// --- Search + Dropdown ---
const query = ref('')
const results = ref<Book[]>([])
const isSearching = ref(false)
const showDropdown = ref(false)
const containerRef = ref<HTMLElement | null>(null)

let timer: ReturnType<typeof setTimeout>
watch(query, async (val) => {
  clearTimeout(timer)
  results.value = []
  if (!val.trim()) {
    showDropdown.value = false
    return
  }

  showDropdown.value = true
  timer = setTimeout(async () => {
    try {
      isSearching.value = true
      const response = await api.get('/books', {
        params: { search: val.trim(), per_page: 6 },
      })
      results.value = response.data.data ?? []
    } catch {
      results.value = []
    } finally {
      isSearching.value = false
    }
  }, 300)
})

function handleSearch() {
  const q = query.value.trim()
  if (!q) return
  showDropdown.value = false
  router.push({ name: 'search', query: { q } })
}

function goToBook(slug: string) {
  showDropdown.value = false
  query.value = ''
  router.push(`/books/${slug}`)
}

function handleClickOutside(e: MouseEvent) {
  if (containerRef.value && !containerRef.value.contains(e.target as Node)) {
    showDropdown.value = false
  }
}

onMounted(() => document.addEventListener('mousedown', handleClickOutside))
onUnmounted(() => document.removeEventListener('mousedown', handleClickOutside))
</script>

<template>
  <section class="w-full bg-blue-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3.5 px-4 py-8 sm:px-6 lg:px-8">
      <!-- Badge -->
      <div class="w-fit flex items-center gap-1.5 rounded-full bg-yellow-900/30 px-2.5 py-1">
        <span class="size-2 rounded-full bg-yellow-400"></span>
        <span class="text-xs font-medium text-yellow-400">
          Explore our collection
          <template v-if="totalTitles !== null">
            ·
            <span class="font-semibold text-yellow-300">{{ totalTitles.toLocaleString() }}</span>
            titles
          </template>
        </span>
      </div>

      <!-- Headline -->
      <h1 class="text-2xl font-bold leading-snug text-gray-50 sm:text-3xl">
        A quiet place to find your next read.
      </h1>

      <!-- Search bar + dropdown wrapper -->
      <div ref="containerRef" class="relative w-full max-w-lg">
        <!-- Form -->
        <form
          class="flex h-10 w-full items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-3 backdrop-blur-sm"
          @submit.prevent="handleSearch"
        >
          <MagnifyingGlassIcon class="size-4 shrink-0 stroke-2 text-white/60" />
          <input
            v-model="query"
            type="search"
            placeholder="Search by title, author..."
            class="flex-1 bg-transparent text-sm text-white outline-none placeholder:text-white/50"
            @keydown.escape="showDropdown = false"
          />
          <button
            v-if="query.trim()"
            type="submit"
            class="shrink-0 text-xs font-medium text-white/80 transition hover:text-white"
          >
            Search
          </button>
        </form>

        <!-- Dropdown — only shows when there's a query -->
        <Transition
          enter-active-class="transition duration-150 ease-out"
          enter-from-class="opacity-0 translate-y-1"
          enter-to-class="opacity-100 translate-y-0"
          leave-active-class="transition duration-100"
          leave-from-class="opacity-100"
          leave-to-class="opacity-0"
        >
          <div
            v-if="showDropdown && query.trim()"
            class="absolute left-0 right-0 top-full z-50 mt-1 max-h-72 overflow-y-auto rounded-xl border border-gray-100 bg-white shadow-xl"
          >
            <!-- Searching -->
            <div v-if="isSearching" class="animate-pulse px-4 py-3 text-xs text-gray-400">
              Searching...
            </div>

            <!-- Results -->
            <template v-else-if="results.length">
              <button
                v-for="book in results"
                :key="book.id"
                type="button"
                class="flex w-full items-center gap-3 px-4 py-2.5 text-left transition hover:bg-gray-50"
                @click="goToBook(book.slug)"
              >
                <div class="h-11 w-8 shrink-0 overflow-hidden rounded bg-gray-200">
                  <img
                    v-if="book.cover_image"
                    :src="book.cover_image"
                    :alt="book.title"
                    class="h-full w-full object-cover"
                  />
                </div>
                <div class="min-w-0 flex-1">
                  <p class="truncate text-sm font-medium text-gray-800">{{ book.title }}</p>
                  <p class="truncate text-xs text-gray-400">{{ book.author }}</p>
                </div>
                <span
                  class="shrink-0 rounded-full px-2 py-0.5 text-xs"
                  :class="
                    book.is_available ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500'
                  "
                >
                  {{ book.is_available ? 'Available' : 'Out of stock' }}
                </span>
              </button>

              <!-- See all -->
              <button
                type="button"
                class="flex w-full items-center justify-center border-t border-gray-100 px-4 py-3 text-sm font-medium text-blue-900 transition hover:bg-blue-50"
                @click="handleSearch"
              >
                See all results for "{{ query }}" →
              </button>
            </template>

            <!-- No results -->
            <div v-else class="px-4 py-6 text-center text-sm text-gray-400">
              No books found for "{{ query }}"
            </div>
          </div>
        </Transition>
      </div>
    </div>
  </section>
</template>
