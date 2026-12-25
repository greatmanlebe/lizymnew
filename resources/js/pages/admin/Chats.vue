

<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  conversations: Array
})
</script>

<template>
  <main class="admin-container">
    <h1 class="admin-title">{{ $t('admin.chats.title') }}</h1>

    <div class="card">
      <table class="table chat-list-table">
        <thead>
          <tr>
            <th>{{ $t('admin.chats.seller') }}</th>
            <th>{{ $t('admin.chats.buyer') }}</th>
            <th>{{ $t('admin.chats.updated') }}</th>
            <th></th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="c in props.conversations" :key="c.id">
            <td>{{ c.seller?.name ?? 'Unknown Seller' }}</td>

            <td>
              {{ c.buyer_id === 0 ? 'Admin' : (c.buyer?.name ?? 'Unknown Buyer') }}
            </td>

            <td>{{ c.updated_at }}</td>

            <td>
              <Link :href="`/admin/chats/${c.id}`" class="btn btn-primary chat-list-open-btn">
                {{ $t('admin.chats.open') }}
              </Link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</template>

<style>
.chat-list-table {
  width: 100%;
  border-collapse: collapse;
}

.chat-list-table th {
  text-align: left;
  padding: 0.8rem;
  background: #f9fafb;
  font-weight: 600;
  border-bottom: 1px solid #e5e7eb;
}

.chat-list-table td {
  padding: 0.8rem;
  border-bottom: 1px solid #f1f1f1;
}

.chat-list-table tr:hover {
  background: #f8fafc;
}

.chat-list-open-btn {
  padding: 0.4rem 0.8rem;
  font-size: 0.9rem;
}
</style>

