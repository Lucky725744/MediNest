
<script setup>
defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
    actionLabel: { type: String, default: '' },
    actionIcon: { type: String, default: 'pi pi-plus' }
})

const emit = defineEmits(['action'])
</script>

<template>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                {{ title }}
            </h1>
            <p v-if="description" class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                {{ description }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <slot name="actions" />
            <Button v-if="actionLabel"
                :label="actionLabel"
                :icon="actionIcon"
                @click="emit('action')" />
        </div>
    </div>
</template>
