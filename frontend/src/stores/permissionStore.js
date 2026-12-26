
import { defineStore } from 'pinia'
import { ref, reactive } from 'vue'
import permissionService from '../services/permissionService'

export const usePermissionStore = defineStore('permissions', () => {
    const permissions = ref([])
    const selectedPermission = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const totalRecords = ref(0)

    const pagination = reactive({
        current_page: 1,
        per_page: 15,
        last_page: 1
    })

    const filters = reactive({
        search: '',
        module: null
    })

    const fetchPermissions = async () => {
        loading.value = true
        try {
            const { data } = await permissionService.getPermissions({
                page: pagination.current_page,
                per_page: pagination.per_page,
                ...filters
            })

            const result = data.data
            permissions.value = result.items || []
            totalRecords.value = result.pagination?.total || 0

            if (result.pagination) {
                Object.assign(pagination, result.pagination)
            }
        } finally {
            loading.value = false
        }
    }

    const createPermission = async payload => {
        saving.value = true
        try {
            const { data } = await permissionService.createPermission(payload)
            await fetchPermissions()
            return data.data
        } finally {
            saving.value = false
        }
    }

    const updatePermission = async (id, payload) => {
        saving.value = true
        try {
            const { data } = await permissionService.updatePermission(id, payload)
            await fetchPermissions()
            return data.data
        } finally {
            saving.value = false
        }
    }

    const deletePermission = async id => {
        saving.value = true
        try {
            await permissionService.deletePermission(id)
            await fetchPermissions()
        } finally {
            saving.value = false
        }
    }

    return {
        permissions, selectedPermission, loading, saving, totalRecords,
        pagination, filters, fetchPermissions,
        createPermission, updatePermission, deletePermission
    }
})
