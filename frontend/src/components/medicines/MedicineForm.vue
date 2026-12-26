
<script setup>
import { reactive, watch, computed ,ref} from 'vue'
import AppImageUpload from '../../components/common/AppImageUpload.vue'
import medicineService from '../../services/medicineService'
import categoryService from '../../services/categoryService'

const props = defineProps({
    medicine: { type: Object, default: null },
    categories: { type: Array, default: () => [] },
    loading: Boolean
})
const emit = defineEmits(['submit'])
const form = reactive({
    category_id: null, name: '', generic_name: '', brand_name: '',
    manufacturer: '', description: '', composition: '', dosage_form: '',
    strength: '', mrp: 0, selling_price: 0, prescription_required: false,
    image: '', is_active: true, sort_order: 0
})

const selectedCategory = ref(null)
const filteredCategories = ref([])
const searchCategories = async event => {
    const { data } = await categoryService.searchCategories(event.query)
    filteredCategories.value = data.data.items || []
}

watch(() => props.medicine, medicine => {
    Object.assign(form, {
        category_id: medicine?.category_id || null,
        name: medicine?.name || '',
        generic_name: medicine?.generic_name || '',
        brand_name: medicine?.brand_name || '',
        manufacturer: medicine?.manufacturer || '',
        description: medicine?.description || '',
        composition: medicine?.composition || '',
        dosage_form: medicine?.dosage_form || '',
        strength: medicine?.strength || '',
        mrp: medicine?.mrp ?? 0,
        selling_price: medicine?.selling_price ?? 0,
        prescription_required: medicine?.prescription_required ?? false,
        image: medicine?.image || '',
        is_active: medicine?.is_active ?? true,
        sort_order: medicine?.sort_order ?? 0
    })
    selectedCategory.value = medicine?.category || null
}, { immediate: true })

const uploadMedicineImage = async file => {
    const payload = new FormData()
    payload.append('image', file)
    const { data } = await medicineService.uploadImage(payload)
    return data.data.image
}
const submit = () => emit('submit', { ...form })
defineExpose({ submit })
</script>

<template>
    <form @submit.prevent="submit" class="space-y-5">
        <div>
            <label class="mb-2 block text-sm font-medium">Category</label>
            <AutoComplete v-model="selectedCategory" :suggestions="filteredCategories" option-label="name" placeholder="Search category" class="w-full" @complete="searchCategories" @item-select="form.category_id = $event.value.id" @clear="form.category_id = null" />
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium">Medicine Name</label>
            <InputText v-model="form.name" class="w-full" placeholder="Medicine name" />
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium">Generic Name</label>
                <InputText v-model="form.generic_name" class="w-full" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Brand Name</label>
                <InputText v-model="form.brand_name" class="w-full" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Manufacturer</label>
                <InputText v-model="form.manufacturer" class="w-full" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Dosage Form</label>
                <Select v-model="form.dosage_form" :options="['Tablet', 'Capsule', 'Syrup', 'Injection', 'Cream', 'Drops', 'Other']" placeholder="Select form" class="w-full" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Strength</label>
                <InputText v-model="form.strength" class="w-full" placeholder="e.g. 500mg" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Composition</label>
                <InputText v-model="form.composition" class="w-full" />
            </div>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium">Description</label>
            <Textarea v-model="form.description" rows="3" class="w-full" />
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium">MRP (₹)</label>
                <InputText v-model.number="form.mrp" type="number" min="0" step="0.01" class="w-full" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Selling Price (₹)</label>
                <InputText v-model.number="form.selling_price" type="number" min="0" step="0.01" class="w-full" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Sort Order</label>
                <InputText v-model.number="form.sort_order" type="number" min="0" class="w-full" />
            </div>
        </div>
        <AppImageUpload v-model="form.image" label="Medicine Image" :upload-file="uploadMedicineImage" />
        <div class="flex items-center justify-between">
            <label class="text-sm font-medium">Prescription Required</label>
            <ToggleSwitch v-model="form.prescription_required" />
        </div>
        <div class="flex items-center justify-between">
            <label class="text-sm font-medium">Active Status</label>
            <ToggleSwitch v-model="form.is_active" />
        </div>
    </form>
</template>
<style scoped>
:deep(.p-autocomplete) {
    width: 100%;
}
:deep(.p-autocomplete-input) {
    width: 100%;
}
</style>
