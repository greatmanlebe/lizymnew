<script setup>
import axios from 'axios'
import {
  computed,
  nextTick,
  onMounted,
  onBeforeUnmount,
  ref,
  watch,
} from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/main.vue'

const props = defineProps({
  conversation: { type: Object, required: true },
  messages: { type: Array, default: () => [] },
  authType: { type: String, required: true },
  authUser: { type: Object, required: true },
})

const form = useForm({ message: '' })
const messageArea = ref(null)
const readError = ref('')
let marking = false

const isAdminChat = computed(
  () => Number(props.conversation.buyer_id) === 0
)

const headerName = computed(() => {
  if (isAdminChat.value) return 'Administration'

  const other = props.authType === 'buyer'
    ? props.conversation.seller
    : props.conversation.buyer

  return other?.name || other?.slug || 'Conversation'
})

function isMine(message) {
  return message.sender_type === props.authType
    && Number(message.sender_id) === Number(props.authUser.id)
}

function senderName(message) {
  if (message.sender_type === 'admin') return 'Administration'

  const user = message.sender_type === 'buyer'
    ? props.conversation.buyer
    : props.conversation.seller

  return user?.name || user?.slug || message.sender_type
}

function time(value) {
  return new Date(value).toLocaleTimeString([], {
    hour: '2-digit',
    minute: '2-digit',
  })
}

async function scrollToBottom() {
  await nextTick()

  if (messageArea.value) {
    messageArea.value.scrollTop = messageArea.value.scrollHeight
  }
}

async function markRead() {
  if (marking || document.visibilityState !== 'visible') return

  marking = true

  try {
    await axios.post(`/message/${props.conversation.id}/read`)
    readError.value = ''

    // Ask the shared header to fetch the new server-side count.
    window.dispatchEvent(new Event('chat:read'))
  } catch {
    readError.value = 'Could not update read status. It will retry.'
  } finally {
    marking = false
  }
}

function send() {
  if (!form.message.trim() || form.processing) return

  form.transform(data => ({
    message: data.message.trim(),
  })).post(`/message/${props.conversation.id}/message`, {
    preserveScroll: true,
    onSuccess: () => {
      form.reset()
      scrollToBottom()
    },
  })
}

function onVisible() {
  if (document.visibilityState === 'visible') {
    markRead()
  }
}

watch(
  () => props.messages.map(message => message.id).join(','),
  () => {
    const el = messageArea.value
    const nearBottom = !el
      || el.scrollHeight - el.scrollTop - el.clientHeight < 120

    if (nearBottom) scrollToBottom()
    markRead()
  }
)

onMounted(() => {
  scrollToBottom()
  markRead()
  document.addEventListener('visibilitychange', onVisible)
})

onBeforeUnmount(() => {
  document.removeEventListener('visibilitychange', onVisible)
})
</script>

<template>
  <AppLayout>
    <main class="chat-page">
      <section class="chat-card">
        <header class="chat-header">
          <Link
            href="/message/chats"
            class="chat-back"
            aria-label="Back to conversations"
          >
            ←
          </Link>

          <div class="chat-header-info">
            <div class="chat-avatar">
              {{ headerName.charAt(0).toUpperCase() }}
            </div>

            <div>
              <div class="chat-name">{{ headerName }}</div>
              <div class="chat-status">
                {{ isAdminChat ? 'Official administration chat' : 'Order conversation' }}
              </div>
            </div>
          </div>
        </header>

        <div ref="messageArea" class="chat-messages">
          <div v-if="!messages.length" class="chat-empty">
            No messages yet. Say hello 👋
          </div>

          <div
            v-for="message in messages"
            :key="message.id"
            class="message-row"
            :class="isMine(message) ? 'me' : 'them'"
          >
            <div class="message-bubble">
              <div class="message-meta">
                <span class="message-sender">
                  {{ senderName(message) }}
                  {{ isMine(message) ? '(you)' : '' }}
                </span>
                <span class="message-time">
                  {{ time(message.created_at) }}
                </span>
              </div>

              <p class="message-text">{{ message.message }}</p>

              <div v-if="isMine(message)" class="message-receipt">
                {{ message.is_read ? 'Read ✓✓' : 'Sent ✓' }}
              </div>
            </div>
          </div>
        </div>

        <p v-if="readError" class="chat-error">{{ readError }}</p>
        <p v-if="form.errors.message" class="chat-error">
          {{ form.errors.message }}
        </p>

        <form class="chat-input" @submit.prevent="send">
          <input
            v-model="form.message"
            class="input-field"
            placeholder="Write a message..."
            aria-label="Message"
            maxlength="5000"
          >

          <button
            class="send-btn"
            type="submit"
            :disabled="form.processing || !form.message.trim()"
          >
            {{ form.processing ? 'Sending…' : 'Send' }}
          </button>
        </form>
      </section>
    </main>
  </AppLayout>
