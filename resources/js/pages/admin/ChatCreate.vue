<script setup>
import { reactive } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  sellers: Array
})

const form = reactive({
  seller_id: '',
  message: ''
})

function send() {
  router.post('/admin/chats/create', form)
}
</script>

<template>
  <main class="admin-container">
    <h1 class="admin-title">{{ $t('admin.chats.new_message') }}</h1>

    <div class="chat-create-card">
      <form @submit.prevent="send">

        <label>{{ $t('admin.chats.choose_seller') }}</label>
        <select v-model="form.seller_id" class="input">
          <option disabled value="">{{ $t('admin.chats.select_seller') }}</option>
          <option v-for="s in props.sellers" :value="s.id" :key="s.id">
            {{ s.name }} ({{ s.location }})
          </option>
        </select>

        <label>{{ $t('admin.chats.message') }}</label>
        <textarea v-model="form.message" class="input"></textarea>

        <button class="btn btn-primary">{{ $t('admin.chats.send') }}</button>
      </form>
    </div>
  </main>
</template>

<style>
.chat-create-card {
  padding: 1.5rem;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  max-width: 600px;
  margin: 0 auto;
}

.chat-create-card label {
  font-weight: 600;
  margin-bottom: 0.4rem;
  display: block;
}

.chat-create-card .input {
  width: 100%;
  margin-bottom: 1rem;
}

.chat-create-card textarea {
  min-height: 120px;
  resize: vertical;
}
</style>
