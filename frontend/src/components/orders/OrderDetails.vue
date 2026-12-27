
<script setup>
import { computed, ref, watch } from 'vue'
import AppSectionCard from '../../components/common/AppSectionCard.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'

const props = defineProps({
    order: { type: Object, default: null },
    saving: Boolean
})

const emit = defineEmits(['update-status'])

const statuses = [
    'PENDING', 'CONFIRMED', 'PROCESSING', 'PACKED',
    'SHIPPED', 'OUT_FOR_DELIVERY', 'DELIVERED',
    'CANCELLED', 'RETURN_REQUESTED', 'RETURN_ACCEPTED',
    'RETURN_REJECTED', 'RETURNED'
]

const selectedStatus = ref('')

watch(
    () => props.order?.status,
    status => {
        selectedStatus.value = status?.value || status || ''
    },
    { immediate: true }
)

const formatPrice = value =>
    `₹${Number(value || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}`

const formatDate = value =>
    value ? new Date(value).toLocaleString('en-IN') : '-'

const items = computed(() => props.order?.items || [])
const shipping = computed(() => props.order?.shipping_address || {})

const updateStatus = () => {
    if (
        selectedStatus.value &&
        selectedStatus.value !== (props.order?.status?.value || props.order?.status)
    ) {
        emit('update-status', selectedStatus.value)
    }
}
</script>


<template>
    <div v-if="order" class="space-y-5">
        <!-- Order Overview -->
        <AppSectionCard title="Order Overview">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Order Number</p>
                    <p class="font-semibold">{{ order.order_number }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Order Date</p>
                    <p class="font-semibold">{{ formatDate(order.placed_at) }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Order Status</p>
                    <AppStatusBadge :status="selectedStatus" />
                </div>
                <div>
                    <p class="text-gray-500">Payment Status</p>
                    <AppStatusBadge :status="order.payment_status" />
                </div>
            </div>
        </AppSectionCard>

        <!-- Order Items -->
        <AppSectionCard title="Order Items">
            <div class="space-y-4">
                <div
                    v-for="item in items"
                    :key="item.id"
                    class="flex justify-between gap-3 border-b border-surface-200 dark:border-surface-700 pb-3"
                >
                    <div class="min-w-0">
                        <p class="font-medium">{{ item.medicine_name || item.medicine?.name }}</p>
                        <p class="text-xs text-gray-500">Batch: {{ item.batch_number || '-' }}</p>
                        <p class="text-xs text-gray-500">
                            {{ formatPrice(item.selling_price) }} × {{ item.quantity }}
                        </p>
                    </div>
                    <p class="font-semibold whitespace-nowrap">
                        {{ formatPrice(item.total_amount) }}
                    </p>
                </div>
            </div>
        </AppSectionCard>

        <!-- Price Details -->
        <AppSectionCard title="Price Details">
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span>{{ formatPrice(order.subtotal) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Discount</span>
                    <span>- {{ formatPrice(order.discount) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Shipping Charge</span>
                    <span>{{ formatPrice(order.shipping_charge) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Tax</span>
                    <span>{{ formatPrice(order.tax_amount) }}</span>
                </div>
                <div class="border-t border-surface-200 dark:border-surface-700 pt-3 flex justify-between font-bold text-base">
                    <span>Total Amount</span>
                    <span>{{ formatPrice(order.total_amount) }}</span>
                </div>
            </div>
        </AppSectionCard>

        <!-- Customer Information -->
        <AppSectionCard title="Customer Information">
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Customer Name</p>
                    <p class="font-medium">{{ order.user?.name || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-medium">{{ order.user?.email || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Phone</p>
                    <p class="font-medium">{{ order.user?.phone || '-' }}</p>
                </div>
            </div>
        </AppSectionCard>

        <!-- Shipping Information -->
        <AppSectionCard title="Shipping Information">
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Receiver Name</p>
                    <p class="font-medium">{{ shipping.name || order.shipping_name || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Phone</p>
                    <p class="font-medium">{{ shipping.phone || order.shipping_phone || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-medium">{{ shipping.email || order.shipping_email || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Delivery Address</p>
                    <p class="font-medium">
                        {{ [
                            order.shipping_address_line1,
                            order.shipping_address_line2,
                            order.shipping_city,
                            order.shipping_state,
                            order.shipping_postal_code,
                            order.shipping_country
                        ].filter(Boolean).join(', ') || '-' }}
                    </p>
                </div>
            </div>
        </AppSectionCard>

        <!-- Payment Information -->
        <AppSectionCard title="Payment Information">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Payment Method</p>
                    <p class="font-medium">{{ order.payment_method || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Payment Status</p>
                    <AppStatusBadge :status="order.payment_status" />
                </div>
            </div>
        </AppSectionCard>

        <!-- Notes -->
        <AppSectionCard v-if="order.notes" title="Order Notes">
            <p class="text-sm">{{ order.notes }}</p>
        </AppSectionCard>

        <!-- Update Status -->
        <AppSectionCard title="Update Order Status">
            <div class="flex flex-col sm:flex-row gap-3">
                <Select
                    v-model="selectedStatus"
                    :options="statuses"
                    placeholder="Select status"
                    class="w-48"
                    :disabled="saving"
                />

                <Button
                    label="Update Status"
                    icon="pi pi-check"
                    :loading="saving"
                    :disabled="!selectedStatus || selectedStatus === (order.status?.value || order.status)"
                    @click="updateStatus"
                />
            </div>
        </AppSectionCard>
    </div>

    <div v-else class="text-center text-gray-500 py-8">
        No order details available.
    </div>
</template>
