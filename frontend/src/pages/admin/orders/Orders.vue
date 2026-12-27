
<script setup>
import { ref, onMounted } from 'vue'
import { useOrderStore } from '../../../stores/orderStore'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppDetailsDrawer from '../../../components/common/AppDetailsDrawer.vue'
import OrderList from '../../../components/orders/OrderList.vue'
import OrderFilters from '../../../components/orders/OrderFilters.vue'
import OrderDetails from '../../../components/orders/OrderDetails.vue'
import OrderForm from '../../../components/orders/OrderForm.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'
import { useToast } from 'openvue/usetoast'

const store = useOrderStore()
const detailsVisible = ref(false)
const formVisible = ref(false)
const toast = useToast()

const fetchOrders = () => store.fetchOrders()

const handleFilter = (filters) => {
    Object.assign(store.filters, filters)
    store.pagination.current_page = 1
    fetchOrders()
}

const handlePage = (event) => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    fetchOrders()
}

const handleStatusUpdate = async (status) => {
    try {
        await store.updateOrderStatus(store.selectedOrder.id, status)
    } catch (error) {
        console.error(error)
    }
}

const openView = async (order) => {
    await store.getOrder(order.id)
    detailsVisible.value = true
}
const openCreate = () => {
    formVisible.value = true
}

const handleCreate = async (payload) => {
    try {
        await store.createOrder(payload)
        formVisible.value = false
        toast.add({ severity: 'success', summary: 'Success', detail: 'Order created successfully.', life: 3000 })
    } catch (error) {
        toast.add({ severity: 'error', summary: 'Error', detail: error.response?.data?.message || 'Failed to create order.', life: 3000 })
    }
}

onMounted(fetchOrders)
</script>


<template>
    <div class="space-y-5">
        <AppPageHeader title="Orders" subtitle="Manage customer orders and track their status.">
            <template #actions>
                <Button label="Create Order" icon="pi pi-plus" @click="openCreate" />
            </template>
        </AppPageHeader>

        <OrderFilters @filter="handleFilter" />

        <OrderList
            :orders="store.orders"
            :loading="store.loading"
            :total-records="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @view="openView"
            @page="handlePage"
        />

        <AppDetailsDrawer v-model:visible="detailsVisible" title="Order Details" width="650px">
            <OrderDetails
                :order="store.selectedOrder"
                :saving="store.saving"
                @update-status="handleStatusUpdate"
            />
        </AppDetailsDrawer>

        <AppFormDrawer v-model:visible="formVisible" title="Create Order" width="750px">
            <OrderForm
                :saving="store.saving"
                @submit="handleCreate"
                @cancel="formVisible = false"
            />
        </AppFormDrawer>
    </div>
</template>

