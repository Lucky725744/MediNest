
import { defineStore } from 'pinia'
import { ref } from 'vue'
import authService from '../services/authService'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null)
    const token = ref(null)
    const loading = ref(false)
    const error = ref(null)

    const login = async (credentials) => {
        loading.value = true
        error.value = null

        try {
            const { data } = await authService.login(credentials)
            user.value = data.data.user
            token.value = data.data.token
            return true
        } catch (err) {
            error.value = err.response?.data?.message || 'Login failed.'
            return false
        } finally {
            loading.value = false
        }
    }

    return { user, token, loading, error, login }
})
