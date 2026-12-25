<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount } from 'vue'
import type { Product } from '../types/Product'


const props = withDefaults(
  defineProps<{
    banners?: Product[]
  }>(),
  {
    banners: () => []
  }
)


const emit = defineEmits([
  'open-sheet'
])


const current = ref(0)


// swipe state
const startX = ref(0)
const startY = ref(0)
const isSwiping = ref(false)


let intervalId: ReturnType<typeof setInterval> | null = null


const nextSlide = () => {
  if (!props.banners.length) return
  current.value = (current.value + 1) % props.banners.length
}


const prevSlide = () => {
  if (!props.banners.length) return
  current.value =
    (current.value - 1 + props.banners.length) %
    props.banners.length
}


onMounted(() => {
  if (!props.banners.length) return


  intervalId = setInterval(() => {
    nextSlide()
  }, 5000)
})


onBeforeUnmount(() => {
  if (intervalId) {
    clearInterval(intervalId)
  }
})


const onTouchStart = (event: TouchEvent) => {
  startX.value = event.touches[0].clientX
  startY.value = event.touches[0].clientY
  isSwiping.value = true
}


const onTouchEnd = (event: TouchEvent) => {
  if (!isSwiping.value) return


  const endX = event.changedTouches[0].clientX
  const endY = event.changedTouches[0].clientY


  const diffX = endX - startX.value
  const diffY = endY - startY.value


  isSwiping.value = false


  // only treat as swipe if horizontal movement is dominant
  if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 40) {
    if (diffX < 0) {
      nextSlide()
    } else {
      prevSlide()
    }
  }
}


const onMouseDown = (event: MouseEvent) => {
  startX.value = event.clientX
  startY.value = event.clientY
  isSwiping.value = true
}


const onMouseUp = (event: MouseEvent) => {
  if (!isSwiping.value) return


  const diffX = event.clientX - startX.value
  const diffY = event.clientY - startY.value


  isSwiping.value = false


  if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 40) {
    if (diffX < 0) {
      nextSlide()
    } else {
      prevSlide()
    }
  }
}
</script>


<template>
  <section class="shop-hero">
    <div
      v-if="props.banners.length"
      class="hero-carousel"
      @click="emit('open-sheet', props.banners[current])"
      @touchstart="onTouchStart"
      @touchend="onTouchEnd"
      @mousedown="onMouseDown"
      @mouseup="onMouseUp"
    >
      <img
        :src="`/img/${props.banners[current]?.image}`"
        class="hero-image"
        :alt="props.banners[current]?.name"
      >
      <div class="hero-overlay">
        <h2>
          {{ props.banners[current]?.name }}
        </h2>
        <p>
          {{ Number(props.banners[current]?.price || 0) }} FCFA
        </p>
      </div>
      <!-- dots -->
      <div class="hero-dots">
        <span
          v-for="(banner,index) in props.banners"
          :key="banner.id"
          class="hero-dot"
          :class="{ active:index===current }"
        />
      </div>
    </div>


    <!-- fallback -->

  </section>
</template>

<style scoped>


.shop-hero {
  width: 100%;
  padding: 12px 12px 0;
  margin-bottom: -60px;
  background: #f8fafc;


  border-bottom-left-radius: 30px;
  border-bottom-right-radius: 30px;
}



.hero-carousel {
  position: relative;
  width: 100%;
  height: 350px;
  border-radius: 24px;
  overflow: hidden;
  cursor: pointer;
}


.hero-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}


.hero-overlay {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(
      rgba(0,0,0,.15),
      rgba(0,0,0,.65)
    );
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  padding: 24px;
  color: white;
}


.hero-overlay h2 {
  font-size: 1.8rem;
  margin-bottom: 1px;
}


.hero-overlay p {
  font-size: 1rem;
  opacity: .95;
  margin-bottom: 12px;
}


.hero-dots {
  position: absolute;
  bottom: 50px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 8px;
}


.hero-dot {
  width: 10px;
  height: 10px;
  border-radius: 999px;
  background: rgba(255,255,255,.45);
  transition: .3s ease;
}


.hero-dot.active {
  background: white;
  width: 26px;
}


.hero-empty {
  height: 220px;
  display: flex;
  justify-content: center;
  align-items: center;
  background: white;
  border-radius: 24px;
  color: #6b7280;
}


</style>