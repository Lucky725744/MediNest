
import api from './api'

export default {
    getMedicines: params => api.get('/medicines', { params }),
    getMedicine: id => api.get(`/medicines/${id}`),
    createMedicine: data => api.post('/medicines', data),
    updateMedicine: (id, data) => api.put(`/medicines/${id}`, data),
    deleteMedicine: id => api.delete(`/medicines/${id}`),
    uploadImage: data => api.post('/medicines/upload-image', data, { headers: { 'Content-Type': 'multipart/form-data' } })
}
