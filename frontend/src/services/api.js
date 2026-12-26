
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
    }

    return config
})

export default api
