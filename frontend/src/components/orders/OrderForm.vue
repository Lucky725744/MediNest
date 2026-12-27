
<script setup>
import { ref, computed, onMounted } from 'vue'
import userService from '../../services/userService'
import medicineService from '../../services/medicineService'

const props = defineProps({ saving: Boolean })
const emit = defineEmits(['submit', 'cancel'])

const users = ref([])
const medicines = ref([])
const loading = ref(false)
const error = ref('')

const form = ref({
    user_id: null,
    items: [{ medicine_id: null, quantity: 1 }],
    shipping_name: '',
    shipping_phone: '',
    shipping_email: '',
    shipping_address_line1: '',
    shipping_address_line2: '',
    shipping_city: '',
    shipping_state: '',
    shipping_postal_code: '',
    shipping_country: 'India',
    payment_method: 'COD',
    notes: ''
})

const canSubmit = computed(() =>
    form.value.user_id &&
    form.value.items.length &&
    form.value.items.every(item => item.medicine_id && Number(item.quantity) > 0) &&
    form.value.shipping_name.trim() &&
    form.value.shipping_phone.trim() &&
    form.value.shipping_address_line1.trim() &&
    form.value.shipping_city.trim() &&
    form.value.shipping_state.trim() &&
    form.value.shipping_postal_code.trim() &&
    form.value.shipping_country.trim()
)

const addItem = () => form.value.items.push({ medicine_id: null, quantity: 1 })

const removeItem = index => {
    if (form.value.items.length > 1) form.value.items.splice(index, 1)
}

const submit = () => {
    error.value = ''
    if (!canSubmit.value) {
        error.value = 'Please complete all required fields and order items.'
        return
    }

    const medicineIds = form.value.items.map(item => item.medicine_id)
    if (new Set(medicineIds).size !== medicineIds.length) {
        error.value = 'Please select each medicine only once.'
        return
    }

    emit('submit', {
        ...form.value,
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
            <h3 class="font-semibold">Customer</h3>
            <Select v-model="form.user_id" :options="users" option-label="name" option-value="id" placeholder="Select customer" filter class="w-full" :loading="loading" />
        </section>

        <section class="space-y-3">
            <div class="flex justify-between items-center">
                <h3 class="font-semibold">Order Items</h3>
                <Button type="button" label="Add Medicine" icon="pi pi-plus" size="small" @click="addItem" />
            </div>
            <div v-for="(item, index) in form.items" :key="index" class="flex gap-2 items-center">
                <Select v-model="item.medicine_id" :options="medicines" option-label="name" option-value="id" placeholder="Select medicine" filter class="flex-1" :loading="loading" />
                <InputText v-model.number="item.quantity" type="number" min="1" class="w-24" />
                <Button type="button" icon="pi pi-trash" severity="danger" text :disabled="form.items.length === 1" @click="removeItem(index)" />
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-semibold">Shipping Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <InputText v-model="form.shipping_name" placeholder="Full name" required />
                <InputText v-model="form.shipping_phone" placeholder="Phone" required />
                <InputText v-model="form.shipping_email" placeholder="Email" type="email" />
                <InputText v-model="form.shipping_address_line1" placeholder="Address line 1" required />
                <InputText v-model="form.shipping_address_line2" placeholder="Address line 2" />
                <InputText v-model="form.shipping_city" placeholder="City" required />
                <InputText v-model="form.shipping_state" placeholder="State" required />
                <InputText v-model="form.shipping_postal_code" placeholder="Postal code" required />
                <InputText v-model="form.shipping_country" placeholder="Country" required />
                <Select v-model="form.payment_method" :options="['COD', 'ONLINE']" placeholder="Payment method" class="w-full" />
            </div>
        </section>

        <section class="space-y-2">
            <h3 class="font-semibold">Notes</h3>
            <Textarea v-model="form.notes" rows="3" class="w-full" />
        </section>

        <div class="flex justify-end gap-2">
            <Button type="button" label="Cancel" severity="secondary" outlined @click="emit('cancel')" />
            <Button type="submit" label="Create Order" icon="pi pi-check" :loading="saving" :disabled="saving || loading || !canSubmit" />
        </div>
    </form>
</template>
