
<script setup>
import { reactive, watch } from 'vue'

const emit = defineEmits(['filter'])

const filters = reactive({
    search: '',
    is_active: null
})

let timer

watch(filters, () => {
    clearTimeout(timer)
    timer = setTimeout(() => emit('filter', { ...filters }), 400)
})
</script>

<template>
    <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-900 sm:flex-row">
        <InputText
            v-model="filters.search"
            placeholder="Search categories..."
            class="w-full sm:flex-1"
        />

        <Select
            v-model="filters.is_active"
            :options="[
                { label: 'All Status', value: null },
                { label: 'Active', value: true },
                { label: 'Inactive', value: false }
            ]"
            option-label="label"
            option-value="value"
            placeholder="All Status"
            class="w-full sm:w-48"
        />
    </div>
</template>
