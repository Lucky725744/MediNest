
import { ref, reactive } from 'vue'
import { defineStore } from 'pinia'
import medicineBatchService from '../services/medicineBatchService'

export const useMedicineBatchStore = defineStore('medicineBatch', () => {
    const batches = ref([])
    const selectedBatch = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const totalRecords = ref(0)
    const error = ref(null)

    const pagination = reactive({
        current_page: 1,
        per_page: 15,
        last_page: 1
    })

    const filters = reactive({
        search: '',
        medicine_id: null,
        is_active: null
    })

    const fetchBatches = async () => {
        loading.value = true
        error.value = null

        try {
            const { data } = await medicineBatchService.getBatches({
                page: pagination.current_page,
                per_page: pagination.per_page,
                ...filters
            })

            const result = data.data

            batches.value = result.items || []
            totalRecords.value = result.pagination?.total || 0

            if (result.pagination) {
                Object.assign(pagination, result.pagination)
            }
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to fetch medicine batches.'
            throw err
        } finally {
            loading.value = false
        }
    }

    const getBatch = async id => {
        loading.value = true
        try {
            const { data } = await medicineBatchService.getBatch(id)
            selectedBatch.value = data.data
            return selectedBatch.value
        } finally {
            loading.value = false
        }
    }

    const createBatch = async payload => {
        saving.value = true
        try {
            const { data } = await medicineBatchService.createBatch(payload)
            await fetchBatches()
            return data
        } finally {
            saving.value = false
        }
    }

    const updateBatch = async (id, payload) => {
        saving.value = true
        try {
            const { data } = await medicineBatchService.updateBatch(id, payload)
            await fetchBatches()
            return data
        } finally {
            saving.value = false
        }
    }

    const deleteBatch = async id => {
        saving.value = true
        try {
            const { data } = await medicineBatchService.deleteBatch(id)
            await fetchBatches()
            return data
        } finally {
            saving.value = false
        }
    }

    const resetFilters = () => {
        filters.search = ''
        filters.medicine_id = null
        filters.is_active = null
        pagination.current_page = 1
    }

    return {
        batches,
        selectedBatch,
        loading,
        saving,
        totalRecords,
        error,
        pagination,
        filters,
        fetchBatches,
        getBatch,
        createBatch,
        updateBatch,
        deleteBatch,
        resetFilters
    }
})
