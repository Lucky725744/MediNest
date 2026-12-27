
<script setup>
import { ref, watch } from 'vue'
import AppStatusBadge from '../common/AppStatusBadge.vue'

const props = defineProps({
    order: { type: Object, default: null },
    saving: Boolean
})

const emit = defineEmits(['update-status'])
const selectedStatus = ref('')

watch(() => props.order, (order) => {
    selectedStatus.value = order?.status || ''
}, { immediate: true })

const statusOptions = [
    { label: 'Confirmed', value: 'CONFIRMED' },
    { label: 'Processing', value: 'PROCESSING' },
    { label: 'Packed', value: 'PACKED' },
    { label: 'Shipped', value: 'SHIPPED' },
    { label: 'Out for Delivery', value: 'OUT_FOR_DELIVERY' },
    { label: 'Delivered', value: 'DELIVERED' },
    { label: 'Cancelled', value: 'CANCELLED' },
    { label: 'Return Requested', value: 'RETURN_REQUESTED' },
    { label: 'Return Accepted', value: 'RETURN_ACCEPTED' },
    { label: 'Return Rejected', value: 'RETURN_REJECTED' },
    { label: 'Returned', value: 'RETURNED' }
]
</script>

<template>
    <div v-if="order" class="space-y-5">
        <section class="rounded-lg border border-surface-200 dark:border-surface-700 p-4 space-y-3">
            <h4 class="font-semibold">Update Order Status</h4>
            <AppStatusBadge :status="order.status" />
            <Select
                v-model="selectedStatus"
                :options="statusOptions"
                option-label="label"
                option-value="value"
                placeholder="Select status"
                class="w-full"
            />
            <Button
                label="Update Status"
                icon="pi pi-check"
                :loading="saving"
                :disabled="!selectedStatus || selectedStatus === order.status"
                @click="emit('update-status', selectedStatus)"
            />
        </section>

        <!-- Keep the existing customer, shipping, items and payment sections here -->
    </div>
</template>
