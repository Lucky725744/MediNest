
import { createRouter, createWebHistory } from 'vue-router'
import Login from '../pages/auth/Login.vue'
import Register from '../pages/auth/Register.vue'
import AdminLayout from '../layouts/AdminLayout.vue'
import Dashboard from '../pages/admin/Dashboard.vue'
import Users from '../pages/admin/users/Users.vue'
import Roles from '../pages/admin/roles/Roles.vue'
import Permissions from '../pages/admin/permissions/Permissions.vue'
import Categories from '../pages/admin/categories/Categories.vue'
import Medicines from '../pages/admin/medicines/Medicines.vue'
import MedicineBatches from '../pages/admin/MedicineBatches/MedicineBatches.vue'
import StockMovements from '../pages/admin/inventory/StockMovements.vue'
import Orders from '../pages/admin/orders/Orders.vue'
import ShippingAddresses from '../pages/admin/shipping-addresses/ShippingAddresses.vue'
import { useAuthStore } from '../stores/authStore'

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
                { path: 'dashboard', component: Dashboard, meta: { title: 'Dashboard' } },
                { path: 'users', component: Users, meta: { title: 'Users' } },
                { path: 'roles', component: Roles, meta: { title: 'Roles & Permissions' } },
                { path: 'permissions', component: Permissions, meta: { title: 'Permissions' } },
                { path: 'categories', component: Categories, meta: { title: 'admin-categories' } },
                { path: 'medicines', component: Medicines, meta: { title: 'admin-medicines' } },
                { path: 'inventory/medicine-batches', component: MedicineBatches, meta: { title: 'medicine-batches' } },
                { path: 'inventory/stock-movements', component: StockMovements, meta: { title: 'stock-movements' } },
                { path: 'orders', component: Orders, meta: { title: 'admin-orders' } },
                { path: 'shipping-addresses', component: ShippingAddresses, meta: { title: 'admin-shipping-addresses' } }
            ]
        },
        { path: '/', redirect: '/admin/dashboard' }
    ]
})

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore()

    if (!authStore.initialized) {
        await authStore.initializeAuth()
    }

    if (authStore.isAuthenticated && ['/login', '/register'].includes(to.path)) {
        return next('/admin/dashboard')
    }

    if (to.path.startsWith('/admin') && !authStore.isAuthenticated) {
        return next('/login')
    }

    next()
})

export default router
