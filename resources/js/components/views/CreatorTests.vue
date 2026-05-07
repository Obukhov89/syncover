<template>
    <div>
        <div class="counter_container">
            <p class="title_page">Создание нового теста</p>
        </div>
        <input v-model="testName" class="input_text" placeholder="Название теста">
        <div class="counter_container">

            <p class="text_page-middle">Введите количество желаемых вопросов:</p>
            <input v-model="countGenerate" class="counter_questions" type="number"/>
            <button @click="generateQuestions" class="btn_counter">Сформировать</button>
            <button @click="saveTest" class="btn_counter">Сохранить</button>
        </div>
        <div>
            <div v-for="(question, index) in questions" :key="question.id" :id="question.id" class="question-block">
                <p class="text_page-middle">Выберите тип вопроса:</p>
                <select class="custom-select" v-model="question.selectedType" @change="resetCorrectAnswers(question)">
                    <option value="1">С единственным выбором</option>
                    <option value="2">Множественный выбор</option>
                    <option value="3">Восстановление соответствия</option>
                </select>

                <div>
                    <p class="text_page-middle">Введите свой вопрос:</p>
                    <input type="text" v-model="question.text" class="input_text">
                </div>

                <div v-if="showAnswerOptions(question.selectedType)">
                    <p v-if="question.selectedType !== '5'" class="text_page-middle">Заполните варианты ответа и укажите
                        правильный:</p>
                    <SingleChoice
                        :question="question"
                        @responseSingleQuestion="updateAnswer(index, $event)"
                        v-if="question.selectedType === '1'"/>
                    <MultipleChoise
                        :question="question"
                        @responseMultipleQuestion="updateAnswer(index, $event)"
                        v-if="question.selectedType === '2'"/>
                    <MatchingChoice
                        :question="question"
                        @responseMatching="updateAnswer(index, $event)"
                        v-if="question.selectedType === '3'"/>
                </div>
                <button @click="deleteQuestion(index)" class="delete-btn">Удалить вопрос</button>
            </div>
        </div>
    </div>
</template>

<script>
import SingleChoice from '@/components/views/questions/SingleChoice.vue';
import MultipleChoise from '@/components/views/questions/MultipleChoise.vue';
import MatchingChoice from "@/components/views/questions/MatchingChoice.vue";
import {save_test} from "@/services/TestService.js";
import {useRoute} from "vue-router";

export default {

    components: {SingleChoice, MatchingChoice, MultipleChoise},
    data() {
        return {
            countGenerate: 0,
            questions: [],
            testName: '',
            course_id: null
        }
    },
    created() {
        const route = useRoute();
        this.course_id = route.query.course_id ?? null;
    },
    methods: {
        generateQuestions() {
            this.questions = [];
            for (let i = 0; i < this.countGenerate; i++) {
                this.questions.push({
                    id: Date.now() + i,
                    selectedType: '1',
                    text: '',
                    answers: [],
                    correctAnswers: null
                });
            }
        },
        deleteQuestion(index) {
            this.questions.splice(index, 1);
        },

        resetCorrectAnswers(question) {
            // Если тип вопроса не предполагает варианты ответов — очищаем ответы
            if (!this.showAnswerOptions(question.selectedType)) {
                question.answers = [];
                question.correctAnswers = null;
                return;
            }

            // Если тип "множественный выбор" — корректные ответы - массив
            if (question.selectedType === '2') {
                question.correctAnswers = [];
            }
            // Если тип "единственный выбор" — корректный ответ - число
            else if (question.selectedType === '1') {
                question.correctAnswers = null;
            }
        },
        showAnswerOptions(type) {
            return ['1', '2', '3'].includes(String(type));
        },

        updateAnswer(index, payload) {
            this.questions[index].answers = payload.answers
            this.questions[index].correctAnswers = payload.correctAnswer
        },

        saveTest() {
            const payload = save_test(this.testName, this.questions, this.countGenerate, this.course_id);
        }
    }
}
</script>

<style scoped>
</style>
