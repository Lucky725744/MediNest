<script setup>
defineProps({
    modelValue: Boolean,
    title: { type: String, default: 'Form' },
    subtitle: String,
    width: { type: String, default: '38rem' },
    loading: Boolean,
    submitLabel: { type: String, default: 'Save' },
    submitDisabled: Boolean
})

const emit = defineEmits(['update:modelValue', 'submit'])
</script>

<template>
    <Drawer
        :visible="modelValue"
        position="right"
        :header="title"
        :style="{ width, maxWidth: '100vw' }"
        :modal="true"
        :dismissable="!loading"
        :closable="!loading"
        @update:visible="emit('update:modelValue', $event)"
    >
        <div v-if="subtitle" class="mb-5 text-sm text-slate-500 dark:text-slate-400">
            {{ subtitle }}
        </div>

        <div class="min-h-0">
            <slot />
        </div>

        <template #footer>
            <div class="flex justify-end gap-3 border-t border-slate-200 dark:border-slate-700 pt-4">
                <Button
                    label="Cancel"
                    severity="secondary"
                    outlined
                    :disabled="loading"
                    @click="emit('update:modelValue', false)"
                />
                <Button
                    :label="submitLabel"
                    :loading="loading"
                    :disabled="submitDisabled"
                    @click="emit('submit')"
                />
            </div>
        </template>
    </Drawer>
</template>