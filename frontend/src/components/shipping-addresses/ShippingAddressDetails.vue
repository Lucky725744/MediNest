
<script setup>
import AppStatusBadge from '../common/AppStatusBadge.vue'

defineProps({
    address: { type: Object, default: null }
})
</script>

<template>
    <div v-if="address" class="space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold text-lg">Shipping Address</h3>
            <AppStatusBadge :status="address.is_default ? 'Default' : 'Other'" />
        </div>

        <section class="rounded-lg border border-surface-200 dark:border-surface-700 p-4 space-y-2">
            <h4 class="font-semibold">Customer</h4>
            <p>{{ address.user?.name || '-' }}</p>
            <p class="text-sm text-surface-500">{{ address.user?.email || '-' }}</p>
        </section>

        <section class="rounded-lg border border-surface-200 dark:border-surface-700 p-4 space-y-2">
            <h4 class="font-semibold">Receiver Details</h4>
            <p>{{ address.name }}</p>
            <p>{{ address.phone }}</p>
            <p>{{ address.email || '-' }}</p>
        </section>

        <section class="rounded-lg border border-surface-200 dark:border-surface-700 p-4 space-y-2">
            <h4 class="font-semibold">Address</h4>
            <p>{{ address.address_line1 }}</p>
            <p v-if="address.address_line2">{{ address.address_line2 }}</p>
            <p>{{ address.city }}, {{ address.state }} - {{ address.postal_code }}</p>
            <p>{{ address.country }}</p>
        </section>
    </div>
</template>
