
<script setup>
import { useUserStore } from '../../stores/userStore'
import AppFilterBar from '../../components/common/AppFilterBar.vue'

const store = useUserStore()

const emit = defineEmits(['search', 'reset'])
</script>

<template>
    <AppFilterBar
        v-model:search="store.filters.search"
        search-placeholder="Search users..."
        :loading="store.loading"
        @search="emit('search')"
        @reset="store.resetFilters(); emit('reset')"
    >
        <Select
            v-model="store.filters.status"
            :options="store.statusOptions"
            option-label="label"
            option-value="value"
            placeholder="Status"
        />

        <Select
            v-model="store.filters.role"
            :options="store.roleOptions"
            placeholder="All Roles"
            show-clear
        />
    </AppFilterBar>
</template>
