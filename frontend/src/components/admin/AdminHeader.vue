
<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/authStore'

const props = defineProps({
    isDark: Boolean
})

const emit = defineEmits(['toggle-sidebar', 'toggle-theme', 'notifications', 'search'])

const authStore = useAuthStore()
const route = useRoute()
const router = useRouter()
const accountMenu = ref()
const search = ref('')

const pageTitle = computed(() =>
    route.meta.title || route.name || route.path.split('/').pop() || 'Dashboard'
)

const accountItems = [
    {
        label: 'Sign out',
        icon: 'pi pi-sign-out',
        command: async () => {
            await authStore.logout()
            router.push('/login')
        }
    }
]
</script>

<template>
    <header class="fixed top-0 left-0 right-0 z-50 h-16 flex items-center justify-between px-4 lg:px-6
        bg-white/90 dark:bg-slate-950/90 backdrop-blur-xl
        border-b border-slate-200 dark:border-slate-800">

        <div class="flex items-center gap-4 min-w-0">
            <Button
                icon="pi pi-bars"
                text rounded severity="secondary"
                @click="emit('toggle-sidebar')"
            />

            <div class="hidden sm:flex items-center gap-2 text-sm">
                <i class="pi pi-home text-slate-400"></i>
                <span class="text-slate-400">/</span>
                <span class="font-medium text-slate-700 dark:text-slate-200 capitalize">
                    {{ pageTitle }}
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-4">
            <div class="hidden md:flex items-center gap-2 px-3 h-9 w-64 rounded-lg
                border border-slate-200 dark:border-slate-700
                bg-slate-50 dark:bg-slate-900">
                <i class="pi pi-search text-slate-400"></i>
                <input
                    v-model="search"
                    placeholder="Search..."
                    class="w-full bg-transparent outline-none text-sm
                    text-slate-700 dark:text-slate-200"
                    @keyup.enter="emit('search', search)"
                />
                <span class="text-xs text-slate-400">⌘ K</span>
            </div>

            <Button
                :icon="isDark ? 'pi pi-sun' : 'pi pi-moon'"
                text rounded severity="secondary"
                @click="emit('toggle-theme')"
            />

            <Button
                icon="pi pi-bell"
                text rounded severity="secondary"
                @click="emit('notifications')"
            />

            <div class="h-8 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>

            <Button
                type="button"
                text
                severity="secondary"
                class="!p-1"
                @click="accountMenu.toggle($event)"
            >
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center
                        bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400 font-semibold">
                        {{ authStore.user?.name?.charAt(0)?.toUpperCase() || 'A' }}
                    </div>

                    <div class="hidden lg:block text-left">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                            {{ authStore.user?.name || 'Admin' }}
                        </p>
                        <p class="text-xs text-slate-400">Administrator</p>
                    </div>

                    <i class="pi pi-chevron-down text-xs text-slate-400 hidden lg:block"></i>
                </div>
            </Button>

            <Menu ref="accountMenu" :model="accountItems" popup />
        </div>
    </header>
</template>
