<script setup>
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
defineProps({
    category: { type: Object, default: null }
})
</script>

<template>
    <div v-if="category" class="space-y-5">
        <div class="flex items-center gap-4">
            <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800">
                <img
                    v-if="category.image"
                    :src="category.image"
                    :alt="category.name"
                    class="h-full w-full rounded-xl object-cover"
                />
                <i v-else class="pi pi-folder text-2xl text-slate-500"></i>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">
                    {{ category.name }}
                </h3>
                <p class="text-sm text-slate-500">{{ category.slug }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Parent Category</p>
                <p class="mt-1 font-medium">{{ category.parent?.name || 'Main Category' }}</p>
            </div>

            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Sort Order</p>
                <p class="mt-1 font-medium">{{ category.sort_order }}</p>
            </div>

            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Status</p>
                <AppStatusBadge :status="category.is_active" />
            </div>

            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Created At</p>
                <p class="mt-1 font-medium">{{ category.created_at || '-' }}</p>
            </div>
        </div>

        <div>
            <h4 class="mb-2 font-semibold">Description</h4>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                {{ category.description || 'No description available.' }}
            </p>
        </div>

        <div v-if="category.children?.length">
            <h4 class="mb-3 font-semibold">Subcategories</h4>

            <div class="space-y-2">
                <div
                    v-for="child in category.children"
                    :key="child.id"
                    class="flex items-center justify-between rounded-lg border border-slate-200 p-3 dark:border-slate-700"
                >
                    <span class="text-sm font-medium">{{ child.name }}</span>
                    <AppStatusBadge :status="child.is_active" />
                </div>
            </div>
        </div>
    </div>
</template>


