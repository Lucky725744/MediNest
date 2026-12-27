
<script setup>
import { ref, onMounted } from 'vue'
import { useOrderStore } from '../../../stores/orderStore'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppDetailsDrawer from '../../../components/common/AppDetailsDrawer.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'
import OrderList from '../../../components/orders/OrderList.vue'
import OrderFilters from '../../../components/orders/OrderFilters.vue'
import OrderDetails from '../../../components/orders/OrderDetails.vue'
import OrderForm from '../../../components/orders/OrderForm.vue'
import { useToast } from 'openvue/usetoast'
import { showSuccess, showError } from '../../../utils/toast.js'

const store = useOrderStore()
const toast = useToast()

const detailsVisible = ref(false)
const formVisible = ref(false)
const orderFormRef = ref(null)

const fetchOrders = () => store.fetchOrders()

const handleFilter = filters => {
    Object.assign(store.filters, filters)
    store.pagination.current_page = 1
    fetchOrders()
}

const handlePage = event => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    fetchOrders()
}

const openView = async order => {
    await store.getOrder(order.id)
    detailsVisible.value = true
}

const openCreate = () => {
    formVisible.value = true
}

const handleStatusUpdate = async status => {
    try {
        await store.updateOrderStatus(store.selectedOrder.id, status)
        await store.getOrder(store.selectedOrder.id)
        showSuccess(toast, 'Order status updated successfully.')
        fetchOrders()
    } catch (error) {
        showError(toast, error.response?.data?.message || 'Unable to update order status.')
    }
}

const handleCreate = async payload => {
    try {
        await store.createOrder(payload)
        formVisible.value = false
        orderFormRef.value?.resetForm()
        showSuccess(toast, 'Order created successfully.')
        await fetchOrders()
    } catch (error) {
        showError(toast, error.response?.data?.message || 'Failed to create order.')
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

        <AppFormDrawer
            v-model="formVisible"
            title="Create Order"
            subtitle="Create a new customer order"
            width="750px"
            submit-label="Create Order"
            :loading="store.saving"
            :submit-disabled="!orderFormRef?.canSubmit"
            @submit="orderFormRef?.submit()"
        >
            <OrderForm
                ref="orderFormRef"
                @submit="handleCreate"
            />
        </AppFormDrawer>
    </div>
</template>
