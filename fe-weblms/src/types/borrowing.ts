export type BorrowingStatus = 'requested' | 'approved' | 'rejected' | 'borrowed' | 'returned'

export interface BorrowingItem {
  id: number
  book_id: number
  title: string
  author: string
  cover: string | null
  slug: string
}

export interface Borrowing {
  id: number
  status: BorrowingStatus
  status_label: string
  status_description: string
  is_overdue: boolean
  start_date: string | null
  due_date: string | null
  returned_at: string | null
  staff_note: string | null
  created_at: string
  items: BorrowingItem[]
}
