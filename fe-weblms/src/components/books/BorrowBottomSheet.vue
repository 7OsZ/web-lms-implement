<script setup lang="ts">
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import { XMarkIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline'
import { useBorrowStore } from '@/stores/borrow.store'
import { borrowingService } from '@/services/borrowingService'

const router = useRouter()
const { selectedBooks, count, clear } = useBorrowStore()

const loading = ref(false)
const error = ref('')
const showConfirm = ref(false)

const previewCovers = computed(() => selectedBooks.value.slice(0, 3))

const titlePreview = computed(() => {
  const titles = selectedBooks.value.map((b) => b.title)
  if (titles.length === 0) return ''
  if (titles.length === 1) return titles[0]
  return titles[0] + `, +${titles.length - 1} more`
})

function openConfirm() {
  if (count.value === 0) return
  error.value = ''
  showConfirm.value = true
}

function closeConfirm() {
  showConfirm.value = false
  error.value = ''
}

async function confirmBorrow() {
  if (loading.value || count.value === 0) return
  try {
    loading.value = true
    error.value = ''
    const bookIds = selectedBooks.value.map((b) => b.id)
    await borrowingService.createBorrowing(bookIds)
    clear()
    showConfirm.value = false
    router.push('/my-borrowings')
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Failed to submit borrowing request.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <!-- Bottom Sheet -->
  <Transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="translate-y-full opacity-0"
    enter-to-class="translate-y-0 opacity-100"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="translate-y-0 opacity-100"
    leave-to-class="translate-y-full opacity-0"
  >
    <div v-if="count > 0" class="fixed bottom-0 left-0 right-0 z-40 px-4 pb-6">
      <div
        class="mx-auto max-w-lg rounded-2xl border border-gray-100 bg-white px-4 py-3 shadow-2xl"
      >
        <div class="flex items-center gap-3">
          <!-- Cover stack -->
          <div class="flex shrink-0 -space-x-3">
            <div
              v-for="book in previewCovers"
              :key="book.id"
              class="h-12 w-10 overflow-hidden rounded-lg border-2 border-white bg-gray-200 shadow-sm"
            >
              <img
                v-if="book.cover_image"
                :src="book.cover_image"
                :alt="book.title"
                class="h-full w-full object-cover"
              />
              <div v-else class="h-full w-full bg-blue-200" />
            </div>
          </div>

          <!-- Info -->
          <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-gray-900">{{ count }}/3 selected</p>
            <p class="truncate text-xs text-gray-400">{{ titlePreview }}</p>
          </div>

          <!-- Borrow button → opens confirm -->
          <button
            type="button"
            class="flex h-10 shrink-0 items-center justify-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white transition hover:bg-blue-800"
            @click="openConfirm"
          >
            Borrow
          </button>
        </div>
      </div>
    </div>
  </Transition>

  <!-- Confirm Dialog Overlay -->
  <Transition
    enter-active-class="transition duration-200"
    enter-from-class="opacity-0"
    enter-to-class="opacity-100"
    leave-active-class="transition duration-150"
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div
      v-if="showConfirm"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
      @click.self="closeConfirm"
    >
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0 scale-95"
        enter-to-class="opacity-100 scale-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100 scale-100"
        leave-to-class="opacity-0 scale-95"
      >
        <div v-if="showConfirm" class="w-full max-w-sm rounded-2xl bg-white p-5 shadow-2xl">
          <!-- Header -->
          <div class="mb-4 flex items-start justify-between">
            <div class="flex items-center gap-2">
              <div
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50"
              >
                <ExclamationTriangleIcon class="size-5 text-blue-700" />
              </div>
              <div>
                <p class="text-sm font-semibold text-gray-900">Confirm Borrowing</p>
                <p class="text-xs text-gray-400">
                  {{ count }} book{{ count > 1 ? 's' : '' }} selected
                </p>
              </div>
            </div>
            <button
              type="button"
              class="text-gray-400 transition hover:text-gray-600"
              @click="closeConfirm"
            >
              <XMarkIcon class="size-5" />
            </button>
          </div>

          <!-- Book list -->
          <ul class="mb-4 flex flex-col gap-2">
            <li
              v-for="book in selectedBooks"
              :key="book.id"
              class="flex items-center gap-2.5 rounded-lg border border-gray-100 bg-gray-50 px-3 py-2"
            >
              <div class="h-10 w-7 shrink-0 overflow-hidden rounded bg-gray-200">
                <img
                  v-if="book.cover_image"
                  :src="book.cover_image"
                  :alt="book.title"
                  class="h-full w-full object-cover"
                />
              </div>
              <div class="min-w-0">
                <p class="truncate text-xs font-medium text-gray-800">{{ book.title }}</p>
                <p class="truncate text-xs text-gray-400">{{ book.author }}</p>
              </div>
            </li>
          </ul>

          <!-- Error -->
          <p v-if="error" class="mb-3 rounded-lg bg-red-50 px-3 py-2 text-xs text-red-600">
            {{ error }}
          </p>

          <!-- Info note -->
          <p class="mb-4 text-xs text-gray-400">
            Your request will be reviewed by staff before pickup. Loan duration is set by the
            library.
          </p>

          <!-- Actions -->
          <div class="flex gap-2">
            <button
              type="button"
              class="flex-1 rounded-xl border border-gray-200 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50"
              :disabled="loading"
              @click="closeConfirm"
            >
              Cancel
            </button>
            <button
              type="button"
              class="flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-blue-900 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60"
              :disabled="loading"
              @click="confirmBorrow"
            >
              <svg
                v-if="loading"
                class="size-4 animate-spin"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
              >
                <circle
                  class="opacity-25"
                  cx="12"
                  cy="12"
                  r="10"
                  stroke="currentColor"
                  stroke-width="4"
                />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                />
              </svg>
              {{ loading ? 'Submitting...' : 'Yes, Borrow' }}
            </button>
          </div>
        </div>
      </Transition>
    </div>
  </Transition>
</template>
