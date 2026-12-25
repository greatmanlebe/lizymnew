<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '@/layouts/main.vue'
import { useI18n } from 'vue-i18n'

import { router } from '@inertiajs/vue3'

const { t } = useI18n()

const seller = usePage().props.seller
const products = usePage().props.products

const deleteForm = useForm({})
const deleteProduct = (id) => {
  deleteForm.delete(`/admin/products/${id}`)
}
const toggleFeatured = (id) => {
    router.post(`/admin/products/${id}/feature`)
}
</script>

<template>
<AppLayout>
  <div class="container">

    <h1 style="font-size: 2rem; font-weight: bold; margin-bottom: 1rem;">
      {{ seller.name }} — {{ t('products.title') }}
    </h1>

    <div class="products-grid">
      <div
        v-for="product in products"
        :key="product.id"
        class="product-card"
      >
        <img
          :src="`/img/${product.image}`"
          alt="Product Image"
          class="product-image"
        />

        <div class="product-info">
          <h3 class="product-name">{{ product.name }}</h3>
          <p class="product-price">FCFA {{ product.price }}</p>
          <p class="product-category">{{ t('products.category') }}: {{ product.category }}</p>
        </div>
        <button
            @click="toggleFeatured(product.id)"
            class="btn-warning"
        >
            {{
                product.featured
                    ? 'Remove Banner'
                    : 'Set Banner'
            }}
        </button>
        <button
          @click="deleteProduct(product.id)"
          class="btn-danger"
          style="width: 100%; margin-top: .5rem;"
        >
          {{ t('products.delete') }}
        </button>
      </div>
    </div>

    <p v-if="products.length === 0" style="margin-top: 2rem; color: #777;">
      {{ t('products.no_products') }}
    </p>

  </div>
</AppLayout>
</template>

<style>
.product-image {
  width: 100%;
  height: 140px;
  object-fit: cover;
  border-radius: 6px;
  margin-bottom: .5rem;
}
</style>
