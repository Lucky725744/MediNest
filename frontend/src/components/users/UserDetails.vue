
<script setup>
import AppAvatar from '../../components/common/AppAvatar.vue'
import AppStatusBadge from '../../components/common/AppStatusBadge.vue'
import AppSectionCard from '../../components/common/AppSectionCard.vue'

defineProps({
    user: { type: Object, default: null }
})

const emit = defineEmits(['edit'])
</script>

<template>
    <div v-if="user" class="space-y-5">
        <div class="flex items-center gap-4">
            <AppAvatar :src="user.profile_image" :name="user.name" size="xl" />
            <div>
                <h2 class="font-semibold text-lg text-slate-800 dark:text-white">
                    {{ user.name }}
                </h2>
                <AppStatusBadge :status="user.is_active" />
            </div>
        </div>

        <AppSectionCard title="Personal Information">
            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-slate-500 dark:text-slate-400">Email</p>
                    <p>{{ user.email }}</p>
                </div>
                <div>
                    <p class="text-slate-500 dark:text-slate-400">Phone</p>
                    <p>{{ user.phone || '-' }}</p>
                </div>
            </div>
        </AppSectionCard>

        <AppSectionCard title="Account Information">
            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-slate-500 dark:text-slate-400">Roles</p>
                    <p>{{ user.roles?.map(role => role.name).join(', ') || 'No role' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 dark:text-slate-400">Created At</p>
                    <p>{{ user.created_at || '-' }}</p>
                </div>
            </div>
        </AppSectionCard>

        <Button
            label="Edit User"
            icon="pi pi-pencil"
            class="w-full"
            @click="emit('edit')"
        />
    </div>
</template>
