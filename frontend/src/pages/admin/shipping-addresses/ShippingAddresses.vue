
<script setup>
import { ref, onMounted } from 'vue'
import { useShippingAddressStore } from '../../../stores/shippingAddressStore'
import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'
import AppDetailsDrawer from '../../../components/common/AppDetailsDrawer.vue'
import ShippingAddressList from '../../../components/shipping-addresses/ShippingAddressList.vue'
import ShippingAddressForm from '../../../components/shipping-addresses/ShippingAddressForm.vue'
import ShippingAddressDetails from '../../../components/shipping-addresses/ShippingAddressDetails.vue'
import { useToast } from 'openvue/usetoast'

const store = useShippingAddressStore()
const toast = useToast()
const formVisible = ref(false)
const detailsVisible = ref(false)
const selectedAddress = ref(null)

const fetchAddresses = () => store.fetchAddresses()

const openCreate = () => {
    selectedAddress.value = null
    formVisible.value = true
}

const openEdit = (address) => {
    selectedAddress.value = address
    formVisible.value = true
}

const openView = async (address) => {
    await store.getAddress(address.id)
    detailsVisible.value = true
}

const handleSubmit = async (payload) => {
    try {
        if (selectedAddress.value) {
            await store.updateAddress(selectedAddress.value.id, payload)
        } else {
            await store.createAddress(payload)
        }
        formVisible.value = false
        toast.add({ severity: 'success', summary: 'Success', detail: 'Shipping address saved.', life: 3000 })
    } catch (error) {
        toast.add({ severity: 'error', summary: 'Error', detail: error.response?.data?.message || 'Unable to save address.', life: 3000 })
    }
}

const handleDelete = async (address) => {
    if (!confirm(`Delete shipping address for ${address.name}?`)) return
    try {
        await store.deleteAddress(address.id)
        toast.add({ severity: 'success', summary: 'Success', detail: 'Address deleted.', life: 3000 })
    } catch (error) {
        toast.add({ severity: 'error', summary: 'Error', detail: 'Unable to delete address.', life: 3000 })
    }
}

const handlePage = (event) => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    fetchAddresses()
}

onMounted(fetchAddresses)
</script>

<template>
    <div class="space-y-5">
        <AppPageHeader title="Shipping Addresses" subtitle="Manage customer shipping addresses.">
            <template #actions>
                <Button label="Add Address" icon="pi pi-plus" @click="openCreate" />
            </template>
        </AppPageHeader>

        <ShippingAddressList
            :addresses="store.addresses"
            :loading="store.loading"
            :total-records="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @view="openView"
            @edit="openEdit"
            @delete="handleDelete"
            @page="handlePage"
        />

        <AppFormDrawer v-model:visible="formVisible" :title="selectedAddress ? 'Edit Address' : 'Add Address'" width="650px">
            <ShippingAddressForm
                :address="selectedAddress"
                :saving="store.saving"
                @submit="handleSubmit"
                @cancel="formVisible = false"
            />
        </AppFormDrawer>

        <AppDetailsDrawer v-model:visible="detailsVisible" title="Address Details" width="550px">
            <ShippingAddressDetails :address="store.selectedAddress" />
        </AppDetailsDrawer>
    </div>
</template>
