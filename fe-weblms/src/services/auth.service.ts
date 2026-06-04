import { api } from './api'

import type { LoginPayload, LoginResponse, User } from '@/types/auth'

export async function login(payload: LoginPayload) {
  const response = await api.post<LoginResponse>('/login', payload)

  return response.data
}

export async function fetchMe(): Promise<User> {
  const response = await api.get<{ data: User }>('/me')
  return response.data.data
}

export async function logout(): Promise<void> {
  await api.post('/logout')
}
