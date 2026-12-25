<script setup lang="ts">
import Header from '../components/myheader.vue'
import CartSidebar from '../components/mycard.vue'
import ProductModal from '../components/mymodal.vue'
import Footer from '../components/myfooter.vue'
import { router } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import type { Product } from '../types/Product'

import { usePage } from '@inertiajs/vue3'
import { watch } from 'vue'

/* ----------------------------------------
   AUTH (BUYER + SELLER)
---------------------------------------- */
const page = usePage()

const buyer = page.props.auth?.buyer ?? null
const seller = page.props.auth?.seller ?? null


/* ----------------------------------------
   CART SIDEBAR
---------------------------------------- */
const cartOpen = ref(false)

function openCart() {
  cartOpen.value = true
}

function closeCart() {
  cartOpen.value = false
}

/* ----------------------------------------
   PRODUCT MODAL
---------------------------------------- */
const modalOpen = ref(false)
const modalProduct = ref<Product | null>(null)

function openModal(product: Product) {
  modalProduct.value = product
  modalOpen.value = true
}

function closeModal() {
  modalOpen.value = false
}

onMounted(() => {
  window.addEventListener('open-modal', (e: any) => {
    openModal(e.detail)
  })
})

/* ----------------------------------------
   POPUP MESSAGE
---------------------------------------- */
const message = ref(page.props.message)

watch(
  () => page.props.message,
  (val) => {
    if (val) {
      message.value = val
      setTimeout(() => (message.value = null), 2500)
    }
  }
)
</script>

<template>
  <div>
    <!-- HEADER -->
    <Header @open-cart="openCart" />

    <!-- PAGE CONTENT -->
    <main>
      <slot />
    </main>

    <!-- CART SIDEBAR (IMPORTANT: PASS buyer & seller) -->
    <CartSidebar
      :open="cartOpen"
      :buyer="buyer"
      :seller="seller"
      @close="closeCart"
    />

    <!-- PRODUCT MODAL -->
    <ProductModal
      :open="modalOpen"
      :product="modalProduct"
      @close="closeModal"
    />

    <!-- POPUP MESSAGE -->
    <div v-if="message" class="popup">
      {{ message }}
    </div>

    <!-- FOOTER -->
    <Footer />
  </div>
</template>

<style scoped>
.popup {
  position: fixed;
  top: 20px;
  right: 20px;
  background: #4a90e2;
  color: white;
  padding: 14px 20px;
  border-radius: 10px;
  font-size: 15px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.15);
  z-index: 9999;
  animation: fadeInOut 2.5s ease forwards;
}

@keyframes fadeInOut {
  0% { opacity: 0; transform: translateY(-10px); }
  10% { opacity: 1; transform: translateY(0); }
  90% { opacity: 1; }
  100% { opacity: 0; transform: translateY(-10px); }
}
</style>
