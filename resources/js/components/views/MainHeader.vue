<template>
    <div class="navigation">
    </div>

    <div class="name_container">

        <p class="user_name">{{ userName }}</p>
        <button @click = "adminPanel" class="btn service-button">Администрирование</button>
        <button @click = "logout()" class="btn logout-button">Выйти</button>
    </div>

</template>

<script setup>
import {headerData} from '@/services/HeaderService';
import {useAuthStore} from "@/store/auth.store.js";
import {computed} from "vue";
import {useRoute} from "vue-router";
import router from "@/router/index.js";

const route = useRoute()
const {userName} = headerData()

const pageTitle = computed(() => {
    switch (route.name) {
        case 'CreatorTests':
            return 'Создание тестов'
        case 'CreatorCourses':
            return 'Создание учебных тем'
        case 'CoursesList':
            return 'Список учебных тем'
        case 'CourseCard':
            return 'Карточка учебной темы'
        case 'LectureCard':
            return 'Лекция'
        default:
            return 'Добро пожаловать'
    }
})

function goBack() {
    switch (route.name) {
        case 'LectureCard':
            router.push({ name: 'CourseCard' })
            break
        case 'CourseCard':
            router.push({ name: 'CoursesList' })
            break
        case 'CreatorTests':
            router.push({ name: 'StartPage' })
            break
        case 'CreatorCourses':
            router.push({ name: 'StartPage' })
            break
        case 'CoursesList':
            router.push({ name: 'StartPage' })
            break
        default:
            router.push({ name: 'StartPage' })
    }
}

function logout(){
    const auth = useAuthStore();
    auth.logout();
}

function adminPanel(){
    router.push({name: 'AdminPanel'})
}
</script>
<style scoped>
.name_container {
    width: 450px;
    display: flex;
    align-items: center;
    justify-content: space-evenly;
}
</style>
