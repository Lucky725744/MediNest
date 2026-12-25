
import { defineStore } from 'pinia'
import { ref, reactive } from 'vue'
import userService from '../services/userService'

export const useUserStore = defineStore('users', () => {
    const users = ref([])
    const selectedUser = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const totalRecords = ref(0)

    const statusOptions = [
        { label: 'All Status', value: null },
        { label: 'Active', value: 'active' },
        { label: 'Inactive', value: 'inactive' }
    ]

    const roleOptions = ['Admin', 'Pharmacist', 'Customer']

    const pagination = reactive({
        current_page: 1,
        per_page: 15,
        last_page: 1
    })

    const filters = reactive({
        search: '',
        status: null,
        role: null
    })

    const fetchUsers = async () => {
        loading.value = true
        try {
            const { data } = await userService.getUsers({
                page: pagination.current_page,
                per_page: pagination.per_page,
                ...filters
            })

            const result = data.data
            users.value = result.items || []
            totalRecords.value = result.total || 0
            Object.assign(pagination, {
                current_page: result.current_page,
                per_page: result.per_page,
                last_page: result.last_page
            })
        } finally {
            loading.value = false
        }
    }

    const getUser = async (id) => {
        const { data } = await userService.getUser(id)
        selectedUser.value = data.data
        return selectedUser.value
    }

    const createUser = async (payload) => {
        saving.value = true
        try {
            const { data } = await userService.createUser(payload)
            await fetchUsers()
            return data.data
        } finally {
            saving.value = false
        }
    }

    const updateUser = async (id, payload) => {
        saving.value = true
        try {
            const { data } = await userService.updateUser(id, payload)
            await fetchUsers()
            return data.data
        } finally {
            saving.value = false
        }
    }

    const deleteUser = async (id) => {
        saving.value = true
        try {
            await userService.deleteUser(id)
            await fetchUsers()
        } finally {
            saving.value = false
        }
    }

    const resetFilters = () => {
        Object.assign(filters, { search: '', status: null, role: null })
        pagination.current_page = 1
    }

    return {
        users, selectedUser, loading, saving, totalRecords,
        pagination, filters, statusOptions, roleOptions,
        fetchUsers, getUser, createUser, updateUser,
        deleteUser, resetFilters
    }
})
