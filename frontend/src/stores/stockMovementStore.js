
import { ref, reactive } from 'vue'
import { defineStore } from 'pinia'
import stockMovementService from '../services/stockMovementService'

export const useStockMovementStore = defineStore('stockMovement', () => {
    const movements = ref([])
    const selectedMovement = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const totalRecords = ref(0)
    const filters = reactive({ search: '', type: null, medicine_batch_id: null })
    const pagination = reactive({ current_page: 1, per_page: 15, last_page: 1 })

    const fetchMovements = async () => {
        loading.value = true
        try {
            const { data } = await stockMovementService.getMovements({
                page: pagination.current_page,
                per_page: pagination.per_page,
                ...filters
            })
            const result = data.data
            movements.value = result.items || []
            totalRecords.value = result.pagination?.total || 0
            if (result.pagination) Object.assign(pagination, result.pagination)
        } finally {
            loading.value = false
        }
    }

    const getMovement = async id => {
        const { data } = await stockMovementService.getMovement(id)
        selectedMovement.value = data.data
        return selectedMovement.value
    }

    const submitMovement = async (type, payload) => {
        saving.value = true
        try {
            const methods = {
                IN: stockMovementService.stockIn,
                OUT: stockMovementService.stockOut,
                ADJUSTMENT: stockMovementService.adjustStock
            }
            const { data } = await methods[type](payload)
            await fetchMovements()
            return data
        } finally {
            saving.value = false
        }
    }

    return { movements, selectedMovement, loading, saving, totalRecords, filters, pagination, fetchMovements, getMovement, submitMovement }
})
