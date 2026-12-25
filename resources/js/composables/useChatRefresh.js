import { onMounted, onBeforeUnmount } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

export function useChatRefresh() {
  const page = usePage()

  let intervalId
  let historyTimer
  let readTimer
  let loading = false

  function refresh() {
    if (
      loading
      || document.visibilityState !== 'visible'
      || !page.props.chatParticipant
    ) {
      return
    }

    const only = ['unreadCount']

    if (page.component === 'message/Chat') {
      only.push('conversations')
    }

    if (page.component === 'message/Conversation') {
      only.push('messages', 'conversation')
    }

    loading = true

    router.reload({
      only,
      preserveScroll: true,
      preserveState: true,
      onFinish: () => {
        loading = false
      },
    })
  }

  function historyChanged() {
    clearTimeout(historyTimer)
    historyTimer = setTimeout(refresh, 100)
  }

  function readChanged() {
    clearTimeout(readTimer)
    readTimer = setTimeout(refresh, 100)
  }

  onMounted(() => {
    intervalId = setInterval(refresh, 4000)

    window.addEventListener('popstate', historyChanged)
    window.addEventListener('chat:read', readChanged)
    document.addEventListener('visibilitychange', refresh)
  })

  onBeforeUnmount(() => {
    clearInterval(intervalId)
    clearTimeout(historyTimer)
    clearTimeout(readTimer)

    window.removeEventListener('popstate', historyChanged)
    window.removeEventListener('chat:read', readChanged)
    document.removeEventListener('visibilitychange', refresh)
  })
}