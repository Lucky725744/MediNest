import { defineStore } from 'pinia'
import { ref } from 'vue'
import authService from '../services/authService'
import api from '../services/api'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null), token = ref(null), loading = ref(false), error = ref(null)
    const email = ref(''), password = ref(''), rememberMe = ref(false)

    const login = async () => {
        loading.value = true
        error.value = null
        try {
            const { data } = await authService.login({ email: email.value, password: password.value })
            user.value = data.data.user
            token.value = data.data.token
            api.defaults.headers.common.Authorization = `Bearer ${token.value}`
            password.value = ''
            return true
        } catch (err) {
            error.value = err.response?.data?.message || 'Login failed.'
            return false
        } finally {
            loading.value = false
        }
    }

    const logout = async () => {
        try { await authService.logout() }
        finally {
            user.value = token.value = email.value = password.value = null
            rememberMe.value = false
            error.value = null
            delete api.defaults.headers.common.Authorization
        }
    }

    return { user, token, loading, error, email, password, rememberMe, login, logout }
})