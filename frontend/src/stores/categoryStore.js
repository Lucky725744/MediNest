import { defineStore } from 'pinia'
import { ref, reactive } from 'vue'
import categoryService from '../services/categoryService'

export const useCategoryStore = defineStore('categories', () => {
    const categories = ref([])
    const selectedCategory = ref(null)
    const loading = ref(false)
    const saving = ref(false)
    const totalRecords = ref(0)

    const pagination = reactive({
        current_page: 1,
        per_page: 15,
        last_page: 1
    })

    const filters = reactive({
        search: '',
        is_active: null
    })

    const fetchCategories = async () => {
        loading.value = true
        try {
            const { data } = await categoryService.getCategories({
                page: pagination.current_page,
                per_page: pagination.per_page,
                ...filters
            })

            const result = data.data
            categories.value = result.items || []
            totalRecords.value = result.pagination?.total || 0
            if (result.pagination) Object.assign(pagination, result.pagination)
        } finally {
            loading.value = false
        }
    }

    const getCategory = async id => {
        const { data } = await categoryService.getCategory(id)
        selectedCategory.value = data.data
        return selectedCategory.value
    }

    const createCategory = async payload => {
        saving.value = true
        try {
            const { data } = await categoryService.createCategory(payload)
            await fetchCategories()
            return data.data
        } finally {
            saving.value = false
        }
    }

    const updateCategory = async (id, payload) => {
        saving.value = true
        try {
            const { data } = await categoryService.updateCategory(id, payload)
            await fetchCategories()
            return data.data
        } finally {
            saving.value = false
        }
    }

    const deleteCategory = async id => {
        saving.value = true
        try {
            await categoryService.deleteCategory(id)
            await fetchCategories()
        } finally {
            saving.value = false
        }
    }

    return {
        categories, selectedCategory, loading, saving, totalRecords,
        pagination, filters, fetchCategories, getCategory,
        createCategory, updateCategory, deleteCategory
    }
})