
<script setup>
import { ref } from 'vue'

const sidebarOpen = ref(true)

const menuItems = [
    { label: 'Dashboard', icon: 'pi pi-home', to: '/admin/dashboard' },
    { label: 'Users', icon: 'pi pi-users', to: '/admin/users' },
    { label: 'Roles & Permissions', icon: 'pi pi-shield', to: '/admin/roles' },
    { label: 'Categories', icon: 'pi pi-th-large', to: '/admin/categories' },
    { label: 'Medicines', icon: 'pi pi-box', to: '/admin/medicines' },
    { label: 'Inventory', icon: 'pi pi-warehouse', to: '/admin/inventory' },
    { label: 'Orders', icon: 'pi pi-shopping-cart', to: '/admin/orders' },
    { label: 'Payments', icon: 'pi pi-wallet', to: '/admin/payments' },
    { label: 'Prescriptions', icon: 'pi pi-file', to: '/admin/prescriptions' }
]
</script>

<template>
    <aside :class="sidebarOpen ? 'w-64' : 'w-20'"
        class="fixed top-16 bottom-0 left-0 z-40 bg-white border-r border-slate-200 transition-all duration-300 overflow-y-auto">

        <div class="flex items-center justify-end p-3 border-b border-slate-100">
            <Button :icon="sidebarOpen ? 'pi pi-angle-left' : 'pi pi-angle-right'"
                text rounded severity="secondary" @click="sidebarOpen = !sidebarOpen" />
        </div>

        <nav class="p-3 space-y-1">
            <RouterLink v-for="item in menuItems" :key="item.to" :to="item.to"
                class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors"
                active-class="bg-emerald-50 text-emerald-700">

                <i :class="item.icon" class="text-lg"></i>
                <span v-if="sidebarOpen">{{ item.label }}</span>
            </RouterLink>
        </nav>
    </aside>
</template>
