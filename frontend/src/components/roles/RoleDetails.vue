<script setup>
defineProps({
    role: { type: Object, default: null }
})
</script>

<template>
    <div v-if="role" class="space-y-5">
        <div>
            <h3 class="text-lg font-semibold">{{ role.name }}</h3>
            <p class="text-sm text-slate-500">{{ role.slug }}</p>
        </div>

        <div class="grid gap-3 text-sm">
            <p><b>Description:</b> {{ role.description || '-' }}</p>
            <p><b>Status:</b> {{ role.is_active ? 'Active' : 'Inactive' }}</p>
            <p><b>Permissions:</b> {{ role.permissions?.length || 0 }}</p>
        </div>

        <div>
            <h4 class="font-semibold mb-3">Assigned Permissions</h4>

            <div class="flex flex-wrap gap-2">
                <span
                    v-for="permission in role.permissions"
                    :key="permission.id"
                    class="px-3 py-1.5 rounded-lg text-xs
                           bg-emerald-50 text-emerald-700
                           dark:bg-emerald-950 dark:text-emerald-300"
                >
                    {{ permission.name }}
                </span>

                <span v-if="!role.permissions?.length" class="text-sm text-slate-400">
                    No permissions assigned.
                </span>
            </div>
        </div>
    </div>
</template>