
<script setup>
defineProps({
    title: { type: String, required: true },
    value: { type: [String, Number], default: 0 },
    icon: { type: String, default: 'pi pi-chart-bar' },
    color: { type: String, default: 'emerald' },
    change: String,
    description: String
})

const colors = {
    emerald: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400',
    blue: 'bg-blue-50 text-blue-600 dark:bg-blue-950 dark:text-blue-400',
    orange: 'bg-orange-50 text-orange-600 dark:bg-orange-950 dark:text-orange-400',
    red: 'bg-red-50 text-red-600 dark:bg-red-950 dark:text-red-400',
    purple: 'bg-purple-50 text-purple-600 dark:bg-purple-950 dark:text-purple-400'
}
</script>

<template>
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ title }}</p>
            <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                :class="colors[color] || colors.emerald">
                <i :class="icon"></i>
            </div>
        </div>

        <h3 class="mt-4 text-2xl font-bold text-slate-800 dark:text-slate-100">
            {{ value }}
        </h3>

        <div class="mt-2 flex items-center gap-2 text-xs">
            <span v-if="change" class="font-semibold text-emerald-600 dark:text-emerald-400">
                {{ change }}
            </span>
            <span class="text-slate-500 dark:text-slate-400">{{ description }}</span>
        </div>
    </div>
</template>
