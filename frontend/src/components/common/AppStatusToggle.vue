
<script setup>
defineProps({
    modelValue: { type: Boolean, default: false },
    disabled: Boolean,
    loading: Boolean,
    activeLabel: { type: String, default: 'Active' },
    inactiveLabel: { type: String, default: 'Inactive' }
})

const emit = defineEmits(['update:modelValue', 'change'])
</script>

<template>
    <div class="flex items-center gap-2">
        <ToggleSwitch
            :modelValue="modelValue"
            :disabled="disabled || loading"
            @update:modelValue="value => {
                emit('update:modelValue', value)
                emit('change', value)
            }"
        />

        <span class="text-sm font-medium"
            :class="modelValue
                ? 'text-emerald-600 dark:text-emerald-400'
                : 'text-slate-500 dark:text-slate-400'">
            {{ modelValue ? activeLabel : inactiveLabel }}
        </span>

        <i v-if="loading" class="pi pi-spin pi-spinner text-slate-400"></i>
    </div>
</template>
