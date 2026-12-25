
<script setup>
defineProps({
    steps: {
        type: Array,
        required: true
    },
    currentStep: {
        type: Number,
        default: 1
    }
})

const emit = defineEmits(['change'])
</script>

<template>
    <div class="w-full">
        <div class="flex items-center">
            <template v-for="(step, index) in steps" :key="index">
                <button
                    type="button"
                    class="flex flex-col items-center gap-2 min-w-0"
                    @click="emit('change', index + 1)"
                >
                    <span
                        class="flex items-center justify-center w-9 h-9 rounded-full
                        text-sm font-semibold transition-colors"
                        :class="currentStep >= index + 1
                            ? 'bg-emerald-600 text-white'
                            : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'"
                    >
                        <i v-if="currentStep > index + 1" class="pi pi-check"></i>
                        <span v-else>{{ index + 1 }}</span>
                    </span>

                    <span
                        class="text-xs font-medium text-center"
                        :class="currentStep === index + 1
                            ? 'text-emerald-600 dark:text-emerald-400'
                            : 'text-slate-500 dark:text-slate-400'"
                    >
                        {{ step }}
                    </span>
                </button>

                <div
                    v-if="index !== steps.length - 1"
                    class="flex-1 h-px mx-2 mb-5"
                    :class="currentStep > index + 1
                        ? 'bg-emerald-600'
                        : 'bg-slate-200 dark:bg-slate-700'"
                ></div>
            </template>
        </div>
    </div>
</template>
