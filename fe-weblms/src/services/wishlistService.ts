import { api } from './api'
import type { Book } from '@/types/books'

type ApiCollectionResponse<T> = { data: T[] }

export const wishlistService = {
  async getWishlist(): Promise<Book[]> {
    const response = await api.get<ApiCollectionResponse<Book>>('/wishlist')
    return response.data.data
  },

  async toggle(bookId: number): Promise<{ is_wishlisted: boolean }> {
    const response = await api.post<{ message: string; is_wishlisted: boolean }>(
      '/wishlist/toggle',
      { book_id: bookId },
    )
    return { is_wishlisted: response.data.is_wishlisted }
  },
}
