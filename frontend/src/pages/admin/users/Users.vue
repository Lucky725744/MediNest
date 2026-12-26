
<script setup>
import { ref, onMounted } from 'vue'
import { useUserStore } from '../../../stores/userStore'
import useAppToast from '../../../composables/useAppToast'
import { useRoleStore } from '../../../stores/roleStore'

import UserFilters from '../../../components/users/UserFilters.vue'
import UserList from '../../../components/users/UserList.vue'
import UserForm from '../../../components/users/UserForm.vue'
import UserDetails from '../../../components/users/UserDetails.vue'

import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'
import AppDetailsDrawer from '../../../components/common/AppDetailsDrawer.vue'
import AppConfirmDialog from '../../../components/common/AppConfirmDialog.vue'
import AppEmptyState from '../../../components/common/AppEmptyState.vue'

const store = useUserStore()
const roleStore = useRoleStore()
const toast = useAppToast()

const formVisible = ref(false)
const detailsVisible = ref(false)
const confirmVisible = ref(false)
const editingUser = ref(null)
const deletingUser = ref(null)

const openCreate = () => {
    editingUser.value = null
    formVisible.value = true
}

const openEdit = (user) => {
    editingUser.value = user
    detailsVisible.value = false
    formVisible.value = true
}

const openDetails = (user) => {
    store.selectedUser = user
    detailsVisible.value = true
}

const saveUser = async (data) => {
    try {
        if (editingUser.value) {
            await store.updateUser(editingUser.value.id, data)
            toast.success('User updated successfully')
        } else {
            await store.createUser(data)
            toast.success('User created successfully')
        }
        formVisible.value = false
    } catch (error) {
        toast.error(error.response?.data?.message || 'Unable to save user')
    }
}

const confirmDelete = (user) => {
    deletingUser.value = user
    confirmVisible.value = true
}

const deleteUser = async () => {
    try {
        await store.deleteUser(deletingUser.value.id)
        toast.success('User deleted successfully')
        confirmVisible.value = false
    } catch (error) {
        toast.error(error.response?.data?.message || 'Unable to delete user')
    }
}

const handlePage = (event) => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    store.fetchUsers()
}

const searchUsers = () => {
    store.pagination.current_page = 1
    store.fetchUsers()
}

const resetFilters = () => {
    store.fetchUsers()
}
onMounted(async () => {
    await Promise.all([
        store.fetchUsers(),
        roleStore.fetchRoles()
    ])
})
</script>

<template>
    <div class="space-y-6">
        <AppPageHeader
            title="Users"
            description="Manage your MediNest users and accounts."
            action-label="Add User"
            @action="openCreate"
        />

        <UserFilters
            @search="searchUsers"
            @reset="resetFilters"
        />

        <UserList
            v-if="store.users.length || store.loading"
            :users="store.users"
            :loading="store.loading"
            :total-records="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @page="handlePage"
            @view="openDetails"
            @edit="openEdit"
            @delete="confirmDelete"
        />

        <AppEmptyState
            v-else
            title="No users found"
            description="Add your first user to get started."
            action-label="Add User"
            @action="openCreate"
        />

        <AppFormDrawer
            v-model="formVisible"
            :title="editingUser ? 'Edit User' : 'Create User'"
            :loading="store.saving"
            @submit="$refs.userForm?.submit()"
        >
            <UserForm
                ref="userForm"
                :user="editingUser"
                :loading="store.saving"
                :role-options="roleStore.roles"
                @submit="saveUser"
            />
        </AppFormDrawer>

        <AppDetailsDrawer
            v-model="detailsVisible"
            title="User Details"
            @edit="openEdit(store.selectedUser)"
        >
            <UserDetails :user="store.selectedUser" />
        </AppDetailsDrawer>

        <AppConfirmDialog
            v-model="confirmVisible"
            title="Delete User"
            :message="`Are you sure you want to delete ${deletingUser?.name}?`"
            confirm-label="Delete"
            :loading="store.saving"
            @confirm="deleteUser"
        />
    </div>
</template>
