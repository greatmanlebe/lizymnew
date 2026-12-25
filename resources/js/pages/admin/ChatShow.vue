<script setup>
import { router } from '@inertiajs/vue3'
import { reactive } from 'vue'

const props = defineProps({
  conversation: Object
})

const form = reactive({
  message: ''
})

function send() {
  router.post(`/admin/chats/${props.conversation.id}/send`, form)
  form.message = ''
}
</script>

<template>
  <main class="admin-container">
    <h1 class="admin-title">
      {{ $t('admin.chats.conversation_with') }}
      {{ props.conversation.seller?.name ?? 'Unknown Seller' }}
      &
      {{ props.conversation.buyer_id === 0 ? 'Admin' : (props.conversation.buyer?.name ?? 'Unknown Buyer') }}
    </h1>

    <div class="chat-box">
      <div class="messages">
        <div 
          v-for="m in props.conversation.messages" 
          :key="m.id"
          class="message"
          :class="{
            'from-admin': m.sender_type === 'admin',
            'from-seller': m.sender_type === 'seller',
            'from-buyer': m.sender_type === 'buyer'
          }"
        >
          <p>{{ m.message }}</p>
        </div>
      </div>

      <form class="chat-input" @submit.prevent="send">
        <input 
          v-model="form.message" 
          class="input" 
          :placeholder="$t('admin.chats.type_message')"
        />
        <button class="btn btn-primary">{{ $t('admin.chats.send') }}</button>
      </form>
    </div>
  </main>
</template>

<style>
.chat-box {
  display: flex;
  flex-direction: column;
  height: 70vh;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  overflow: hidden;
}

.messages {
  flex: 1;
  overflow-y: auto;
  padding: 1.2rem;
  background: #f9fafb;
}

.message {
  padding: 0.7rem 1rem;
  margin-bottom: 0.6rem;
  border-radius: 8px;
  max-width: 70%;
  font-size: 0.95rem;
  line-height: 1.4;
}

.from-admin {
  background: #2563eb;
  color: white;
  margin-left: auto;
}

.from-seller {
  background: #e5e7eb;
  color: #111;
}

.from-buyer {
  background: #d1fae5;
  color: #065f46;
}

.chat-input {
  display: flex;
  gap: 0.6rem;
  padding: 1rem;
  border-top: 1px solid #e5e7eb;
  background: #fff;
}

.chat-input .input {
  flex: 1;
}
</style>
