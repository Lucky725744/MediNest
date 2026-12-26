
<script setup>
import { ref, onMounted } from 'vue'
import { useOrderStore } from '../../../stores/orderStore'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppDetailsDrawer from '../../../components/common/AppDetailsDrawer.vue'
import OrderList from '../../../components/orders/OrderList.vue'
import OrderFilters from '../../../components/orders/OrderFilters.vue'
import OrderDetails from '../../../components/orders/OrderDetails.vue'

const store = useOrderStore()
const detailsVisible = ref(false)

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

onMounted(fetchOrders)
</script>

<template>
    <div class="space-y-5">
        <AppPageHeader title="Orders" subtitle="Manage customer orders and track their status." />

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

        <AppDetailsDrawer
            v-model:visible="detailsVisible"
            title="Order Details"
            width="650px"
        >
            <OrderDetails
                :order="store.selectedOrder"
                :saving="store.saving"
                @update-status="handleStatusUpdate"
            />
        </AppDetailsDrawer>
    </div>
</template>
