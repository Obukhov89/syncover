<template>
    <div class="blank-choice-container">
        <h2 class="heading">Создание теста «Дополнение»</h2>

        <label class="label">Текст задания:</label>
        <textarea
            v-model="rawText"
            @input="parseBlanks"
            rows="5"
            placeholder="Введите текст с пропусками. Используйте ___ для пропусков."
            class="textarea"
        ></textarea>

        <div v-if="blanks.length > 0" class="section">
            <h3 class="subheading">Ответы на пропуски:</h3>
            <div
                v-for="(blank, index) in blanks"
                :key="index"
                class="blank-row"
            >
                <span>Пропуск {{ index + 1 }}:</span>
                <input
                    v-model="blanks[index]"
                    class="input"
                    placeholder="Правильный ответ"
                />
            </div>
        </div>

        <div class="section">
            <h3 class="subheading">Предпросмотр:</h3>
            <p class="preview">
        <span
            v-for="(part, index) in previewParts"
            :key="index"
        >
          <span v-if="part === '___'" class="blank-line"></span>
          <span v-else>{{ part }}</span>
        </span>
            </p>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const rawText = ref('')
const blanks = ref([])

function parseBlanks() {
    const matches = [...rawText.value.matchAll(/___/g)]
    const currentCount = blanks.value.length
    const neededCount = matches.length

    if (neededCount > currentCount) {
        for (let i = currentCount; i < neededCount; i++) {
            blanks.value.push('')
        }
    } else if (neededCount < currentCount) {
        blanks.value.splice(neededCount)
    }
}

const previewParts = computed(() => {
    return rawText.value.split(/(___)/g)
})

const formattedJson = computed(() =>
    JSON.stringify({
        text: rawText.value,
        answers: blanks.value,
    }, null, 2)
)

function submit() {
    console.log('Готовый JSON:', {
        text: rawText.value,
        answers: blanks.value,
    })
}
</script>

<style scoped>
.blank-choice-container {
    margin-top: 1rem;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-family: sans-serif;
}

.heading {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
}

.label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

.textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    resize: vertical;
    font-size: 14px;
}

.section {
    margin-top: 20px;
}

.subheading {
    font-size: 18px;
    margin-bottom: 10px;
    font-weight: 600;
}

.blank-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.input {
    flex: 1;
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}

.preview {
    background-color: #f9f9f9;
    padding: 15px;
    border-radius: 6px;
    line-height: 1.6;
    border: 1px solid #eee;
}

.blank-line {
    display: inline-block;
    width: 60px;
    border-bottom: 1px solid #999;
    margin: 0 4px;
}

.json-output {
    background-color: #f5f5f5;
    padding: 12px;
    border-radius: 6px;
    font-family: monospace;
    font-size: 13px;
    border: 1px solid #ddd;
    white-space: pre-wrap;
}

.save-button {
    margin-top: 20px;
    background-color: #4CAF50;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}

.save-button:hover {
    background-color: #45a049;
}
</style>
