export type Book = {
  id: number
  title: string
  slug: string
  author: string

  description: string | null

  publisher: string | null
  year: number | null
  pages: number | null

  cover_image: string | null

  stock_total: number
  stock_available: number

  is_available: boolean
  availability_label: string

  borrowed_count: number

  category: {
    id: number
    name: string
  } | null

  is_wishlisted: boolean
}
