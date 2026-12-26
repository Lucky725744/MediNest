
<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
import AppActionMenu from '../../components/common/AppActionMenu.vue'

defineProps({
    medicines: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})
const emit = defineEmits(['view', 'edit', 'delete', 'page'])
const columns = [
    { field: 'name', header: 'Medicine' },
    { field: 'category', header: 'Category' },
    { field: 'brand_name', header: 'Brand' },
    { field: 'selling_price', header: 'Price' },
    { field: 'prescription_required', header: 'Prescription' },
    { field: 'is_active', header: 'Status' }
]
</script>

<template>
    <AppDataTable
        :value="medicines"
        :columns="columns"
        :loading="loading"
        :total-records="totalRecords"
        :first="first"
        :rows="rows"
        empty-message="No medicines found."
        @page="emit('page', $event)"
    >
        <template #name="{ data }">
            <div class="font-medium text-slate-800 dark:text-slate-100">{{ data.name }}</div>
            <div class="text-xs text-slate-500">{{ data.generic_name || data.slug }}</div>
        </template>
        <template #category="{ data }">{{ data.category?.name || '-' }}</template>
        <template #selling_price="{ data }">
            <div class="font-medium">₹{{ data.selling_price }}</div>
            <div class="text-xs text-slate-500 line-through">₹{{ data.mrp }}</div>
        </template>
        <template #prescription_required="{ data }">
            <AppStatusBadge :status="data.prescription_required" />
        </template>
        <template #is_active="{ data }">
            <AppStatusBadge :status="data.is_active" />
        </template>
        <template #actions="{ data }">
            <AppActionMenu @select="action => emit(action, data)" />
        </template>
    </AppDataTable>
</template>
