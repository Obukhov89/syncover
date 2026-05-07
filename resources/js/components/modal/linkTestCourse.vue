<template>
    <div class="modal-overlay">
        <div class="modal-content">
            <div class="modal_header">
                <p class="title_page">Желаете привязать уже существующий тест</p>
                <button @click="close()" class="close_modal">X</button>
            </div>
            <div v-if="nameData.length !== 0">
                <form id="list_names">
                    <div v-for="(item, index) in nameData" class="radio-row">
                        <input type="checkbox" :name="'true_answer'" :value="item.id" v-model="arrValues"/>
                        <p class="course-title title_checkbox">{{ item.test_name }}</p>
                    </div>
                </form>
            </div>
            <p v-if="nameData.length === 0" class="course-title text_none"> Нет тестов для добавления</p>
            <div class="container_confirmed-btn">
                <button @click="confirmedHandler" class="saveModalBtn">
                    {{ confirmed ? 'Привязать тест' : 'Да' }}
                </button>
                <button @click="goToCreateTest" class="saveModalBtn">Нет</button>
            </div>
        </div>
    </div>
</template>

<script>
import {getTestsName, linkTestToCourse} from "@/services/TestService.js";

export default {
    name: "linkTestCourse",
    props: {
        courseId: {
            type: String,
        }
    },
    data() {
        return {
            confirmed: false,
            nameData: [],
            arrValues: [],
        }
    },
    methods: {
        async confirmedHandler() {
            if (this.confirmed !== false) {
                const linkCourse = await linkTestToCourse(this.arrValues);
            }
            this.confirmed = true;
            this.nameData = await getTestsName();
        },

        goToCreateTest(){
            this.$router.push({name: 'CreatorTests', query: {course_id: this.courseId}})
        },
        close() {
            this.$emit('close')
        }
    }
}
</script>

<style scoped>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: white;
    padding: 20px 30px;
    border-radius: 8px;
    max-width: 400px;
    width: 100%;
}

.modal_header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.close_modal {
    border: none;
    background-color: white;
    width: 32px;
    height: 32px;
    font-family: "Roboto", sans-serif;
    font-size: 18px;
}

.file-upload-wrapper {
    margin: 20px 0;
}

.radio-row {
    display: flex;
    align-items: center;
    margin-bottom: 8px; /* можно убрать или уменьшить по вкусу */
}

.title_checkbox {
    margin-left: 10px;
}

.custom-file-upload {
    display: inline-block;
    padding: 12px 24px;
    cursor: pointer;
    background-color: #f0f0f0;
    color: #333;
    border: 2px dashed #bbb;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s;
}

.custom-file-upload:hover {
    background-color: #e0e0e0;
    border-color: #888;
}

.custom-file-upload input[type="file"] {
    display: none;
}

.text_none {
    text-align: center;
}

.saveModalBtn {
    margin-top: 1rem;
    width: 150px;
    height: 50px;
    background-color: #3f3aae;
    border: none;
    color: #ffffff;
    border-radius: 4px;
    font-size: 18px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.container_confirmed-btn {
    display: flex;
    justify-content: space-between;
}
</style>
