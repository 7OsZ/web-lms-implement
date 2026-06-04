<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { borrowingService } from '@/services/borrowingService'
import type { Borrowing, BorrowingStatus } from '@/types/borrowing'
import { ClockIcon, BookOpenIcon, XCircleIcon } from '@heroicons/vue/24/outline'
import PageHeader from '@/components/layout/PageHeader.vue'

const borrowings = ref<Borrowing[]>([])
const isLoading = ref(false)
const error = ref('')
const activeTab = ref<BorrowingStatus | 'all'>('all')
const cancellingId = ref<number | null>(null)

const tabs: { key: BorrowingStatus | 'all'; label: string }[] = [
  { key: 'all', label: 'All' },
  { key: 'requested', label: 'Requested' },
  { key: 'approved', label: 'Approved' },
  { key: 'borrowed', label: 'Borrowed' },
  { key: 'returned', label: 'Returned' },
  { key: 'rejected', label: 'Rejected' },
]

const filtered = computed(() => {
  if (activeTab.value === 'all') return borrowings.value
  return borrowings.value.filter((b) => b.status === activeTab.value)
})

const tabCount = (key: BorrowingStatus | 'all') => {
  if (key === 'all') return borrowings.value.length
  return borrowings.value.filter((b) => b.status === key).length
}

onMounted(async () => {
  try {
    isLoading.value = true
    borrowings.value = await borrowingService.getMyBorrowings()
  } catch {
    error.value = 'Failed to load borrowings.'
  } finally {
    isLoading.value = false
  }
})

async function cancelBorrowing(borrowing: Borrowing) {
  if (cancellingId.value) return
  cancellingId.value = borrowing.id
  try {
    await borrowingService.cancelBorrowing(borrowing.id)
    borrowings.value = borrowings.value.filter((b) => b.id !== borrowing.id)
  } catch (e: any) {
    alert(e.response?.data?.message ?? 'Failed to cancel.')
  } finally {
    cancellingId.value = null
  }
}

// TS fix: safe date formatter — accepts string | null | undefined
function formatDate(d: string | null | undefined): string {
  if (!d) return '—'
  return new Date(d).toLocaleDateString('en-GB', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  })
}

type StatusStyle = { bg: string; dot: string; text: string }

const statusConfig: Record<string, StatusStyle> = {
  requested: {
    bg: 'bg-yellow-50 border-yellow-200',
    dot: 'bg-yellow-400',
    text: 'text-yellow-800',
  },
  approved: { bg: 'bg-sky-50 border-sky-200', dot: 'bg-blue-600', text: 'text-blue-700' },
  borrowed: { bg: 'bg-green-50 border-green-200', dot: 'bg-green-600', text: 'text-green-800' },
  returned: { bg: 'bg-gray-50 border-gray-200', dot: 'bg-gray-500', text: 'text-gray-600' },
  rejected: { bg: 'bg-red-50 border-red-200', dot: 'bg-red-500', text: 'text-red-700' },
}
const fallback: StatusStyle = {
  bg: 'bg-gray-50 border-gray-200',
  dot: 'bg-gray-400',
  text: 'text-gray-600',
}

function getConfig(b: Borrowing): StatusStyle {
  if (b.is_overdue)
    return { bg: 'bg-red-50 border-red-200', dot: 'bg-red-500', text: 'text-red-700' }
  return statusConfig[b.status] ?? fallback
}

function getLabel(b: Borrowing): string {
  return b.is_overdue ? 'Overdue' : b.status_label
}
</script>

