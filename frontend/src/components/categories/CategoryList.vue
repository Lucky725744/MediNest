<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
import AppActionMenu from '../../components/common/AppActionMenu.vue'

defineProps({
    categories: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})

const emit = defineEmits(['view', 'edit', 'delete', 'page'])

const columns = [
    { field: 'name', header: 'Category Name' },
    { field: 'parent', header: 'Parent Category' },
    { field: 'sort_order', header: 'Sort Order' },
    { field: 'is_active', header: 'Status' }
]
</script>

<template>
    <AppDataTable
        :value="categories"
        :columns="columns"
        :loading="loading"
        :total-records="totalRecords"
        :first="first"
        :rows="rows"
        empty-message="No categories found."
        @page="emit('page', $event)"
    >
        <template #name="{ data }">
            <div class="font-medium text-slate-800 dark:text-slate-100">
                {{ data.name }}
            </div>
            <div class="text-xs text-slate-500">{{ data.slug }}</div>
        </template>

        <template #parent="{ data }">
            {{ data.parent?.name || '-' }}
        </template>

        <template #sort_order="{ data }">
            {{ data.sort_order }}
        </template>

        <template #is_active="{ data }">
            <AppStatusBadge :status="data.is_active" />
        </template>

        <template #actions="{ data }">
            <AppActionMenu @select="action => emit(action, data)" />
        </template>
    </AppDataTable>
</template>