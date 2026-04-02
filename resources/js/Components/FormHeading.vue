<script setup>
defineProps({
    title: {
        type: String,
        required: true
    },
    subtitle: {
        type: String,
        default: null
    },
});
</script>

<template>
    <div class="text-center mb-8">
        <h1 class="font-tiny! font-bold text-3xl sm:text-4xl uppercase tracking-widest text-trendy-green-500"
            style="text-shadow: 0 0 16px rgba(172,184,42,0.3)">
            {{ title }}
        </h1>

        <div class="flex items-center justify-center gap-2 my-2">
            <span class="font-mono text-[8px] tracking-[0.2em] text-trendy-green-500/35">///</span>
        </div>

        <p v-if="subtitle" class="font-mono text-[11px] tracking-widest uppercase text-trendy-green-500/40">
            {{ subtitle }}
        </p>
    </div>
</template>
