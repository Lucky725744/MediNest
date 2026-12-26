
<script setup>
defineProps({
    value: { type: Array, default: () => [] },
    columns: { type: Array, default: () => [] },
    loading: Boolean,
    totalRecords: { type: Number, default: 0 },
    rows: { type: Number, default: 10 },
    first: { type: Number, default: 0 },
    emptyMessage: { type: String, default: 'No records found.' }
})

const emit = defineEmits(['page', 'sort'])
</script>

<template>
    <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
        <DataTable
            :value="value"
            :loading="loading"
            lazy
            paginator
            :first="first"
            :rows="rows"
            :totalRecords="totalRecords"
            :rowsPerPageOptions="[5,10, 15, 25, 50]"
            dataKey="id"
            responsiveLayout="scroll"
            @page="emit('page', $event)"
            @sort="emit('sort', $event)"
        >
            <template #empty>
                <div class="py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                    {{ emptyMessage }}
                </div>
            </template>

            <Column
                v-for="column in columns"
                :key="column.field"
                :field="column.field"
                :header="column.header"
                :sortable="column.sortable || false"
            >
                <template v-if="$slots[column.field]" #body="slotProps">
                    <slot :name="column.field" v-bind="slotProps" />
                </template>
            </Column>

            <Column v-if="$slots.actions" header="Actions" :exportable="false">
                <template #body="slotProps">
                    <slot name="actions" v-bind="slotProps" />
                </template>
            </Column>
        </DataTable>
    </div>
</template>
