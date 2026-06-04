import './style.css'

import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

import { useAuthStore } from './stores/auth.store'

const app = createApp(App)

app.use(router)

// Load user from localStorage before mounting
const { loadUserFromStorage } = useAuthStore()
loadUserFromStorage()

app.mount('#app')
