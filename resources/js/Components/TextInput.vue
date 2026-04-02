<script setup>
import {useAttrs} from 'vue';

const model = defineModel();
const attrs = useAttrs();

defineProps({
    error: {
        type: String,
        default: null
    }
});
</script>

<template>
    <div class="w-full">
        <input
            v-model="model"
            v-bind="attrs"
            :class="[
                'w-full font-mono text-sm tracking-wide',
                'px-4 py-3',
                'bg-[#0d110d]/80',
                'placeholder:text-trendy-green-500/28 text-trendy-green-300',
                'border outline-none transition-all duration-200',
                'caret-trendy-green-500',
                error
                    ? 'border-red-500/45 focus:border-red-400/75 focus:shadow-[0_0_0_3px_rgba(248,113,113,0.08)]'
                    : 'border-trendy-green-500/25 focus:border-trendy-green-500/60 focus:shadow-[0_0_0_3px_rgba(172,184,42,0.08)]',
            ]"
        />
        <p v-if="error" class="mt-1.5 text-[10px] tracking-widest uppercase text-red-400/85">
            {{ error }}
        </p>
    </div>
</template>
