
<script setup>
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
const storageUrl = import.meta.env.VITE_STORAGE_URL

defineProps({ medicine: { type: Object, default: null } })
</script>

<template>
    <div v-if="medicine" class="space-y-5">
        <div class="flex items-center gap-4">
            <img v-if="medicine.image" :src="`${storageUrl}/${medicine.image}`" class="h-20 w-20 rounded-xl border object-cover" />
            <div v-else class="flex h-20 w-20 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800">
                <i class="pi pi-image text-2xl text-slate-400"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold">{{ medicine.name }}</h3>
                <p class="text-sm text-slate-500">{{ medicine.generic_name || '-' }}</p>
                <AppStatusBadge :status="medicine.is_active" />
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Category</p>
                <p class="mt-1 font-medium">{{ medicine.category?.name || '-' }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Brand</p>
                <p class="mt-1 font-medium">{{ medicine.brand_name || '-' }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Manufacturer</p>
                <p class="mt-1 font-medium">{{ medicine.manufacturer || '-' }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Dosage Form</p>
                <p class="mt-1 font-medium">{{ medicine.dosage_form || '-' }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Strength</p>
                <p class="mt-1 font-medium">{{ medicine.strength || '-' }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 dark:bg-slate-800">
                <p class="text-xs text-slate-500">Prescription</p>
                <AppStatusBadge :status="medicine.prescription_required" />
            </div>
        </div>
        <div class="rounded-lg border border-slate-200 p-4 dark:border-slate-700">
            <h4 class="mb-3 font-semibold">Pricing</h4>
            <div class="flex justify-between text-sm">
                <span class="text-slate-500">MRP</span>
                <span class="line-through">₹{{ medicine.mrp }}</span>
            </div>
            <div class="mt-2 flex justify-between text-sm">
                <span class="text-slate-500">Selling Price</span>
                <span class="font-semibold">₹{{ medicine.selling_price }}</span>
            </div>
        </div>
        <div>
            <h4 class="mb-2 font-semibold">Composition</h4>
            <p class="text-sm text-slate-600 dark:text-slate-300">{{ medicine.composition || '-' }}</p>
        </div>
        <div>
            <h4 class="mb-2 font-semibold">Description</h4>
            <p class="text-sm text-slate-600 dark:text-slate-300">{{ medicine.description || '-' }}</p>
        </div>
    </div>
</template>
