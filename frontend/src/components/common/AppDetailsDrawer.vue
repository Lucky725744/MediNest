
<script setup>
defineProps({
    modelValue: Boolean,
    title: { type: String, default: 'Details' },
    subtitle: String,
    width: { type: String, default: '38rem' }
})

const emit = defineEmits(['update:modelValue', 'edit'])
</script>

<template>
    <Drawer
        :visible="modelValue"
        position="right"
        :header="title"
        :style="{ width, maxWidth: '100vw' }"
        @update:visible="emit('update:modelValue', $event)"
    >
        <p v-if="subtitle" class="mb-5 text-sm text-slate-500 dark:text-slate-400">
            {{ subtitle }}
        </p>

        <div class="space-y-4 text-slate-700 dark:text-slate-200">
            <slot />
        </div>

        <template #footer>
            <div class="flex justify-end gap-3 border-t border-slate-200 dark:border-slate-700 pt-4">
                <Button
                    label="Close"
                    severity="secondary"
                    outlined
                    @click="emit('update:modelValue', false)"
                />
                <Button
                    label="Edit"
                    icon="pi pi-pencil"
                    @click="emit('edit')"
                />
            </div>
        </template>
    </Drawer>
</template>
