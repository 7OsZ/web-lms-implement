import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { login, logout as logoutApi } from '@/services/auth.service'
import { useAuthStore } from '@/stores/auth.store'

export function useAuth() {
  const router = useRouter()
  const { setUser, clearAuth } = useAuthStore()

  const loading = ref(false)
  const errorMessage = ref('')

  const form = reactive({
    email: '',
    password: '',
  })

  async function handleLogin() {
    try {
      loading.value = true
      errorMessage.value = ''

      const response = await login(form)

      localStorage.setItem('token', response.data.token)
      setUser(response.data.user)

      router.push('/')
    } catch (error: any) {
      errorMessage.value =
        error.response?.data?.message ?? 'Something went wrong. Please try again.'
    } finally {
      loading.value = false
    }
  }

  async function handleLogout() {
    try {
      await logoutApi()
    } catch {
      // Even if API call fails, clear local state
    } finally {
      clearAuth()
      router.push('/login')
    }
  }

  return {
    form,
    loading,
    errorMessage,
    handleLogin,
    handleLogout,
  }
}
