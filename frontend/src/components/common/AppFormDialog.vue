
<script setup>
defineProps({
    modelValue: Boolean,
    title: String,
    loading: Boolean,
    width: { type: String, default: '650px' }
})

const emit = defineEmits(['update:modelValue', 'submit'])

const close = () => emit('update:modelValue', false)
</script>

<template>
    <Dialog
        :visible="modelValue"
        :header="title"
        :style="{ width }"
        modal
        :closable="!loading"
        :dismissable-mask="!loading"
        @update:visible="emit('update:modelValue', $event)"
    >
        <div class="py-2">
            <slot />
        </div>

        <template #footer>
            <div class="flex justify-end gap-3">
                <Button
                    label="Cancel"
                    severity="secondary"
                    outlined
                    :disabled="loading"
                    @click="close"
                />

                <Button
                    label="Save"
                    icon="pi pi-check"
                    :loading="loading"
                    @click="emit('submit')"
                />
            </div>
        </template>
    </Dialog>
</template>
