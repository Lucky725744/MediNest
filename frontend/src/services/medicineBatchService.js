
import api from './api'

export default {
    getBatches: params => api.get('/medicine-batches', { params }),
    getBatch: id => api.get(`/medicine-batches/${id}`),
    createBatch: data => api.post('/medicine-batches', data),
    updateBatch: (id, data) => api.put(`/medicine-batches/${id}`, data),
    deleteBatch: id => api.delete(`/medicine-batches/${id}`)
}
