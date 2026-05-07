import * as path from "node:path";
import MainMenu from '../components/menu_items/AdminMenu.vue';
import MenuAdmin from  '../components/menu_items/AdminPanel.vue';

const routes = [
    {
        path: '/',
        name: 'StartPage',
        components:{
            default: () => import("../components/views/StartPage.vue"),
            menu: MainMenu
        },
    },
    {
        path: '/test/new',
        name: 'CreatorTests',
        components:{
            default: () => import('../components/views/CreatorTests.vue'),
            menu: MainMenu
        },
    },
    {
        path: '/course/new',
        name: 'CreatorCourses',
        components:{
            default: () => import('../components/views/CreatorCourses.vue'),
            menu: MainMenu
        },
    },
    {
        path: '/course/list',
        name: 'CoursesList',
        components:{
            default: () => import('../components/views/courses/CoursesList.vue'),
            menu: MainMenu
        },
    },
    {
        path: '/course/:id',
        name: 'CourseCard',
        components:{
            default: () => import('../components/views/courses/CourseCard.vue'),
            menu: MainMenu
        },
    },
    {
        path: '/lecture/:id',
        name: 'LectureCard',
        components:{
            default: () => import('../components/views/courses/LectureCard.vue'),
            menu: MainMenu
        },
    },
    {
        path: '/admin/index',
        name: 'AdminPanel',
        components:{
            default: () => import('../components/admin_panel/MainAdmin.vue'),
            menu: MenuAdmin
        },
    },
    {
        path: '/admin/users/list',
        name: 'UserManagement',
        components:{
            default: () => import('../components/admin_panel/UserManagement.vue'),
            menu: MenuAdmin
        },
    },
    {
        path: '/admin/user/:id',
        name: 'UserCard',
        components:{
            default: () => import('../components/admin_panel/UserCard.vue'),
            menu: MenuAdmin
        },
    },
    {
        path: '/admin/roles/panel',
        name: 'RolesPanel',
        components:{
            default: () => import('../components/admin_panel/RolesPanel.vue'),
            menu: MenuAdmin
        },
    }
]

export default routes
