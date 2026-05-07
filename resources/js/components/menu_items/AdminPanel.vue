<template>
    <nav class="left-menu">
        <img class="logo" src="../../../../public/img/LogoPpiSmall_redesign.png">
        <router-link class="link_menu" to="/admin/users/list">Управление пользователями</router-link>
        <router-link class="link_menu" to="/admin/roles/panel">Управление ролями</router-link>
        <router-link class="link_menu" to="/">Управление учебными группами</router-link>
        <router-link class="link_menu" to="/">Аналитика успеваемости</router-link>
        <router-link class="link_menu" to="/">Управление учебными темами</router-link>
        <router-link class="link_menu" to="/">Управление курсами</router-link>
        <router-link class="link_menu" to="/">Управление расписанием</router-link>
    </nav>

</template>

<script>
export default {
    name: "AdminPanel"
}
</script>
<style scoped></style>
