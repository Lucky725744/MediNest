
<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
import AppActionMenu from '../../components/common/AppActionMenu.vue'

defineProps({
    roles: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})

const emit = defineEmits(['view', 'edit', 'delete', 'page'])

const columns = [
    { field: 'name', header: 'Role Name', sortable: true },
    { field: 'slug', header: 'Slug' },
    { field: 'permissions', header: 'Permissions' },
    { field: 'is_active', header: 'Status' }
]
</script>

<template>
    <AppDataTable
        :value="roles"
        :columns="columns"
        :loading="loading"
        :total-records="totalRecords"
        :first="first"
        :rows="rows"
        empty-message="No roles found."
        @page="emit('page', $event)"
    >
        <template #name="{ data }">
            <div class="font-medium text-slate-800 dark:text-slate-100">
                {{ data.name }}
            </div>
        </template>

        <template #slug="{ data }">
            <span class="text-xs text-slate-500">
                {{ data.slug }}
            </span>
        </template>

        <template #permissions="{ data }">
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                {{ data.permissions?.length || 0 }} permissions
            </span>
        </template>

        <template #is_active="{ data }">
            <AppStatusBadge :status="data.is_active" />
        </template>

        <template #actions="{ data }">
            <AppActionMenu @select="action => emit(action, data)" />
        </template>
    </AppDataTable>
</template>
