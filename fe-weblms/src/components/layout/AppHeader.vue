<script setup lang="ts">
import { ref, computed } from 'vue'
import {
  BookOpenIcon,
  BellIcon,
  Bars3Icon,
  XMarkIcon,
  ArrowRightStartOnRectangleIcon,
} from '@heroicons/vue/24/outline'
import { useAuthStore } from '@/stores/auth.store'
import { useAuth } from '@/composables/useAuth'

const { user } = useAuthStore()
const { handleLogout } = useAuth()

const drawerOpen = ref(false)

const initials = computed(() => {
  const name = user.value?.name ?? ''
  return name
    .split(' ')
    .slice(0, 2)
    .map((w) => w[0]?.toUpperCase() ?? '')
    .join('')
})

const navLinks = [
  { to: '/', label: 'Explore' },
  { to: '/search', label: 'Search' },
  { to: '/my-borrowings', label: 'My Borrowings' },
  { to: '/fines', label: 'Fines' },
  { to: '/wishlist', label: 'Wishlist' },
]
</script>

<template>
  <header class="sticky top-0 z-40 bg-white border-b border-gray-100 shadow-xs">
    <div class="mx-auto flex h-14 w-full max-w-6xl items-center justify-between px-4 lg:px-8">
      <!-- Brand — always visible -->
      <RouterLink to="/" class="flex items-center gap-2 shrink-0">
        <div class="flex w-9 h-8 items-center justify-center rounded-md bg-blue-900 text-white">
          <BookOpenIcon class="size-5 stroke-2" />
        </div>
        <div class="leading-tight">
          <p class="text-xs font-bold text-blue-900 leading-tight">UAI Library</p>
          <p class="text-[10px] font-light text-gray-400 leading-tight tracking-tight">
            UNIVERSITAS AL AZHAR INDONESIA
          </p>
        </div>
      </RouterLink>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex items-center gap-5">
        <RouterLink
          v-for="link in navLinks"
          :key="link.to"
          :to="link.to"
          class="text-sm font-medium text-gray-500 hover:text-blue-900 transition-colors"
          active-class="!text-blue-900 font-semibold"
        >
          {{ link.label }}
        </RouterLink>
      </nav>

      <!-- Right actions -->
      <div class="flex items-center gap-3">
        <button
          type="button"
          aria-label="Notifications"
          class="text-gray-500 transition hover:text-blue-900"
        >
          <BellIcon class="size-5" />
        </button>

        <!-- Avatar + logout (desktop only) -->
        <div class="hidden md:flex items-center gap-2">
          <div
            class="flex size-8 items-center justify-center rounded-full bg-blue-900 text-white text-xs font-semibold"
          >
            {{ initials || '?' }}
          </div>
          <span class="max-w-28 truncate text-sm font-medium text-gray-700">{{
            user?.name ?? ''
          }}</span>
          <button
            type="button"
            aria-label="Logout"
            class="text-gray-400 hover:text-red-500 transition"
            @click="handleLogout"
          >
            <ArrowRightStartOnRectangleIcon class="size-5" />
          </button>
        </div>

        <!-- Hamburger (mobile only) -->
        <button
          type="button"
          aria-label="Open menu"
          class="md:hidden text-gray-600 hover:text-blue-900 transition"
          @click="drawerOpen = true"
        >
          <Bars3Icon class="size-6" />
        </button>
      </div>
    </div>
  </header>

  <!-- Overlay -->
  <Transition
    enter-active-class="transition duration-200"
    enter-from-class="opacity-0"
    enter-to-class="opacity-100"
    leave-active-class="transition duration-200"
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div
      v-if="drawerOpen"
      class="fixed inset-0 z-50 bg-black/40 md:hidden"
      @click="drawerOpen = false"
    />
  </Transition>

  <!-- Drawer -->
  <Transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="translate-x-full"
    enter-to-class="translate-x-0"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="translate-x-0"
    leave-to-class="translate-x-full"
  >
    <div
      v-if="drawerOpen"
      class="fixed right-0 top-0 z-50 flex h-full w-64 flex-col bg-white shadow-2xl md:hidden"
    >
      <!-- Drawer header -->
      <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <div class="flex items-center gap-2">
          <div class="flex w-8 h-7 items-center justify-center rounded-md bg-blue-900 text-white">
            <BookOpenIcon class="size-4 stroke-2" />
          </div>
          <p class="text-xs font-bold text-blue-900">UAI Library</p>
        </div>
        <button
          type="button"
          aria-label="Close"
          class="text-gray-400 hover:text-gray-700 transition"
          @click="drawerOpen = false"
        >
          <XMarkIcon class="size-5" />
        </button>
      </div>

      <!-- User info -->
      <div class="px-5 py-3 border-b border-gray-50">
        <div class="flex items-center gap-2">
          <div
            class="flex size-8 items-center justify-center rounded-full bg-blue-900 text-white text-xs font-semibold shrink-0"
          >
            {{ initials || '?' }}
          </div>
          <div class="min-w-0">
            <p class="text-sm font-medium text-gray-800 truncate">{{ user?.name ?? 'User' }}</p>
            <p class="text-xs text-gray-400 truncate">{{ user?.email ?? '' }}</p>
          </div>
        </div>
      </div>

      <!-- Nav links -->
      <nav class="flex flex-col px-3 py-3 flex-1">
        <RouterLink
          v-for="link in navLinks"
          :key="link.to"
          :to="link.to"
          class="rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-blue-900 transition"
          active-class="bg-blue-50 !text-blue-900 font-semibold"
          @click="drawerOpen = false"
        >
          {{ link.label }}
        </RouterLink>
      </nav>

      <!-- Logout -->
      <div class="border-t border-gray-100 px-3 py-4">
        <button
          type="button"
          class="flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium text-red-500 hover:bg-red-50 transition"
          @click="handleLogout"
        >
          <ArrowRightStartOnRectangleIcon class="size-4" />
          Logout
        </button>
      </div>
    </div>
  </Transition>
</template>
