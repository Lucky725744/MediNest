
<script setup>
defineProps({
    message: {
        type: String,
        default: 'Loading...'
    },
    size: {
        type: String,
        default: 'md'
    },
    fullHeight: {
        type: Boolean,
        default: false
    }
})

const sizes = {
    sm: 'text-lg',
    md: 'text-2xl',
    lg: 'text-4xl'
}
</script>

<template>
    <div
        class="flex flex-col items-center justify-center gap-3 text-slate-500 dark:text-slate-400"
        :class="fullHeight ? 'min-h-[300px]' : 'py-8'"
    >
        <i
            class="pi pi-spin pi-spinner text-emerald-600 dark:text-emerald-400"
            :class="sizes[size] || sizes.md"
        ></i>

        <p class="text-sm font-medium">{{ message }}</p>
    </div>
</template>
