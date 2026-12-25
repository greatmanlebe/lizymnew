<script setup lang="ts">
import { ref } from 'vue'
import type { Product } from '../types/Product'
import { useCart } from '../composables/usercart'

const props = defineProps<{
  open: boolean
  product: Product | null
}>()

const emit = defineEmits(['close', 'open-sheet'])

const { add } = useCart()

const isFullScreen = ref(false)
const scrollBodyRef = ref<HTMLElement | null>(null)

let startY = 0
let currentY = 0
let scrollStart = 0

const toggleFullScreen = () => {
  isFullScreen.value = !isFullScreen.value
}

const handleScroll = () => {
  if (scrollBodyRef.value && scrollBodyRef.value.scrollTop > 15) {
    isFullScreen.value = true
  }
}

const closeSheet = () => {
  isFullScreen.value = false
  emit('close')
}

const onTouchStart = (e: TouchEvent) => {
  startY = e.touches[0].clientY
}

const onTouchMove = (e: TouchEvent) => {
  currentY = e.touches[0].clientY
}

const onTouchEnd = () => {
  if (currentY - startY > 50) {
    closeSheet()
  }

  startY = 0
  currentY = 0
}

const onBodyTouchStart = (e: TouchEvent) => {
  scrollStart = e.touches[0].clientY
}

const onBodyTouchEnd = (e: TouchEvent) => {
  const scrollEnd = e.changedTouches[0].clientY

  if (
    scrollBodyRef.value &&
    scrollBodyRef.value.scrollTop === 0 &&
    scrollEnd - scrollStart > 70
  ) {
    closeSheet()
  }
}

const addToCart = () => {
  if (props.product) {
    add(props.product)
    closeSheet()
  }
}
</script>

<template>
  <div
    class="overlay"
    :class="{ active: open }"
    @click="closeSheet"
  ></div>

  <div
    class="bottom-sheet"
    :class="{ active: open, fullscreen: isFullScreen }"
  >
    <!-- Sheet header -->
    <div
      class="sheet-header"
      @click="toggleFullScreen"
      @touchstart="onTouchStart"
      @touchmove="onTouchMove"
      @touchend="onTouchEnd"
    >
      <div class="drag-handle-bar"></div>

      <button
        class="close-modal"
        aria-label="Close"
        @click.stop="closeSheet"
      >
        ×
      </button>
    </div>

    <!-- Scrollable content -->
    <div
      class="sheet-scroll-body"
      ref="scrollBodyRef"
      @scroll="handleScroll"
      @touchstart="onBodyTouchStart"
      @touchend="onBodyTouchEnd"
    >
      <div
        v-if="product"
        class="product-sheet"
      >

        <!-- Hero image -->
        <div class="hero-image-card">
          <img
            :src="`/img/${product.image}`"
            :alt="product.name"
            class="hero-image"
          >

          <div class="hero-gradient"></div>

          <div class="price-chip">
            {{ Number(product.price || 0).toLocaleString() }} FCFA
          </div>
        </div>

        <!-- Product information -->
        <div class="product-card-content">
          <h1 class="product-title">
            {{ product.name }}
          </h1>

          <div
            v-if="product.seller"
            class="seller-row"
          >
            <div class="seller-avatar">
              {{ product.seller.name?.charAt(0) || 'S' }}
            </div>

            <div>
              <p class="seller-name">
                {{ product.seller.slug }}
              </p>

              <p
                v-if="product.seller.location"
                class="seller-location"
              >
                <img width="15" height="15" src="https://img.icons8.com/ios/50/marker--v1.png" alt="marker--v1"/> {{ product.seller.location }}
              </p>
            </div>
          </div>

          <div class="divider"></div>

          <h2 class="details-title">
            Description
          </h2>

          <p class="product-description">
            {{ product.description || 'No description available.' }}
          </p>
        </div>

        <!-- Similar products -->
        <div
          v-if="product.similar && product.similar.length"
          class="similar-section"
        >
          <h3 class="section-title">
            {{ $t('validation.similar') }}
          </h3>

          <div class="similar-grid">
            <article
              v-for="item in product.similar"
              :key="item.id"
              class="similar-card"
              @click="$emit('open-sheet', item)"
            >
              <div class="similar-image-wrapper">
                <img
                  :src="`/img/${item.image}`"
                  :alt="item.name"
                  class="similar-image"
                >
              </div>

              <div class="similar-info">
                <p class="similar-name">
                  {{ item.name }}
                </p>

                <p class="similar-price">
                  {{ Number(item.price || 0).toLocaleString() }} FCFA
                </p>
              </div>
            </article>
          </div>
        </div>

      </div>
    </div>

    <!-- Bottom purchase bar -->
    <div
      v-if="product"
      class="sticky-cart-bar"
    >
      <div class="bottom-price-wrapper">
        <span class="bottom-label">Total</span>
        <span class="bottom-price">
          {{ Number(product.price || 0).toLocaleString() }} FCFA
        </span>
      </div>

      <button
        class="bottom-cart-button"
        @click="addToCart"
      >
       {{ $t('app.add_to_cart') }}
      </button>
    </div>

  </div>
