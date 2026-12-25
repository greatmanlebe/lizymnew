<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const search = ref('')

const submitSearch = () => {
  router.get('/search', { search: search.value }, {
    preserveState: true,
    replace: true,
  })
}
</script>

<template>
  <form @submit.prevent="submitSearch">
    <input v-model="search" type="text" class="border p-2" />
    <button type="submit">Search</button>
  </form>
</template>