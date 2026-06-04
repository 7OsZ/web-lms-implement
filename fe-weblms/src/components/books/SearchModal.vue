<script setup lang="ts">
import { ref, watch, computed } from 'vue'
import { useRouter } from 'vue-router'
import { MagnifyingGlassIcon, XMarkIcon, ClockIcon } from '@heroicons/vue/24/outline'
import { api } from '@/services/api'
import type { Book } from '@/types/books'

const emit = defineEmits<{ close: [] }>()
const router = useRouter()

const query = ref('')
const results = ref<Book[]>([])
const isSearching = ref(false)
const inputRef = ref<HTMLInputElement | null>(null)

// Recent searches from localStorage
const recentSearches = ref<string[]>(JSON.parse(localStorage.getItem('recent_searches') ?? '[]'))

function saveRecent(q: string) {
  const updated = [q, ...recentSearches.value.filter((s) => s !== q)].slice(0, 5)
  recentSearches.value = updated
  localStorage.setItem('recent_searches', JSON.stringify(updated))
}

function removeRecent(s: string) {
  recentSearches.value = recentSearches.value.filter((r) => r !== s)
  localStorage.setItem('recent_searches', JSON.stringify(recentSearches.value))
}

let timer: ReturnType<typeof setTimeout>
watch(query, async (val) => {
  clearTimeout(timer)
  results.value = []
  if (!val.trim()) return

  timer = setTimeout(async () => {
    try {
      isSearching.value = true
      const response = await api.get('/books', {
        params: { search: val.trim(), per_page: 5 },
      })
      results.value = response.data.data ?? []
    } catch {
      results.value = []
    } finally {
      isSearching.value = false
    }
  }, 300)
})

function submit(q?: string) {
  const term = (q ?? query.value).trim()
  if (!term) return
  saveRecent(term)
  router.push({ name: 'search', query: { q: term } })
  emit('close')
}

function goToBook(slug: string) {
  router.push(`/books/${slug}`)
  emit('close')
}

// Focus input on mount
import { onMounted } from 'vue'
onMounted(() => setTimeout(() => inputRef.value?.focus(), 50))
</script>

<template>
  <Teleport to="body">
    <!-- Backdrop -->
    <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm" @click="emit('close')" />

    <!-- Modal -->
    <div class="fixed inset-x-0 top-0 z-50 p-4 sm:top-16 sm:mx-auto sm:max-w-xl">
      <div class="rounded-2xl bg-white shadow-2xl overflow-hidden">
        <!-- Input row -->
        <div class="flex items-center gap-2 px-4 py-3 border-b border-gray-100">
          <MagnifyingGlassIcon class="size-5 shrink-0 text-gray-400" />
          <input
            ref="inputRef"
            v-model="query"
            type="search"
            placeholder="Search by title, author..."
            class="flex-1 bg-transparent text-sm text-gray-800 outline-none placeholder:text-gray-400"
            @keydown.enter="submit()"
            @keydown.escape="emit('close')"
          />
          <button
            type="button"
            class="shrink-0 text-gray-400 hover:text-gray-600 transition"
            @click="emit('close')"
          >
            <XMarkIcon class="size-5" />
          </button>
        </div>

        <!-- Results / Recents -->
        <div class="max-h-80 overflow-y-auto">
          <!-- Searching indicator -->
          <div v-if="isSearching" class="flex items-center gap-2 px-4 py-3 text-xs text-gray-400">
            <span class="animate-pulse">Searching...</span>
          </div>

          <!-- Search results -->
          <template v-else-if="query.trim() && results.length">
            <button
              v-for="book in results"
              :key="book.id"
              type="button"
              class="flex w-full items-center gap-3 px-4 py-2.5 text-left hover:bg-gray-50 transition"
              @click="goToBook(book.slug)"
            >
              <div class="w-8 h-11 shrink-0 rounded overflow-hidden bg-gray-200">
                <img
                  v-if="book.cover_image"
                  :src="book.cover_image"
                  :alt="book.title"
                  class="w-full h-full object-cover"
                />
              </div>
              <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-gray-800 truncate">{{ book.title }}</p>
                <p class="text-xs text-gray-400 truncate">{{ book.author }}</p>
              </div>
              <span
                class="shrink-0 text-xs px-2 py-0.5 rounded-full"
                :class="book.is_available ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500'"
              >
                {{ book.is_available ? 'Available' : 'Out of stock' }}
              </span>
            </button>

            <!-- See all results -->
            <button
              type="button"
              class="flex w-full items-center justify-center gap-1 border-t border-gray-100 px-4 py-3 text-sm font-medium text-blue-900 hover:bg-blue-50 transition"
              @click="submit()"
            >
              See all results for "{{ query }}" →
            </button>
          </template>

          <!-- No results -->
          <div
            v-else-if="query.trim() && !isSearching && !results.length"
            class="px-4 py-6 text-center text-sm text-gray-400"
          >
            No books found for "{{ query }}"
          </div>

          <!-- Recent searches (empty query) -->
          <template v-else-if="!query.trim() && recentSearches.length">
            <p class="px-4 pt-3 pb-1 text-xs font-medium text-gray-400">Recent searches</p>
            <div
              v-for="s in recentSearches"
              :key="s"
              class="flex items-center gap-2 px-4 py-2 hover:bg-gray-50 transition"
            >
              <ClockIcon class="size-4 shrink-0 text-gray-300" />
              <button
                type="button"
                class="flex-1 text-left text-sm text-gray-600"
                @click="submit(s)"
              >
                {{ s }}
              </button>
              <button
                type="button"
                class="text-gray-300 hover:text-gray-500 transition"
                @click="removeRecent(s)"
              >
                <XMarkIcon class="size-4" />
              </button>
            </div>
          </template>

          <!-- Empty state -->
          <div v-else-if="!query.trim()" class="px-4 py-6 text-center text-sm text-gray-400">
            Type to search books...
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>
