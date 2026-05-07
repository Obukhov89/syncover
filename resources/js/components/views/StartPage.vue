<script>
export default {
    name: "StartPage"
}
</script>

<template>
    <div class="start-container">
        <h1 class="hello-header">Добро пожаловать на образовательную платформу!</h1>
        <p class="hello-text">
            Данная система разработана как часть электронного учебно-методического обеспечения (ЭУМО)
            для студентов, обучающихся по программам среднего профессионального образования. Здесь вы сможете:
        </p>
        <ul class="hello-list">
            <li>Изучать учебные модули и интерактивные лекции;</li>
            <li>Выполнять практические задания в индивидуальном темпе;</li>
            <li>Проходить тестирование и получать обратную связь;</li>
            <li>Формировать и развивать профессиональные компетенции в области веб-разработки.</li>
        </ul>
        <p class="hello-text">
            Платформа построена с учётом современных требований к организации образовательного процесса и ориентирована
            на развитие проектного мышления, самостоятельной работы и практико-ориентированного подхода.
        </p>
    </div>
</template>

<style scoped>
.start-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
    text-align: left;
    font-family: 'Roboto', sans-serif;
    line-height: 1.6;
    background-color: #fdfdfd;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.hello-header {
    font-size: 2.2rem;
    font-weight: bold;
    text-align: center;
    margin-bottom: 1rem;
    color: #333;
}

.hello-text {
    font-size: 1.1rem;
    color: #444;
    margin-bottom: 1rem;
}

.hello-list {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-bottom: 1rem;
}

.hello-list li {
    margin-bottom: 0.5rem;
}
</style>

