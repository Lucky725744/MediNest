
<script setup>
import AppDataTable from '../common/AppDataTable.vue'
import AppStatusBadge from '../common/AppStatusBadge.vue'
import AppActionMenu from '../common/AppActionMenu.vue'

defineProps({
    addresses: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})

const emit = defineEmits(['view', 'edit', 'delete', 'page'])

const columns = [
    { field: 'user', header: 'Customer' },
    { field: 'name', header: 'Receiver' },
    { field: 'phone', header: 'Phone' },
    { field: 'city', header: 'City' },
    { field: 'country', header: 'Country' },
    { field: 'is_default', header: 'Default' }
]
</script>

<template>
    <AppDataTable
        :value="addresses"
        :columns="columns"
        :loading="loading"
        :total-records="totalRecords"
        :first="first"
        :rows="rows"
        empty-message="No shipping addresses found."
        @page="emit('page', $event)"
    >
        <template #user="{ data }">
            <div>
                <p class="font-medium">{{ data.user?.name || '-' }}</p>
                <small class="text-surface-500">{{ data.user?.email || '' }}</small>
            </div>
        </template>

        <template #is_default="{ data }">
            <AppStatusBadge :status="data.is_default ? 'Default' : 'Other'" />
        </template>

        <template #actions="{ data }">
            <AppActionMenu @select="action => emit(action, data)" />
        </template>
    </AppDataTable>
</template>
