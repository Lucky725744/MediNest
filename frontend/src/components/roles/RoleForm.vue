
<script setup>
import { reactive, watch } from 'vue'
import AppFormField from '../../components/common/AppFormField.vue'
import AppSectionCard from '../../components/common/AppSectionCard.vue'

const props = defineProps({
    role: { type: Object, default: null },
    permissions: { type: Array, default: () => [] },
    loading: Boolean
})

const emit = defineEmits(['submit'])

const form = reactive({
    name: '',
    slug: '',
    description: '',
    permission_ids: [],
    is_active: true
})

watch(() => props.role, role => {
    Object.assign(form, {
        name: role?.name || '',
        slug: role?.slug || '',
        description: role?.description || '',
        permission_ids: role?.permissions?.map(item => item.id) || [],
        is_active: role?.is_active ?? true
    })
}, { immediate: true })

const submit = () => emit('submit', { ...form })
defineExpose({ submit })
</script>

<template>
    <div class="space-y-5">
        <AppSectionCard title="Role Information">
            <div class="grid gap-4">
                <AppFormField label="Role Name" required>
                    <InputText v-model="form.name" class="w-full" />
                </AppFormField>

                <AppFormField label="Slug" required>
                    <InputText v-model="form.slug" class="w-full" />
                </AppFormField>

                <AppFormField label="Description">
                    <Textarea v-model="form.description" rows="3" class="w-full" />
                </AppFormField>
               

                <AppFormField label="Permissions">
                    <MultiSelect
                        v-model="form.permission_ids"
                        :options="permissions"
                        option-label="name"
                        option-value="id"
                        placeholder="Select permissions"
                        display="chip"
                        :max-selected-labels="2"
                        selected-items-label="{0} more selected"
                        class="w-full"
                    />
                </AppFormField>

                <div class="flex items-center gap-3">
                    <ToggleSwitch v-model="form.is_active" />
                    <span class="text-sm">Active role</span>
                </div>
            </div>
        </AppSectionCard>

        <div class="flex justify-end">
            <Button
                label="Save Role"
                icon="pi pi-check"
                :loading="loading"
                @click="submit"
            />
        </div>
    </div>
</template>
