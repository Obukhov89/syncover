const routes = [
    {
        path: '/test/new',
        name: 'CreatorTests',
        component: () => import('../components/views/CreatorTests.vue'),
    },
    // {
    //   path: '/auth/login',
    //   name: 'Login',
    //   component: () => import('../components/LoginForm.vue')
    // }
]

export default routes
