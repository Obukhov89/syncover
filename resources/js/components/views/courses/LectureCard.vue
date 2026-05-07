<template>
    <div>
        <div class="lecture_block" v-for="(block, index) in this.content" :key="index">
            <p class="lecture-header" v-if="block.type === 'header'">{{ block.content }}</p>
            <p class="lecture-text" v-else-if="block.type === 'text'">{{ block.content }}</p>
            <pre class="code_block" v-else-if="block.type === 'code'"><code>{{ decode(block.content) }}</code></pre>
        </div>
    </div>
</template>

<script>
import {getLectureById} from "@/services/CourseService.js";

export default {
    name: "LectureCard",
    data() {
        return {
            content: {},
            lecture_id: ''
        }
    },
    methods: {
        async fetchLecture(id) {
            const fetchContent = await getLectureById(id);
            this.content = JSON.parse(fetchContent.content)
        },
        decode(text) {
            return text
                .replace(/&lt;/g, '<')
                .replace(/&gt;/g, '>')
                .replace(/&quot;/g, '"')
                .replace(/&amp;/g, '&');
        }
    },
    mounted() {
        this.lecture_id = this.$route.params.id;
        this.fetchLecture(this.lecture_id)
    }
}
</script>

<style scoped>
.lecture_block {
    grid-column: 1 / -1; /* Занимает всю ширину */
    display: block;
}

.lecture-header{
    font-family: "Roboto", sans-serif;
    font-size: 32px;
}

.lecture-text{
    padding: 10px 0 0 5px;
    font-family: "Roboto", sans-serif;
    font-size: 16px;
}

.code_block {
    padding-left: 20px;
    font-family: 'Courier Prime', monospace;
    font-size: 16px;
    line-height: 1.5;
    white-space: pre; /* Если строки длинные — пусть переносятся */
}
.code_block span {
    display: block;
    padding-left: 20px; /* базовый отступ */
}

/* Если у вас есть класс для вложенных строк, например: */
.code_block .indent-1 {
    padding-left: 20px;
}
.code_block .indent-2 {
    padding-left: 40px;
}

</style>
