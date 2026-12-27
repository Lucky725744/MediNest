
<script setup>
import AppDataTable from '../common/AppDataTable.vue'
import AppStatusBadge from '../common/AppStatusBadge.vue'
import AppActionMenu from '../common/AppActionMenu.vue'

defineProps({
    orders: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})

const emit = defineEmits(['view', 'page'])

const columns = [
    { field: 'order_number', header: 'Order Number' },
    { field: 'user', header: 'Customer' },
    { field: 'total_amount', header: 'Total Amount' },
    { field: 'payment_status', header: 'Payment' },
    { field: 'status', header: 'Order Status' },
    { field: 'placed_at', header: 'Order Date' }
]
</script>

<template>
    <AppDataTable
        :value="orders"
        :columns="columns"
        :loading="loading"
        :total-records="totalRecords"
        :first="first"
        :rows="rows"
        empty-message="No orders found."
        @page="emit('page', $event)"
    >
        <template #user="{ data }">
            <div>
                <div class="font-medium">{{ data.user?.name || '-' }}</div>
                <small class="text-surface-500">{{ data.user?.email || '' }}</small>
            </div>
        </template>

        <template #total_amount="{ data }">
            ₹{{ Number(data.total_amount || 0).toFixed(2) }}
        </template>

        <template #payment_status="{ data }">
            <AppStatusBadge :status="data.payment_status" />
        </template>

        <template #status="{ data }">
            <AppStatusBadge :status="data.status" />
        </template>

        <template #placed_at="{ data }">
            {{ data.placed_at ? new Date(data.placed_at).toLocaleDateString('en-IN') : '-' }}
        </template>

        <template #actions="{ data }">
            <AppActionMenu @select="action => action === 'view' && emit('view', data)" />
        </template>
    </AppDataTable>
</template>
