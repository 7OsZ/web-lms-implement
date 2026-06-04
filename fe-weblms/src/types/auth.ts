export interface LoginPayload {
  email: string
  password: string
}

export interface User {
  id: number
  name: string
  email: string
  role: string
}

export interface LoginResponse {
  message: string

  data: {
    token: string
    user: User
  }
}
