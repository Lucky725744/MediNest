
<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import userService from '../../services/userService'
import medicineService from '../../services/medicineService'
import shippingAddressService from '../../services/shippingAddressService'
import AppFormField from '../../components/common/AppFormField.vue'

const emit = defineEmits(['submit', 'cancel'])


const users = ref([])
const medicines = ref([])
const addresses = ref([])
const loading = ref(false)
const errors = ref({})

const form = ref({
    user_id: null,
    shipping_address_id: null,
    items: [{ medicine_id: null, quantity: 1 }],
    payment_method: 'COD',
    discount_type: 'fixed',
    discount_value: 0,
    shipping_charge: 0,
    tax_percentage: 0,
    notes: ''
})

const loadData = async () => {
    loading.value = true
    try {
        const [userRes, medicineRes] = await Promise.all([
            userService.getUsers({ per_page: 100 }),
            medicineService.getMedicines({ per_page: 100 })
        ])
        users.value = userRes.data.data.items || []
        medicines.value = medicineRes.data.data.items || []
    } catch (error) {
        console.error('Failed to load order form data:', error)
    } finally {
        loading.value = false
    }
}

const loadAddresses = async userId => {
    addresses.value = []
    form.value.shipping_address_id = null

    if (!userId) return

    try {
        const response = await shippingAddressService.getUserAddresses(userId)
        addresses.value = response.data.data || []

        const defaultAddress = addresses.value.find(address => address.is_default)
        if (defaultAddress) {
            form.value.shipping_address_id = defaultAddress.id
        } else if (addresses.value.length === 1) {
            form.value.shipping_address_id = addresses.value[0].id
        }
    } catch (error) {
        console.error('Failed to load shipping addresses:', error)
    }
}

watch(() => form.value.user_id, loadAddresses)

const userOptions = computed(() =>
    users.value.map(user => ({
        label: `${user.name} (${user.email || user.phone || ''})`,
        value: user.id
    }))
)

const addressOptions = computed(() =>
    addresses.value.map(address => ({
        label: `${address.name} - ${[
            address.address_line1,
            address.city,
            address.state,
            address.postal_code
        ].filter(Boolean).join(', ')}`,
        value: address.id
    }))
)

const medicineOptions = computed(() =>
    medicines.value.map(medicine => ({
        label: `${medicine.name} - ₹${Number(medicine.selling_price).toFixed(2)}`,
        value: medicine.id
    }))
)

const getMedicine = id => medicines.value.find(medicine => medicine.id === id)

const getItemTotal = item => {
    const medicine = getMedicine(item.medicine_id)
    return Number(medicine?.selling_price || 0) * Number(item.quantity || 0)
}

const subtotal = computed(() =>
    form.value.items.reduce((total, item) => total + getItemTotal(item), 0)
)

const discountAmount = computed(() => {
    const value = Math.max(0, Number(form.value.discount_value || 0))
    if (form.value.discount_type === 'percentage') {
        return subtotal.value * Math.min(value, 100) / 100
    }
    return Math.min(value, subtotal.value)
})

const taxableAmount = computed(() =>
    Math.max(0, subtotal.value - discountAmount.value)
)

const taxAmount = computed(() => {
    const percentage = Math.max(0, Number(form.value.tax_percentage || 0))
    return taxableAmount.value * percentage / 100
})

const shippingCharge = computed(() =>
    Math.max(0, Number(form.value.shipping_charge || 0))
)

const totalAmount = computed(() =>
    taxableAmount.value + taxAmount.value + shippingCharge.value
)

const formatPrice = value =>
    `₹${Number(value || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    })}`

const addItem = () => {
    form.value.items.push({ medicine_id: null, quantity: 1 })
}

const removeItem = index => {
    if (form.value.items.length > 1) {
        form.value.items.splice(index, 1)
    }
}

const selectedMedicineIds = computed(() =>
    form.value.items.map(item => item.medicine_id).filter(Boolean)
)

const getAvailableStock = medicineId => {
    const medicine = getMedicine(medicineId)
    return Number(medicine?.available_stock ?? medicine?.stock ?? 0)
}

