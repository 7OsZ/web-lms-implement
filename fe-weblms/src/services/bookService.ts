import { api } from './api'
import type { Book } from '@/types/books'

type ApiCollectionResponse<T> = { data: T[] }
type ApiSingleResponse<T> = { data: T }

export const bookService = {
  async getPopularBooks(): Promise<Book[]> {
    const response = await api.get<ApiCollectionResponse<Book>>('/books/popular')
    return response.data.data
  },

  async getLatestBooks(): Promise<Book[]> {
    const response = await api.get<ApiCollectionResponse<Book>>('/books/latest')
    return response.data.data
  },

  async getBookBySlug(slug: string): Promise<Book> {
    const response = await api.get<ApiSingleResponse<Book>>(`/books/${slug}`)
    return response.data.data
  },
}
