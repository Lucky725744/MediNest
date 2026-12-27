<script setup>
import { ref, watch, onMounted } from 'vue'
import userService from '../../services/userService'
import AppFormField from '../../components/common/AppFormField.vue'

const props = defineProps({
    address: { type: Object, default: null },
    saving: Boolean
})
const emit = defineEmits(['submit', 'cancel'])
const users = ref([])

const emptyForm = () => ({
    user_id: null, name: '', phone: '', email: '',
    address_line1: '', address_line2: '', city: '',
    state: '', postal_code: '', country: 'India',
    is_default: false
})

const form = ref(emptyForm())

watch(() => props.address, (address) => {
    form.value = address ? { ...emptyForm(), ...address } : emptyForm()
}, { immediate: true })

const submit = () => emit('submit', { ...form.value })

onMounted(async () => {
    const { data } = await userService.getUsers({ per_page: 100 })
    users.value = data.data.items || []
})
</script>

<template>
    <form class="space-y-4" @submit.prevent="submit">
        <AppFormField label="Customer" required>
            <Select
                v-model="form.user_id"
                :options="users"
                option-label="name"
                option-value="id"
                filter
                placeholder="Select customer"
                class="w-full"
                :disabled="!!address"
                required
            />
        </AppFormField>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <AppFormField label="Receiver Name" required>
                <InputText v-model="form.name" class="w-full" required />
            </AppFormField>

            <AppFormField label="Phone" required>
                <InputText v-model="form.phone" class="w-full" required />
            </AppFormField>

            <AppFormField label="Email">
                <InputText v-model="form.email" type="email" class="w-full" />
            </AppFormField>

            <AppFormField label="Address Line 1" required>
                <InputText v-model="form.address_line1" class="w-full" required />
            </AppFormField>

            <AppFormField label="Address Line 2">
                <InputText v-model="form.address_line2" class="w-full" />
            </AppFormField>

            <AppFormField label="City" required>
                <InputText v-model="form.city" class="w-full" required />
            </AppFormField>

            <AppFormField label="State" required>
                <InputText v-model="form.state" class="w-full" required />
            </AppFormField>

            <AppFormField label="Postal Code" required>
                <InputText v-model="form.postal_code" class="w-full" required />
            </AppFormField>

            <AppFormField label="Country" required>
                <InputText v-model="form.country" class="w-full" required />
            </AppFormField>
        </div>

        <div class="flex items-center gap-2">
            <Checkbox v-model="form.is_default" :binary="true" input-id="is_default" />
            <label for="is_default">Set as default address</label>
        </div>

        <div class="flex justify-end gap-2">
            <Button type="button" label="Cancel" severity="secondary" outlined @click="emit('cancel')" />
            <Button type="submit" label="Save Address" icon="pi pi-check" :loading="saving" :disabled="saving" />
        </div>
    </form>
</template>