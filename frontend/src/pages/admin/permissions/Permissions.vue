
<script setup>
import { ref, onMounted } from 'vue'
import { usePermissionStore } from '../../../stores/permissionStore'
import useAppToast from '../../../composables/useAppToast'

import PermissionList from '../../../components/permissions/PermissionList.vue'
import PermissionForm from '../../../components/permissions/PermissionForm.vue'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppConfirmDialog from '../../../components/common/AppConfirmDialog.vue'
import AppFormDialog from '../../../components/common/AppFormDialog.vue'

const store = usePermissionStore()
const toast = useAppToast()

const formVisible = ref(false)
const confirmVisible = ref(false)
const editingPermission = ref(null)
const deletingPermission = ref(null)
const permissionForm = ref(null)

const openCreate = () => {
    editingPermission.value = null
    formVisible.value = true
}

const openEdit = permission => {
    editingPermission.value = permission
    formVisible.value = true
}

const savePermission = async data => {
    try {
        if (editingPermission.value) {
            await store.updatePermission(editingPermission.value.id, data)
            toast.success('Permission updated successfully')
        } else {
            await store.createPermission(data)
            toast.success('Permission created successfully')
        }

        formVisible.value = false
    } catch (error) {
        toast.error(error.response?.data?.message || 'Unable to save permission')
    }
}

const confirmDelete = permission => {
    deletingPermission.value = permission
    confirmVisible.value = true
}

const deletePermission = async () => {
    try {
        await store.deletePermission(deletingPermission.value.id)
        toast.success('Permission deleted successfully')
        confirmVisible.value = false
    } catch (error) {
        toast.error(error.response?.data?.message || 'Unable to delete permission')
    }
}

const handlePage = event => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    store.fetchPermissions()
}

onMounted(() => store.fetchPermissions())
</script>

<template>
    <div class="space-y-6">
        <AppPageHeader
            title="Permissions"
            description="Manage system permissions and access controls."
            action-label="Add Permission"
            @action="openCreate"
        />

        <PermissionList
            :permissions="store.permissions"
            :loading="store.loading"
            :total-records="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @page="handlePage"
            @edit="openEdit"
            @delete="confirmDelete"
        />

        <AppFormDialog
            v-model="formVisible"
            :title="editingPermission ? 'Edit Permission' : 'Create Permission'"
            :loading="store.saving"
            @submit="permissionForm?.submit()"
        >
            <PermissionForm
                ref="permissionForm"
                :permission="editingPermission"
                :loading="store.saving"
                @submit="savePermission"
            />
        </AppFormDialog>

        <AppConfirmDialog
            v-model="confirmVisible"
            title="Delete Permission"
            :message="`Are you sure you want to delete ${deletingPermission?.name}?`"
            confirm-label="Delete"
            :loading="store.saving"
            @confirm="deletePermission"
        />
    </div>
</template>
