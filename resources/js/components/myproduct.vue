<script setup lang="ts">
import ProductCard from './myproductcard.vue'
import type { Product } from '../types/Product'

defineProps<{ products: Product[] }>()
defineEmits(['open-sheet'])
</script>

<template>
  <div class="products-grid">
    <ProductCard 
      v-for="p in products" 
      :key="p.id" 
      :product="p" 
      @open-sheet="$emit('open-sheet', $event)" 
    />
  </div>
</template>