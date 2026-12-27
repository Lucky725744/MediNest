
<script setup>
import { reactive, watch } from 'vue'
const emit = defineEmits(['filter'])
const filters = reactive({ search: '', medicine_id: null, is_active: null })
let timer
watch(filters, () => {
    clearTimeout(timer)
    timer = setTimeout(() => emit('filter', { ...filters }), 400)
})
</script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <InputText v-model="filters.search" placeholder="Search batch or medicine..." class="w-full" />
        <InputText v-model="filters.medicine_id" placeholder="Medicine ID" class="w-full" />
        <Select v-model="filters.is_active" :options="[{label:'All Status',value:null},{label:'Active',value:true},{label:'Inactive',value:false}]" optionLabel="label" optionValue="value" placeholder="Filter status" class="w-full" />
    </div>
</template>
