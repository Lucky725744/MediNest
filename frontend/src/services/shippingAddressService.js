
import api from './api'

export default {
    getAddresses: (params = {}) => api.get('/shipping-addresses', { params }),
    getAddress: (id) => api.get(`/shipping-addresses/${id}`),
    getUserAddresses: (userId) => api.get(`/users/${userId}/shipping-addresses`),
    createAddress: (data) => api.post('/shipping-addresses', data),
    updateAddress: (id, data) => api.put(`/shipping-addresses/${id}`, data),
    deleteAddress: (id) => api.delete(`/shipping-addresses/${id}`)
}