</template>

<style scoped>
/* Overlay */
.overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  backdrop-filter: blur(3px);
  opacity: 0;
  visibility: hidden;
  transition: 0.25s ease;
  z-index: 998;
}

.overlay.active {
  opacity: 1;
  visibility: visible;
}

/* Sheet */
.bottom-sheet {
  position: fixed;
  left: 0;
  right: 0;
  bottom: -100%;
  height: 88vh;
  background: #ffffff;
  border-radius: 28px 28px 0 0;
  transition: 0.32s cubic-bezier(0.22, 1, 0.36, 1);
  z-index: 999;
  display: flex;
  flex-direction: column;
  box-shadow: 0 -15px 45px rgba(15, 23, 42, 0.2);
}

.bottom-sheet.active {
  bottom: 0;
}

.bottom-sheet.fullscreen {
  height: 100vh;
  border-radius: 0;
}

/* Header */
.sheet-header {
  position: relative;
  padding: 14px 18px 8px;
  cursor: grab;
}

.drag-handle-bar {
  width: 54px;
  height: 5px;
  background: #cbd5e1;
  border-radius: 999px;
  margin: 0 auto;
}

.close-modal {
  position: absolute;
  right: 18px;
  top: 10px;
  width: 36px;
  height: 36px;
  border: none;
  border-radius: 50%;
  background: #f1f5f9;
  color: #334155;
  font-size: 22px;
  line-height: 1;
  cursor: pointer;
  transition: 0.2s;
}

.close-modal:hover {
  background: #e2e8f0;
}

/* Body */
.sheet-scroll-body {
  flex: 1;
  overflow-y: auto;
  padding: 8px 18px 24px;
}

.product-sheet {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

/* Hero */
.hero-image-card {
  position: relative;
  height: 340px;
  border-radius: 24px;
  overflow: hidden;
  background: #f1f5f9;
  box-shadow: 0 10px 30px rgba(15, 23, 42, 0.1);
}

.hero-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.hero-gradient {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to top,
    rgba(15, 23, 42, 0.55),
    rgba(15, 23, 42, 0) 55%
  );
}

.price-chip {
  position: absolute;
  left: 16px;
  bottom: 16px;
  padding: 10px 16px;
  background: rgba(255, 255, 255, 0.95);
  color: #2563eb;
  font-size: 18px;
  font-weight: 800;
  border-radius: 999px;
  box-shadow: 0 8px 20px rgba(15, 23, 42, 0.18);
}

/* Product info */
.product-card-content {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 22px;
  padding: 22px;
}

.product-title {
  font-size: 26px;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.25;
  margin-bottom: 18px;
}

.seller-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  border-radius: 16px;
  background: #f8fafc;
}

.seller-avatar {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: #4a90e2;
  color: #ffffff;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
}

.seller-name {
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
}

.seller-location {
  font-size: 13px;
  color: #64748b;
  margin-top: 2px;
}

.divider {
  height: 1px;
  background: #e5e7eb;
  margin: 20px 0;
}

.details-title {
  font-size: 16px;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 8px;
}

.product-description {
  color: #475569;
  font-size: 15px;
  line-height: 1.7;
}

/* Similar products */
.similar-section {
  margin-top: 4px;
}

.section-title {
  font-size: 19px;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 14px;
}

.similar-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
}

.similar-card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 18px;
  overflow: hidden;
  cursor: pointer;
  transition: 0.2s;
}

.similar-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 25px rgba(15, 23, 42, 0.1);
}

.similar-image-wrapper {
  height: 150px;
  background: #f8fafc;
}

.similar-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.similar-info {
  padding: 12px;
}

.similar-name {
  font-size: 14px;
  font-weight: 700;
  color: #0f172a;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.similar-price {
  margin-top: 5px;
  font-size: 15px;
  font-weight: 800;
  color: #2563eb;
}

/* Sticky bar */
.sticky-cart-bar {
  min-height: 78px;
  background: #ffffff;
  border-top: 1px solid #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  padding: 14px 20px;
  box-shadow: 0 -8px 25px rgba(15, 23, 42, 0.08);
}

.bottom-price-wrapper {
  display: flex;
  flex-direction: column;
}

.bottom-label {
  font-size: 12px;
  font-weight: 700;
  color: #64748b;
  text-transform: uppercase;
}

.bottom-price {
  font-size: 21px;
  font-weight: 800;
  color: #0f172a;
}

.bottom-cart-button {
  border: none;
  border-radius: 14px;
  background: #2563eb;
  color: #ffffff;
  padding: 14px 22px;
  font-size: 15px;
  font-weight: 800;
  cursor: pointer;
  transition: 0.2s;
}

.bottom-cart-button:hover {
  background: #1d4ed8;
  transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 480px) {
  .hero-image-card {
    height: 280px;
  }

  .product-title {
    font-size: 22px;
  }

  .similar-grid {
    gap: 10px;
  }

  .bottom-cart-button {
    padding: 13px 16px;
    font-size: 14px;
  }
}
</style>