</template>


<style>
.chat-page {
  min-height: 85vh;
  padding: 24px 16px;
  background: #f4f5f7;
}

.chat-card {
  max-width: 720px;
  margin: 0 auto;
  height: 78vh;
  display: flex;
  flex-direction: column;
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
  overflow: hidden;
}

/* Header */
.chat-header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 18px;
  background: #ffffff;
  border-bottom: 1px solid #eef0f3;
  flex-shrink: 0;
}

.chat-back {
  font-size: 20px;
  color: #6b7280;
  text-decoration: none;
  padding: 4px 8px;
  border-radius: 8px;
}

.chat-back:hover {
  background: #f3f4f6;
}

.chat-header-info {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 0;
}

.chat-avatar {
  width: 40px;
  height: 40px;
  flex-shrink: 0;
  border-radius: 50%;
  background: linear-gradient(135deg, #7c3aed, #a855f7);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
}

.chat-name {
  font-weight: 600;
  font-size: 15px;
  color: #111827;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.chat-status {
  font-size: 11px;
  color: #9ca3af;
}

/* Messages */
.chat-messages {
  flex: 1;
  min-height: 0; /* critical: allows this flex child to shrink & scroll */
  overflow-y: auto;
  padding: 20px;
  background: #f7f8fa;
}

.message-row {
  display: flex;
  margin-bottom: 14px;
}

.message-row.me {
  justify-content: flex-end;
}

.message-row.them {
  justify-content: flex-start;
}

.message-bubble {
  max-width: 72%;
  padding: 10px 14px;
  border-radius: 16px;
  font-size: 14px;
  line-height: 1.45;
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
}

.message-row.me .message-bubble {
  background: #7c3aed;
  color: #fff;
  border-bottom-right-radius: 4px;
}

.message-row.them .message-bubble {
  background: #ffffff;
  color: #1f2937;
  border: 1px solid #e5e7eb;
  border-bottom-left-radius: 4px;
}

.message-meta {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 4px;
  font-size: 11px;
  opacity: 0.85;
}

.message-sender {
  font-weight: 600;
}

.message-time {
  opacity: 0.8;
  flex-shrink: 0;
}

.message-text {
  margin: 0;
  white-space: pre-wrap;
  word-break: break-word;
}

/* Empty */
.chat-empty {
  text-align: center;
  color: #9ca3af;
  font-size: 13px;
  padding: 40px 0;
}

/* Input */
.chat-input {
  display: flex;
  gap: 10px;
  padding: 12px 16px;
  background: #ffffff;
  border-top: 1px solid #eef0f3;
  flex-shrink: 0;
}

.input-field {
  flex: 1;
  min-width: 0;
  padding: 11px 16px;
  border-radius: 999px;
  border: 1px solid #e5e7eb;
  outline: none;
  font-size: 14px;
}

.input-field:focus {
  border-color: #a855f7;
  box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.15);
}

.send-btn {
  flex-shrink: 0;
  padding: 11px 20px;
  border: none;
  border-radius: 999px;
  background: #7c3aed;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.15s ease;
}

.send-btn:hover {
  background: #6d28d9;
}

.send-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.message-receipt {
  margin-top: 6px;
  text-align: right;
  font-size: 10px;
  opacity: 0.8;
}

.chat-error {
  flex-shrink: 0;
  margin: 0;
  padding: 8px 16px;
  background: #fff1f2;
  color: #be123c;
  font-size: 12px;
}

@media (max-width: 600px) {
  .chat-page {
    padding: 8px;
  }

  .chat-card {
    height: 80vh;
    height: 80dvh;
    max-height: calc(100dvh - 16px);
    border-radius: 14px;
  }

  .chat-messages {
    padding: 14px;
  }

  .message-bubble {
    max-width: 86%;
    font-size: 13.5px;
  }

  .chat-input {
    padding: 10px 12px;
  }

  .send-btn {
    padding: 12px 16px;
  }
}
</style>