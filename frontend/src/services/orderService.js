import api from './api'

export default {
    getOrders: (params = {}) => api.get('/orders', { params }),
    getOrder: (id) => api.get(`/orders/${id}`),
    createOrder: (data) => api.post('/orders', data),
    updateOrderStatus: (id, status) => api.patch(`/orders/${id}/status`, { status })
}