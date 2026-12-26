
<script setup>
import { reactive, watch, computed } from 'vue'
import AppImageUpload from '../../components/common/AppImageUpload.vue'
import categoryService from '../../services/categoryService'

const props = defineProps({
    category: { type: Object, default: null },
    categories: { type: Array, default: () => [] },
    loading: Boolean
})

const emit = defineEmits(['submit'])

const form = reactive({
    name: '',
    parent_id: null,
    description: '',
    image: '',
    is_active: true,
    sort_order: 0
})

const parentOptions = computed(() =>
    props.categories.filter(item => item.id !== props.category?.id)
)

watch(() => props.category, category => {
    Object.assign(form, {
        name: category?.name || '',
        parent_id: category?.parent_id || null,
        description: category?.description || '',
        image: category?.image || '',
        is_active: category?.is_active ?? true,
        sort_order: category?.sort_order ?? 0
    })
}, { immediate: true })


const uploadCategoryImage = async file => {
    const payload = new FormData()
    payload.append('image', file)
    const { data } = await categoryService.uploadImage(payload)
    return data.data.image
}

const submit = () => emit('submit', { ...form })

defineExpose({ submit })
</script>

<template>
    <form @submit.prevent="submit" class="space-y-5">
        <div>
            <label class="mb-2 block text-sm font-medium">Category Name</label>
            <InputText v-model="form.name" class="w-full" placeholder="Enter category name" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium">Parent Category</label>
            <Select
                v-model="form.parent_id"
                :options="parentOptions"
                option-label="name"
                option-value="id"
                show-clear
                placeholder="Select parent category"
                class="w-full"
            />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium">Description</label>
            <Textarea
                v-model="form.description"
                rows="3"
                class="w-full"
                placeholder="Enter description"
            />
        </div>

        <AppImageUpload v-model="form.image" label="Category Image" :upload-file="uploadCategoryImage" />

        <div>
            <label class="mb-2 block text-sm font-medium">Sort Order</label>
            <InputText v-model.number="form.sort_order" type="number" min="0" class="w-full" />
        </div>

        <div class="flex items-center justify-between">
            <label class="text-sm font-medium">Active Status</label>
            <ToggleSwitch v-model="form.is_active" />
        </div>
    </form>
</template>
