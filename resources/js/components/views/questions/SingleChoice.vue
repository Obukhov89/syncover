<template>
    <div class="answer_container">
        <button class="add-small" @click="addAnswer">+</button>
        <div v-for="(answer, index) in state.answers" :key="index" class="answer-item">
            <input type="radio" :name="'true_answer'" :value="index" v-model="state.selectedAnswer"/>
            <input class="input_text" v-model="state.answers[index]"/>
            <button @click="removeAnswer(index)" class="delete-small" title="Удалить ответ">✕</button>
        </div>
    </div>
</template>


<script setup>
import {reactive, watch} from 'vue';

const emit = defineEmits(['responseSingleQuestion']);
const props = defineProps({
    question: Object,
    answerIndex: Number
});

// Используем reactive для массива объектов
const state = reactive({
    answers: [''],
    selectedAnswer: null
});

function addAnswer() {
    state.answers.push('');
}

function removeAnswer(index) {
    state.answers.splice(index, 1);

    if (state.selectedAnswer === index) {
        state.selectedAnswer = null;
    }

    if (state.selectedAnswer > index) {
        state.selectedAnswer--;
    }
}

watch(
    () => [state.answers, state.selectedAnswer],
    () => {
        emit('responseSingleQuestion', {
            answers: [...state.answers], // создаём копию
            correctAnswer: state.selectedAnswer
        });
    },
    {deep: true}
);
</script>

