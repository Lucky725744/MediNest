
<script setup>
import { computed, reactive, ref, watch } from 'vue'
import AppFormStepper from '../../components/common/AppFormStepper.vue'
import AppFormField from '../../components/common/AppFormField.vue'
import AppSectionCard from '../../components/common/AppSectionCard.vue'

const props = defineProps({
    user: { type: Object, default: null },
    loading: Boolean,
    roleOptions: { type: Array, default: () => [] }
})

const emit = defineEmits(['submit'])

const step = ref(1)
const steps = ['Basic Information', 'Account Settings', 'Review']

const form = reactive({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    role_id: null,
    is_active: true
})

watch(() => props.user, user => {
    Object.assign(form, {
        name: user?.name || '',
        email: user?.email || '',
        phone: user?.phone || '',
        password: '',
        password_confirmation: '',
        role_id: user?.roles?.[0]?.id || null,
        is_active: user?.is_active ?? true
    })
}, { immediate: true })

const next = () => {
    if (step.value < 3) step.value++
}

const back = () => {
    if (step.value > 1) step.value--
}

const selectedRole = computed(() =>
    props.roleOptions.find(role => role.id === form.role_id)?.name || '-'
)

const submit = () => emit('submit', { ...form })
</script>

<template>
    <div class="space-y-6">
        <AppFormStepper :steps="steps" :current-step="step" />

        <AppSectionCard v-if="step === 1" title="Basic Information">
            <div class="grid gap-4">
                <AppFormField label="Full Name" required>
                    <InputText v-model="form.name" class="w-full" />
                </AppFormField>

                <AppFormField label="Email" required>
                    <InputText v-model="form.email" type="email" class="w-full" />
                </AppFormField>

                <AppFormField label="Phone">
                    <InputText v-model="form.phone" class="w-full" />
                </AppFormField>
            </div>
        </AppSectionCard>

        <AppSectionCard v-if="step === 2" title="Account Settings">
            <div class="grid gap-4">
                <AppFormField label="Role" required>
                    <Select
                        v-model="form.role_id"
                        :options="roleOptions"
                        option-label="name"
                        option-value="id"
                        placeholder="Select role"
                        class="w-full"
                    />
                </AppFormField>

                <AppFormField label="Password" :required="!user">
                    <Password v-model="form.password" toggle-mask fluid />
                </AppFormField>

                <AppFormField label="Confirm Password">
                    <Password v-model="form.password_confirmation" toggle-mask fluid />
                </AppFormField>

                <div class="flex items-center gap-3">
                    <ToggleSwitch v-model="form.is_active" />
                    <span class="text-sm">Active account</span>
                </div>
            </div>
        </AppSectionCard>

        <AppSectionCard v-if="step === 3" title="Review Details">
            <div class="space-y-3 text-sm">
                <p><b>Name:</b> {{ form.name }}</p>
                <p><b>Email:</b> {{ form.email }}</p>
                <p><b>Phone:</b> {{ form.phone || '-' }}</p>
                <p><b>Role:</b> {{ selectedRole || '-' }}</p>
                <p><b>Status:</b> {{ form.is_active ? 'Active' : 'Inactive' }}</p>
            </div>
        </AppSectionCard>

        <div class="flex justify-between">
            <Button
                label="Back"
                severity="secondary"
                outlined
                :disabled="step === 1 || loading"
                @click="back"
            />

            <Button
                v-if="step < 3"
                label="Next"
                icon="pi pi-arrow-right"
                icon-pos="right"
                @click="next"
            />

            <Button
                v-else
                label="Save User"
                icon="pi pi-check"
                :loading="loading"
                @click="submit"
            />
        </div>
    </div>
</template>
