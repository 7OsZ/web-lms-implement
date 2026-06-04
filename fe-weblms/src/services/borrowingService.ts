import { api } from './api'
import type { Borrowing } from '@/types/borrowing'

type ApiCollectionResponse<T> = { data: T[] }
type ApiSingleResponse<T> = { data: T }

export const borrowingService = {
  async getMyBorrowings(): Promise<Borrowing[]> {
    const response = await api.get<ApiCollectionResponse<Borrowing>>('/borrowings')
    return response.data.data
  },

  async getActiveBorrowings(): Promise<Borrowing[]> {
    const all = await borrowingService.getMyBorrowings()
    return all.filter((b) => b.status !== 'returned' && b.status !== 'rejected')
  },

  async getBorrowingById(id: number): Promise<Borrowing> {
    const response = await api.get<ApiSingleResponse<Borrowing>>(`/borrowings/${id}`)
    return response.data.data
  },

  async createBorrowing(bookIds: number[]): Promise<Borrowing> {
    const response = await api.post<ApiSingleResponse<Borrowing>>('/borrowings', {
      books: bookIds,
    })
    return response.data.data
  },

  async cancelBorrowing(id: number): Promise<void> {
    await api.patch(`/borrowings/${id}/cancel`)
  },
}
