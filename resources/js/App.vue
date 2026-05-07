<template>
    <div>
        <MainLayout v-if="isAuth"/>
        <LoginForm v-else/>
    </div>
</template>

<script>
import {useAuthStore} from './store/auth.store.js'
import MainLayout from './components/views/MainLayout.vue'
import LoginForm from './components/LoginForm.vue'
import {computed} from "vue";

export default {
    name: 'App',
    components: {MainLayout, LoginForm},

    setup() {
        const authStore = useAuthStore()
        const isAuth = computed(() => authStore.isAuth)
        return {isAuth}
    }
}
</script>
