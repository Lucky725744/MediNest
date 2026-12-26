
<script setup>
defineProps({
    modelValue: Boolean,
    title: { type: String, default: 'Are you sure?' },
    message: { type: String, default: 'Do you want to continue?' },
    confirmLabel: { type: String, default: 'Confirm' },
    cancelLabel: { type: String, default: 'Cancel' },
    severity: { type: String, default: 'danger' },
    loading: Boolean
})

const emit = defineEmits(['update:modelValue', 'confirm'])
</script>

<template>
    <Dialog
        :visible="modelValue"
        :header="title"
        modal
        :closable="!loading"
        :draggable="false"
        :style="{ width: '28rem', maxWidth: '95vw' }"
        @update:visible="emit('update:modelValue', $event)"
    >
        <div class="flex items-start gap-3 py-2">
            <div class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center"
                :class="severity === 'danger'
                    ? 'bg-red-50 text-red-600 dark:bg-red-950 dark:text-red-400'
                    : 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400'">
                <i :class="severity === 'danger' ? 'pi pi-trash' : 'pi pi-info-circle'"></i>
            </div>

            <p class="text-sm leading-6 text-slate-600 dark:text-slate-300">
                {{ message }}
            </p>
        </div>

        <template #footer>
            <Button
                :label="cancelLabel"
                severity="secondary"
                outlined
                :disabled="loading"
                @click="emit('update:modelValue', false)"
            />

            <Button
                :label="confirmLabel"
                :severity="severity"
                :loading="loading"
                @click="emit('confirm')"
            />
        </template>
    </Dialog>
</template>
