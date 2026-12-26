
<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
import AppActionMenu from '../../components/common/AppActionMenu.vue'

defineProps({
    batches: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})
const emit = defineEmits(['view', 'edit', 'delete', 'page'])
const columns = [
    { field: 'batch_number', header: 'Batch Number' },
    { field: 'medicine', header: 'Medicine' },
    { field: 'expiry_date', header: 'Expiry Date' },
    { field: 'purchase_price', header: 'Purchase Price' },
    { field: 'selling_price', header: 'Selling Price' },
    { field: 'quantity', header: 'Available Stock' },
    { field: 'is_active', header: 'Status' }
]
</script>

<template>
    <AppDataTable :value="batches" :columns="columns" :loading="loading" :total-records="totalRecords" :first="first" :rows="rows" empty-message="No medicine batches found." @page="emit('page', $event)">
        <template #medicine="{ data }">{{ data.medicine?.name || '-' }}</template>
        <template #purchase_price="{ data }">₹{{ data.purchase_price }}</template>
        <template #selling_price="{ data }">₹{{ data.selling_price }}</template>
        <template #quantity="{ data }">
            <span :class="data.quantity > 0 ? 'text-emerald-600' : 'text-red-500'">{{ data.quantity }}</span>
        </template>
        <template #is_active="{ data }">
            <AppStatusBadge :status="data.is_active" />
        </template>
        <template #actions="{ data }">
            <AppActionMenu @select="action => emit(action, data)" />
        </template>
    </AppDataTable>
</template>
