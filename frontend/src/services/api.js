import axios from 'axios'

const api = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL,
    headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json'
    }
})

api.interceptors.request.use(config => {
    const token = localStorage.getItem('token')
    const expiry = Number(localStorage.getItem('token_expiry'))

    if (token && expiry > Date.now()) {
        config.headers.Authorization = `Bearer ${token}`
    } else if (token) {
        localStorage.removeItem('token')
        localStorage.removeItem('token_expiry')
        delete config.headers.Authorization
    }

    return config
})

api.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            localStorage.removeItem('token')
            localStorage.removeItem('token_expiry')

            delete api.defaults.headers.common.Authorization

            if (window.location.pathname !== '/login') {
                window.location.href = '/login'
            }
        }

        return Promise.reject(error)
    }
)

export default api