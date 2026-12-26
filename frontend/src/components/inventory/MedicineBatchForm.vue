
<script setup>
import { reactive, ref, watch } from 'vue'
import medicineService from '../../services/medicineService'

const props = defineProps({ batch: Object })
const emit = defineEmits(['submit'])
const medicines = ref([])
const form = reactive({
    medicine_id: null, batch_number: '', manufacturing_date: '',
    expiry_date: '', purchase_price: 0, mrp: 0,
    selling_price: 0, received_quantity: 1, is_active: true
})

const loadMedicines = async () => {
    const { data } = await medicineService.getMedicines({ per_page: 100 })
    medicines.value = data.data.items || []
}

watch(() => props.batch, batch => {
    Object.assign(form, {
        medicine_id: batch?.medicine_id || null,
        batch_number: batch?.batch_number || '',
        manufacturing_date: batch?.manufacturing_date || '',
        expiry_date: batch?.expiry_date || '',
        purchase_price: batch?.purchase_price || 0,
        mrp: batch?.mrp || 0,
        selling_price: batch?.selling_price || 0,
        received_quantity: batch?.received_quantity || 1,
        is_active: batch?.is_active ?? true
    })
}, { immediate: true })

const submit = () => emit('submit', { ...form })
defineExpose({ submit })
loadMedicines()
</script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label>Medicine</label>
            <Select v-model="form.medicine_id" :options="medicines" optionLabel="name" optionValue="id" placeholder="Select medicine" class="w-full" />
        </div>
        <div>
            <label>Batch Number</label>
            <InputText v-model="form.batch_number" class="w-full" />
        </div>
        <div>
            <label>Manufacturing Date</label>
            <DatePicker v-model="form.manufacturing_date" showIcon  class="w-full"/>
        </div>
        <div>
            <label>Expiry Date</label>
             <DatePicker v-model="form.expiry_date" showIcon class="w-full" />
        </div>
        <div>
            <label>Purchase Price</label>
            <InputText v-model.number="form.purchase_price" type="number" class="w-full" />
        </div>
        <div>
            <label>MRP</label>
            <InputText v-model.number="form.mrp" type="number" class="w-full" />
        </div>
        <div>
            <label>Selling Price</label>
            <InputText v-model.number="form.selling_price" type="number" class="w-full" />
        </div>
        <div>
            <label>Received Quantity</label>
            <InputText v-model.number="form.received_quantity" type="number" class="w-full" :disabled="!!batch" />
        </div>
        <div class="flex items-center gap-2">
            <ToggleSwitch v-model="form.is_active" />
            <label>Active</label>
        </div>
    </div>
</template>
