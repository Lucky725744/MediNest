import { defineStore } from 'pinia'
import { ref } from 'vue'
import roleService from '../services/roleService'

export const useRoleStore = defineStore('roles', () => {
    const roles = ref([])
    const loading = ref(false)

    const fetchRoles = async () => {
        loading.value = true
        try {
            const { data } = await roleService.getRoles()
            roles.value = data.data.items || data.data
        } finally {
            loading.value = false
        }
    }

    return { roles, loading, fetchRoles }
})