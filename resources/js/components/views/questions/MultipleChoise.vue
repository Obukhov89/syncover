<template>
    <div class="answer_container">
        <button class="add-small" @click="addAnswer">+</button>
        <div v-for="(answer, index) in state.answers" :key="index" class="answer-item">
            <input
                type="checkbox"
                :value="index"
                v-model="state.selectedAnswers"
            />
            <input class="input_text" v-model="state.answers[index]"/>
            <button @click="removeAnswer(index)" class="delete-small" title="Удалить ответ">✕</button>
        </div>
    </div>
</template>

<script setup>
import {reactive, watch} from 'vue';

const emit = defineEmits(['responseMultipleQuestion']);

const state = reactive({
    answers: [''],
    selectedAnswers: []
});

function addAnswer() {
    state.answers.push('');
}

function removeAnswer(index) {
    state.answers.splice(index, 1);
    state.selectedAnswers = state.selectedAnswers
        .filter(i => i !== index)
        .map(i => (i > index ? i - 1 : i)); // обновить индексы
}

watch(
    () => [state.answers, state.selectedAnswers],
    () => {
        emit('responseMultipleQuestion', {
            answers: [...state.answers], // создаём копию
            correctAnswer: state.selectedAnswers
        });
    },
    {deep: true}
);
</script>
