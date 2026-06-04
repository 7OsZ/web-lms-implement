<script setup lang="ts">
import { ref } from 'vue'
import { EnvelopeIcon, LockClosedIcon, EyeSlashIcon, EyeIcon } from '@heroicons/vue/24/solid'
import { BookOpenIcon } from '@heroicons/vue/24/outline'
import AuthButton from './AuthButton.vue'
import AuthInput from './AuthInput.vue'
import { useAuth } from '@/composables/useAuth'

const showPassword = ref(false)
const { form, loading, errorMessage, handleLogin } = useAuth()
</script>

<template>
  <section class="w-full max-w-sm rounded-2xl bg-white px-6 py-7 shadow-sm">
    <div class="flex flex-col">
      <!-- Welcome -->
      <div class="text-center mb-6">
        <h1 class="text-3xl font-bold text-blue-900">Welcome</h1>
        <p class="mt-1 text-sm text-gray-400">Sign in to access the library</p>
      </div>

      <!-- Error Message -->
      <div
        v-if="errorMessage"
        class="mb-3 w-full max-w-65 self-center rounded-md bg-red-50 border border-red-100 px-3 py-2 text-xs text-red-600"
      >
        {{ errorMessage }}
      </div>

      <!-- Form -->
      <form class="flex flex-col gap-4 items-center mb-3" @submit.prevent="handleLogin">
        <!-- Email -->
        <div class="w-full max-w-65 flex items-center h-10 gap-2 bg-gray-100 rounded-md px-2 py-2">
          <EnvelopeIcon class="size-5 shrink-0 text-gray-400" />
          <AuthInput v-model="form.email" type="email" placeholder="Email" />
        </div>

        <!-- Password -->
        <div class="w-full max-w-65 flex items-center h-10 gap-2 bg-gray-100 rounded-md px-2 py-2">
          <LockClosedIcon class="size-5 shrink-0 text-gray-400" />
          <AuthInput
            v-model="form.password"
            :type="showPassword ? 'text' : 'password'"
            placeholder="Password"
          />
          <button type="button" @click="showPassword = !showPassword" class="shrink-0">
            <EyeIcon v-if="showPassword" class="size-5 text-gray-400" />
            <EyeSlashIcon v-else class="size-5 text-gray-400" />
          </button>
        </div>

        <!-- Forgot Password -->
        <div class="w-full max-w-65 flex justify-end -mt-2">
          <button
            type="button"
            class="text-xs font-normal text-gray-500 hover:text-blue-900 transition"
          >
            Forgot Password?
          </button>
        </div>

        <!-- Submit -->
        <AuthButton :label="loading ? 'Signing in...' : 'Login'" :loading="loading" />
      </form>

      <!-- Footer Brand -->
      <div class="flex items-center justify-center mt-9">
        <div class="w-9 h-8 rounded-md bg-blue-900 p-1.5">
          <BookOpenIcon class="w-full h-full stroke-2 text-white" />
        </div>
        <div class="ml-1.5 flex flex-col">
          <span class="text-xs font-bold text-blue-900">UAI Library</span>
          <span class="text-xs font-light text-gray-500">UNIVERSITAS AL AZHAR INDONESIA</span>
        </div>
      </div>
    </div>
  </section>
</template>
