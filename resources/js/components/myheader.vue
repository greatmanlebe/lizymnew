<script setup lang="ts">
import { Link, usePage, router } from '@inertiajs/vue3'
import { ref, computed, watch } from 'vue'
import { useCart } from '../composables/usercart'
import { useI18n } from 'vue-i18n'
import { useChatRefresh } from '@/composables/useChatRefresh'
/* ------------------------------
   CART COUNT
------------------------------ */
const { count } = useCart()

/* ------------------------------
   LANGUAGE
------------------------------ */
const { locale } = useI18n()

function toggleLang() {
  const next = locale.value === 'en' ? 'fr' : 'en'
  locale.value = next
  router.get(`/lang/${next}`, {}, { preserveScroll: true, preserveState: true })
}

/* ------------------------------
   PAGE PROPS (BUYER + SELLER)
------------------------------ */
const page = usePage()


// These props come from Laravel → Inertia
const buyer = computed(() => page.props.auth?.buyer ?? null)
const seller = computed(() => page.props.auth?.seller ?? null)
const authUser = computed(() =>
  page.props.auth?.buyer ?? page.props.auth?.seller ?? null
)
/* ------------------------------
   UNREAD MESSAGES
------------------------------ */

const wasClicked = ref(false)

const serverUnreadCount = computed(() => (page.props as any).unread_messages_count ?? 0)
const unreadCount = computed<number>(() => {
  const count = Number(page.props.unreadCount ?? 0)

  return Number.isFinite(count) ? count : 0
})
useChatRefresh()

watch(serverUnreadCount, (newVal) => {
  if (newVal > 0) wasClicked.value = false
})










/* ------------------------------
   MOBILE MENU
------------------------------ */
const mobileMenu = ref(false)
</script>

<template>
  <header class="header">
    <div class="container">
      <div class="header-content">

        <!-- LOGO -->
        <h1 class="logo">LIZYM</h1>

        <!-- DESKTOP NAV -->
        <nav class="desktop-nav">
          <Link href="/home">{{ $t('app.home') }}</Link>
          <Link href="/">{{ $t('app.shop') }}</Link>
          <Link href="/about">{{ $t('app.about') }}</Link>
        </nav>

        <!-- HEADER ACTIONS -->
        <div class="header-actions">

          <!-- CART BUTTON -->
          <button class="icon-btn" @click="$emit('open-cart')">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="9" cy="21" r="1"></circle>
              <circle cx="20" cy="21" r="1"></circle>
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <span class="cart-count">{{ count }}</span>
          </button>

          <!-- CHAT BUTTON -->
        <Link
            v-if="page.props.chatParticipant"
            href="/message/chats"
            class="icon-btn chat-header-button"
            :aria-label="`Messages: ${unreadCount} unread`"
          >
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span v-if="unreadCount > 0" class="chat-notification-count">
              {{ unreadCount > 99 ? '99+' : unreadCount }}
            </span>
          </Link>
          <!-- LOGIN ICON -->

        <div v-if="!buyer">
           <Link href="/login">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M12 4h7v16h-7"/>
              <path d="M12 12H3"/>
              <path d="M7 8l-4 4 4 4"/>
            </svg>
          </Link>
        </div>

          <!-- LANGUAGE SWITCH -->
        <button class="icon-btn" @click="toggleLang">
          <span style="font-weight:600; font-size:14px;">
            {{ locale === 'en' ? 'EN' : 'FR' }}
          </span>
        </button>

          <!-- MOBILE MENU BUTTON -->
          <button class="icon-btn mobile-menu-btn" @click="mobileMenu = !mobileMenu">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <line x1="3" y1="12" x2="21" y2="12"></line>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
          </button>

        </div>
      </div>

      <!-- MOBILE MENU -->
      <div class="mobile-menu" :class="{ active: mobileMenu }">

        <Link href="/home">{{ $t('app.home') }}</Link>
        <Link href="/">{{ $t('app.shop') }}</Link>
        <Link href="/about">{{ $t('app.about') }}</Link>

        <!-- BUYER INFO -->
        <div v-if="buyer" style="font-weight:600; margin-left:1rem;">
          <p>{{ $t('app.wel') }} {{ buyer.name }}</p>
        </div>

        <!-- SELLER INFO -->
        <div v-if="seller" style="font-weight:600; margin-left:1rem;">
          <Link href="/seller/dashboard">Dashboard</Link>
          <p>{{ $t('app.wel') }} {{ seller.name }}</p>
        </div>

      </div>
    </div>
  </header>
</template>

<style>
.lang-pill {
  background: #f3f3f3;
  padding: 4px 10px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 12px;
}

.chat-badge {
  background-color: #ff4d4d;
  color: white;
}
.chat-header-button {
  position: relative;
  overflow: visible;
}

.chat-notification-count {
  position: absolute;
  top: -7px;
  right: -8px;
  min-width: 18px;
  height: 18px;
  padding: 0 4px;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 999px;
  background: #ef4444;
  color: white;
  font-size: 10px;
  font-weight: 700;
  border: 2px solid white;
}
</style>
