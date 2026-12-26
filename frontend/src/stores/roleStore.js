
import { defineStore } from 'pinia'
import { ref, reactive } from 'vue'
import roleService from '../services/roleService'

export const useRoleStore = defineStore('roles', () => {
    const roles = ref([])
    const selectedRole = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const totalRecords = ref(0)
    const loaded = ref(false)

    const pagination = reactive({
        current_page: 1,
        per_page: 15,
        last_page: 1
    })

    const filters = reactive({
        search: '',
        is_active: null
    })

    const fetchRoles = async (force = false) => {
        if (loaded.value && !force) return

        loading.value = true
        try {
            const { data } = await roleService.getRoles({
                page: pagination.current_page,
                per_page: pagination.per_page,
                ...filters
            })
            console.log('Fetched roles:', data.data)

            const result = data.data
            roles.value = result.items || []
            totalRecords.value = result.pagination?.total || 0

            if (result.pagination) {
                Object.assign(pagination, result.pagination)
            }

            loaded.value = true
        } finally {
            loading.value = false
        }
    }

    const getRole = async (id) => {
        const { data } = await roleService.getRole(id)
        selectedRole.value = data.data
        return selectedRole.value
    }

    const createRole = async (payload) => {
        saving.value = true
        try {
            const { data } = await roleService.createRole(payload)
            loaded.value = false
            await fetchRoles(true)
            return data.data
        } finally {
            saving.value = false
        }
    }

    const updateRole = async (id, payload) => {
        saving.value = true
        try {
            const { data } = await roleService.updateRole(id, payload)
            loaded.value = false
            await fetchRoles(true)
            return data.data
        } finally {
            saving.value = false
        }
    }

    const deleteRole = async (id) => {
        saving.value = true
        try {
            await roleService.deleteRole(id)
            loaded.value = false
            await fetchRoles(true)
        } finally {
            saving.value = false
        }
    }

    return {
        roles, selectedRole, loading, saving, totalRecords,
        pagination, filters, loaded,
        fetchRoles, getRole, createRole, updateRole, deleteRole
    }
})
