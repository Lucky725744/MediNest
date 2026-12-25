
<script setup>
defineProps({
    actions: {
        type: Array,
        default: () => [
            { label: 'View', value: 'view', icon: 'pi pi-eye' },
            { label: 'Edit', value: 'edit', icon: 'pi pi-pencil' },
            { label: 'Delete', value: 'delete', icon: 'pi pi-trash', danger: true }
        ]
    }
})

const emit = defineEmits(['select'])
</script>

<template>
    <div class="flex items-center justify-end gap-1">
        <button
            v-for="action in actions"
            :key="action.value"
            type="button"
            :title="action.label"
            :aria-label="action.label"
            class="w-8 h-8 flex items-center justify-center rounded-lg transition-colors
            hover:bg-slate-100 dark:hover:bg-slate-800"
            :class="action.danger
                ? 'text-red-500 hover:text-red-600'
                : 'text-slate-500 hover:text-emerald-600 dark:text-slate-400'"
            @click="emit('select', action.value)"
        >
            <i :class="action.icon"></i>
        </button>
    </div>
</template>
