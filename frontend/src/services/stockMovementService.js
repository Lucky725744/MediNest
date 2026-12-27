
import api from './api'

export default {
    getMovements: params => api.get('/stock-movements', { params }),
    getMovement: id => api.get(`/stock-movements/${id}`),
    stockIn: data => api.post('/stock-movements/stock-in', data),
    stockOut: data => api.post('/stock-movements/stock-out', data),
    adjustStock: data => api.post('/stock-movements/adjust', data)
}
