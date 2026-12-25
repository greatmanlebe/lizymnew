<script setup lang="ts">
import type { Product } from '../types/Product'
import { useCart } from '../composables/usercart'

const props = defineProps<{ product: Product}>()
const emit = defineEmits(['open-sheet'])

const { add } = useCart()
</script>

<template>
  <div class="product-card">
    <div class="product-image" @click="emit('open-sheet', product)">
      <img :src="`/img/${product.image}`" alt="Product Image" />
    </div>
    <div class="product-info">
      <span class="product-category">{{ product.category }} / {{ product.seller?.location || 'Location not available' }}</span>
      <h3 class="product-price">
        <img width="24" height="24" style="margin-bottom: -5px;" src="https://img.icons8.com/material-outlined/24/wallet.png" alt="wallet"/>
        {{ Number($props.product.price || 0) }} FCFA
      </h3>
      <h1 class="product-name" @click="emit('open-sheet', product)">{{ product.name }}</h1>    

       <button class="add-to-cart" @click="add(product)">
       {{ $t('app.add_to_cart') }}
      </button>
    </div>
  </div>
</template>