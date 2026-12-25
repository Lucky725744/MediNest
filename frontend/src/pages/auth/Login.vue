
<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../../stores/authStore'

const authStore = useAuthStore()
const email = ref('')
const password = ref('')
const rememberMe = ref(false)

const handleLogin = async () => {
    await authStore.login({
        email: email.value,
        password: password.value
    })
}
</script>

<template>
    <div class="min-h-screen w-full grid lg:grid-cols-2 bg-[#f5f8f6]">

        <section class="hidden lg:flex relative overflow-hidden bg-[#123b32] text-white p-16 flex-col justify-between">
            <div class="absolute w-[500px] h-[500px] rounded-full border border-white/10 -top-48 -right-48"></div>
            <div class="absolute w-[350px] h-[350px] rounded-full border border-white/10 -bottom-40 -left-32"></div>
            <div class="absolute w-72 h-72 rounded-full bg-emerald-400/10 blur-3xl top-1/3 left-1/3"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-400 flex items-center justify-center">
                    <i class="pi pi-heart-fill text-[#123b32] text-2xl"></i>
                </div>
                <span class="text-3xl font-bold tracking-tight">MediNest</span>
            </div>

            <div class="relative z-10 max-w-xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-white/10 px-4 py-2 text-sm text-emerald-100 mb-8">
                    <i class="pi pi-shield"></i>
                    Healthcare, simplified.
                </div>

                <h1 class="text-6xl font-bold leading-[1.15] tracking-tight">
                    Care for your health.
                    <span class="text-emerald-300">Every day.</span>
                </h1>

                <p class="mt-7 text-lg leading-8 text-emerald-100/75 max-w-lg">
                    Your medicines, prescriptions and healthcare essentials,
                    all in one convenient and trusted place.
                </p>

                <div class="mt-12 flex items-center gap-4">
                    <div class="flex -space-x-3">
                        <div class="w-11 h-11 rounded-full bg-emerald-200 border-4 border-[#123b32] flex items-center justify-center text-[#123b32] font-bold">M</div>
                        <div class="w-11 h-11 rounded-full bg-teal-200 border-4 border-[#123b32] flex items-center justify-center text-[#123b32] font-bold">A</div>
                        <div class="w-11 h-11 rounded-full bg-lime-200 border-4 border-[#123b32] flex items-center justify-center text-[#123b32] font-bold">R</div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold">Your healthcare companion</p>
                        <p class="text-xs text-emerald-200/70 mt-1">Here whenever you need us.</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex justify-between text-xs text-emerald-200/60">
                <span>© 2026 MediNest</span>
                <span>Healthcare made accessible.</span>
            </div>
        </section>

        <section class="flex items-center justify-center min-h-screen px-5 py-12 sm:px-10 lg:px-16">
            <div class="w-full max-w-md">

                <div class="lg:hidden flex items-center gap-3 mb-12">
                    <div class="w-11 h-11 rounded-xl bg-[#123b32] flex items-center justify-center">
                        <i class="pi pi-heart-fill text-emerald-300 text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-[#123b32]">MediNest</span>
                </div>

                <div class="mb-10">
                    <p class="text-sm font-bold tracking-[0.18em] text-emerald-700 mb-4">
                        WELCOME BACK
                    </p>
                    <h2 class="text-4xl font-bold tracking-tight text-slate-900">
                        Sign in to MediNest
                    </h2>
                    <p class="text-slate-500 mt-3">
                        Enter your details to access your account.
                    </p>
                </div>

                <form @submit.prevent="handleLogin" class="flex flex-col gap-6">

                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-sm font-semibold text-slate-700">
                            Email address
                        </label>
                        <InputText
                            id="email"
                            v-model="email"
                            type="email"
                            placeholder="name@example.com"
                            fluid
                            required
                        />
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <label for="password" class="text-sm font-semibold text-slate-700">
                                Password
                            </label>
                        </div>
                        <Password
                            v-model="password"
                            inputId="password"
                            placeholder="Enter your password"
                            :feedback="false"
                            toggleMask
                            fluid
                            required
                        />
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <Checkbox
                                v-model="rememberMe"
                                inputId="remember"
                                binary
                            />
                            <label for="remember" class="text-sm text-slate-600">
                                Remember me
                            </label>
                        </div>

                        <RouterLink
                            to="/forgot-password"
                            class="text-sm font-semibold text-emerald-700 hover:text-emerald-900"
                        >
                            Forgot password?
                        </RouterLink>
                    </div>

                    <Message v-if="authStore.error" severity="error">
                        {{ authStore.error }}
                    </Message>

                    <Button
                        type="submit"
                        label="Sign in to your account"
                        icon="pi pi-arrow-right"
                        iconPos="right"
                        class="w-full"
                        :loading="authStore.loading"
                        :disabled="authStore.loading"
                    />

                </form>

                <div class="flex items-center gap-4 my-8">
                    <div class="flex-1 border-t border-slate-200"></div>
                    <span class="text-xs font-medium text-slate-400">NEW TO MEDINEST?</span>
                    <div class="flex-1 border-t border-slate-200"></div>
                </div>

                <Button
                    label="Create an account"
                    severity="secondary"
                    outlined
                    class="w-full"
                    @click="$router.push('/register')"
                />

                <div class="mt-10 flex items-center justify-center gap-2 text-xs text-slate-400">
                    <i class="pi pi-lock"></i>
                    Secure access to your healthcare account
                </div>

            </div>
        </section>
    </div>
</template>
