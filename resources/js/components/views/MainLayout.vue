<template>
    <div class="dashboard-layout">

        <header class="header">
            <MainHeader/>
        </header>
        <aside class="sidebar">
            <AdminMenu/>
        </aside>
        <main class="main">
            <router-view/>
        </main>
        <section class="notifications">🔔 Уведомления</section>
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

<style scoped>
/* Контейнер сетки */
.grid-12 {
    display: grid;
    grid-template-columns: repeat(12, 1fr); /* 12 равных колонок */
    gap: 10px; /* Расстояние между колонками */
    margin: 20px;
    padding: 10px;
    border: 1px dashed #ccc;
}

/* Стили для демонстрационных колонок */
.col-demo {
    height: 50px;
    background: rgba(0, 100, 200, 0.2);
    border: 1px solid #036008;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Стили для номеров колонок */
.col-number {
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #036008;
    background: rgba(3, 96, 8, 0.1);
}
</style>