const canSubmit = computed(() =>
    Boolean(form.value.user_id) &&
    Boolean(form.value.shipping_address_id) &&
    form.value.items.length > 0 &&
    form.value.items.every(item =>
        item.medicine_id &&
        Number.isInteger(Number(item.quantity)) &&
        Number(item.quantity) > 0
    ) &&
    new Set(selectedMedicineIds.value).size === selectedMedicineIds.value.length &&
    Number(form.value.discount_value) >= 0 &&
    Number(form.value.shipping_charge) >= 0 &&
    Number(form.value.tax_percentage) >= 0 &&
    Number(form.value.tax_percentage) <= 100 &&
    (form.value.discount_type !== 'percentage' || Number(form.value.discount_value) <= 100)
)

const submit = () => {
    if (!canSubmit.value) return

    emit('submit', {
        user_id: form.value.user_id,
        shipping_address_id: form.value.shipping_address_id,
        payment_method: form.value.payment_method,
        notes: form.value.notes,
        discount_type: form.value.discount_type,
        discount_value: Number(form.value.discount_value),
        shipping_charge: Number(form.value.shipping_charge),
        tax_percentage: Number(form.value.tax_percentage),
        items: form.value.items.map(item => ({
            medicine_id: item.medicine_id,
            quantity: Number(item.quantity)
        }))
    })
}

const resetForm = () => {
    form.value = {
        user_id: null,
        shipping_address_id: null,
        items: [{ medicine_id: null, quantity: 1 }],
        payment_method: 'COD',
        discount_type: 'fixed',
        discount_value: 0,
        shipping_charge: 0,
        tax_percentage: 0,
        notes: ''
    }
    addresses.value = []
    errors.value = {}
}

defineExpose({ submit, canSubmit, resetForm })

onMounted(loadData)
</script>

