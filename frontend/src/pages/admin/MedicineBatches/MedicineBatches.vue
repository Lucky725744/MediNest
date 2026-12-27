
<script setup>
import { ref, onMounted } from 'vue'
import { useMedicineBatchStore } from '../../../stores/medicineBatchStore.js'
import MedicineBatchFilters from '../../../components/medicinebatch/MedicineBatchFilters.vue'
import MedicineBatchList from '../../../components/medicinebatch/MedicineBatchList.vue'
import MedicineBatchForm from '../../../components/medicinebatch/MedicineBatchForm.vue'
import MedicineBatchDetails from '../../../components/medicinebatch/MedicineBatchDetails.vue'

import AppPageHeader from '../../../components/common/AppPageHeader.vue'
import AppFormDrawer from '../../../components/common/AppFormDrawer.vue'
import AppDetailsDrawer from '../../../components/common/AppDetailsDrawer.vue'

const store = useMedicineBatchStore()
const formRef = ref(null)
const formVisible = ref(false)
const detailsVisible = ref(false)
const editing = ref(false)

const openCreate = () => {
    editing.value = false
    store.selectedBatch = null
    formVisible.value = true
}

const openEdit = async batch => {
    await store.getBatch(batch.id)
    editing.value = true
    formVisible.value = true
}

const openView = async batch => {
    await store.getBatch(batch.id)
    detailsVisible.value = true
}

const saveBatch = async payload => {
    if (editing.value) await store.updateBatch(store.selectedBatch.id, payload)
    else await store.createBatch(payload)
    formVisible.value = false
}

const deleteBatch = async batch => {
    if (!confirm(`Delete batch ${batch.batch_number}?`)) return
    await store.deleteBatch(batch.id)
}

const handleFilter = filters => {
    Object.assign(store.filters, filters)
    store.pagination.current_page = 1
    store.fetchBatches()
}

const handlePage = event => {
    store.pagination.current_page = event.page + 1
    store.pagination.per_page = event.rows
    store.fetchBatches()
}

onMounted(() => store.fetchBatches())
</script>

<template>
    <div class="space-y-5">
        <AppPageHeader title="Medicine Batches" description="Manage medicine batches and inventory">
            <template #actions>
                <Button label="Add Batch" icon="pi pi-plus" @click="openCreate" />
            </template>
        </AppPageHeader>

        <MedicineBatchFilters @filter="handleFilter" />

        <MedicineBatchList
            :batches="store.batches"
            :loading="store.loading"
            :totalRecords="store.totalRecords"
            :first="(store.pagination.current_page - 1) * store.pagination.per_page"
            :rows="store.pagination.per_page"
            @page="handlePage"
            @view="openView"
            @edit="openEdit"
            @delete="deleteBatch"
        />

        <AppFormDrawer
            v-model:visible="formVisible"
            :title="editing ? 'Edit Medicine Batch' : 'Create Medicine Batch'"
            @submit="formRef?.submit()"
        >
            <MedicineBatchForm ref="formRef" :batch="editing ? store.selectedBatch : null" @submit="saveBatch" />
        </AppFormDrawer>

        <AppDetailsDrawer v-model:visible="detailsVisible" title="Batch Details">
            <MedicineBatchDetails :batch="store.selectedBatch" />
        </AppDetailsDrawer>
    </div>
</template>
