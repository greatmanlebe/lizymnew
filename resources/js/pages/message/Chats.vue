<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/main.vue'

const props = defineProps({
  conversations: { type: Array, default: () => [] },
  authType: { type: String, required: true },
})

const search = defineModel('search', { default: '' })

function otherName(conversation) {
  if (Number(conversation.buyer_id) === 0) {
    return 'Administration'
  }

  const other = props.authType === 'buyer'
    ? conversation.seller
    : conversation.buyer

  return other?.name || other?.slug || 'Unknown user'
}

function senderName(conversation) {
  const message = conversation.last_message

  if (!message) return ''
  if (message.sender_type === props.authType) return 'You'
  if (message.sender_type === 'admin') return 'Administration'

  return message.sender_type === 'buyer'
    ? conversation.buyer?.name || 'Buyer'
    : conversation.seller?.name || 'Seller'
}

const filtered = computed(() =>
  props.conversations.filter(conversation =>
    otherName(conversation)
      .toLowerCase()
      .includes(search.value.trim().toLowerCase())
  )
)

function date(value) {
  return value ? new Date(value).toLocaleDateString() : ''
}
</script>

<template>
  <AppLayout>
    <main class="inbox-page">
      <section class="inbox-card">
        <header class="inbox-header">
          <h1 class="inbox-title">Messages</h1>
          <p class="inbox-subtitle">Orders, questions and support</p>

          <input
            v-model="search"
            class="chat-search"
            placeholder="Search conversations..."
            aria-label="Search conversations"
          >
        </header>

        <div v-if="!filtered.length" class="inbox-empty">
          <div class="inbox-empty-icon">💬</div>
          <p>No conversations found.</p>
        </div>

        <div v-for="c in filtered" :key="c.id" class="inbox-item">
          <Link :href="`/message/${c.id}`" class="inbox-link">
            <div
              class="inbox-avatar"
              :class="{ 'admin-avatar': Number(c.buyer_id) === 0 }"
            >
              {{ otherName(c).charAt(0).toUpperCase() }}
            </div>

            <div class="inbox-text">
              <div class="inbox-top">
                <span class="inbox-name">{{ otherName(c) }}</span>
                <span class="inbox-time">{{ date(c.updated_at) }}</span>
              </div>

              <div class="inbox-preview">
                <template v-if="c.last_message">
                  {{ senderName(c) }}: {{ c.last_message.message }}
                </template>
                <template v-else>No messages yet</template>
              </div>
            </div>

            <span v-if="c.unread_count > 0" class="unread-pill">
              {{ c.unread_count }}
            </span>
          </Link>
        </div>
      </section>
    </main>
  </AppLayout>
</template>


<style scoped>
.inbox-page {
  min-height: 80vh;
  padding: 40px 16px;
  background: #f4f5f7;
}

.inbox-card {
  max-width: 760px;
  margin: 0 auto;
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
  overflow: hidden;
}

.inbox-header {
  padding: 24px 28px;
  border-bottom: 1px solid #eef0f3;
}

.inbox-title {
  margin: 0;
  font-size: 22px;
  font-weight: 700;
  color: #0f172a;
}

.inbox-subtitle {
  margin: 4px 0 0;
  font-size: 13px;
  color: #6b7280;
}

.inbox-item + .inbox-item {
  border-top: 1px solid #f1f3f5;
}

.inbox-link {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 16px 24px;
  text-decoration: none;
  color: inherit;
  transition: background 0.15s ease;
}

.inbox-link:hover {
  background: #f9fafb;
}

.inbox-avatar {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  background: linear-gradient(135deg, #7c3aed, #a855f7);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 18px;
  flex-shrink: 0;
}

.inbox-text {
  flex: 1;
  min-width: 0;
}

.inbox-top {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 12px;
}

.inbox-name {
  font-weight: 600;
  font-size: 15px;
  color: #111827;
}

.inbox-time {
  font-size: 11px;
  color: #9ca3af;
  white-space: nowrap;
}

.inbox-preview {
  margin-top: 3px;
  font-size: 13px;
  color: #6b7280;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.inbox-arrow {
  color: #cbd5e1;
  font-size: 20px;
}

.inbox-empty {
  padding: 60px 24px;
  text-align: center;
  color: #6b7280;
}

.inbox-empty-icon {
  font-size: 34px;
  margin-bottom: 10px;
}

.inbox-empty-hint {
  display: block;
  margin-top: 6px;
  font-size: 12px;
  color: #9ca3af;
}
.chat-search {
  width: 100%;
  box-sizing: border-box;
  margin-top: 18px;
  padding: 12px 14px;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  outline-color: #7c3aed;
}

.admin-avatar {
  background: linear-gradient(135deg, #0f766e, #14b8a6);
}

.unread-pill {
  flex-shrink: 0;
  min-width: 22px;
  padding: 3px 7px;
  border-radius: 999px;
  background: #7c3aed;
  color: white;
  font-size: 12px;
  text-align: center;
}
</style>