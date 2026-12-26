import api from './api'

export default {
    getCategories: params => api.get('/categories', { params }),
    getCategory: id => api.get(`/categories/${id}`),
    createCategory: data => api.post('/categories', data),
    updateCategory: (id, data) => api.put(`/categories/${id}`, data),
    deleteCategory: id => api.delete(`/categories/${id}`)
}