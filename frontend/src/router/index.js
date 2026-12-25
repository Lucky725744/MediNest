
import { createRouter, createWebHistory } from 'vue-router'
import Login from '../pages/auth/Login.vue'
import Register from '../pages/auth/Register.vue'
import AdminLayout from '../layouts/AdminLayout.vue'
import Dashboard from '../pages/admin/Dashboard.vue'
import Users from '../pages/admin/users/Users.vue'


const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/login', component: Login },
        { path: '/register', component: Register },
        {
            path: '/admin',
            component: AdminLayout,
            children: [
                { path: '', redirect: '/admin/dashboard' },
                { path: 'dashboard', component: Dashboard },
                { path: 'users', component: Users }
            ]
        },
        { path: '/', redirect: '/admin/dashboard' }
    ]
})

export default router
