
<script setup>
defineProps({ batch: { type: Object, default: null } })
const storageUrl = import.meta.env.VITE_STORAGE_URL
</script>

<template>
    <div v-if="batch" class="space-y-4">
        <div class="rounded-lg border p-4">
            <h3 class="font-semibold text-lg">{{ batch.medicine?.name }}</h3>
            <p class="text-sm text-gray-500">Batch: {{ batch.batch_number }}</p>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label>Manufacturing Date</label><p>{{ batch.manufacturing_date || '-' }}</p></div>
            <div><label>Expiry Date</label><p>{{ batch.expiry_date || '-' }}</p></div>
            <div><label>Purchase Price</label><p>₹{{ batch.purchase_price }}</p></div>
            <div><label>MRP</label><p>₹{{ batch.mrp }}</p></div>
            <div><label>Selling Price</label><p>₹{{ batch.selling_price }}</p></div>
            <div><label>Received Quantity</label><p>{{ batch.received_quantity }}</p></div>
            <div><label>Available Quantity</label><p>{{ batch.quantity }}</p></div>
            <div><label>Status</label><p>{{ batch.is_active ? 'Active' : 'Inactive' }}</p></div>
        </div>
    </div>
</template>
