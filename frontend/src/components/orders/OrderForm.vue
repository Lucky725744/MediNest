
<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import userService from '../../services/userService'
import medicineService from '../../services/medicineService'
import shippingAddressService from '../../services/shippingAddressService'

const props = defineProps({ saving: Boolean })
const emit = defineEmits(['submit', 'cancel'])

const users = ref([])
const medicines = ref([])
const addresses = ref([])
const loading = ref(false)
const loadingAddresses = ref(false)
const error = ref('')

const form = ref({
    user_id: null,
    shipping_address_id: null,
    items: [{ medicine_id: null, quantity: 1 }],
    payment_method: 'COD',
    notes: ''
})

const canSubmit = computed(() =>
    form.value.user_id &&
    form.value.shipping_address_id &&
    form.value.items.length &&
    form.value.items.every(item => item.medicine_id && Number(item.quantity) > 0)
)

const addressOptions = computed(() =>
    addresses.value.map(address => ({
        ...address,
        display: `${address.name} - ${address.address_line1}, ${address.city}, ${address.state}, ${address.postal_code}, ${address.country}`
    }))
)

const addItem = () => form.value.items.push({ medicine_id: null, quantity: 1 })

const removeItem = index => {
    if (form.value.items.length > 1) form.value.items.splice(index, 1)
}

const loadAddresses = async userId => {
    addresses.value = []
    form.value.shipping_address_id = null
    if (!userId) return

    loadingAddresses.value = true
    error.value = ''

    try {
        const { data } = await shippingAddressService.getUserAddresses(userId)
        addresses.value = data.data || []

        const defaultAddress = addresses.value.find(address => address.is_default)
        if (defaultAddress) {
            form.value.shipping_address_id = defaultAddress.id
        }
    } catch (err) {
        error.value = 'Unable to load customer shipping addresses.'
    } finally {
        loadingAddresses.value = false
    }
}

watch(() => form.value.user_id, loadAddresses)

const submit = () => {
    error.value = ''

    if (!canSubmit.value) {
        error.value = 'Please select a customer, shipping address and complete order items.'
        return
    }

    const medicineIds = form.value.items.map(item => item.medicine_id)
    if (new Set(medicineIds).size !== medicineIds.length) {
        error.value = 'Please select each medicine only once.'
        return
    }

    emit('submit', {
        user_id: form.value.user_id,
        shipping_address_id: form.value.shipping_address_id,
        payment_method: form.value.payment_method,
        notes: form.value.notes,
        items: form.value.items.map(item => ({
            medicine_id: item.medicine_id,
            quantity: Number(item.quantity)
        }))
    })
}

onMounted(async () => {
    loading.value = true
    try {
        const [userResponse, medicineResponse] = await Promise.all([
            userService.getUsers({ per_page: 100 }),
            medicineService.getMedicines({ per_page: 100 })
        ])
        users.value = userResponse.data.data.items || []
        medicines.value = medicineResponse.data.data.items || []
    } catch {
        error.value = 'Unable to load customers or medicines.'
    } finally {
        loading.value = false
    }
})
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <p v-if="error" class="text-sm text-red-500">{{ error }}</p>

        <section class="space-y-3">
            <h3 class="font-semibold">Customer & Shipping Address</h3>

            <div class="space-y-4">

                <AppFormField label="Customer" required>
                    <Select
                        v-model="form.user_id"
                        :options="users"
                        option-label="name"
                        option-value="id"
                        placeholder="Select customer"
                        filter
                        class="w-full mb-4"
                        :loading="loading"
                    />
                </AppFormField>

                <AppFormField label="Shipping Address" required>
                    <Select
                        v-model="form.shipping_address_id"
                        :options="addressOptions"
                        option-label="display"
                        option-value="id"
                        placeholder="Select shipping address"
                        filter
                        class="w-full"
                        :loading="loadingAddresses"
                        :disabled="!form.user_id || loadingAddresses || !addresses.length"
                    />
                </AppFormField>

            </div>

            <p v-if="form.user_id && !loadingAddresses && !addresses.length"
               class="text-sm text-red-500">
                No saved shipping address found. Please add an address for this customer first.
            </p>
        </section>

        <section class="space-y-3">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold">Order Items</h3>
                <Button type="button" label="Add Medicine" icon="pi pi-plus" size="small" @click="addItem" />
            </div>

            <div v-for="(item, index) in form.items" :key="index" class="flex gap-2 items-center">
                <Select
                    v-model="item.medicine_id"
                    :options="medicines"
                    option-label="name"
                    option-value="id"
                    placeholder="Select medicine"
                    filter
                    class="flex-1"
                    :loading="loading"
                />
                <InputText v-model.number="item.quantity" type="number" min="1" class="w-24" />
                <Button
                    type="button"
                    icon="pi pi-trash"
                    severity="danger"
                    text
                    :disabled="form.items.length === 1"
                    @click="removeItem(index)"
                />
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-semibold">Payment Details</h3>
            <AppFormField label="Payment Method" required>
                <Select
                    v-model="form.payment_method"
                    :options="['COD', 'ONLINE']"
                    placeholder="Select payment method"
                    class="w-full"
                />
            </AppFormField>
        </section>

        <section class="space-y-2">
            <h3 class="font-semibold">Notes</h3>
            <Textarea v-model="form.notes" rows="3" class="w-full" />
        </section>

        <div class="flex justify-end gap-2">
            <Button type="button" label="Cancel" severity="secondary" outlined @click="emit('cancel')" />
            <Button
                type="submit"
                label="Create Order"
                icon="pi pi-check"
                :loading="saving"
                :disabled="saving || loading || loadingAddresses || !canSubmit"
            />
        </div>
    </form>
</template>
