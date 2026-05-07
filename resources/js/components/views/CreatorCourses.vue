<template>
    <div>
        <div class="counter_container">
            <p class="title_page">Создание нового курса</p>
        </div>
        <input v-model="courseName" class="input_text" placeholder="Название курса">
        <button @click="saveCourse" class="btn_counter">Создать</button>
    </div>
</template>

<script>
import {saveCourse} from "@/services/CourseService.js";
export default {
    name: "CreatorCourses",

    data() {
        return{
            courseName: ''
        }
    },

    methods:{
        saveCourse(){
            saveCourse(this.courseName);
        }
    }
}
</script>

<style scoped>

</style>
