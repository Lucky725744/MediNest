
import { defineStore } from 'pinia'
import { ref } from 'vue'
import authService from '../services/authService'
import api from '../services/api'
import router from '../router/index'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null)
    const token = ref(localStorage.getItem('token'))
    const roles = ref([])
    const permissions = ref([])
    const loading = ref(false)
    const initialized = ref(false)
    const isAuthenticated = ref(false)
    const error = ref(null)

    const email = ref('')
    const password = ref('')
    const rememberMe = ref(false)
    const name = ref('')
    const phone = ref('')
    const passwordConfirmation = ref('')

    const clearAuth = () => {
        localStorage.removeItem('token')
        localStorage.removeItem('token_expiry')
        delete api.defaults.headers.common.Authorization

        user.value = token.value = null
        roles.value = permissions.value = []
        isAuthenticated.value = false
    }

    const fetchUser = async () => {
        const { data } = await authService.me()
        user.value = data.data.user
        roles.value = data.data.roles || []
        permissions.value = data.data.permissions || []
        isAuthenticated.value = true
    }

    const initializeAuth = async () => {
        if (initialized.value) return

        try {
            const expiry = Number(localStorage.getItem('token_expiry'))

            if (!token.value || !expiry || expiry <= Date.now()) {
                clearAuth()
                return
            }

            api.defaults.headers.common.Authorization = `Bearer ${token.value}`
            await fetchUser()
        } catch {
            clearAuth()
        } finally {
            initialized.value = true
        }
    }

    const login = async () => {
        loading.value = true
        error.value = null

        try {
            const { data } = await authService.login({
                email: email.value,
                password: password.value
            })

            token.value = data.data.token
            localStorage.setItem('token', token.value)
            localStorage.setItem('token_expiry', Date.now() + 15 * 86400000)

            api.defaults.headers.common.Authorization = `Bearer ${token.value}`
            await fetchUser()

            password.value = ''
            await router.push('/admin/dashboard')
            return true
        } catch (err) {
            error.value = err.response?.data?.message || 'Login failed.'
            clearAuth()
            return false
        } finally {
            loading.value = false
        }
    }

    const register = async () => {
        loading.value = true
        error.value = null

        try {
            const { data } = await authService.register({
                name: name.value,
                email: email.value,
                phone: phone.value,
                password: password.value,
                password_confirmation: passwordConfirmation.value
            })

            token.value = data.data.token
            localStorage.setItem('token', token.value)
            localStorage.setItem('token_expiry', Date.now() + 15 * 86400000)

            api.defaults.headers.common.Authorization = `Bearer ${token.value}`
            await fetchUser()

            return true
        } catch (err) {
            error.value = err.response?.data?.message || 'Registration failed.'
            clearAuth()
            return false
        } finally {
            loading.value = false
        }
    }

    const logout = async () => {
        try {
            if (token.value) await authService.logout()
        } finally {
            clearAuth()
            email.value = password.value = ''
            rememberMe.value = false
            error.value = null
        }
    }

    const can = permission => permissions.value.includes(permission)
    const hasRole = role => roles.value.some(item => item.slug === role)

    return {
        user, token, roles, permissions, loading, initialized,
        isAuthenticated, error, email, password, rememberMe,
        name, phone, passwordConfirmation,
        login, register, logout, fetchUser, initializeAuth,
        can, hasRole
    }
})
