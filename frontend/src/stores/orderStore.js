
import { defineStore } from 'pinia'
import orderService from '../services/orderService'

export const useOrderStore = defineStore('orders', {
    state: () => ({
        orders: [],
        selectedOrder: null,
        loading: false,
        saving: false,
        totalRecords: 0,
        pagination: {
            current_page: 1,
            per_page: 15,
            last_page: 1
        },
        filters: {
            search: '',
            status: '',
            payment_status: ''
        },
        error: null
    }),
    actions: {
        async fetchOrders() {
            this.loading = true
            this.error = null
            try {
                const { data } = await orderService.getOrders({
                    ...this.filters,
                    page: this.pagination.current_page,
                    per_page: this.pagination.per_page
                })
                const result = data.data
                this.orders = result.items || []
                this.totalRecords = result.pagination?.total || 0
                if (result.pagination) Object.assign(this.pagination, result.pagination)
            } catch (error) {
                this.error = error.response?.data?.message || 'Failed to load orders.'
                throw error
            } finally {
                this.loading = false
            }
        },
        async getOrder(id) {
            this.loading = true
            try {
                const { data } = await orderService.getOrder(id)
                this.selectedOrder = data.data
                return this.selectedOrder
            } finally {
                this.loading = false
            }
        },
        async updateOrderStatus(id, status) {
            this.saving = true
            try {
                const { data } = await orderService.updateOrderStatus(id, status)
                this.selectedOrder = data.data
                await this.fetchOrders()
                return this.selectedOrder
            } finally {
                this.saving = false
            }
        },
        async createOrder(payload) {
            this.saving = true
            try {
                const { data } = await orderService.createOrder(payload)
                await this.fetchOrders()
                return data.data
            } finally {
                this.saving = false
            }
        }
    }
})
