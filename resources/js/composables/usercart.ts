import { ref, computed, watch } from 'vue'
import type { Product } from '../types/Product'

const cart = ref<{ product: Product; quantity: number }[]>([])

export function useCart() {

  // 🔥 Load cart from localStorage on first use
  function load() {
    const saved = localStorage.getItem('cart')
    cart.value = saved ? JSON.parse(saved) : []
  }

  // 🔥 Save cart to localStorage whenever it changes
  function save() {
    localStorage.setItem('cart', JSON.stringify(cart.value))
  }

  // Auto-load cart immediately
  load()

  // Auto-save cart whenever it changes
  watch(cart, save, { deep: true })

  // ➕ Add item
  function add(product: Product) {
    const existing = cart.value.find(i => i.product.id === product.id)
    if (existing) {
      existing.quantity++
    } else {
      cart.value.push({ product, quantity: 1 })
    }
  }

  // ❌ Remove item
  function remove(id: number) {
    cart.value = cart.value.filter(i => i.product.id !== id)
  }

  // 🔄 Update quantity
  function update(id: number, change: number) {
    const item = cart.value.find(i => i.product.id === id)
    if (!item) return

    item.quantity += change

    if (item.quantity <= 0) {
      remove(id)
    }
  }

  // 🧮 Count items
  const count = computed(() =>
    cart.value.reduce((sum, item) => sum + item.quantity, 0)
  )

  // 🧹 Clear cart
  function clear() {
    cart.value = []
    localStorage.removeItem('cart')
  }

  return { cart, load, add, remove, update, count, clear }
}
