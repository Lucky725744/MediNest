
<script setup>
import { computed } from 'vue'

const props = defineProps({
    status: {
        type: [String, Boolean],
        default: 'pending'
    }
})

const statusConfig = {
    active: {
        label: 'Active',
        class: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400'
    },
    inactive: {
        label: 'Inactive',
        class: 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'
    },
    pending: {
        label: 'Pending',
        class: 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-400'
    },
    completed: {
        label: 'Completed',
        class: 'bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-400'
    },
    cancelled: {
        label: 'Cancelled',
        class: 'bg-red-50 text-red-700 dark:bg-red-950 dark:text-red-400'
    }
}

const config = computed(() => {
    const key = typeof props.status === 'boolean'
        ? (props.status ? 'active' : 'inactive')
        : String(props.status).toLowerCase()

    return statusConfig[key] || {
        label: key.charAt(0).toUpperCase() + key.slice(1),
        class: 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'
    }
})
</script>

<template>
    <span
        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
        :class="config.class"
    >
        <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5"></span>
        {{ config.label }}
    </span>
</template>
