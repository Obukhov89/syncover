<template>
    <nav class="left-menu">
        <img class="logo" src="../../../../public/img/LogoPpiSmall.png">
        <router-link class="link_menu" to="/test/new">Создание тестов</router-link>
    </nav>
</template>

<script></script>

<style scoped>
.left-menu {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.link_menu {
    font-family: 'Roboto', sans-serif;
    text-decoration: none;
    color: black;
    font-size: 18px;
}

.logo {
    width: 75px;
    margin: 15px 0 30px 0;
}

.left-menu a {
    margin: 10px 0;
}
</style>
