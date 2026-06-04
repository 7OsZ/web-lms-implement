<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { ClockIcon } from '@heroicons/vue/24/outline'
import { borrowingService } from '@/services/borrowingService'
import type { Borrowing } from '@/types/borrowing'

const borrowings = ref<Borrowing[]>([])
const isLoading = ref(false)
const errorMessage = ref('')

onMounted(async () => {
  try {
    isLoading.value = true
    borrowings.value = await borrowingService.getActiveBorrowings()
  } catch {
    errorMessage.value = 'Failed to load borrowings'
  } finally {
    isLoading.value = false
  }
})

const statusClass = (b: Borrowing) => {
  if (b.is_overdue) return 'bg-red-100 border border-red-200 text-red-700'
  switch (b.status) {
    case 'requested':
      return 'bg-yellow-100 border border-yellow-200 text-yellow-800'
    case 'approved':
      return 'bg-sky-100 border border-sky-200 text-blue-700'
    case 'borrowed':
      return 'bg-green-100 border border-green-200 text-green-800'
    default:
      return 'bg-gray-100 border border-gray-200 text-gray-700'
  }
}

const dotClass = (b: Borrowing) => {
  if (b.is_overdue) return 'bg-red-500'
  switch (b.status) {
    case 'requested':
      return 'bg-yellow-400'
    case 'approved':
      return 'bg-blue-600'
    case 'borrowed':
      return 'bg-green-600'
    default:
      return 'bg-gray-500'
  }
}

const dateText = (b: Borrowing) => {
  if (b.is_overdue) return `Overdue since ${formatDate(b.due_date)}`
  if (b.status === 'approved') return `Ready to pick up`
  if (b.status === 'requested') return `Requested ${formatDate(b.created_at)}`
  if (b.due_date) return `Due ${formatDate(b.due_date)}`
  return '—'
}

function formatDate(dateStr: string | null) {
  if (!dateStr) return '—'
  return new Date(dateStr).toLocaleDateString('en-GB', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  })
}
</script>

<template>
  <section class="w-full">
    <!-- Header -->
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-lg font-semibold text-black">Active Borrowing</h2>
      <RouterLink to="/my-borrowings" class="text-sm font-light text-blue-900 hover:underline">
        View All →
      </RouterLink>
    </div>

    <!-- Skeleton -->
    <div v-if="isLoading" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
      <div v-for="i in 3" :key="i" class="h-28 rounded-xl bg-gray-100 animate-pulse" />
    </div>

    <!-- Error -->
    <p v-else-if="errorMessage" class="text-sm text-red-500">{{ errorMessage }}</p>

    <!-- Empty -->
    <div
      v-else-if="!borrowings.length"
      class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-8 text-center"
    >
      <p class="text-sm text-gray-400">You have no active borrowings right now.</p>
      <RouterLink
        to="/search"
        class="mt-2 inline-block text-sm font-medium text-blue-900 hover:underline"
      >
        Browse books →
      </RouterLink>
    </div>

    <!-- List -->
    <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
      <RouterLink
        v-for="borrowing in borrowings"
        :key="borrowing.id"
        to="/my-borrowings"
        class="flex w-full items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 px-3 py-3 shadow-xs transition hover:shadow-sm"
      >
        <!-- Cover -->
        <div class="w-14 h-20 shrink-0 mt-1 rounded-sm bg-gray-200 overflow-hidden">
          <img
            v-if="borrowing.items[0]?.cover"
            :src="borrowing.items[0].cover"
            :alt="borrowing.items[0].title"
            class="w-full h-full object-cover"
          />
        </div>

        <!-- Content -->
        <div class="min-w-0 flex-1">
          <h3 class="text-sm font-medium text-black line-clamp-2 leading-snug">
            {{ borrowing.items[0]?.title ?? 'Untitled' }}
          </h3>
          <p class="mt-0.5 text-xs text-gray-400 truncate">
            {{ borrowing.items[0]?.author ?? '' }}
          </p>
          <div class="mt-1 flex items-center gap-1">
            <ClockIcon class="size-3 stroke-2 text-gray-400 shrink-0" />
            <p class="text-xs text-gray-400 truncate">{{ dateText(borrowing) }}</p>
          </div>
          <div
            class="mt-2 inline-flex h-6 items-center gap-1 rounded-full px-2"
            :class="statusClass(borrowing)"
          >
            <span class="size-1.5 rounded-full shrink-0" :class="dotClass(borrowing)" />
            <span class="text-xs font-medium leading-none">
              {{ borrowing.is_overdue ? 'Overdue' : borrowing.status_label }}
            </span>
          </div>
        </div>
      </RouterLink>
    </div>
  </section>
</template>
