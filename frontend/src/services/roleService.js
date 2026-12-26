import api from './api'

export default {
    getRoles: () => api.get('/roles')
}