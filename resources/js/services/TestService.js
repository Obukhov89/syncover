import axios from "axios";

export function save_test(testName, questions, countGenerate, course_id) {
    const requestData = {
        test_name: testName,
        count_questions: countGenerate,
        id_course: course_id,
        questions: questions.map(q => {
            const base = {
                type_question: q.selectedType || '1',
                text: q.text,
            };

            if (q.selectedType === '3') {
                // Вопрос на соответствие
                const correct = Array.isArray(q.correctAnswers) ? q.correctAnswers : [];
                base.answers = q.answers.map(pair => ({
                    key: pair.key,
                    pair_question: pair.question,
                    pair_answer: pair.answer,
                    right_answer: correct.some(
                        correctPair =>
                            correctPair.question === pair.question &&
                            correctPair.answer === pair.answer
                    ),
                    text: '', // на всякий случай
                }));
            } else {
                const correctIndex = typeof q.correctAnswers === 'number' || typeof q.correctAnswers === 'string'
                    ? parseInt(q.correctAnswers)
                    : null;

                base.answers = q.answers.map((text, index) => ({
                    text,
                    right_answer: index === correctIndex,
                }));
            }

            return base;
        })
    };

    return axios.post('/saveTest', requestData)
        .then(response => {
            console.log('Тест успешно сохранён:', response.data);
            return response.data;
        })
        .catch(error => {
            console.error('Ошибка при сохранении теста:', error);
            throw error;
        });
}

export function getTestsName() {
    return axios.get('/getTestsName')
        .then(response => {
            return response.data
        })
        .catch(error => {
            throw error;
        })
}

export function linkTestToCourse(arrId) {

    let objData = arrId.reduce((acc, test, i) => ({
        ...acc, [`testId_${i + 1}`]: test
    }), {});

    return axios.post('/linkTest', objData)
        .then((response) => {
            console.log(response)
        })
        .catch(error => {
            throw error;
        })
}
