<script setup>
defineProps({
    typingText: {
        type: String,
        required: true
    },
    show: {
        type: Boolean,
        default: false
    }
});
</script>

<template>
    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0 translate-y-1"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-1"
    >
        <div
            v-if="show"
            class="flex justify-center gap-2 px-4 sm:px-6 pb-1 min-h-[22px]"
        >
            <div class="flex items-center gap-1">
                <span class="block size-1 bg-trendy-green-500 shadow-[0_0_4px_rgba(172,184,42,0.5)]"
                      style="animation: dot-blink 1.2s ease-in-out infinite 0ms"/>
                <span class="block size-1 bg-trendy-green-500 shadow-[0_0_4px_rgba(172,184,42,0.5)]"
                      style="animation: dot-blink 1.2s ease-in-out infinite 200ms"/>
                <span class="block size-1 bg-trendy-green-500 shadow-[0_0_4px_rgba(172,184,42,0.5)]"
                      style="animation: dot-blink 1.2s ease-in-out infinite 400ms"/>
            </div>

            <span class="font-mono text-[10px] tracking-widest uppercase text-trendy-green-500/45">
                {{ typingText }}
            </span>
        </div>
    </Transition>
</template>

<style scoped>
@keyframes dot-blink {
    0%, 100% {
        opacity: 0.2;
    }
    50% {
        opacity: 1;
    }
}
</style>

