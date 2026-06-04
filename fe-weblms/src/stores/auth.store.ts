import { ref, computed } from 'vue'
import type { User } from '@/types/auth'

// Module-level reactive state (shared across all composable calls)
const user = ref<User | null>(null)
const _initialized = ref(false)

export function useAuthStore() {
  const isAuthenticated = computed(() => !!localStorage.getItem('token'))
  const isInitialized = computed(() => _initialized.value)

  function setUser(u: User) {
    user.value = u
    localStorage.setItem('user', JSON.stringify(u))
  }

  function loadUserFromStorage() {
    const stored = localStorage.getItem('user')
    if (stored) {
      try {
        user.value = JSON.parse(stored)
      } catch {
        user.value = null
      }
    }
    _initialized.value = true
  }

  function clearAuth() {
    user.value = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  return {
    user,
    isAuthenticated,
    isInitialized,
    setUser,
    loadUserFromStorage,
    clearAuth,
  }
}
