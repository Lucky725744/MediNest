
<script setup>
defineProps({
    search: { type: String, default: '' },
    searchPlaceholder: { type: String, default: 'Search...' },
    loading: Boolean
})

const emit = defineEmits(['update:search', 'search', 'reset'])
</script>

<template>
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-4">
        <div class="flex flex-col lg:flex-row gap-3">
            <InputText
                :modelValue="search"
                :placeholder="searchPlaceholder"
                class="w-full lg:max-w-sm"
                @update:modelValue="emit('update:search', $event)"
                @keyup.enter="emit('search')"
            >
                <template #prefix>
                    <i class="pi pi-search text-slate-400"></i>
                </template>
            </InputText>

            <slot />

            <div class="flex gap-2 lg:ml-auto">
                <Button
                    label="Reset"
                    icon="pi pi-refresh"
                    severity="secondary"
                    outlined
                    :disabled="loading"
                    @click="emit('reset')"
                />
                <Button
                    label="Search"
                    icon="pi pi-search"
                    :loading="loading"
                    @click="emit('search')"
                />
            </div>
        </div>
    </div>
</template>
