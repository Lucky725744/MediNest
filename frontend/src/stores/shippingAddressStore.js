
import { defineStore } from 'pinia'
import shippingAddressService from '../services/shippingAddressService'

export const useShippingAddressStore = defineStore('shippingAddresses', {
    state: () => ({
        addresses: [],
        selectedAddress: null,
        loading: false,
        saving: false,
        totalRecords: 0,
        pagination: { current_page: 1, per_page: 15, last_page: 1 },
        filters: { search: '', user_id: '', is_default: '' }
    }),

    actions: {
        async fetchAddresses() {
            this.loading = true
            try {
                const { data } = await shippingAddressService.getAddresses({
                    ...this.filters,
                    page: this.pagination.current_page,
                    per_page: this.pagination.per_page
                })
                const result = data.data
                this.addresses = result.items || []
                this.totalRecords = result.pagination?.total || 0
                if (result.pagination) Object.assign(this.pagination, result.pagination)
            } finally {
                this.loading = false
            }
        },

        async getAddress(id) {
            this.loading = true
            try {
                const { data } = await shippingAddressService.getAddress(id)
                this.selectedAddress = data.data
                return this.selectedAddress
            } finally {
                this.loading = false
            }
        },

        async getUserAddresses(userId) {
            const { data } = await shippingAddressService.getUserAddresses(userId)
            return data.data || []
        },

        async createAddress(payload) {
            this.saving = true
            try {
                const { data } = await shippingAddressService.createAddress(payload)
                await this.fetchAddresses()
                return data.data
            } finally {
                this.saving = false
            }
        },

        async updateAddress(id, payload) {
            this.saving = true
            try {
                const { data } = await shippingAddressService.updateAddress(id, payload)
                await this.fetchAddresses()
                return data.data
            } finally {
                this.saving = false
            }
        },

        async deleteAddress(id) {
            this.saving = true
            try {
                await shippingAddressService.deleteAddress(id)
                await this.fetchAddresses()
            } finally {
                this.saving = false
            }
        }
    }
})
