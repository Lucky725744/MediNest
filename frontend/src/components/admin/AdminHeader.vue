
<script setup>
import { useAuthStore } from '../../stores/authStore'

const authStore = useAuthStore()
</script>

<template>
    <header class="fixed top-0 left-0 right-0 z-50 h-16 bg-white border-b border-slate-200 px-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <h1 class="text-xl font-bold text-emerald-800">MediNest</h1>
            <span class="text-xs bg-emerald-50 text-emerald-700 px-2 py-1 rounded-md">Admin Panel</span>
        </div>

        <div class="flex items-center gap-4">
            <Button icon="pi pi-bell" text rounded severity="secondary" />

            <div class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold">
                    {{ authStore.user?.name?.charAt(0) || 'A' }}
                </div>
                <div class="hidden sm:block">
                    <p class="text-sm font-semibold text-slate-700">{{ authStore.user?.name || 'Admin' }}</p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>
            </div>

            <Button icon="pi pi-sign-out" text rounded severity="secondary" @click="authStore.logout" />
        </div>
    </header>
</template>
