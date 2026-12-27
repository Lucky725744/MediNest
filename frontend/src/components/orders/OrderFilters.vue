<script setup>
import { ref, watch } from 'vue'
import AppFilterBar from '../common/AppFilterBar.vue'

const emit = defineEmits(['filter'])

const filters = ref({
    search: '',
    status: '',
    payment_status: ''
})

let timer

watch(filters, () => {
    clearTimeout(timer)
    timer = setTimeout(() => emit('filter', { ...filters.value }), 400)
}, { deep: true })

const statusOptions = [
    { label: 'Pending', value: 'PENDING' },
    { label: 'Confirmed', value: 'CONFIRMED' },
    { label: 'Processing', value: 'PROCESSING' },
    { label: 'Packed', value: 'PACKED' },
    { label: 'Shipped', value: 'SHIPPED' },
    { label: 'Out for Delivery', value: 'OUT_FOR_DELIVERY' },
    { label: 'Delivered', value: 'DELIVERED' },
    { label: 'Cancelled', value: 'CANCELLED' },
    { label: 'Return Requested', value: 'RETURN_REQUESTED' },
    { label: 'Returned', value: 'RETURNED' }
]

const paymentOptions = [
    { label: 'Pending', value: 'PENDING' },
    { label: 'Paid', value: 'PAID' },
    { label: 'Failed', value: 'FAILED' },
    { label: 'Refunded', value: 'REFUNDED' },
    { label: 'Partially Refunded', value: 'PARTIALLY_REFUNDED' }
]
</script>

<template>
    <AppFilterBar>
        <template #default>
            <InputText v-model="filters.search" placeholder="Search order or customer..." />
            <Select
                v-model="filters.status"
                :options="statusOptions"
                option-label="label"
                option-value="value"
                placeholder="Order Status"
                show-clear
            />
            <Select
                v-model="filters.payment_status"
                :options="paymentOptions"
                option-label="label"
                option-value="value"
                placeholder="Payment Status"
                show-clear
            />
        </template>
    </AppFilterBar>
</template>
