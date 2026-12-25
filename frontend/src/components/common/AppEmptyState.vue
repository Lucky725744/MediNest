
<script setup>
defineProps({
    title: {
        type: String,
        default: 'No records found'
    },
    description: {
        type: String,
        default: 'There is nothing to display here yet.'
    },
    icon: {
        type: String,
        default: 'pi pi-inbox'
    },
    actionLabel: {
        type: String,
        default: ''
    }
})

const emit = defineEmits(['action'])
</script>

<template>
    <div class="flex flex-col items-center justify-center text-center py-12 px-4">
        <div class="flex items-center justify-center w-14 h-14 rounded-2xl
            bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">
            <i :class="icon" class="text-2xl"></i>
        </div>

        <h3 class="mt-4 text-base font-semibold text-slate-800 dark:text-slate-100">
            {{ title }}
        </h3>

        <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
            {{ description }}
        </p>

        <Button
            v-if="actionLabel"
            :label="actionLabel"
            icon="pi pi-plus"
            class="mt-5"
            @click="emit('action')"
        />
    </div>
</template>
