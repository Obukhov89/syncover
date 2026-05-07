<template>
    <div>
        <div class="btn_container">
            <button @click="addLecture" class="btn_counter">Добавить лекцию</button>
            <button @click="addLecture" class="btn_counter">Добавить лабораторную</button>
            <button @click="addTests" class="btn_counter">Добавить тест</button>
        </div>
        <div class="courses-container">
            <div v-if="lectures.lecture.length" class="lecture-section">
                <h2 class="course-title">Лекции</h2>
                <div class="card-grid">
                    <div class="course-card" v-for="lecture in lectures.lecture" :key="lecture.id">
                        <router-link class="course-title" :to="`/lecture/${lecture.id}`">
                            {{ lecture.title }}
                        </router-link>
                        <p class="text_card">Время изучения: {{ lecture.number_hours }} ч.</p>
                        <p class="text_card">Вид занятия: {{ lecture.type_lecture }}</p>
                    </div>
                </div>
            </div>

            <div v-if="lectures.laba.length" class="lab-section">
                <h2 class="course-title">Лабораторные</h2>
                <div class="card-grid">
                    <div class="course-card" v-for="lab in lectures.laba" :key="lab.id">
                        <router-link class="course-title" :to="`/lecture/${lab.id}`">
                            {{ lab.title }}
                        </router-link>
                        <p class="text_card">Время изучения: {{ lab.number_hours }} ч.</p>
                        <p class="text_card">Вид занятия: {{ lab.type_lecture }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="openModal">
            <add-lecture-modal
                :courseId="this.courseId"
                @close="openModal = false">
            </add-lecture-modal>
        </div>

        <div v-if="linkModal">
            <link-test-course
                :courseId="this.courseId"
                @close="linkModal = false"
            ></link-test-course>
        </div>
    </div>

</template>

<script>
import AddLectureModal from "@/components/modal/addLectureModal.vue";
import {getAllLectures} from "@/services/CourseService.js";
import linkTestCourse from "@/components/modal/linkTestCourse.vue";

export default {
    name: "CourseCard",
    components: {linkTestCourse, AddLectureModal},

    data() {
        return {
            courseId: '',
            openModal: false,
            linkModal: false,
            lectures: {
                lecture: [],
                laba: [],
                other: []
            }
        }
    },

    methods: {
        addLecture() {
            this.openModal = true
        },
        async fetchLectures() {
            try {
                this.lectures = await getAllLectures(this.courseId);
            } catch (error) {
                console.error("Ошибка при получении лекций:", error);
            }
        },
        addTests() {
            // this.$router.push({name: 'CreatorTests'})
            this.linkModal = true;
            console.log('ok')
        }
    },
    mounted() {
        this.courseId = this.$route.params.id;

        this.fetchLectures()
    }
}
</script>
<style scoped>
.btn_container {
    display: flex;
    align-items: center;
    justify-content: flex-end;
}
</style>
