
<script setup>
import AppDataTable from '../../components/common/AppDataTable.vue'
import AppAvatar from '../../components/common/AppAvatar.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
import AppActionMenu from '../../components/common/AppActionMenu.vue'


defineProps({
    users: Array,
    loading: Boolean,
    totalRecords: Number,
    first: Number,
    rows: Number
})

const emit = defineEmits(['view', 'edit', 'delete', 'page'])

const columns = [
    { field: 'name', header: 'User', sortable: true },
    { field: 'email', header: 'Email' },
    { field: 'phone', header: 'Phone' },
    { field: 'roles', header: 'Role' },
    { field: 'is_active', header: 'Status' }
]
</script>

<template>
    <AppDataTable
        :value="users"
        :columns="columns"
        :loading="loading"
        :total-records="totalRecords"
        :first="first"
        :rows="rows"
        @page="emit('page', $event)"
    >
        <template #name="{ data }">
            <div class="flex items-center gap-3">
                <AppAvatar :src="data.profile_image" :name="data.name" />
                <span class="font-medium">{{ data.name }}</span>
            </div>
        </template>

        <template #roles="{ data }">
            <span>{{ data.roles?.map(role => role.name).join(', ') || 'No role' }}</span>
        </template>

        <template #is_active="{ data }">
            <AppStatusBadge :status="data.is_active" />
        </template>

        <template #actions="{ data }">
            <AppActionMenu
                @select="action => emit(action, data)"
            />
        </template>
    </AppDataTable>
</template>
