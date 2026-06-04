<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { api } from '@/services/api'
import { ExclamationTriangleIcon, CheckCircleIcon, ClockIcon } from '@heroicons/vue/24/outline'

interface FineItem {
  title: string
  cover: string | null
}

interface FineBorrowing {
  id: number
  items: FineItem[]
}

interface Fine {
  id: number | string
  borrowing_id: number
  type: 'late' | 'lost' | 'damaged'
  amount: number
  description: string | null
  is_paid: boolean
  is_accruing: boolean
  paid_at: string | null
  created_at: string
  borrowing: FineBorrowing | null
}

interface FinesResponse {
  data: Fine[]
  total_unpaid: number
}

const fines = ref<Fine[]>([])
const totalUnpaid = ref(0)
const isLoading = ref(false)
const error = ref('')

// There's money owed when total_unpaid > 0 (includes accruing fines)
const hasUnpaid = computed(() => totalUnpaid.value > 0)

// "All clear" only when fines exist AND none are unpaid or accruing
const allFinesPaid = computed(
  () => fines.value.length > 0 && fines.value.every((f) => f.is_paid && !f.is_accruing),
)

onMounted(async () => {
  try {
    isLoading.value = true
    const response = await api.get<FinesResponse>('/fines')
    fines.value = response.data.data
    totalUnpaid.value = response.data.total_unpaid ?? 0
  } catch {
    error.value = 'Failed to load fines.'
  } finally {
    isLoading.value = false
  }
})

function formatCurrency(amount: number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(amount)
}

function formatDate(dateStr: string | null) {
  if (!dateStr) return '—'
  return new Date(dateStr).toLocaleDateString('en-GB', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  })
}

function fineLabel(fine: Fine): string {
  if (fine.description) return fine.description
  switch (fine.type) {
    case 'late':
      return 'Late return'
    case 'lost':
      return 'Lost book'
    case 'damaged':
      return 'Damaged book'
    default:
      return 'Fine'
  }
}
</script>

<template>
  <AppLayout>
    <div class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Fines</h1>
        <p class="mt-1 text-sm text-gray-500">Penalties from late or damaged book returns.</p>
      </div>

      <!-- Outstanding balance banner — shown when there is money owed -->
      <div
        v-if="!isLoading && !error && hasUnpaid"
        class="mb-6 flex items-start gap-3 rounded-xl border border-red-100 bg-red-50 px-4 py-4"
      >
        <ExclamationTriangleIcon class="mt-0.5 size-5 shrink-0 text-red-500" />
        <div>
          <p class="text-sm font-semibold text-red-700">Outstanding Balance</p>
          <p class="mt-0.5 text-xl font-bold text-red-600">{{ formatCurrency(totalUnpaid) }}</p>
          <p class="mt-1 text-xs text-red-400">
            Please settle your fines at the library counter to continue borrowing.
          </p>
        </div>
      </div>

      <!-- All-clear banner — only when every fine is paid and nothing is accruing -->
      <div
        v-else-if="!isLoading && !error && allFinesPaid"
        class="mb-6 flex items-center gap-3 rounded-xl border border-green-100 bg-green-50 px-4 py-4"
      >
        <CheckCircleIcon class="size-5 shrink-0 text-green-500" />
        <div>
          <p class="text-sm font-semibold text-green-700">All Clear!</p>
          <p class="text-xs text-green-500 mt-0.5">All your fines have been paid.</p>
        </div>
      </div>

      <!-- Loading skeleton -->
      <div v-if="isLoading" class="flex flex-col gap-3">
        <div v-for="i in 3" :key="i" class="h-20 animate-pulse rounded-xl bg-gray-100" />
      </div>

      <!-- Error -->
      <p v-else-if="error" class="text-sm text-red-500">{{ error }}</p>

      <!-- Empty state -->
      <div
        v-else-if="!fines.length"
        class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-14 text-center"
      >
        <CheckCircleIcon class="mx-auto mb-3 size-10 text-gray-300" />
        <p class="text-sm font-medium text-gray-500">No fines on record.</p>
        <p class="mt-1 text-xs text-gray-400">Return your books on time to stay fine-free!</p>
      </div>

      <!-- Fines list -->
      <div v-else class="flex flex-col gap-3">
        <div
          v-for="fine in fines"
          :key="fine.id"
          class="flex items-center gap-3 rounded-xl border bg-white px-4 py-3 shadow-xs"
          :class="{
            'border-orange-200 bg-orange-50/40': fine.is_accruing,
            'border-red-100': !fine.is_accruing && !fine.is_paid,
            'border-gray-100': !fine.is_accruing && fine.is_paid,
          }"
        >
          <!-- Book cover -->
          <div class="h-14 w-10 shrink-0 overflow-hidden rounded bg-gray-200">
            <img
              v-if="fine.borrowing?.items?.[0]?.cover"
              :src="fine.borrowing.items[0].cover"
              :alt="fine.borrowing.items[0].title"
              class="h-full w-full object-cover"
            />
          </div>

          <!-- Info -->
          <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-medium text-gray-800">
              {{ fine.borrowing?.items?.[0]?.title ?? 'Borrowing #' + fine.borrowing_id }}
            </p>
            <p class="mt-0.5 text-xs text-gray-400">
              {{ fineLabel(fine) }} · {{ formatDate(fine.created_at) }}
            </p>
            <div v-if="fine.is_accruing" class="mt-1 flex items-center gap-1 text-orange-500">
              <ClockIcon class="size-3 shrink-0" />
              <span class="text-xs font-medium">Still accruing — return book to stop fine</span>
            </div>
          </div>

          <!-- Amount + status badge -->
          <div class="shrink-0 text-right">
            <p
              class="text-sm font-bold"
              :class="{
                'text-orange-600': fine.is_accruing,
                'text-red-600': !fine.is_accruing && !fine.is_paid,
                'text-gray-400': !fine.is_accruing && fine.is_paid,
              }"
            >
              {{ formatCurrency(fine.amount) }}
            </p>
            <span
              class="mt-1 inline-block rounded-full px-2 py-0.5 text-xs font-medium"
              :class="{
                'bg-orange-100 text-orange-700': fine.is_accruing,
                'bg-red-100 text-red-600': !fine.is_accruing && !fine.is_paid,
                'bg-green-100 text-green-700': !fine.is_accruing && fine.is_paid,
              }"
            >
              {{ fine.is_accruing ? 'Accruing' : fine.is_paid ? 'Paid' : 'Unpaid' }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
