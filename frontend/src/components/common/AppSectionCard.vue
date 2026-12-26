
<script setup>
defineProps({
    title: String,
    description: String,
    icon: String,
    padding: {
        type: String,
        default: 'p-5'
    }
})
</script>

<template>
    <section
        class="rounded-xl border border-slate-200 dark:border-slate-700
        bg-white dark:bg-slate-900 overflow-hidden"
    >
        <div
            v-if="title || description || $slots.header"
            class="flex items-start justify-between gap-3 px-5 py-4
            border-b border-slate-200 dark:border-slate-700"
        >
            <div class="flex items-start gap-3">
                <i
                    v-if="icon"
                    :class="icon"
                    class="mt-1 text-lg text-emerald-600 dark:text-emerald-400"
                ></i>

                <div>
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        {{ title }}
                    </h3>
                    <p v-if="description"
                        class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        {{ description }}
                    </p>
                </div>
            </div>

            <slot name="header" />
        </div>

        <div :class="padding">
            <slot />
        </div>

        <div
            v-if="$slots.footer"
            class="px-5 py-4 border-t border-slate-200 dark:border-slate-700"
        >
            <slot name="footer" />
        </div>
    </section>
</template>
