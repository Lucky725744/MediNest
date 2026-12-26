
<script setup>
import { reactive, watch } from 'vue'

const emit = defineEmits(['filter'])
const filters = reactive({ search: '', type: null })
let timer

watch(filters, () => {
    clearTimeout(timer)
    timer = setTimeout(() => emit('filter', { ...filters }), 400)
})
</script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <InputText v-model="filters.search" placeholder="Search medicine, batch or notes..." class="w-full" />
        <Select v-model="filters.type" :options="[{ label: 'All Movements', value: null }, { label: 'Stock In', value: 'IN' }, { label: 'Stock Out', value: 'OUT' }, { label: 'Adjustment', value: 'ADJUSTMENT' }]" optionLabel="label" optionValue="value" placeholder="Movement Type" class="w-full" />
    </div>
</template>
