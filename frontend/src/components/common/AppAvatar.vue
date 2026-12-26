
<script setup>
import { ref,computed } from 'vue'

const props = defineProps({
    src: {
        type: String,
        default: ''
    },
    name: {
        type: String,
        default: ''
    },
    size: {
        type: String,
        default: 'md'
    }
})

const sizes = {
    sm: 'w-8 h-8 text-xs',
    md: 'w-10 h-10 text-sm',
    lg: 'w-12 h-12 text-base',
    xl: 'w-16 h-16 text-xl'
}

const initials = computed(() => {
    return props.name
        .trim()
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map(word => word[0].toUpperCase())
        .join('')
})

const imageFailed = ref(false)
</script>

<template>
    <div
        class="shrink-0 rounded-full overflow-hidden flex items-center justify-center
        font-semibold bg-emerald-100 text-emerald-700
        dark:bg-emerald-950 dark:text-emerald-300"
        :class="sizes[size] || sizes.md"
    >
        <img
            v-if="src && !imageFailed"
            :src="src"
            :alt="name || 'Profile image'"
            class="w-full h-full object-cover"
            @error="imageFailed = true"
        />

        <span v-else-if="initials">{{ initials }}</span>
        <i v-else class="pi pi-user"></i>
    </div>
</template>
