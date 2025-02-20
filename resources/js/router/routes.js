import LoginForm from "../components/LoginForm.vue";
import HomePage from "../components/HomePage.vue";
import MainPage from "../components/course/MainPage.vue";
import Journal from "../components/class_journal/Journal.vue";
import CoursePage from "../components/course/CoursePage.vue";

export default [
    {
        path: '/',
        name: 'Login',
        component:LoginForm
    },
    {
        path: '/home-page',
        name: 'Home',
        component: HomePage
    },
    {
        path: '/class-journal',
        name: 'Journal',
        component: MainPage
    },
    {
        path: '/journal/:group_id?/:disciple_id?',
        name: 'journal',
        component: Journal,
        props: {
            group_id: 1
        }
    },
    {
        path: '/indexCourse',
        name: 'course',
        component: MainPage
    },
    {
        path: '/course/:disciple_id?/:id?',
        name: 'course',
        component: CoursePage,
        props: {
            id: 1
        }
    }
]
