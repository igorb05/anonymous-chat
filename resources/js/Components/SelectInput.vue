<script setup>
import {useAttrs} from 'vue';

defineProps({
    error: {
        type: String,
        default: null
    }
});

const model = defineModel();
const attrs = useAttrs();
</script>

<template>
    <div class="relative">
        <select
            v-model="model"
            v-bind="attrs"
            class="w-full font-mono text-sm tracking-wide px-4 py-3 pr-9
                   bg-[#0d110d]/80 text-trendy-green-300
                   border border-trendy-green-500/25
                   appearance-none cursor-pointer outline-none
                   transition-all duration-200
                   focus:border-trendy-green-500/60 focus:shadow-[0_0_0_3px_rgba(172,184,42,0.08)]"
        >
            <slot/>
        </select>

        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-trendy-green-500/45">
            <svg class="size-3" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 4l4 4 4-4"/>
            </svg>
        </span>
        <p v-if="error" class="mt-1.5 text-[10px] tracking-widest uppercase text-red-400/85">
            {{ error }}
        </p>
    </div>
</template>
