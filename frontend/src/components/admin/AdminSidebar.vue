
<script setup>
import { ref } from 'vue'
import { useRoute } from 'vue-router'

defineProps({ collapsed: Boolean })

const route = useRoute()
const expanded = ref(['Management'])

const groups = [
    {
        label: 'GENERAL',
        items: [
            { label: 'Dashboard', icon: 'pi pi-home', to: '/admin/dashboard' }
        ]
    },
    {
        label: 'MANAGEMENT',
        items: [
            { label: 'Users', icon: 'pi pi-users', to: '/admin/users' },
            { label: 'Shipping Addresses', icon: 'pi pi-map-marker', to: '/admin/shipping-addresses' },
            { label: 'Roles & Permissions', icon: 'pi pi-shield', to: '/admin/roles' },
            { label: 'Categories', icon: 'pi pi-th-large', to: '/admin/categories' },
            { label: 'Medicines', icon: 'pi pi-box', to: '/admin/medicines' },
            { label: 'Medicine Batches', icon: 'pi pi-box', to: '/admin/inventory/medicine-batches' },
            { label: 'Stock Movements', icon: 'pi pi-history', to: '/admin/inventory/stock-movements' },
            { label: 'Orders', icon: 'pi pi-shopping-cart', to: '/admin/orders' },
            { label: 'Payments', icon: 'pi pi-wallet', to: '/admin/payments' },
            { label: 'Prescriptions', icon: 'pi pi-file', to: '/admin/prescriptions' }
        ]
    },
    {
        label: 'PREFERENCES',
        items: [
            { label: 'Settings', icon: 'pi pi-cog', to: '/admin/settings' }
        ]
    }
]

const active = (item) => route.path === item.to
</script>

<template>
    <aside
        class="fixed left-0 top-16 bottom-0 z-40 flex flex-col
        border-r border-slate-200 dark:border-slate-800
        bg-white dark:bg-slate-950 transition-all duration-200"
        :class="collapsed ? 'w-[72px]' : 'w-[260px]'"
    >
        <!-- Workspace -->
        <div class="p-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 shrink-0 rounded-xl bg-emerald-600
                    flex items-center justify-center text-white">
                    <i class="pi pi-heart-fill"></i>
                </div>

                <div v-if="!collapsed" class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">
                        MediNest
                    </p>
                    <p class="text-xs text-slate-400">Admin workspace</p>
                </div>

                <i v-if="!collapsed"
                    class="pi pi-chevron-down ml-auto text-xs text-slate-400">
                </i>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6">
            <div v-for="group in groups" :key="group.label">
                <p v-if="!collapsed"
                    class="px-3 mb-2 text-[10px] font-semibold tracking-[1.2px]
                    text-slate-400 dark:text-slate-500">
                    {{ group.label }}
                </p>

                <RouterLink
                    v-for="item in group.items"
                    :key="item.to"
                    :to="item.to"
                    :title="collapsed ? item.label : ''"
                    class="group flex items-center gap-3 px-3 py-2.5 mb-1
                    rounded-lg text-[13px] font-medium transition-colors
                    text-slate-600 dark:text-slate-400
                    hover:bg-slate-100 dark:hover:bg-slate-900
                    hover:text-slate-900 dark:hover:text-white"
                    :class="active(item)
                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400'
                        : ''"
                >
                    <i
                        :class="[
                            item.icon,
                            'text-base shrink-0',
                            active(item) ? 'text-emerald-600 dark:text-emerald-400' : ''
                        ]"
                    ></i>

                    <span v-if="!collapsed" class="truncate">
                        {{ item.label }}
                    </span>

                    <i v-if="active(item) && !collapsed"
                        class="pi pi-circle-fill ml-auto text-[6px]">
                    </i>
                </RouterLink>
            </div>
        </nav>

        <!-- Bottom -->
        <div class="p-3 border-t border-slate-100 dark:border-slate-800">
            <RouterLink
                to="/admin/settings"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg
                text-sm text-slate-500 hover:bg-slate-100
                dark:hover:bg-slate-900 dark:text-slate-400"
            >
                <i class="pi pi-cog text-base"></i>
                <span v-if="!collapsed">Settings</span>
            </RouterLink>
        </div>
    </aside>
</template>
