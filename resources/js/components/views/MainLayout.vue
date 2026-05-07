<template>
    <div class="dashboard-layout">

        <header class="header">
            <MainHeader/>
        </header>
        <aside class="sidebar">
            <router-view name="menu"/>
        </aside>
        <main class="main">
            <router-view/>
        </main>
        <section class="notifications"></section>
    </div>
</template>
<script>
import MainHeader from '../views/MainHeader.vue';
import AdminMenu from '../menu_items/AdminMenu.vue'

export default {
    name: "MainLayout",
    components: {MainHeader, AdminMenu}
}
</script>

<style scoped></style>
