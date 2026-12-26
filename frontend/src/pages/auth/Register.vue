
<script setup>
import { useAuthStore } from '../../stores/authStore'

const authStore = useAuthStore()

const handleRegister = async () => {
    const success = await authStore.register()
    if (success) window.location.href = '/admin/dashboard'
}
</script>

<template>
    <div class="min-h-screen grid lg:grid-cols-2 bg-white">

        <!-- Branding -->
        <div class="hidden lg:flex flex-col justify-between bg-emerald-950 text-white p-12">
            <h1 class="text-3xl font-bold">MediNest</h1>

            <div>
                <h2 class="text-5xl font-bold leading-tight">
                    Better health starts with better care.
                </h2>
                <p class="mt-5 text-emerald-100 text-lg">
                    Create your account and make healthcare more accessible.
                </p>
            </div>

            <p class="text-sm text-emerald-200">© 2026 MediNest</p>
        </div>

        <!-- Register Form -->
        <div class="flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md">
                <h2 class="text-3xl font-bold text-slate-800">Create Account</h2>
                <p class="text-slate-500 mt-2">Register to get started with MediNest.</p>

                <form @submit.prevent="handleRegister" class="mt-8 space-y-5">

                    <div>
                        <label class="block text-sm font-medium mb-2">Full Name</label>
                        <InputText v-model="authStore.name" class="w-full" placeholder="Enter your name" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Email Address</label>
                        <InputText v-model="authStore.email" type="email" class="w-full" placeholder="Enter your email" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Phone Number</label>
                        <InputText v-model="authStore.phone" class="w-full" placeholder="Enter phone number" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Password</label>
                        <Password v-model="authStore.password" toggleMask class="w-full" inputClass="w-full" placeholder="Create password" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Confirm Password</label>
                        <Password v-model="authStore.passwordConfirmation" toggleMask :feedback="false" class="w-full" inputClass="w-full" placeholder="Confirm password" />
                    </div>

                    <Message v-if="authStore.error" severity="error">
                        {{ authStore.error }}
                    </Message>

                    <Button type="submit" label="Create Account" class="w-full" :loading="authStore.loading" />

                    <p class="text-center text-sm text-slate-500">
                        Already have an account?
                        <RouterLink to="/login" class="text-emerald-700 font-semibold">
                            Sign in
                        </RouterLink>
                    </p>

                </form>
            </div>
        </div>
    </div>
</template>
