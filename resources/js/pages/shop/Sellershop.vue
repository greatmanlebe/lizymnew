<script setup lang="ts">
import AppLayout from '@/layouts/main.vue'
import CategoryFilters from '@/components/mycategories.vue'
import ProductGrid from '@/components/myproduct.vue'
import MyModal from '@/components/mymodal.vue'
import HeroSection from '@/components/mybannerseller.vue'

import { ref, computed } from 'vue'
import type { Product } from '@/types/Product'
import axios from 'axios'

const props = defineProps<{ products: Product[] }>()

const category = ref('all')
const isSheetOpen = ref(false)
const activeProduct = ref<Product | null>(null)

const filtered = computed(() =>
  category.value === 'all'
    ? props.products
    : props.products.filter(p => p.category === category.value)
)

async function openProductSheet(product: Product) {
  try {
    const response = await axios.get(`/product/${product.id}`)

    activeProduct.value = {
      ...response.data.product,
      similar: response.data.similar
    }

    isSheetOpen.value = true
  } catch (error) {
    console.error('Error loading product:', error)
  }
}

function closeProductSheet() {
  isSheetOpen.value = false
}

import { usePage } from '@inertiajs/vue3'
const page = usePage()
</script>

<template>
  <AppLayout>          
    <HeroSection />

    <main class="main-content">      
      <div class="container">

        <!-- Product Grid -->
        <ProductGrid 
          :products="filtered" 
          @open-sheet="openProductSheet"
        />

      </div> 
    </main>

    <!-- Modal -->
    <MyModal 
      :open="isSheetOpen" 
      :product="activeProduct" 
      @close="closeProductSheet"
      @open-sheet="openProductSheet"
    />

  </AppLayout>
</template>
