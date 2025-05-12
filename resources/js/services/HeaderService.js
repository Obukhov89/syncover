import { useAuthStore } from "../store/auth.store"
import { computed } from "vue"

export function headerData () {
  const authStore = useAuthStore()

  const userName = computed(() => {
    return `${authStore.last_name} ${authStore.first_name}`.trim()
  })

  return {
    userName,
  }
}