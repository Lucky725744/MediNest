
<script setup>
import { ref, onMounted } from 'vue'
import { useStockMovementStore } from '../../../stores/stockMovementStore'
import StockMovementFilters from '../../../components/inventory/StockMovementFilters.vue'
import StockMovementList from '../../../components/inventory/StockMovementList.vue'
import StockMovementForm from '../../../components/inventory/StockMovementForm.vue'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'

const store = useStockMovementStore()
const formRef = ref(null)
const formVisible = ref(false)

const openForm = () => { formVisible.value = true }
const saveMovement = async payload => {
    await store.submitMovement(payload.type, payload)
    formVisible.value = false
}
const handleFilter = filters => {
    Object.assign(store.filters, filters)
    store.pagination.current_page = 1
    store.fetchMovements()
}
const handlePage = event => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    store.fetchMovements()
}

onMounted(() => store.fetchMovements())
</script>

<template>
    <div class="space-y-5">
        <AppPageHeader title="Stock Movements" description="Manage stock in, stock out and adjustments">
            <template #actions>
                <Button label="Add Movement" icon="pi pi-plus" @click="openForm" />
            </template>
        </AppPageHeader>
        <StockMovementFilters @filter="handleFilter" />
        <StockMovementList :movements="store.movements" :loading="store.loading" :total-records="store.totalRecords" :first="(store.pagination.current_page - 1) * store.pagination.per_page" :rows="store.pagination.per_page" @page="handlePage" />
        <AppFormDrawer v-model:visible="formVisible" title="Stock Movement" @submit="formRef?.submit()">
            <StockMovementForm ref="formRef" @submit="saveMovement" />
        </AppFormDrawer>
    </div>
</template>
