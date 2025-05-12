<template>
    <div class="creator">
        <div v-for="(step, index) in steps" :key="index" class="step-input">
            <input
                class="custom-select"
                v-model="steps[index]"
                placeholder="Введите шаг..."
            />
            <button class="delete-small" @click="removeStep(index)">X</button>
        </div>
        <button class="add-small" @click="addStep">+</button>
    </div>
</template>


<script setup>
import { ref, watch, onMounted } from 'vue'

const props = defineProps({
    question: Object,
})
const emit = defineEmits(['responseSequence'])

const steps = ref([])

// Инициализируем при монтировании
onMounted(() => {
    if (Array.isArray(props.question.answers)) {
        steps.value = [...props.question.answers]
    }
})

// Отслеживаем изменения и эмитим
watch(steps, (newSteps) => {
    emit('responseSequence', {
        answers: newSteps,
        correctAnswer: [...newSteps]
    })
}, { deep: true })

</script>

<style scoped>
.step-input {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}

input {
    flex: 1;
    padding: 6px;
}
</style>
