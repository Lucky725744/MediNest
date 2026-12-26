<script setup>
import { ref, onMounted } from 'vue'
import { useRoleStore } from '../../../stores/roleStore'
import { usePermissionStore } from '../../../stores/permissionStore.js'
import useAppToast from '../../../composables/useAppToast'

import RoleList from '../../../components/roles/RoleList.vue'
import RoleForm from '../../../components/roles/RoleForm.vue'
import RoleDetails from '../../../components/roles/RoleDetails.vue'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppConfirmDialog from '../../../components/common/AppConfirmDialog.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'
import AppDetailsDrawer from '../../../components/common/AppDetailsDrawer.vue'

const store = useRoleStore()
const permissionStore = usePermissionStore()
const toast = useAppToast()

const formVisible = ref(false)
const detailsVisible = ref(false)
const confirmVisible = ref(false)
const editingRole = ref(null)
const deletingRole = ref(null)
const roleForm = ref(null)

const openCreate = () => {
    editingRole.value = null
    formVisible.value = true
}

const openEdit = role => {
    editingRole.value = role
    detailsVisible.value = false
    formVisible.value = true
}

const openDetails = async role => {
    await store.getRole(role.id)
    detailsVisible.value = true
}

const saveRole = async data => {
    try {
        if (editingRole.value) {
            await store.updateRole(editingRole.value.id, data)
        } else {
            await store.createRole(data)
        }

        toast.success('Role saved successfully')
        formVisible.value = false
    } catch (error) {
        toast.error(error.response?.data?.message || 'Unable to save role')
    }
}

const deleteRole = async () => {
    try {
        await store.deleteRole(deletingRole.value.id)
        toast.success('Role deleted successfully')
        confirmVisible.value = false
    } catch (error) {
        toast.error(error.response?.data?.message || 'Unable to delete role')
    }
}

const handlePage = event => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    store.fetchRoles(true)
}

onMounted(async () => {
    await Promise.all([
        store.fetchRoles(),
        permissionStore.fetchPermissions()
    ])
})
</script>

<template>
    <div class="space-y-6">
        <AppPageHeader
            title="Roles & Permissions"
            description="Manage roles and their access permissions."
            action-label="Add Role"
            @action="openCreate"
        />

        <RoleList
            :roles="store.roles"
            :loading="store.loading"
            :total-records="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @page="handlePage"
            @view="openDetails"
            @edit="openEdit"
            @delete="role => { deletingRole = role; confirmVisible = true }"
        />
      

        <AppFormDrawer
            v-model="formVisible"
            :title="editingRole ? 'Edit Role' : 'Create Role'"
        >
            <RoleForm
                ref="roleForm"
                :role="editingRole"
                :permissions="permissionStore.permissions"
                :loading="store.saving"
                @submit="saveRole"
            />
        </AppFormDrawer>


        <AppDetailsDrawer
            v-model="detailsVisible"
            title="User Details"
            @edit="openEdit(store.selectedUser)"
        >
            <RoleDetails :role="store.selectedRole" />
        </AppDetailsDrawer>

        <AppConfirmDialog
            v-model="confirmVisible"
            title="Delete Role"
            message="Are you sure you want to delete this role?"
            confirm-label="Delete"
            :loading="store.saving"
            @confirm="deleteRole"
        />
    </div>
</template>