export interface Product {
  id: number
  name: string
  price: number
  image: string
  category: string
  seller_id: number
  description: string

    // Add this:
  seller: Seller
  similar?: Product[]
}
export interface Seller {
  id: number
  name: string
  location: string
  slug: string
  email: string
}