<template>
    <form @submit.prevent="submit" class="space-y-6">
        <!-- Customer -->
        <div class="space-y-4">
            <AppFormField label="Customer" required>
                <Select
                    v-model="form.user_id"
                    :options="userOptions"
                    optionLabel="label"
                    optionValue="value"
                    placeholder="Select customer"
                    filter
                    class="w-full"
                    :loading="loading"
                />
            </AppFormField>

            <AppFormField label="Shipping Address" required>
                <Select
                    v-model="form.shipping_address_id"
                    :options="addressOptions"
                    optionLabel="label"
                    optionValue="value"
                    placeholder="Select shipping address"
                    class="w-full"
                    :disabled="!form.user_id"
                />
            </AppFormField>
            <p v-if="form.user_id && !addresses.length" class="text-sm text-red-500">
                No shipping address found for this customer.
            </p>
        </div>

        <!-- Order Items -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold">Order Items</h3>
                <Button
                    type="button"
                    label="Add Item"
                    icon="pi pi-plus"
                    size="small"
                    outlined
                    @click="addItem"
                />
            </div>

            <div
                v-for="(item, index) in form.items"
                :key="index"
                class="border border-surface-200 dark:border-surface-700 rounded-lg p-4 space-y-3"
            >
                <div class="flex items-center justify-between">
                    <span class="font-medium text-sm">Item {{ index + 1 }}</span>
                    <Button
                        v-if="form.items.length > 1"
                        type="button"
                        icon="pi pi-trash"
                        severity="danger"
                        text
                        rounded
                        size="small"
                        @click="removeItem(index)"
                    />
                </div>

                <AppFormField label="Medicine" required>
                    <Select
                        v-model="item.medicine_id"
                        :options="medicineOptions.filter(option =>
                            !selectedMedicineIds.includes(option.value) ||
                            option.value === item.medicine_id
                        )"
                        optionLabel="label"
                        optionValue="value"
                        placeholder="Select medicine"
                        filter
                        class="w-full"
                    />
                </AppFormField>

                <div v-if="getMedicine(item.medicine_id)" class="text-xs text-gray-500 space-y-1">
                    <p>MRP: {{ formatPrice(getMedicine(item.medicine_id).mrp) }}</p>
                    <p>Selling Price: {{ formatPrice(getMedicine(item.medicine_id).selling_price) }}</p>
                    <p>Available Stock: {{ getAvailableStock(item.medicine_id) }}</p>
                </div>

                <AppFormField label="Quantity" required>
                    <InputNumber
                        v-model="item.quantity"
                        :min="1"
                        :max="getAvailableStock(item.medicine_id) || undefined"
                        showButtons
                        class="w-full"
                    />
                </AppFormField>

                <div class="flex justify-between text-sm font-semibold">
                    <span>Item Total</span>
                    <span>{{ formatPrice(getItemTotal(item)) }}</span>
                </div>
            </div>
        </div>

        <!-- Discount -->
        <div class="space-y-4">
            <h3 class="font-semibold">Discount & Charges</h3>

            <div class="grid grid-cols-2 gap-3">
                <AppFormField label="Discount Type">
                    <Select
                        v-model="form.discount_type"
                        :options="[
                            { label: 'Fixed Amount', value: 'fixed' },
                            { label: 'Percentage', value: 'percentage' }
                        ]"
                        optionLabel="label"
                        optionValue="value"
                        class="w-full"
                    />
                </AppFormField>

                <AppFormField label="Discount Value">
                    <InputNumber
                        v-model="form.discount_value"
                        :min="0"
                        :max="form.discount_type === 'percentage' ? 100 : undefined"
                        :suffix="form.discount_type === 'percentage' ? '%' : ''"
                        mode="decimal"
                        :maxFractionDigits="2"
                        class="w-full"
                    />
                </AppFormField>
            </div>

            <AppFormField label="Shipping Charge">
                <InputNumber
                    v-model="form.shipping_charge"
                    :min="0"
                    mode="currency"
                    currency="INR"
                    locale="en-IN"
                    class="w-full"
                />
            </AppFormField>

            <AppFormField label="Tax Percentage">
                <InputNumber
                    v-model="form.tax_percentage"
                    :min="0"
                    :max="100"
                    suffix="%"
                    :maxFractionDigits="2"
                    class="w-full"
                />
            </AppFormField>
        </div>

        <!-- Price Summary -->
        <div class="rounded-lg border border-surface-200 dark:border-surface-700 p-4 space-y-3">
            <h3 class="font-semibold">Price Summary</h3>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Subtotal</span>
                <span>{{ formatPrice(subtotal) }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Discount</span>
                <span class="text-green-600">- {{ formatPrice(discountAmount) }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Taxable Amount</span>
                <span>{{ formatPrice(taxableAmount) }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Tax ({{ form.tax_percentage }}%)</span>
                <span>{{ formatPrice(taxAmount) }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Shipping Charge</span>
                <span>{{ formatPrice(shippingCharge) }}</span>
            </div>

            <div class="border-t border-surface-200 dark:border-surface-700 pt-3 flex justify-between font-bold text-lg">
                <span>Total Amount</span>
                <span>{{ formatPrice(totalAmount) }}</span>
            </div>
        </div>

        <!-- Payment -->
        <div class="space-y-4">
            <AppFormField label="Payment Method">
                <Select
                    v-model="form.payment_method"
                    :options="[
                        { label: 'Cash on Delivery', value: 'COD' },
                        { label: 'Online Payment', value: 'ONLINE' }
                    ]"
                    optionLabel="label"
                    optionValue="value"
                    class="w-full"
                />
            </AppFormField>

            <AppFormField label="Order Notes">
                <Textarea
                    v-model="form.notes"
                    rows="3"
                    class="w-full"
                    placeholder="Enter order notes..."
                />
            </AppFormField>
        </div>

        <!-- Actions -->
        <!-- <div class="flex justify-end gap-2 border-t border-surface-200 dark:border-surface-700 pt-4">
            <Button
                type="button"
                label="Cancel"
                severity="secondary"
                outlined
                @click="emit('cancel')"
            />
            <Button
                type="submit"
                label="Create Order"
                icon="pi pi-check"
                :disabled="!canSubmit"
                :loading="loading"
            />
        </div> -->
    </form>
</template>
