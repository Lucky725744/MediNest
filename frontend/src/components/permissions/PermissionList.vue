<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppActionMenu from '../../components/common/AppActionMenu.vue'

defineProps({
    permissions: Array,
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})

const emit = defineEmits(['view', 'edit', 'delete', 'page'])

const columns = [
    { field: 'name', header: 'Permission', sortable: true },
    { field: 'slug', header: 'Slug' },
    { field: 'module', header: 'Module' }
]
</script>

<template>
    <AppDataTable
        :value="permissions"
        :columns="columns"
        :loading="loading"
        :total-records="totalRecords"
        :first="first"
        :rows="rows"
        @page="emit('page', $event)"
    >
        <template #name="{ data }">
            <span class="font-medium">{{ data.name }}</span>
        </template>

        <template #module="{ data }">
            <span class="rounded-md bg-slate-100 dark:bg-slate-800 px-2 py-1 text-xs">
                {{ data.module || '-' }}
            </span>
        </template>

        <template #actions="{ data }">
            <AppActionMenu @select="action => emit(action, data)" />
        </template>
    </AppDataTable>
</template>