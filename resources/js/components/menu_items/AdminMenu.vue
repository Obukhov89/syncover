<template>
    <nav class="left-menu">
        <img class="logo" src="../../../../public/img/LogoPpiSmall_redesign.png">
        <router-link v-if="id_role === 1" class="link_menu" to="/">Управление пользователями</router-link>
        <router-link v-if="[1,2].includes(id_role)" class="link_menu" to="/">Управление курсами</router-link>
        <router-link v-if="id_role === 3" class="link_menu" to="/">Моя группа</router-link>
        <router-link v-if="[1,2].includes(id_role)" class="link_menu" to="/">Управление учебными группами</router-link>
        <router-link v-if="[1,2].includes(id_role)" class="link_menu" to="/">Аналитика успеваемости</router-link>
        <router-link v-if="[1,2].includes(id_role)" class="link_menu" to="/course/list">Список учебных тем</router-link>
        <router-link v-if="id_role === 3" class="link_menu" to="/course/list">Мои курсы</router-link>
        <router-link v-if="id_role === 3" class="link_menu" to="/course/list">Мои тесты</router-link>
        <router-link v-if="[1,2].includes(id_role)" class="link_menu" to="/course/new">Добавить учебную тему</router-link>
        <router-link v-if="[1,2].includes(id_role)" class="link_menu" to="/test/new">Создать тест</router-link>
    </nav>
</template>

<script setup>
import {onMounted, ref} from 'vue'
import {useAuthStore} from "@/store/auth.store.js"

const authStore = useAuthStore()
const id_role = ref(0)

onMounted(() => {
    const arrRoles = authStore.roles
    if (Array.isArray(arrRoles) && arrRoles.length > 0) {
        id_role.value = arrRoles[0]
    }
})
</script>

<style scoped></style>
