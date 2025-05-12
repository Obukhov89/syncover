<template>
  <div>
    <MainLayout v-if="isAuth" />
    <LoginForm v-else />
  </div>
</template>

<script>
import { useAuthStore } from './store/auth.store.js'
import MainLayout from './components/views/MainLayout.vue'
import LoginForm from './components/LoginForm.vue'

export default {
  name: 'App',
  components: { MainLayout, LoginForm },

  setup() {
    const authStore = useAuthStore()
    
    // Проверяем авторизацию
    const isAuth = authStore.isAuth

    return { isAuth }
  }
}
</script>

<style scoped>
</style>
