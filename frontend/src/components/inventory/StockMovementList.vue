
<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'

defineProps({
    movements: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})
const emit = defineEmits(['view', 'page'])
const columns = [
    { field: 'type', header: 'Movement Type' },
    { field: 'medicine', header: 'Medicine' },
    { field: 'batch', header: 'Batch Number' },
    { field: 'quantity', header: 'Quantity' },
    { field: 'created_by_user', header: 'Created By' },
    { field: 'created_at', header: 'Date' }
]
</script>

<template>
    <AppDataTable :value="movements" :columns="columns" :loading="loading" :total-records="totalRecords" :first="first" :rows="rows" empty-message="No stock movements found." @page="emit('page', $event)">
        <template #type="{ data }">
            <AppStatusBadge :status="data.type" />
        </template>
        <template #medicine="{ data }">{{ data.medicine_batch?.medicine?.name || '-' }}</template>
        <template #batch="{ data }">{{ data.medicine_batch?.batch_number || '-' }}</template>
        <template #quantity="{ data }">
            <span :class="data.type === 'IN' ? 'text-emerald-600' : data.type === 'OUT' ? 'text-red-500' : 'text-amber-600'">
                {{ data.type === 'OUT' ? '-' : data.type === 'IN' ? '+' : '' }}{{ data.quantity }}
            </span>
        </template>
        <template #created_by_user="{ data }">{{ data.created_by_user?.name || '-' }}</template>
        <template #created_at="{ data }">{{ new Date(data.created_at).toLocaleString() }}</template>
    </AppDataTable>
</template>
