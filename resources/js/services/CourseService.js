import {useAuthStore} from "../store/auth.store"
import axios from "axios";

export function saveCourse(data) {
    const authStore = useAuthStore();

    const requestData = {
        name_course: data,
        id_user_create: authStore.id_user,
    }

    axios.post('/saveCourse', requestData).then((response) => {
        console.log(response.data)
    })
}

export function getAllCourses() {
    return axios.get('/getCourses')
        .then(response => {
            console.log("Courses:", response.data);
            return response.data;
        })
        .catch(error => {
            console.error("Ошибка при получении курсов:", error);
            throw error;
        });
}

export function getAllLectures(idCourse) {
    const data = { course_id: idCourse };

    return axios.post('/getAllLecturesWithCourse', data)
        .then(response => {
            return response.data.reduce((acc, item) => {
                let type = 'other';
                switch (item.type_lecture) {
                    case 'Лекция':
                        type = 'lecture';
                        break;
                    case 'Лабораторная':
                        type = 'laba';
                        break;
                }
                if (!acc[type]) acc[type] = [];
                acc[type].push(item);
                return acc;
            }, { lecture: [], laba: [], other: [] });
        })
        .catch(error => {
            console.error("Ошибка при получении лекций:", error);
            throw error;
        });
}

export function getLectureById(lectureId){
    let data = {
        lecture_id: lectureId
    }
    return axios.post('/lectureGetById', data)
        .then(response => {
            console.log("Lecture:", response.data);
            return response.data;
        })
        .catch(error => {
            console.error("Ошибка при получении лекций:", error);
            throw error;
        });
}
