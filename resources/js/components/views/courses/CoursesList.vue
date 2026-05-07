<template>
    <div class="courses-container">
        <div
            class="course-card"
            v-for="course in courses"
            :key="course.id_course"
        >
            <router-link class="course-title" :to="`/course/${course.id_course}`">
                {{ course.name_course }}
            </router-link>
        </div>
    </div>
</template>

<script>
import {getAllCourses} from "@/services/CourseService.js";

export default {
    name: "CoursesList",

    data() {
        return {
            courses: []
        }
    },

    methods: {

        async fetchCourses() {
            try {
                const data = await getAllCourses()
                this.courses = data
            } catch (error) {
                console.error("Ошибка при получении курсов:", error);
            }
        }
    },

    mounted() {
        this.fetchCourses()
    }
}
</script>

<style scoped>

</style>
