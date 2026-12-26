
<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
import AppActionMenu from '../../components/common/AppActionMenu.vue'

defineProps({
    batches: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: { type: Number, default: 0 },
    first: { type: Number, default: 0 },
    rows: { type: Number, default: 15 }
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
    <AppDataTable :value="batches" :columns="columns" :loading="loading" :totalRecords="totalRecords" :first="first" :rows="rows" @page="emit('page', $event)">
        <template #body="{ data, field }">
            <span v-if="field === 'medicine'">{{ data.medicine?.name || '-' }}</span>
            <span v-else-if="field === 'purchase_price' || field === 'selling_price'">₹{{ data[field] }}</span>
            <Tag v-else-if="field === 'is_active'" :value="data.is_active ? 'Active' : 'Inactive'" :severity="data.is_active ? 'success' : 'secondary'" />
            <span v-else>{{ data[field] ?? '-' }}</span>
        </template>
        <template #actions="{ data }">
            <AppActionMenu
                :items="[
                    { label: 'View', icon: 'pi pi-eye', command: () => emit('view', data) },
                    { label: 'Edit', icon: 'pi pi-pencil', command: () => emit('edit', data) },
                    { label: 'Delete', icon: 'pi pi-trash', command: () => emit('delete', data) }
                ]"
            />
        </template>
    </AppDataTable>
</template>