<template>
  <AppLayout>
    <div class="mx-auto w-full max-w-6xl px-4 py-6 lg:px-8">
      <PageHeader
        title="My Borrowings"
        subtitle="Track your borrowing requests, active loans, and return history."
        back-label="Back to Home"
        fallback-path="/"
      />

      <!-- Tabs -->
      <div
        class="mb-5 flex gap-1.5 overflow-x-auto pb-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
      >
        <button
          v-for="tab in tabs"
          :key="tab.key"
          type="button"
          class="shrink-0 rounded-full px-3 py-1.5 text-xs font-medium transition-all"
          :class="
            activeTab === tab.key
              ? 'bg-blue-900 text-white'
              : 'bg-white border border-gray-200 text-gray-500 hover:border-gray-300'
          "
          @click="activeTab = tab.key"
        >
          {{ tab.label }}
          <span
            v-if="tabCount(tab.key) > 0"
            class="ml-1 rounded-full px-1.5 py-0.5 text-xs"
            :class="activeTab === tab.key ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500'"
            >{{ tabCount(tab.key) }}</span
          >
        </button>
      </div>

      <!-- Loading -->
      <div v-if="isLoading" class="flex flex-col gap-3">
        <div v-for="i in 4" :key="i" class="h-28 animate-pulse rounded-xl bg-gray-100" />
      </div>

      <!-- Error -->
      <p v-else-if="error" class="text-sm text-red-500">{{ error }}</p>

      <!-- Empty -->
      <div
        v-else-if="!filtered.length"
        class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-16 text-center"
      >
        <BookOpenIcon class="mx-auto mb-3 size-10 text-gray-300" />
        <p class="text-sm font-medium text-gray-500">No borrowings here.</p>
        <RouterLink to="/search" class="mt-2 inline-block text-xs text-blue-900 hover:underline">
          Browse books →
        </RouterLink>
      </div>

      <!-- List -->
      <div v-else class="flex flex-col gap-3">
        <div
          v-for="borrowing in filtered"
          :key="borrowing.id"
          class="overflow-hidden rounded-xl border bg-white shadow-xs"
        >
          <!-- Status bar -->
          <div
            class="flex items-center justify-between border-b px-4 py-2.5"
            :class="getConfig(borrowing).bg"
          >
            <div class="flex items-center gap-1.5">
              <span class="size-1.5 rounded-full" :class="getConfig(borrowing).dot" />
              <span class="text-xs font-semibold" :class="getConfig(borrowing).text">
                {{ getLabel(borrowing) }}
              </span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-xs text-gray-400">
                #{{ borrowing.id }} · {{ formatDate(borrowing.created_at) }}
              </span>
              <button
                v-if="borrowing.status === 'requested'"
                type="button"
                class="flex items-center gap-1 rounded-full border border-red-200 bg-white px-2 py-0.5 text-xs font-medium text-red-500 transition hover:bg-red-50 disabled:opacity-50"
                :disabled="cancellingId === borrowing.id"
                @click="cancelBorrowing(borrowing)"
              >
                <XCircleIcon class="size-3.5" />
                {{ cancellingId === borrowing.id ? 'Cancelling...' : 'Cancel' }}
              </button>
            </div>
          </div>

          <!-- Books -->
          <div class="bg-white px-4 py-3 flex flex-col gap-3">
            <div v-for="item in borrowing.items" :key="item.id" class="flex items-center gap-3">
              <RouterLink :to="`/books/${item.slug}`" class="shrink-0">
                <div class="w-10 h-14 overflow-hidden rounded bg-gray-200">
                  <img
                    v-if="item.cover"
                    :src="item.cover"
                    :alt="item.title"
                    class="w-full h-full object-cover"
                  />
                </div>
              </RouterLink>
              <div class="min-w-0 flex-1">
                <RouterLink :to="`/books/${item.slug}`">
                  <p
                    class="text-sm font-medium text-gray-800 line-clamp-1 hover:text-blue-900 transition"
                  >
                    {{ item.title }}
                  </p>
                </RouterLink>
                <p class="text-xs text-gray-400 truncate">{{ item.author }}</p>
              </div>
            </div>
          </div>

          <!-- Dates -->
          <div class="border-t border-gray-100 bg-white px-4 py-2.5 flex flex-wrap gap-x-5 gap-y-1">
            <div v-if="borrowing.start_date" class="flex items-center gap-1.5">
              <ClockIcon class="size-3.5 text-gray-400" />
              <span class="text-xs text-gray-400"
                >Start: {{ formatDate(borrowing.start_date) }}</span
              >
            </div>
            <div v-if="borrowing.due_date" class="flex items-center gap-1.5">
              <ClockIcon
                class="size-3.5"
                :class="borrowing.is_overdue ? 'text-red-400' : 'text-gray-400'"
              />
              <span
                class="text-xs"
                :class="borrowing.is_overdue ? 'font-medium text-red-500' : 'text-gray-400'"
              >
                Due: {{ formatDate(borrowing.due_date) }}
              </span>
            </div>
            <div v-if="borrowing.returned_at" class="flex items-center gap-1.5">
              <ClockIcon class="size-3.5 text-green-400" />
              <span class="text-xs text-gray-400"
                >Returned: {{ formatDate(borrowing.returned_at) }}</span
              >
            </div>
          </div>

          <!-- Staff note -->
          <div
            v-if="borrowing.staff_note"
            class="border-t border-yellow-100 bg-yellow-50 px-4 py-2.5"
          >
            <p class="text-xs text-yellow-700">
              <span class="font-semibold">Staff note:</span> {{ borrowing.staff_note }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
