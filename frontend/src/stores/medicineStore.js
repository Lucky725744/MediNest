
import { defineStore } from 'pinia'
import { ref, reactive } from 'vue'
import medicineService from '../services/medicineService'

export const useMedicineStore = defineStore('medicines', () => {
    const medicines = ref([])
    const selectedMedicine = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const totalRecords = ref(0)
    const pagination = reactive({ current_page: 1, per_page: 15, last_page: 1 })
    const filters = reactive({ search: '', category_id: null, is_active: null })

    const fetchMedicines = async () => {
        loading.value = true
        try {
            const { data } = await medicineService.getMedicines({ page: pagination.current_page, per_page: pagination.per_page, ...filters })
            const result = data.data
            medicines.value = result.items || []
            totalRecords.value = result.pagination?.total || 0
            if (result.pagination) Object.assign(pagination, result.pagination)
        } finally { loading.value = false }
    }

    const getMedicine = async id => {
        const { data } = await medicineService.getMedicine(id)
        selectedMedicine.value = data.data
        return selectedMedicine.value
    }

    const createMedicine = async payload => {
        saving.value = true
        try {
            const { data } = await medicineService.createMedicine(payload)
            await fetchMedicines()
            return data.data
        } finally { saving.value = false }
    }

    const updateMedicine = async (id, payload) => {
        saving.value = true
        try {
            const { data } = await medicineService.updateMedicine(id, payload)
            await fetchMedicines()
            return data.data
        } finally { saving.value = false }
    }

    const deleteMedicine = async id => {
        saving.value = true
        try {
            await medicineService.deleteMedicine(id)
            await fetchMedicines()
        } finally { saving.value = false }
    }

    return { medicines, selectedMedicine, loading, saving, totalRecords, pagination, filters, fetchMedicines, getMedicine, createMedicine, updateMedicine, deleteMedicine }
})
