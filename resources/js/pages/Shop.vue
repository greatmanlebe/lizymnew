<script setup lang="ts">
import AppLayout from '../layouts/main.vue'
import CategoryFilters from '../components/mycategories.vue'
import ProductGrid from '../components/myproduct.vue'
import MyModal from '../components/mymodal.vue'
import HeroSection from '../components/mybanner.vue'
import ShopHero from '../components/myhero.vue'
import { ref, computed } from 'vue'
import type { Product } from '../types/Product'
import { usePage } from '@inertiajs/vue3'
import axios from 'axios'

const props = defineProps<{
  products: any[]
  banners: any[]
}>()



const category = ref('all')
const isSheetOpen = ref(false)
const activeProduct = ref<Product | null>(null)

const filtered = computed(() =>
  category.value === 'all'
    ? props.products
    : props.products.filter(p => p.category === category.value)
)

async function openProductSheet(product: Product) {
  // Close modal first
  isSheetOpen.value = false

  // Wait for closing animation (150–250ms)
  await new Promise(resolve => setTimeout(resolve, 10))

  // Fetch new product
  const response = await axios.get(`/product/${product.id}`)

  activeProduct.value = {
    ...response.data.product,
    similar: response.data.similar
  }

  // Reopen modal
  isSheetOpen.value = true
}


function closeProductSheet() {
  isSheetOpen.value = false
}

const page = usePage()
</script>

<template>
  <AppLayout>   
 
<ShopHero
    :banners="props.banners"
    @open-sheet="openProductSheet"
/>
    <main class="main-content">   
     
      <div class="container">    
     
         <CategoryFilters :active="category" @change="category = $event" />
         <ProductGrid :products="filtered" @open-sheet="openProductSheet" />   
      </div> 
    </main>

<MyModal
  :open="isSheetOpen"
  :product="activeProduct"
  @close="closeProductSheet"
  @open-sheet="openProductSheet"
/>

  </AppLayout>
</template>
