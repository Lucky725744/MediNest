
<script setup>
import { ref, reactive, onMounted } from 'vue'
import medicineBatchService from '../../services/medicineBatchService'

const emit = defineEmits(['submit'])
const batches = ref([])
const form = reactive({ medicine_batch_id: null, quantity: 1, notes: '', reference_type: '', reference_id: null })
const type = ref('IN')

const types = [
    { label: 'Stock In', value: 'IN' },
    { label: 'Stock Out', value: 'OUT' },
    { label: 'Adjustment', value: 'ADJUSTMENT' }
]

const loadBatches = async () => {
    const { data } = await medicineBatchService.getBatches({ per_page: 100 })
    batches.value = data.data.items || []
}

const submit = () => emit('submit', { type: type.value, ...form })
defineExpose({ submit })
onMounted(loadBatches)
</script>

<template>
    <div class="space-y-4">
        <div>
            <label>Movement Type</label>
            <Select v-model="type" :options="types" optionLabel="label" optionValue="value" class="w-full" />
        </div>
        <div>
            <label>Medicine Batch</label>
            <Select v-model="form.medicine_batch_id" :options="batches" optionLabel="batch_number" optionValue="id" placeholder="Select batch" class="w-full">
                <template #option="{ option }">
                    {{ option.medicine?.name }} - {{ option.batch_number }} (Stock: {{ option.quantity }})
                </template>
            </Select>
        </div>
        <div>
            <label>{{ type === 'ADJUSTMENT' ? 'Adjustment Quantity (+/-)' : 'Quantity' }}</label>
            <InputText v-model.number="form.quantity" type="number" :min="type === 'ADJUSTMENT' ? undefined : 1" :class="['w-full']" />
        </div>
        <div>
            <label>Reference Type</label>
            <InputText v-model="form.reference_type" placeholder="e.g. PURCHASE, RETURN" class="w-full" />
        </div>
        <div>
            <label>Reference ID</label>
            <InputText v-model.number="form.reference_id" type="number" class="w-full" />
        </div>
        <div>
            <label>Notes</label>
            <Textarea v-model="form.notes" rows="3" class="w-full" />
        </div>
    </div>
</template>
