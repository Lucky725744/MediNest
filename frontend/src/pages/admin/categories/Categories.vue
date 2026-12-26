
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useCategoryStore } from '../../../stores/categoryStore'
import CategoryList from '../../../components/categories/CategoryList.vue'
import CategoryFilters from '../../../components/categories/CategoryFilters.vue'
import CategoryForm from '../../../components/categories/CategoryForm.vue'
import CategoryDetails from '../../../components/categories/CategoryDetails.vue'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'

const store = useCategoryStore()

const drawerVisible = ref(false)
const detailsVisible = ref(false)
const selectedCategory = ref(null)
const categoryForm = ref(null)

const drawerTitle = computed(() =>
    selectedCategory.value ? 'Edit Category' : 'Create Category'
)

const openCreate = () => {
    selectedCategory.value = null
    drawerVisible.value = true
}

const openEdit = category => {
    selectedCategory.value = category
    drawerVisible.value = true
}

const openView = async category => {
    await store.getCategory(category.id)
    detailsVisible.value = true
}

const saveCategory = async payload => {
    try {
        if (selectedCategory.value) {
            await store.updateCategory(selectedCategory.value.id, payload)
        } else {
            await store.createCategory(payload)
        }

        drawerVisible.value = false
        selectedCategory.value = null
    } catch (error) {
        console.error(error)
    }
}

const deleteCategory = async category => {
    if (confirm(`Delete "${category.name}"?`)) {
        try {
            await store.deleteCategory(category.id)
        } catch (error) {
            console.error(error)
        }
    }
}

const handleFilter = filters => {
    Object.assign(store.filters, filters)
    store.pagination.current_page = 1
    store.fetchCategories()
}

const handlePage = event => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    store.fetchCategories()
}

onMounted(() => store.fetchCategories())
</script>

<template>
    <div class="space-y-5">
        <AppPageHeader
            title="Categories"
            description="Manage product categories and subcategories."
            action-label="Add Category"
            @action="openCreate"
        />

        <CategoryFilters @filter="handleFilter" />

        <CategoryList
            :categories="store.categories"
            :loading="store.loading"
            :total-records="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @view="openView"
            @edit="openEdit"
            @delete="deleteCategory"
            @page="handlePage"
        />

        <!-- Create / Edit Drawer -->
        <AppFormDrawer
            v-model:visible="drawerVisible"
            :title="drawerTitle"
            :loading="store.saving"
            @submit="categoryForm?.submit()"
        >
            <CategoryForm
                ref="categoryForm"
                :category="selectedCategory"
                :categories="store.categories"
                :loading="store.saving"
                @submit="saveCategory"
            />
        </AppFormDrawer>

        <!-- View Details Drawer -->
        <AppFormDrawer
            v-model:visible="detailsVisible"
            title="Category Details"
        >
            <CategoryDetails :category="store.selectedCategory" />
        </AppFormDrawer>
    </div>
</template>
