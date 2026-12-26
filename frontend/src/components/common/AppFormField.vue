
<script setup>
defineProps({
    label: String,
    error: String,
    required: Boolean,
    hint: String,
    fieldId: String
})
</script>

<template>
    <div class="w-full space-y-1.5">
        <label v-if="label" :for="fieldId"
            class="block text-sm font-medium text-slate-700 dark:text-slate-300">
            {{ label }}
            <span v-if="required" class="text-red-500">*</span>
        </label>

        <slot />

        <p v-if="hint && !error" class="text-xs text-slate-500 dark:text-slate-400">
            {{ hint }}
        </p>

        <p v-if="error" class="text-xs text-red-600 dark:text-red-400">
            {{ error }}
        </p>
    </div>
</template>
