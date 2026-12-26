
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useMedicineStore } from '../../../stores/medicineStore'
import { useCategoryStore } from '../../../stores/categoryStore'
import MedicineList from '../../../components/medicines/MedicineList.vue'
import MedicineFilters from '../../../components/medicines/MedicineFilters.vue'
import MedicineForm from '../../../components/medicines/MedicineForm.vue'
import MedicineDetails from '../../../components/medicines/MedicineDetails.vue'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'

const store = useMedicineStore()
const categoryStore = useCategoryStore()
const drawerVisible = ref(false)
const detailsVisible = ref(false)
const selectedMedicine = ref(null)
const medicineForm = ref(null)

const drawerTitle = computed(() => selectedMedicine.value ? 'Edit Medicine' : 'Create Medicine')

const openCreate = () => {
    selectedMedicine.value = null
    drawerVisible.value = true
}

const openEdit = medicine => {
    selectedMedicine.value = medicine
    drawerVisible.value = true
}

const openView = async medicine => {
    await store.getMedicine(medicine.id)
    detailsVisible.value = true
}

const saveMedicine = async payload => {
    try {
        if (selectedMedicine.value) await store.updateMedicine(selectedMedicine.value.id, payload)
        else await store.createMedicine(payload)
        drawerVisible.value = false
        selectedMedicine.value = null
    } catch (error) {
        console.error(error)
    }
}

const deleteMedicine = async medicine => {
    if (confirm(`Delete "${medicine.name}"?`)) {
        try {
            await store.deleteMedicine(medicine.id)
        } catch (error) {
            console.error(error)
        }
    }
}

const handleFilter = filters => {
    Object.assign(store.filters, filters)
    store.pagination.current_page = 1
    store.fetchMedicines()
}

const handlePage = event => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    store.fetchMedicines()
}

onMounted(() => {
    store.fetchMedicines()
    //categoryStore.fetchCategories()
})
</script>

<template>
    <div class="space-y-5">
        <AppPageHeader title="Medicines" description="Manage your medicine catalogue." action-label="Add Medicine" @action="openCreate" />

        <MedicineFilters :categories="categoryStore.categories" @filter="handleFilter" />

        <MedicineList
            :medicines="store.medicines"
            :loading="store.loading"
            :total-records="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @view="openView"
            @edit="openEdit"
            @delete="deleteMedicine"
            @page="handlePage"
        />

        <AppFormDrawer v-model:visible="drawerVisible" :title="drawerTitle" :loading="store.saving" @submit="medicineForm?.submit()">
            <MedicineForm ref="medicineForm" :medicine="selectedMedicine" :categories="categoryStore.categories" :loading="store.saving" @submit="saveMedicine" />
        </AppFormDrawer>

        <AppFormDrawer v-model:visible="detailsVisible" title="Medicine Details">
            <MedicineDetails :medicine="store.selectedMedicine" />
        </AppFormDrawer>
    </div>
</template>
