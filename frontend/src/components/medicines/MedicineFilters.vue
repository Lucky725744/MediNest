
<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
    categories: { type: Array, default: () => [] }
})
const emit = defineEmits(['filter'])
const filters = reactive({ search: '', category_id: null, is_active: null })
let timer

watch(filters, () => {
    clearTimeout(timer)
    timer = setTimeout(() => emit('filter', { ...filters }), 400)
})
</script>

<template>
    <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-900 sm:flex-row">
        <InputText v-model="filters.search" placeholder="Search medicines..." class="w-full sm:flex-1" />
        <Select v-model="filters.category_id" :options="categories" option-label="name" option-value="id" show-clear placeholder="All Categories" class="w-full sm:w-48" />
        <Select v-model="filters.is_active" :options="[
            { label: 'All Status', value: null },
            { label: 'Active', value: true },
            { label: 'Inactive', value: false }
        ]" option-label="label" option-value="value" placeholder="All Status" class="w-full sm:w-40" />
    </div>
</template>
