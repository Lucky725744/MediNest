
<script setup>
import { ref, onMounted } from 'vue'
import AdminHeader from '../components/admin/AdminHeader.vue'
import AdminSidebar from '../components/admin/AdminSidebar.vue'

const sidebarOpen = ref(true)
const isDark = ref(localStorage.getItem('theme') === 'dark')

const toggleTheme = () => {
    isDark.value = !isDark.value
    localStorage.setItem('theme', isDark.value ? 'dark' : 'light')
    document.documentElement.classList.toggle('dark', isDark.value)
}

onMounted(() => {
    document.documentElement.classList.toggle('dark', isDark.value)
})
</script>

<template>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-950">
        <AdminHeader
            :is-dark="isDark"
            @toggle-sidebar="sidebarOpen = !sidebarOpen"
            @toggle-theme="toggleTheme"
        />

        <AdminSidebar :collapsed="!sidebarOpen" />

        <main
            class="pt-20 min-h-screen flex flex-col transition-all duration-300"
            :class="sidebarOpen ? 'ml-[260px]' : 'ml-[72px]'"
        >
            <div class="flex-1 p-6">
                <RouterView />
            </div>
        </main>
    </div>
</template>
