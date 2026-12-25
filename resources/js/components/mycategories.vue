<script setup lang="ts">
import { ref, watch, onMounted, onUnmounted } from 'vue'
import axios from 'axios'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

interface Suggestion {
  id: number
  name: string
}

const props = defineProps<{
  active: string
  search?: string
}>()

const emit = defineEmits<{
  (e: 'change', category: string): void
}>()

const search = ref(props.search || '')
const suggestions = ref<Suggestion[]>([])
const isLoadingSuggestions = ref(false)

const searchWrapper = ref<HTMLElement | null>(null)

let debounceTimer: ReturnType<typeof setTimeout> | null = null
let abortController: AbortController | null = null

// Close suggestions when clicking outside
const handleClickOutside = (event: MouseEvent) => {
  if (
    searchWrapper.value &&
    !searchWrapper.value.contains(event.target as Node)
  ) {
    suggestions.value = []
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)

  if (debounceTimer) {
    clearTimeout(debounceTimer)
  }

  if (abortController) {
    abortController.abort()
  }
})

// Keep local search synced when parent sends a new search value
watch(
  () => props.search,
  (newValue) => {
    search.value = newValue || ''
  }
)

const categories = [
  { key: 'all', label: 'cat_all' },
  { key: 'electronics', label: 'cat_electronics' },
  { key: 'fashion', label: 'cat_fashion' },
  { key: 'sports', label: 'cat_sports' },
  { key: 'home', label: 'cat_home' },
  { key: 'accessories', label: 'cat_accessories' },
]

const selectCategory = (category: string) => {
  suggestions.value = []
  emit('change', category)

  if (category === 'all') {
    search.value = ''

    router.get('/', {}, {
      preserveState: false,
      replace: true,
    })
  } else {
    router.get('/', { category }, {
      preserveState: true,
      replace: true,
    })
  }
}

const submitSearch = () => {
  suggestions.value = []
  emit('change', 'all')

  router.get('/search', {
    search: search.value,
  }, {
    preserveState: true,
    replace: true,
  })
}

const fetchSuggestions = async (value: string) => {
  // Cancel the previous request
  if (abortController) {
    abortController.abort()
  }

  abortController = new AbortController()
  isLoadingSuggestions.value = true

  try {
    const response = await axios.get('/search/suggestions', {
      params: { query: value },
      signal: abortController.signal,
    })

    suggestions.value = response.data as Suggestion[]
  } catch (error: any) {
    // Ignore canceled requests
    if (error?.name !== 'CanceledError' && error?.code !== 'ERR_CANCELED') {
      suggestions.value = []
    }
  } finally {
    isLoadingSuggestions.value = false
  }
}

// Debounced live suggestions
watch(search, (value: string) => {
  if (debounceTimer) {
    clearTimeout(debounceTimer)
  }

  if (!value || value.length < 2) {
    suggestions.value = []
    isLoadingSuggestions.value = false
    return
  }

  debounceTimer = setTimeout(() => {
    fetchSuggestions(value)
  }, 300)
})

const chooseSuggestion = (item: Suggestion) => {
  search.value = item.name
  suggestions.value = []

  emit('change', 'all')

  router.get('/search', {
    search: item.name,
  }, {
    preserveState: true,
    replace: true,
  })
}
</script>

<template>

  <!-- SEARCH BAR -->
  <form @submit.prevent="submitSearch" class="search-container">
      
    <div class="search-input-wrapper" ref="searchWrapper">

      <!-- ICON -->
      <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
        viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
      </svg>

      <!-- INPUT -->
      <input
        v-model="search"
        type="text"
        :placeholder="t('search_placeholder')"
        class="search-input"
      />

      <!-- 🔽 SUGGESTIONS DROPDOWN -->
      <ul v-if="suggestions.length" class="suggestions-dropdown">
        <li
          v-for="item in suggestions"
          :key="item.id"
          @click="chooseSuggestion(item)"
        >
          {{ item.name }}
        </li>
      </ul>

    </div>

    <button type="submit" class="search-btn">
      {{ t('search_btn') }}
    </button>

  </form>

  <!-- CATEGORY SECTION -->
  <div class="categories-section">

    <div class="category-filters">
      <button
        v-for="c in categories"
        :key="c.key"
        @click="selectCategory(c.key)"
        class="category-filter"
        :class="{ active: props.active === c.key }"
      >
        {{ t(c.label) }}
      </button>
    </div>

  </div>

</template>

<style scoped>
/* 🔽 Suggestions Dropdown */
.suggestions-dropdown {
  position: absolute;
  top: 45px;
  left: 0;
  right: 0;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  list-style: none;
  padding: 0.5rem 0;
  z-index: 100;
}

.suggestions-dropdown li {
  padding: 0.6rem 1rem;
  cursor: pointer;
  transition: background 0.2s;
}

.suggestions-dropdown li:hover {
  background: #f3f4f6;
}

/* SEARCH */

.search-container {
  position: sticky;
  top: 3.9rem;
  z-index: 20;
  background: #ffffff;
  display: flex;
  align-items: center;
  gap: 9px;
  width: 100%;
  margin-bottom: -1rem;
  border-bottom-left-radius: 1rem;
  border-bottom-right-radius: 1rem;
    border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
  padding: 0.9rem 0.5rem;
}

.search-input-wrapper {
  position: relative;
  flex: 1;
}

.search-icon {
  position: absolute;
  top: 50%;
  left: 0.7rem;
  transform: translateY(-50%);
  width: 1rem;
  height: 1rem;
  color: #9ca3af;
  pointer-events: none;
}

.search-input {
  width: 100%;
  height: 40px;
  padding: 0 1rem 0 2.8rem;
  border: 1px solid #e5e7eb;
  border-radius: 14px;
  background: #ffffff;
  font-size: 0.95rem;
  transition: all 0.25s ease;
  outline: none;
}

.search-input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
}

.search-btn {
  height: 40px;
  padding: 0 0.5rem;
  border: none;
  border-radius: 14px;
  background: #2563eb;
  color: white;
  font-weight: 600;
  cursor: pointer;
  transition: 0.25s ease;
  white-space: nowrap;
}

.search-btn:hover {
  background: #1d4ed8;
  transform: translateY(-1px);
}

/* CATEGORY FILTERS */

.category-filters {
  display: flex;
  flex-direction: row;
  flex-wrap: nowrap;
  gap: 0.75rem;
  overflow-x: auto;
  overflow-y: hidden;
  scrollbar-width: none;
  padding-bottom: 0.25rem;
}

.category-filters::-webkit-scrollbar {
  display: none;
}

.category-filter {
  border: 1px solid #e5e7eb;
  background: white;
  color: #374151;
  padding: 0.7rem 1.1rem;
  border-radius: 999px;
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.25s ease;
  white-space: nowrap;
  flex-shrink: 0;
}

.category-filter:hover {
  background: #f3f4f6;
  transform: translateY(-1px);
}

.category-filter.active {
  background: #2563eb;
  color: white;
  border-color: #2563eb;
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}
</style>
