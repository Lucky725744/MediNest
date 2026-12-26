
<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    modelValue: String,
    label: { type: String, default: 'Upload Image' },
    uploadFile: { type: Function, required: true }
})
const emit = defineEmits(['update:modelValue'])
const loading = ref(false)
const error = ref('')
const imageUrl = computed(() => {
    if (!props.modelValue) return ''
    return props.modelValue.startsWith('http') ? props.modelValue : `${import.meta.env.VITE_STORAGE_URL}/${props.modelValue}`
})

const handleUpload = async event => {
    const file = event.target.files[0]
    if (!file) return
    error.value = ''
    loading.value = true
    try {
        const path = await props.uploadFile(file)
        emit('update:modelValue', path)
    } catch (err) {
        error.value = err.response?.data?.message || 'Image upload failed.'
    } finally {
        loading.value = false
        event.target.value = ''
    }
}
</script>

<template>
    <div class="space-y-2">
        <label class="block text-sm font-medium">{{ label }}</label>
        <input type="file" accept="image/*" :disabled="loading" @change="handleUpload" class="w-full text-sm" />
        <div v-if="imageUrl" class="relative w-fit">
            <img :src="imageUrl" class="h-20 w-20 rounded-lg border object-cover" />
            <button type="button" @click="emit('update:modelValue', '')" class="absolute -right-2 -top-2 rounded-full bg-red-500 px-2 py-1 text-xs text-white">×</button>
        </div>
        <p v-if="loading" class="text-sm text-slate-500">Uploading...</p>
        <p v-if="error" class="text-sm text-red-500">{{ error }}</p>
    </div>
</template>
