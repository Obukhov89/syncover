<template>
    <div class="p-4 max-w-2xl mx-auto space-y-2">
        <button @click="addPair" class="add-small mb-2">+</button>

        <div
            v-for="(pair, index) in localPairs"
            :key="index"
            class="flex items-center gap-3"
        >
            <span class="w-6 text-right font-semibold">{{ letterLabel(index) }}.</span>

            <input
                type="text"
                v-model="pair.question"
                :placeholder="`Вопрос ${letterLabel(index)}`"
                class="input_text flex-1"
            />

            <span>→</span>

            <input
                type="text"
                v-model="pair.answer"
                :placeholder="`Ответ ${index + 1}`"
                class="input_text flex-1"
            />

            <button @click="removePair(index)" class="delete-small bg-red-600 text-white rounded px-2 py-1">✕</button>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue'

const props = defineProps({
    question: {
        type: Object,
        required: true,
    },
})

const emit = defineEmits(['responseMatching'])

const localPairs = ref([])

onMounted(() => {
    if (Array.isArray(props.question.answers)) {
        localPairs.value = [...props.question.answers]
    } else {
        localPairs.value = []
    }
})

watch(
    localPairs,
    () => {
        const mapped = localPairs.value.map((pair, index) => ({
            key: letterLabel(index),
            value: (index + 1).toString(),
            question: pair.question,
            answer: pair.answer,
        }))

        emit('responseMatching', {
            answers: mapped,
            correctAnswer: mapped, // при необходимости можно разделить
        })
    },
    { deep: true, immediate: true }
)

function addPair() {
    localPairs.value.push({ question: '', answer: '' })
}

function removePair(index) {
    localPairs.value.splice(index, 1)
}

function letterLabel(index) {
    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
    return alphabet[index] || '?'
}
</script>

<style scoped>


.delete-small {
    font-size: 18px;
    height: 36px;
    width: 36px;
    text-align: center;
    font-weight: bold;
}
</style>
