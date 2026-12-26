
import api from './api'

export default {
    getOrders(params = {}) {
        return api.get('/orders', { params })
    },
    getOrder(id) {
        return api.get(`/orders/${id}`)
    },
    updateOrderStatus(id, status) {
        return api.patch(`/orders/${id}/status`, { status })
    }
}
