import api from './api'

export default {
    getCategories: params => api.get('/categories', { params }),
    searchCategories: search => api.get('/categories', { params: { search, per_page: 15 } }),
    getCategory: id => api.get(`/categories/${id}`),
    createCategory: data => api.post('/categories', data),
    updateCategory: (id, data) => api.put(`/categories/${id}`, data),
    deleteCategory: id => api.delete(`/categories/${id}`),
    uploadImage: data => api.post('/categories/upload-image', data, {
        headers: { 'Content-Type': 'multipart/form-data' }
    })
}